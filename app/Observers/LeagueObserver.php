<?php

namespace App\Observers;

use App\Models\League;
use Illuminate\Support\Facades\Cache;

class LeagueObserver
{
    private function clearCache(League $league): void
    {
        Cache::forget('popular_leagues_all');
        if ($league->game_type_id) {
            Cache::forget('popular_leagues_' . $league->game_type_id);
            Cache::forget('leagues_home_' . $league->game_type_id);
        }
    }

    public function saved(League $league): void
    {
        $this->clearCache($league);
    }

    public function deleted(League $league): void
    {
        $this->clearCache($league);
    }
}
