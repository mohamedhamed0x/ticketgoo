@extends('dashboard.master.app')
@section('title'){!! __('Assign Stadium Maps') !!}@endsection
@push('header')@endpush

@section('content')
<section id="assign-maps">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-content">
                    <div class="card-body">
                        @php($hasMaps = $lftMaps->isNotEmpty() || $ytnMaps->isNotEmpty() || $newMaps->isNotEmpty())

                        @if($lftMaps->isNotEmpty())
                            <h4>{{ __('Live Football Tickets Maps') }}</h4>
                            <div class="row">
                                @foreach($lftMaps as $map)
                                    <div class="col-md-4 mb-2">
                                        <object data="{{ asset('stadiums/lft/' . $map) }}" type="image/svg+xml" class="w-100 h-auto mb-1"></object>
                                    <p class="text-center small mb-1">{{ $map }}</p>

                                        <form method="POST" action="{{ route('dashboard.stadiums.map.assign.store') }}" class="assign-form">
                                            @csrf
                                            <input type="hidden" name="map" value="{{ $map }}">
                                            <input type="hidden" name="provider" value="lft">
                                            <div class="form-group">
                                                <select name="stadium_id" class="form-control select2" data-placeholder="{{ __('Select Stadium') }}" required>
                                                    <option value=""></option>
                                                    @foreach($stadiums as $stadium)
                                                        <option value="{{ $stadium->id }}" data-map-url="{{ $stadium->map?->svg_url ? asset($stadium->map->svg_url) : '' }}">{{ $stadium->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <button type="submit" class="btn btn-primary">{{ __('Assign') }}</button>
                                        </form>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        @if($ytnMaps->isNotEmpty())
                            <h4>{{ __('Your Ticket Net Maps') }}</h4>
                            <div class="row">
                                @foreach($ytnMaps as $map)
                                    <div class="col-md-4 mb-2">
                                        <object data="{{ asset('stadiums/ytn/' . $map) }}" type="image/svg+xml" class="w-100 h-auto mb-1"></object>
                                    <p class="text-center small mb-1">{{ $map }}</p>

                                        <form method="POST" action="{{ route('dashboard.stadiums.map.assign.store') }}" class="assign-form">
                                            @csrf
                                            <input type="hidden" name="map" value="{{ $map }}">
                                            <input type="hidden" name="provider" value="ytn">
                                            <div class="form-group">
                                                <select name="stadium_id" class="form-control select2" data-placeholder="{{ __('Select Stadium') }}" required>
                                                    <option value=""></option>
                                                    @foreach($stadiums as $stadium)
                                                        <option value="{{ $stadium->id }}" data-map-url="{{ $stadium->map?->svg_url ? asset($stadium->map->svg_url) : '' }}">{{ $stadium->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <button type="submit" class="btn btn-primary">{{ __('Assign') }}</button>
                                        </form>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        @if($newMaps->isNotEmpty())
                            <h4>{{ __('New Maps') }}</h4>
                            <div class="row">
                                @foreach($newMaps as $map)
                                    <div class="col-md-4 mb-2">
                                        <object data="{{ asset('stadiums/new/' . $map) }}" type="image/svg+xml" class="w-100 h-auto mb-1"></object>
                                        <p class="text-center small mb-1">{{ $map }}</p>
                                        <form method="POST" action="{{ route('dashboard.stadiums.map.assign.store') }}" class="assign-form">
                                            @csrf
                                            <input type="hidden" name="map" value="{{ $map }}">
                                            <input type="hidden" name="provider" value="new">
                                            <div class="form-group">
                                                <select name="stadium_id" class="form-control select2" data-placeholder="{{ __('Select Stadium') }}" required>
                                                    <option value=""></option>
                                                    @foreach($stadiums as $stadium)
                                                        <option value="{{ $stadium->id }}" data-map-url="{{ $stadium->map?->svg_url ? asset($stadium->map->svg_url) : '' }}">{{ $stadium->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <button type="submit" class="btn btn-primary">{{ __('Assign') }}</button>
                                        </form>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        @unless($hasMaps)
                            <p>{{ __('No maps found.') }}</p>
                        @endunless

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('footer')
<script>
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.assign-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            const select = form.querySelector('select[name="stadium_id"]');
            const option = select.options[select.selectedIndex];
            const mapUrl = option.getAttribute('data-map-url');

            if (mapUrl) {
                e.preventDefault();
                Swal.fire({
                    title: '{{ __('Stadium already has a map') }}',
                    html: `<object data="${mapUrl}" type="image/svg+xml" class="w-100 h-auto mb-2"></object><p>{{ __('Do you want to replace it?') }}</p>`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: '{{ __('Yes') }}',
                    cancelButtonText: '{{ __('No') }}',
                }).then(result => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            }
        });
    });
});
</script>
@endpush
