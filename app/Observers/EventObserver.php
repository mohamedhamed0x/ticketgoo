<?php

namespace App\Observers;

use App\Models\Event;
use App\Models\GameType;
use Illuminate\Support\Facades\Cache;

class EventObserver
{
    private function clearHomeEventCaches(): void
    {
        Cache::forget('home_hot_events_all');
        Cache::forget('home_featured_ticket_events_all');

        GameType::query()->pluck('id')->each(function ($gameTypeId): void {
            Cache::forget('home_hot_events_' . $gameTypeId);
            Cache::forget('home_featured_ticket_events_' . $gameTypeId);
        });
    }

    private function clearCache(Event $event): void
    {
        $this->clearHomeEventCaches();

        if ($event->league_id) {
            $league = $event->league;
            if ($league && $league->game_type_id) {
                Cache::forget('leagues_home_' . $league->game_type_id);
            }
        }
    }

    public function saved(Event $event): void
    {
        $this->clearCache($event);
    }

    public function deleted(Event $event): void
    {
        $this->clearCache($event);
    }
}
