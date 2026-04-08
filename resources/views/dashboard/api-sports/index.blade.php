@extends('dashboard.master.app')

@section('title')
    {{ __('API-Sports Overview') }}
@endsection

@section('content')
    <div class="content-body">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-1">
                        <h4 class="card-title mb-0">{{ __('Football data snapshot') }}</h4>
                        <form method="GET" class="d-flex flex-wrap align-items-end gap-1">
                            <div class="me-1">
                                <label for="league_id" class="form-label mb-0">{{ __('League ID') }}</label>
                                <input id="league_id" type="number" min="1" name="league_id" value="{{ $leagueId }}" class="form-control form-control-sm">
                            </div>
                            <div class="me-1">
                                <label for="season" class="form-label mb-0">{{ __('Season') }}</label>
                                <input id="season" type="number" min="2000" name="season" value="{{ $season }}" class="form-control form-control-sm">
                            </div>
                            <div class="mt-1">
                                <button class="btn btn-primary btn-sm" type="submit">{{ __('Refresh') }}</button>
                            </div>
                        </form>
                    </div>
                    <div class="card-body">
                        @if ($error)
                            <div class="alert alert-danger" role="alert">
                                {{ $error }}
                            </div>
                        @endif

                        <p class="text-muted">{{ __('The data below is fetched live from API-Sports using the configured RapidAPI token.') }}</p>

                        <div class="row">
                            <div class="col-lg-6 col-12">
                                <h5 class="mb-1">{{ __('Upcoming fixtures') }}</h5>
                                <div class="table-responsive">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>{{ __('Date') }}</th>
                                                <th>{{ __('Match') }}</th>
                                                <th class="text-end">{{ __('Status') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($fixtures as $fixture)
                                                @php
                                                    $matchDate = data_get($fixture, 'fixture.date');
                                                    $home = data_get($fixture, 'teams.home.name');
                                                    $away = data_get($fixture, 'teams.away.name');
                                                    $status = data_get($fixture, 'fixture.status.short');
                                                @endphp
                                                <tr>
                                                    <td>{{ $matchDate ? \Carbon\Carbon::parse($matchDate)->format('d M Y H:i') : __('TBD') }}</td>
                                                    <td>{{ $home }} {{ __('vs') }} {{ $away }}</td>
                                                    <td class="text-end">
                                                        <span class="badge bg-light-primary text-capitalize">{{ $status ?? __('Scheduled') }}</span>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="3" class="text-center text-muted">{{ __('No fixtures available for the selected league and season.') }}</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="col-lg-6 col-12">
                                <h5 class="mb-1">{{ __('Standings') }}</h5>
                                <div class="table-responsive">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>{{ __('#') }}</th>
                                                <th>{{ __('Team') }}</th>
                                                <th class="text-center">{{ __('P') }}</th>
                                                <th class="text-center">{{ __('W') }}</th>
                                                <th class="text-center">{{ __('D') }}</th>
                                                <th class="text-center">{{ __('L') }}</th>
                                                <th class="text-end">{{ __('Pts') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($standingsTable as $row)
                                                <tr>
                                                    <td>{{ data_get($row, 'rank') }}</td>
                                                    <td>{{ data_get($row, 'team.name') }}</td>
                                                    <td class="text-center">{{ data_get($row, 'all.played') }}</td>
                                                    <td class="text-center">{{ data_get($row, 'all.win') }}</td>
                                                    <td class="text-center">{{ data_get($row, 'all.draw') }}</td>
                                                    <td class="text-center">{{ data_get($row, 'all.lose') }}</td>
                                                    <td class="text-end fw-bold">{{ data_get($row, 'points') }}</td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="7" class="text-center text-muted">{{ __('No standings data available for the selected league and season.') }}</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
