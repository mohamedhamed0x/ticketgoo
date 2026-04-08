<?php

namespace App\Observers;

use App\Models\GameType;
use Illuminate\Support\Facades\Cache;

class GameTypeObserver
{
    public function saved(GameType $gameType): void
    {
        Cache::forget('game_types');
        Cache::forget('game_types:all');
    }

    public function deleted(GameType $gameType): void
    {
        Cache::forget('game_types');
        Cache::forget('game_types:all');
    }
}
