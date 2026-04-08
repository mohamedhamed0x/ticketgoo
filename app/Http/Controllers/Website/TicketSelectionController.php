<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\PromoCode;
use App\Models\Ticket;
use App\Services\PaidCheckoutService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Stripe\Exception\ApiErrorException;

class TicketSelectionController extends Controller
{
    public function show(Event $event)
    {
        $event->load([
            'team1',
            'team2',
            'league',
            'stadium.map',
            'tickets' => function ($query) {
                $query->where('is_sold_out', false)
                    ->with('stadiumSection')
                    ->withSum([
                        'orderTickets as ordered_quantity' => fn ($q) => $q
                            ->whereHas('order', fn ($q) => $q->where('status', '!=', 'rejected')
                                ->where('pay_status', '!=', 'refunded')),
                    ], 'quantity');
            },
        ]);

        // Remove tickets that have no seats available
        $event->setRelation(
            'tickets',
            $event->tickets->filter(fn ($ticket) => $ticket->available_tickets !== 0)
        );

        $cart = session('cart', []);
        $cartEventId = session('cart_event_id');

        if ($cartEventId !== $event->id) {
            $cart = [];
        }

        return view('website.ticket-selection', [
            'event' => $event,
            'cart' => $cart,
        ]);
    }

    public function contactInfo(Event $event)
    {
        $cart = session('cart', []);
        $cartEventId = session('cart_event_id');

        if ($cartEventId !== $event->id || empty($cart)) {
            return redirect()->route('home');
        }

        // Ensure event summary relations are loaded for checkout page.
        $event->load(['stadium', 'league', 'team1', 'team2']);

        $tickets = collect();
        $total = 0;
        $currencyCode = $event->currency_code;

        $tickets = Ticket::whereIn('id', array_keys($cart))
            ->with('stadiumSection')
            ->withSum([
                'orderTickets as ordered_quantity' => fn($q) => $q
                    ->whereHas('order', fn($q) => $q->where('status', '!=', 'rejected')
                        ->where('pay_status', '!=', 'refunded')),
            ], 'quantity')
            ->get()
            ->map(function ($ticket) use ($cart, &$total, &$currencyCode) {
                $ticket->quantity = $cart[$ticket->id];
                $ticket->total_price = $ticket->final_price * $ticket->quantity;
                $total += $ticket->total_price;
                $currencyCode = $ticket->currency_code;

                return $ticket;
            });

        $promo = $this->resolvePromoForEvent($event);
        $discount = $promo ? $this->calculateDiscount($promo, $total) : 0;
        $finalTotal = $total - $discount;

        return view('website.contact-info', [
            'event' => $event,
            'user' => auth()->user(),
            'tickets' => $tickets,
            'total' => $total,
            'currencyCode' => $currencyCode,
            'discount' => $discount,
            'finalTotal' => $finalTotal,
            'promoCode' => $promo?->code,
        ]);
    }

    public function storeContactInfo(Request $request, Event $event, PaidCheckoutService $paidCheckoutService)
    {
        if (!config('services.stripe.secret')) {
            return back()->withInput()->with('error', __('Payment gateway is not configured. Please contact support.'));
        }

        $data = $request->validate([
            'email' => ['required', 'email', 'confirmed'],
            'phone' => ['required', 'string', 'max:50'],
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'address' => ['required', 'string', 'max:255'],
            'postcode' => ['required', 'string', 'max:20'],
            'city' => ['required', 'string', 'max:100'],
            'country' => ['required', 'string', 'size:2'],
            'address_type' => ['required', 'in:personal,business'],
            'accept_terms' => ['required', 'accepted'],
            'subscribe_newsletter' => ['nullable', 'boolean'],
        ]);

        $cart = session('cart', []);
        $cartEventId = session('cart_event_id');

        if ($cartEventId !== $event->id || empty($cart)) {
            return redirect()->route('ticket.contact-info', $event);
        }

        try {
            $tickets = Ticket::whereIn('id', array_keys($cart))
                ->with('stadiumSection')
                ->withSum([
                    'orderTickets as ordered_quantity' => fn($q) => $q
                        ->whereHas('order', fn($q) => $q->where('status', '!=', 'rejected')
                            ->where('pay_status', '!=', 'refunded')),
                ], 'quantity')
                ->get();

            if ($tickets->isEmpty() || $tickets->count() !== count($cart)) {
                throw ValidationException::withMessages([
                    'cart' => __('One or more tickets are no longer available.'),
                ]);
            }

            $total = 0;
            foreach ($tickets as $ticket) {
                $quantity = (int) $cart[$ticket->id];
                $available = $ticket->available_tickets;

                if ($available !== null && $quantity > $available) {
                    throw ValidationException::withMessages([
                        'cart' => __('Ticket quantity changed. Please review your cart.'),
                    ]);
                }

                $total += $ticket->final_price * $quantity;
            }

            $promo = $this->resolvePromoForEvent($event);
            $discount = $promo ? $this->calculateDiscount($promo, $total) : 0;

            $checkoutToken = $paidCheckoutService->createPendingCheckout(
                event: $event,
                tickets: $tickets,
                cart: $cart,
                contactInfo: [
                    'email' => $data['email'],
                    'phone' => $data['phone'],
                    'first_name' => $data['first_name'],
                    'last_name' => $data['last_name'],
                    'address' => $data['address'],
                    'postcode' => $data['postcode'],
                    'city' => $data['city'],
                    'country' => $data['country'],
                    'address_type' => $data['address_type'],
                    'subscribe_newsletter' => (bool) ($data['subscribe_newsletter'] ?? false),
                ],
                promoCodeId: $promo?->id,
                total: $total,
                discount: $discount,
                authenticatedUserId: auth()->id(),
            );

            \Stripe\Stripe::setApiKey(config('services.stripe.secret'));
            $lineItems = [];

            foreach ($tickets as $ticket) {
                $lineItems[] = [
                    'price_data' => [
                        'currency' => strtolower($ticket->currency_code ?? 'usd'),
                        'product_data' => [
                            'name' => $ticket->display_name,
                        ],
                        'unit_amount' => (int) round($ticket->final_price * 100),
                    ],
                    'quantity' => $cart[$ticket->id],
                ];
            }

            $successUrl = route('payment.verify', ['token' => $checkoutToken]);
            $successUrl .= (str_contains($successUrl, '?') ? '&' : '?') . 'session_id={CHECKOUT_SESSION_ID}';

            $session = \Stripe\Checkout\Session::create([
                'line_items' => $lineItems,
                'mode' => 'payment',
                'metadata' => [
                    'checkout_token' => $checkoutToken,
                    'event_id' => (string) $event->id,
                    'auth_user_id' => (string) (auth()->id() ?? 0),
                    'checkout_email' => (string) $data['email'],
                ],
                'success_url' => $successUrl,
                'cancel_url' => route('ticket.contact-info', ['event' => $event->id]),
            ]);

            $paidCheckoutService->attachStripeSession($checkoutToken, $session);

            // Keep cart and promo until payment is actually verified.
            return redirect()->away($session->url);
        } catch (ValidationException $e) {
            throw $e;
        } catch (ApiErrorException $e) {
            Log::error('Stripe checkout session creation failed', [
                'event_id' => $event->id,
                'user_id' => auth()->id(),
                'error' => $e->getMessage(),
            ]);

            return back()->withInput()->with('error', __('Could not connect to payment gateway. Please try again.'));
        } catch (\Throwable $e) {
            Log::error('Checkout failed', [
                'event_id' => $event->id,
                'user_id' => auth()->id(),
                'error' => $e->getMessage(),
            ]);

            return back()->withInput()->with('error', __('Something went wrong. Please try again.'));
        }
    }

