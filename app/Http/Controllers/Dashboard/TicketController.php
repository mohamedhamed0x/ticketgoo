<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Routing\Attributes\Middleware;
use Illuminate\Validation\Rule;

#[Middleware('auth:admin')]
class TicketController extends Controller
{
    public function index(Event $event)
    {
        $tickets = $event->tickets()->paginate(10);
        return view('dashboard.tickets.index', compact('event', 'tickets'));
    }

    public function create(Event $event)
    {
        $ticket = new Ticket();
        $sections = $event->stadium?->map?->sections()->get() ?? collect();
        return view('dashboard.tickets.create', compact('event', 'ticket', 'sections'));
    }

    public function store(Request $request, Event $event)
    {
        $data = $request->validate([
            'price' => ['nullable', 'numeric'],
            'currency_code' => ['nullable', Rule::in(['USD', 'EUR', 'GBP'])],
            'fee' => ['nullable', 'numeric'],
            'max_tickets' => ['nullable', 'integer'],
            'is_sold_out' => ['nullable', 'boolean'],
            'type' => ['nullable', Rule::in(['Electronic Ticket', 'Mobile Ticket', 'Physical Ticket'])],
            'split_type' => ['required', Rule::in(['single', 'pair'])],
            'link' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
            'category_name' => ['nullable', 'string', 'max:120'],
            'color' => ['nullable', 'string'],
            'custom_price' => ['nullable', 'numeric'],
            'stadium_map_section_id' => $this->stadiumSectionRules($event),
        ]);

        $selectedSplitType = strtolower((string) ($data['split_type'] ?? 'pair'));
        $data['split_type'] = $selectedSplitType === 'single' ? 'Single' : 'Pair';
        $data['is_singles'] = $selectedSplitType === 'single';
        $data['is_sold_out'] = $request->boolean('is_sold_out');
        $data['category'] = $this->buildCategoryPayload($request->input('category_name'));
        unset($data['category_name']);

        $event->tickets()->create($data);

        toast(__('Added successfully'), 'success');
        return redirect()->route('dashboard.events.tickets.index', $event);
    }

    public function edit(Event $event, Ticket $ticket)
    {
        $sections = $event->stadium?->map?->sections()->get() ?? collect();
        return view('dashboard.tickets.edit', compact('event', 'ticket', 'sections'));
    }

    public function update(Request $request, Event $event, Ticket $ticket)
    {
        $data = $request->validate([
            'price' => ['nullable', 'numeric'],
            'currency_code' => ['nullable', Rule::in(['USD', 'EUR', 'GBP'])],
            'fee' => ['nullable', 'numeric'],
            'max_tickets' => ['nullable', 'integer'],
            'is_sold_out' => ['nullable', 'boolean'],
            'type' => ['nullable', Rule::in(['Electronic Ticket', 'Mobile Ticket', 'Physical Ticket'])],
            'split_type' => ['required', Rule::in(['single', 'pair'])],
            'link' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
            'category_name' => ['nullable', 'string', 'max:120'],
            'color' => ['nullable', 'string'],
            'custom_price' => ['nullable', 'numeric'],
            'stadium_map_section_id' => $this->stadiumSectionRules($event),
        ]);

        $selectedSplitType = strtolower((string) ($data['split_type'] ?? 'pair'));
        $data['split_type'] = $selectedSplitType === 'single' ? 'Single' : 'Pair';
        $data['is_singles'] = $selectedSplitType === 'single';
        $data['is_sold_out'] = $request->boolean('is_sold_out');
        $data['category'] = $this->buildCategoryPayload($request->input('category_name'));
        unset($data['category_name']);

        $ticket->update($data);

        toast(__('Edited successfully'), 'success');
        return redirect()->route('dashboard.events.tickets.index', $event);
    }

    public function destroy(Event $event, Ticket $ticket)
    {
        $ticket->delete();
        toast(__('Deleted successfully'), 'success');
        return redirect()->route('dashboard.events.tickets.index', $event);
    }

    private function stadiumSectionRules(Event $event): array
    {
        $stadiumMap = $event->stadium?->map;

        if (! $stadiumMap) {
            return ['nullable'];
        }

        $rules = [
            Rule::exists('stadium_map_sections', 'id')->where(function ($q) use ($stadiumMap) {
                $q->where('stadium_map_id', $stadiumMap->id);
            }),
        ];

        array_unshift($rules, $stadiumMap->sections()->exists() ? 'required' : 'nullable');

        return $rules;
    }

    private function buildCategoryPayload(?string $categoryName): ?array
    {
        $categoryName = trim((string) $categoryName);

        if ($categoryName === '') {
            return null;
        }

        return [
            'en' => $categoryName,
            'ar' => $categoryName,
        ];
    }
}
