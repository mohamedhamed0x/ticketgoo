<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Order;
use App\Models\PromoCode;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::with(['event', 'promoCode', 'user'])
            ->when($request->filled('text'), function ($q) use ($request) {
                $q->where('id', $request->text)
                    ->orWhereHas('event', function ($eventQuery) use ($request) {
                        $eventQuery->where('name', 'like', '%' . $request->text . '%');
                    });
            })
            ->when($request->filled('status'), function ($q) use ($request) {
                $q->where('status', $request->status);
            })
            ->when($request->filled('date_from'), function ($q) use ($request) {
                $q->whereDate('created_at', '>=', $request->date_from);
            })
            ->when($request->filled('date_to'), function ($q) use ($request) {
                $q->whereDate('created_at', '<=', $request->date_to);
            })
            ->latest()
            ->paginate(15)
            ->appends($request->query());

        $statuses = Order::STATUSES;

        return view('dashboard.orders.index', compact('orders', 'statuses'));
    }

    public function create()
    {
        $events = Event::with('league')->get()->mapWithKeys(function ($event) {
            $league = $event->league ? $event->league->name : '';
            return [
                $event->id => sprintf('%s - %s - %s', $event->name, $event->date, $league),
            ];
        });

        $promoCodes = PromoCode::pluck('code', 'id');

        $clients = User::get()->mapWithKeys(function ($user) {
            return [
                $user->id => sprintf('%s - %s - %s', $user->name, $user->email, $user->phone),
            ];
        });

        $tickets = [];

        return view('dashboard.orders.create', compact('events', 'tickets', 'promoCodes', 'clients'));
    }

    public function eventTickets(Event $event)
    {
        $tickets = $event->tickets()->where('is_sold_out', false)->get()->map(function ($ticket) {
            return [
                'id' => $ticket->id,
                'text' => sprintf('%s - %s', $ticket->description, $ticket->final_price),
            ];
        });

        return response()->json($tickets);
    }

    public function store(Request $request)
    {
        toast(__('Orders are created automatically only after successful customer payment.'), 'error');

        return redirect()->route('dashboard.orders.index');
    }

    public function show(Order $order)
    {
        $order->load(['event', 'promoCode', 'tickets.ticket', 'user', 'statusNotes']);
        return view('dashboard.orders.show', compact('order'));
    }

    public function update(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:' . implode(',', Order::STATUSES),
            'status_note' => 'nullable|string',
            'ticket_file' => 'nullable|file|max:20480|mimes:pdf,jpg,jpeg,png,webp',
        ]);

        $status = (string) $request->status;
        $hasTicketFile = $order->hasTicketFile() || $request->hasFile('ticket_file');

        if (in_array($status, ['delivered', 'completed'], true) && ! $hasTicketFile) {
            return back()
                ->withErrors(['ticket_file' => __('Upload the ticket file before marking this order as delivered.')])
                ->withInput();
        }

        DB::transaction(function () use ($request, $order, $status) {
            $updates = [
                'status' => $status,
                'status_note' => $request->status_note,
            ];

            if ($request->hasFile('ticket_file')) {
                if (filled($order->ticket_file_path) && Storage::disk('public')->exists($order->ticket_file_path)) {
                    Storage::disk('public')->delete($order->ticket_file_path);
                }

                $uploadedFile = $request->file('ticket_file');
                $storedPath = $uploadedFile->store('order-tickets/' . $order->id, 'public');

                $updates['ticket_file_path'] = $storedPath;
                $updates['ticket_file_name'] = $uploadedFile->getClientOriginalName();
                $updates['ticket_uploaded_at'] = now();
            }

            $order->update($updates);

            $statusNote = (string) ($request->status_note ?? '');
            if ($request->hasFile('ticket_file')) {
                $uploadNote = __('Ticket file uploaded.');
                $statusNote = trim($statusNote === '' ? $uploadNote : $statusNote . ' | ' . $uploadNote);
            }

            $order->statusNotes()->create([
                'status' => $status,
                'note' => $statusNote !== '' ? $statusNote : null,
            ]);
        });

        toast(__('Edited successfully'),'success');

        return redirect()->route('dashboard.orders.show', $order);
    }

    public function destroy(Order $order)
    {
        $order->delete();
        toast(__('Deleted successfully'),'success');
        return redirect()->route('dashboard.orders.index');
    }
}
