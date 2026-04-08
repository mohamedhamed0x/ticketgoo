<?php

namespace App\Services;

use App\Models\Event;
use App\Models\Order;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use RuntimeException;

class PaidCheckoutService
{
    private const CACHE_PREFIX = 'checkout:stripe:';
    private const LOCK_PREFIX = 'checkout:stripe:lock:';

    public function __construct(private PaymentService $paymentService)
    {
    }

    public function createPendingCheckout(
        Event $event,
        Collection $tickets,
        array $cart,
        array $contactInfo,
        ?int $promoCodeId,
        float $total,
        float $discount,
        ?int $authenticatedUserId
    ): string {
        $token = Str::lower((string) Str::ulid());

        $items = $tickets->map(function (Ticket $ticket) use ($cart) {
            $quantity = (int) ($cart[$ticket->id] ?? 0);
            $unitPrice = (float) ($ticket->final_price ?? $ticket->price ?? 0);

            return [
                'ticket_id' => (int) $ticket->id,
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'total_price' => $unitPrice * $quantity,
            ];
        })->values()->all();

        $payload = [
            'token' => $token,
            'event_id' => (int) $event->id,
            'promo_code_id' => $promoCodeId,
            'authenticated_user_id' => $authenticatedUserId,
            'contact' => [
                'email' => (string) ($contactInfo['email'] ?? ''),
                'phone' => (string) ($contactInfo['phone'] ?? ''),
                'first_name' => (string) ($contactInfo['first_name'] ?? ''),
                'last_name' => (string) ($contactInfo['last_name'] ?? ''),
                'address' => (string) ($contactInfo['address'] ?? ''),
                'postcode' => (string) ($contactInfo['postcode'] ?? ''),
                'city' => (string) ($contactInfo['city'] ?? ''),
                'country' => (string) ($contactInfo['country'] ?? ''),
                'address_type' => (string) ($contactInfo['address_type'] ?? 'personal'),
                'subscribe_newsletter' => (bool) ($contactInfo['subscribe_newsletter'] ?? false),
            ],
            'items' => $items,
            'total' => round($total, 2),
            'discount' => round($discount, 2),
            'final_total' => round(max(0, $total - $discount), 2),
            'status' => 'pending_payment',
            'order_id' => null,
            'stripe_session_id' => null,
            'stripe_payment_intent' => null,
            'failure_reason' => null,
            'created_at' => now()->toIso8601String(),
        ];

        Cache::put($this->cacheKey($token), $payload, now()->addDay());

        return $token;
    }

    public function getCheckout(string $token): ?array
    {
        if ($token === '') {
            return null;
        }

        $payload = Cache::get($this->cacheKey($token));

        return is_array($payload) ? $payload : null;
    }

    public function markCheckoutPaid(string $token, mixed $session): void
    {
        $payload = $this->getCheckout($token);
        if (! $payload) {
            return;
        }

        $payload['status'] = 'paid';
        $payload['stripe_session_id'] = (string) (data_get($session, 'id') ?? $payload['stripe_session_id']);
        $payload['stripe_payment_intent'] = (string) (data_get($session, 'payment_intent') ?? $payload['stripe_payment_intent']);
        $payload['failure_reason'] = null;

        Cache::put($this->cacheKey($token), $payload, now()->addDays(30));
    }

    public function attachStripeSession(string $token, mixed $session): void
    {
        $payload = $this->getCheckout($token);
        if (! $payload) {
            return;
        }

        $sessionId = trim((string) data_get($session, 'id', ''));
        if ($sessionId === '') {
            return;
        }

        $payload['stripe_session_id'] = $sessionId;

        $expiresAt = ($payload['status'] ?? '') === 'paid'
            ? now()->addDays(30)
            : now()->addDay();

        Cache::put($this->cacheKey($token), $payload, $expiresAt);
    }

    public function markCheckoutFailed(string $token, string $reason): void
    {
        $payload = $this->getCheckout($token);
        if (! $payload) {
            return;
        }

        $payload['status'] = 'failed';
        $payload['failure_reason'] = $reason;

        Cache::put($this->cacheKey($token), $payload, now()->addHours(12));
    }

