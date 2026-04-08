<?php

namespace App\Http\Controllers\V1\API;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\JsonResponse;

class FootballTicketNetController extends Controller
{
    public function getFootballEvents(): JsonResponse
    {
        $events = Event::query()
            ->with(['league', 'team1', 'team2'])
            ->whereNotNull('full_date')
            ->where('full_date', '>=', now()->toIso8601String())
            ->orderBy('full_date')
            ->limit(50)
            ->get();

        return response()->json([
            'data' => $events,
        ]);
    }
}
