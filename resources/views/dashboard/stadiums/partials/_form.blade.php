@if($errors->any())
    {!! implode('', $errors->all('<div>:message</div>')) !!}
@endif

@php
    $stadiumImageUrl = url('favicon.ico');
    if (!empty($stadium->image)) {
        $stadiumImageUrl = \Illuminate\Support\Str::startsWith($stadium->image, ['http://', 'https://'])
            ? $stadium->image
            : url(ltrim($stadium->image, '/'));
    }

    $stadiumMapImageUrl = url('favicon.ico');
    if (!empty($stadium->map_image)) {
        $stadiumMapImageUrl = \Illuminate\Support\Str::startsWith($stadium->map_image, ['http://', 'https://'])
            ? $stadium->map_image
            : url(ltrim($stadium->map_image, '/'));
    }
@endphp

<div class="col-md-12">
    <img id="image" src="{{ $stadiumImageUrl }}" style="width: 100px; margin: 20px;" alt="{{ $stadium->name }}" onerror="this.src='{{ url('favicon.ico') }}'">
</div>

<div class="col-md-12">
    <img id="map_image" src="{{ $stadiumMapImageUrl }}" style="width: 100px; margin: 20px;" alt="{{ $stadium->name }}" onerror="this.src='{{ url('favicon.ico') }}'">
</div>

<div class="py-1 col-md-12">
    <label class="form-label {{ hidden_on_show()}}" > {{ __('Image') }}</label>
    <br>
    {!! html()->file('image')
        ->class('form-control col '. hidden_on_show())
        ->attribute('placeholder', __('Image'))
        ->attribute('onchange', 'loadImage(event)') !!}    {{ input_error($errors, 'image') }}
</div>

<div class="py-1 col-md-12">
    <label class="form-label {{ hidden_on_show()}}" > {{ __('Map Image') }}</label>
    <br>
    {!! html()->file('map_image')
        ->class('form-control col '. hidden_on_show())
        ->attribute('placeholder', __('Map Image'))
        ->attribute('onchange', 'loadMapImage(event)') !!}    {{ input_error($errors, 'map_image') }}
</div>

<div class="form-group py-1 col-md-6">
    <label for="name-ar" class="form-label"> {{ __('Name in Arabic') }}</label>
    {!! html()->text('name[ar]')
        ->value(old('name.ar', $stadium ? $stadium->getTranslation('name', 'ar') : null))
        ->class('form-control col')->attribute(disable_on_show())->placeholder(__('Name in Arabic')) !!}
    {{ input_error($errors, 'name.ar') }}
</div>

<div class="form-group py-1 col-md-6">
    <label for="name-en" class="form-label"> {{ __('Name in English') }}</label>
    {!! html()->text('name[en]')
        ->value(old('name.en', $stadium ? $stadium->getTranslation('name', 'en') : null))
        ->class('form-control col')->attribute(disable_on_show())->placeholder(__('Name in English')) !!}
    {{ input_error($errors, 'name.en') }}
</div>

<div class="form-group py-1 col-md-6">
    <label for="city-ar" class="form-label"> {{ __('City in Arabic') }}</label>
    {!! html()->text('city[ar]')
        ->value(old('city.ar', $stadium ? $stadium->getTranslation('city', 'ar') : null))
        ->class('form-control col')->attribute(disable_on_show())->placeholder(__('City in Arabic')) !!}
    {{ input_error($errors, 'city.ar') }}
</div>

<div class="form-group py-1 col-md-6">
    <label for="city-en" class="form-label"> {{ __('City in English') }}</label>
    {!! html()->text('city[en]')
        ->value(old('city.en', $stadium ? $stadium->getTranslation('city', 'en') : null))
        ->class('form-control col')->attribute(disable_on_show())->placeholder(__('City in English')) !!}
    {{ input_error($errors, 'city.en') }}
</div>

<div class="form-group py-1 col-md-6">
    <label for="country-ar" class="form-label"> {{ __('Country in Arabic') }}</label>
    {!! html()->text('country[ar]')
        ->value(old('country.ar', $stadium ? $stadium->getTranslation('country', 'ar') : null))
        ->class('form-control col')->attribute(disable_on_show())->placeholder(__('Country in Arabic')) !!}
    {{ input_error($errors, 'country.ar') }}
</div>

<div class="form-group py-1 col-md-6">
    <label for="country-en" class="form-label"> {{ __('Country in English') }}</label>
    {!! html()->text('country[en]')
        ->value(old('country.en', $stadium ? $stadium->getTranslation('country', 'en') : null))
        ->class('form-control col')->attribute(disable_on_show())->placeholder(__('Country in English')) !!}
    {{ input_error($errors, 'country.en') }}
</div>

<div class="clearfix"></div>
@push('footer')
    <script>
        var loadImage = function(event) {
            var output = document.getElementById('image');
            output.src = URL.createObjectURL(event.target.files[0]);
            output.onload = function() {
                URL.revokeObjectURL(output.src)
            }
        };
        var loadMapImage = function(event) {
            var output = document.getElementById('map_image');
            output.src = URL.createObjectURL(event.target.files[0]);
            output.onload = function() {
                URL.revokeObjectURL(output.src)
            }
        };
    </script>
@endpush