    public function finalizePaidCheckout(string $token, ?User $preferredUser = null): ?Order
    {
        if ($token === '') {
            return null;
        }

        $lock = Cache::lock($this->lockKey($token), 10);

        try {
            $lock->block(5);

            $payload = $this->getCheckout($token);
            if (! $payload) {
                return null;
            }

            $orderId = (int) ($payload['order_id'] ?? 0);
            if ($orderId > 0) {
                $existingOrder = Order::find($orderId);

                if (! $existingOrder) {
                    return null;
                }

                if ($preferredUser) {
                    $checkoutEmail = trim((string) data_get($payload, 'contact.email', ''));
                    $emailsMatch = $checkoutEmail !== ''
                        && strcasecmp($checkoutEmail, (string) $preferredUser->email) === 0;

                    if ($emailsMatch && (int) $existingOrder->user_id !== (int) $preferredUser->id) {
                        $existingOrder->update(['user_id' => (int) $preferredUser->id]);
                        $existingOrder->refresh();
                    }
                }

                return $existingOrder;
            }

            if (($payload['status'] ?? '') !== 'paid') {
                return null;
            }

            $order = DB::transaction(function () use ($payload, $preferredUser) {
                $targetUser = $this->resolveOrderUser($payload, $preferredUser);
                $event = Event::find((int) ($payload['event_id'] ?? 0));

                if (! $event) {
                    throw new RuntimeException('Event not found for paid checkout token.');
                }

                $items = collect($payload['items'] ?? [])->filter(function (array $item) {
                    return (int) ($item['ticket_id'] ?? 0) > 0 && (int) ($item['quantity'] ?? 0) > 0;
                })->values();

                if ($items->isEmpty()) {
                    throw new RuntimeException('No paid checkout items available for order creation.');
                }

                $ticketIds = $items->pluck('ticket_id')->map(fn ($id) => (int) $id)->all();
                $tickets = Ticket::whereIn('id', $ticketIds)->lockForUpdate()->get()->keyBy('id');

                if ($tickets->count() !== count($ticketIds)) {
                    throw new RuntimeException('One or more paid checkout tickets were not found.');
                }

                $contact = (array) ($payload['contact'] ?? []);

                $order = Order::create([
                    'event_id' => (int) $event->id,
                    'user_id' => (int) $targetUser->id,
                    'promo_code_id' => data_get($payload, 'promo_code_id'),
                    'email' => (string) ($contact['email'] ?? ''),
                    'phone' => (string) ($contact['phone'] ?? ''),
                    'first_name' => (string) ($contact['first_name'] ?? ''),
                    'last_name' => (string) ($contact['last_name'] ?? ''),
                    'address' => (string) ($contact['address'] ?? ''),
                    'postcode' => (string) ($contact['postcode'] ?? ''),
                    'city' => (string) ($contact['city'] ?? ''),
                    'country' => (string) ($contact['country'] ?? ''),
                    'address_type' => (string) ($contact['address_type'] ?? 'personal'),
                    'subscribe_newsletter' => (bool) ($contact['subscribe_newsletter'] ?? false),
                    'status' => 'in_review',
                    'pay_status' => 'unpaid',
                    'total' => (float) ($payload['total'] ?? 0),
                    'discount' => (float) ($payload['discount'] ?? 0),
                    'final_total' => (float) ($payload['final_total'] ?? 0),
                ]);

                foreach ($items as $item) {
                    $ticket = $tickets->get((int) $item['ticket_id']);
                    if (! $ticket) {
                        continue;
                    }

                    $quantity = (int) ($item['quantity'] ?? 0);
                    $unitPrice = (float) ($item['unit_price'] ?? $ticket->final_price ?? $ticket->price ?? 0);

                    $order->tickets()->create([
                        'ticket_id' => (int) $ticket->id,
                        'quantity' => $quantity,
                        'unit_price' => $unitPrice,
                        'total_price' => (float) ($item['total_price'] ?? ($unitPrice * $quantity)),
                    ]);
                }

                $order->statusNotes()->create([
                    'status' => 'in_review',
                    'note' => null,
                ]);

                $this->paymentService->markOrderPaid($order, (object) [
                    'payment_intent' => (string) ($payload['stripe_payment_intent'] ?? ''),
                ]);

                return $order;
            });

            $payload['order_id'] = (int) $order->id;
            Cache::put($this->cacheKey($token), $payload, now()->addDays(30));

            return $order;
        } catch (\Throwable $e) {
            Log::error('Failed to finalize paid checkout.', [
                'token' => $token,
                'error' => $e->getMessage(),
            ]);

            return null;
        } finally {
            optional($lock)->release();
        }
    }

    private function resolveOrderUser(array $payload, ?User $preferredUser = null): User
    {
        if ($preferredUser) {
            return $preferredUser;
        }

        $authUserId = (int) ($payload['authenticated_user_id'] ?? 0);
        if ($authUserId > 0) {
            $authUser = User::find($authUserId);
            if ($authUser) {
                return $authUser;
            }
        }

        $email = trim((string) data_get($payload, 'contact.email', ''));
        if ($email !== '') {
            $existing = User::where('email', $email)->first();
            if ($existing) {
                return $existing;
            }
        }

        return $this->createGuestCheckoutUser($payload);
    }

    private function createGuestCheckoutUser(array $payload): User
    {
        $contact = (array) ($payload['contact'] ?? []);
        $email = trim((string) ($contact['email'] ?? ''));

        if ($email === '' || User::where('email', $email)->exists()) {
            $email = 'guest-order-' . Str::lower((string) Str::ulid()) . '@ticketgoo.local';
        }

        $fullName = trim((string) (($contact['first_name'] ?? '') . ' ' . ($contact['last_name'] ?? '')));
        if ($fullName === '') {
            $fullName = 'Guest Checkout';
        }

        $phone = trim((string) ($contact['phone'] ?? ''));
        if ($phone === '' || User::where('phone', $phone)->exists()) {
            $phone = 'tmp-' . Str::lower(Str::random(24));
        }

        return User::create([
            'name' => Str::limit($fullName, 60, ''),
            'email' => $email,
            'phone' => Str::limit($phone, 50, ''),
            'password' => Hash::make(Str::random(40)),
            'terms_accepted' => true,
            'subscribe_to_newsletter' => false,
        ]);
    }

    private function cacheKey(string $token): string
    {
        return self::CACHE_PREFIX . $token;
    }

    private function lockKey(string $token): string
    {
        return self::LOCK_PREFIX . $token;
    }
}
