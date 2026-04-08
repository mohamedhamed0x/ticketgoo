<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\League;
use App\Models\Stadium;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Routing\Attributes\Middleware;
use Illuminate\Validation\Rule;

#[Middleware('auth:admin')]
class EventController extends Controller
{
    /**
     * Display a listing of the events.
     */
    public function index(Request $request)
    {
        $showFootballEvents = $request->boolean('football_ticket_net_event');

        $events = Event::query()
            ->when($showFootballEvents, function ($q) {
                $q->whereNotNull('football_ticket_net_id');
            })
            ->when(!$showFootballEvents, function ($q) {
                $q->whereNull('football_ticket_net_id');
            })
            ->when($request->query('is_hot') !== null && $request->query('is_hot') !== '', function ($q) use ($request) {
                $q->where('is_hot', (bool) $request->integer('is_hot'));
            })
            ->when($request->filled('text'), function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->text . '%');
            })
            ->when($request->filled('date_from'), function ($q) use ($request) {
                $q->whereDate('date', '>=', $request->date_from);
            })
            ->when($request->filled('date_to'), function ($q) use ($request) {
                $q->whereDate('date', '<=', $request->date_to);
            })
            ->when($request->filled('league_id'), function ($q) use ($request) {
                $q->where('league_id', $request->league_id);
            })
            ->paginate(10)
            ->appends($request->query());

        $leagues = League::pluck('name', 'id');

        return view('dashboard.events.index', compact('events', 'leagues'));
    }

    /**
     * Show the form for creating a new event.
     */
    public function create()
    {
        $leagues = League::with('gameType')->get();
        $stadiums = Stadium::pluck('name', 'id');
        $teams = Team::pluck('name', 'id')->prepend(__('Select team'), '');
        $event = null;

        return view('dashboard.events.create', compact('event', 'leagues', 'stadiums', 'teams'));
    }

    /**
     * Store a newly created event in storage.
     */
    public function store(Request $request)
    {

        $data = $request->validate([
            'name.ar' => ['required', 'string'],
            'name.en' => ['required', 'string'],
            'date' => ['nullable', 'date'],
            'full_date' => ['nullable', 'date'],
            'currency_code' => ['nullable', Rule::in(['USD', 'EUR', 'GBP'])],
            'stadium_id' => ['required', 'exists:stadiums,id'],
            'league_id' => ['required', 'exists:leagues,id'],
            'is_popular' => ['nullable', 'boolean'],
            'is_hot' => ['nullable', 'boolean'],
            'terms_and_conditions.ar' => ['nullable', 'string'],
            'terms_and_conditions.en' => ['nullable', 'string'],
            'about_event.ar' => ['nullable', 'string'],
            'about_event.en' => ['nullable', 'string'],
        ]);

        $data['team1_id'] = $request->input('team1_id');
        $data['team2_id'] = $request->input('team2_id');

        $data['is_popular'] = $request->boolean('is_popular');
        $data['is_hot'] = $request->boolean('is_hot');

        if (isset($data['about_event'])) {
            $data['about_event'] = collect($data['about_event'])
                ->map(function ($value) {
                    $value = trim($value ?? '');

                    $hasMedia = str_contains($value, '<img') || str_contains($value, '<video') || str_contains($value, '<iframe');
                    $plainText = trim(strip_tags($value));

                    return ($plainText === '' && !$hasMedia) ? null : $value;
                })
                ->toArray();

            if (collect($data['about_event'])->filter()->isEmpty()) {
                $data['about_event'] = null;
            }
        }

        Event::create($data);
        toast(__('Added successfully'),'success');

        return redirect()->route('dashboard.events.index');
    }

    /**
     * Show the form for editing the specified event.
     */
    public function edit(Event $event)
    {
        $leagues = League::with('gameType')->get();
        $stadiums = Stadium::pluck('name', 'id');
        $teams = Team::pluck('name', 'id')->prepend(__('Select team'), '');

        return view('dashboard.events.edit', compact('event', 'leagues', 'stadiums', 'teams'));
    }

    /**
     * Update the specified event in storage.
     */
    public function update(Request $request, Event $event)
    {

        $data = $request->validate([
            'name.ar' => ['required', 'string'],
            'name.en' => ['required', 'string'],
            'date' => ['nullable', 'date'],
            'full_date' => ['nullable', 'date'],
            'currency_code' => ['nullable', Rule::in(['USD', 'EUR', 'GBP'])],
            'stadium_id' => ['required', 'exists:stadiums,id'],
            'league_id' => ['required', 'exists:leagues,id'],
            'is_popular' => ['nullable', 'boolean'],
            'is_hot' => ['nullable', 'boolean'],
            'terms_and_conditions.ar' => ['nullable', 'string'],
            'terms_and_conditions.en' => ['nullable', 'string'],
            'about_event.ar' => ['nullable', 'string'],
            'about_event.en' => ['nullable', 'string'],
        ]);

        $data['team1_id'] = $request->input('team1_id');
        $data['team2_id'] = $request->input('team2_id');

        $data['is_popular'] = $request->boolean('is_popular');
        $data['is_hot'] = $request->boolean('is_hot');

        if (isset($data['about_event'])) {
            $data['about_event'] = collect($data['about_event'])
                ->map(function ($value) {
                    $value = trim($value ?? '');

                    $hasMedia = str_contains($value, '<img') || str_contains($value, '<video') || str_contains($value, '<iframe');
                    $plainText = trim(strip_tags($value));

                    return ($plainText === '' && !$hasMedia) ? null : $value;
                })
                ->toArray();

            if (collect($data['about_event'])->filter()->isEmpty()) {
                $data['about_event'] = null;
            }
        }

        $event->update($data);
        toast(__('Edited successfully'),'success');

        return redirect()
            ->route('dashboard.events.index');
    }

    /**
     * Remove the specified event from storage.
     */
    public function destroy(Event $event)
    {
        $event->delete();
        toast(__('Deleted successfully'),'success');

        return redirect()->route('dashboard.events.index');
    }

    public function toggleHot(Event $event)
    {
        $event->update([
            'is_hot' => ! (bool) $event->is_hot,
        ]);

        toast($event->is_hot ? __('Event marked as hot.') : __('Event removed from hot list.'), 'success');

        return back();
    }
}