    public function applyCoupon(Request $request, Event $event)
    {
        $data = $request->validate([
            'code' => ['required', 'string'],
        ]);

        $cart = session('cart', []);
        $cartEventId = session('cart_event_id');
        if ($cartEventId !== $event->id || empty($cart)) {
            session()->forget('promo');
            return response()->json([
                'valid' => false,
                'message' => __('Invalid cart')
            ], 400);
        }

        $promo = PromoCode::where('code', $data['code'])->first();
        if (!$promo || !$promo->isValid() || !$this->promoAppliesToEvent($promo, $event)) {
            session()->forget('promo');
            return response()->json([
                'valid' => false,
                'message' => __('Invalid coupon')
            ], 422);
        }

        $tickets = Ticket::whereIn('id', array_keys($cart))->get();
        $total = 0;
        foreach ($tickets as $ticket) {
            $total += $ticket->final_price * $cart[$ticket->id];
        }

        $discount = $this->calculateDiscount($promo, $total);
        $final = $total - $discount;

        session(['promo' => [
            'id' => $promo->id,
            'code' => $promo->code,
        ]]);

        return response()->json([
            'valid' => true,
            'code' => $promo->code,
            'discount' => $discount,
            'total' => $total,
            'final_total' => $final,
            'currency_symbol' => currency_symbol($event->currency_code),
        ]);
    }

    public function removeCoupon(Event $event)
    {
        session()->forget('promo');

        $cart = session('cart', []);
        $cartEventId = session('cart_event_id');
        $total = 0;
        if ($cartEventId === $event->id && $cart) {
            $tickets = Ticket::whereIn('id', array_keys($cart))->get();
            foreach ($tickets as $ticket) {
                $total += $ticket->final_price * $cart[$ticket->id];
            }
        }

        return response()->json([
            'discount' => 0,
            'total' => $total,
            'final_total' => $total,
            'currency_symbol' => currency_symbol($event->currency_code),
        ]);
    }

    private function resolvePromoForEvent(Event $event): ?PromoCode
    {
        $promoId = (int) data_get(session('promo'), 'id');
        if ($promoId <= 0) {
            return null;
        }

        $promo = PromoCode::find($promoId);
        if (!$promo || !$promo->isValid() || !$this->promoAppliesToEvent($promo, $event)) {
            session()->forget('promo');
            return null;
        }

        return $promo;
    }

    private function promoAppliesToEvent(PromoCode $promo, Event $event): bool
    {
        $event->loadMissing('league');

        if ($promo->team_id && !in_array((int) $promo->team_id, [(int) $event->team1_id, (int) $event->team2_id], true)) {
            return false;
        }

        if ($promo->league_id && (int) $promo->league_id !== (int) $event->league_id) {
            return false;
        }

        if ($promo->game_type_id && (int) $promo->game_type_id !== (int) optional($event->league)->game_type_id) {
            return false;
        }

        return true;
    }

    private function calculateDiscount(PromoCode $promo, float $total): float
    {
        $discount = $promo->discount_type === 'percent'
            ? $total * ($promo->discount_amount / 100)
            : $promo->discount_amount;

        return min($discount, $total);
    }
}
