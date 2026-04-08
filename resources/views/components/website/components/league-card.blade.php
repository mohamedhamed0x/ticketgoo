@props(['league'])

@php
    $leagueLink = $league->gameType?->name === 'Football'
        ? route('football.matches', ['league' => $league->id])
        : route('matches.index', ['game' => $league->gameType?->name]);
@endphp

<div class="race-card">
    <div class="image-container">
        <img src="{{ $league->image ? url($league->image) : asset('website-assets/assets/images/race1.png') }}" alt="{{ $league->name }}">
    </div>
    <div class="content">
        <h3 class="race-title">{{ $league->name }}</h3>
        <div class="race-details">
            <div class="detail-item">
                <svg class="icon" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"></path>
                </svg>
                {{ $league->gameType?->name }}
            </div>
        </div>
        <a href="{{ $leagueLink }}" class="book-button">View Matches</a>
    </div>
</div>

