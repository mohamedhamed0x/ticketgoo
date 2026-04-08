@if($errors->any())
    {!! implode('', $errors->all('<div>:message</div>')) !!}
@endif

@php
    $teamImageUrl = url('favicon.ico');
    if (!empty($team->image)) {
        $teamImageUrl = \Illuminate\Support\Str::startsWith($team->image, ['http://', 'https://'])
            ? $team->image
            : url(ltrim($team->image, '/'));
    }
@endphp
<div class="col-md-12">
    <img id="image" src="{{ $teamImageUrl }}" style="width: 100px; margin: 20px;" alt="{{ $team->name }}" onerror="this.src='{{ url('favicon.ico') }}'">
</div>

<div class="py-1 col-md-12">
    <label for="formInputRole" class="form-label {{ hidden_on_show()}}" > {{ __('Image') }}</label>
    <br>
    {!! html()->file('image')
        ->class('form-control col '. hidden_on_show())
        ->attribute('placeholder', __('Image'))
        ->attribute('onchange', 'loadImage(event)') !!}    {{ input_error($errors, 'image') }}
</div>

<div class="form-group py-1 col-md-6">
    <label for="name-ar" class="form-label"> {{ __('Name in Arabic') }}</label>
    {!! html()->text('name[ar]')
->value(old('name.ar', $team ? $team->getTranslation('name', 'ar') : null))
->class('form-control col')->attribute(disable_on_show())->placeholder(__('Name in Arabic')) !!}
    {{ input_error($errors, 'name.ar') }}
</div>

<div class="form-group py-1 col-md-6">
    <label for="name-en" class="form-label"> {{ __('Name in English') }}</label>
    {!! html()->text('name[en]')
->value(old('name.en', $team ? $team->getTranslation('name', 'en') : null))
->class('form-control col')->attribute(disable_on_show())->placeholder(__('Name in English')) !!}
    {{ input_error($errors, 'name.en') }}
</div>

<div class="form-group py-1 col-md-6">
    <label for="nice_name-ar" class="form-label"> {{ __('Nice name in Arabic') }}</label>
    {!! html()->text('nice_name[ar]')->value(old('nice_name.ar', $team ? $team->getTranslation('nice_name', 'ar') : null))
->id('nice_name-ar')->class('form-control col')->attribute(disable_on_show())->placeholder(__('Nice name in Arabic')) !!}
    {{ input_error($errors, 'nice_name.ar') }}
</div>

<div class="form-group py-1 col-md-6">
    <label for="nice_name-en" class="form-label"> {{ __('Nice name in English') }}</label>
    {!! html()->text('nice_name[en]')->value(old('nice_name.en', $team ? $team->getTranslation('nice_name', 'en') : null))
->id('nice_name-en')->class('form-control col')->attribute(disable_on_show())->placeholder(__('Nice name in English')) !!}
    {{ input_error($errors, 'nice_name.en') }}
</div>

<div class="form-group py-1 col-md-6">
    <label for="is_popular" class="form-label">{{ __('Popular') }}</label>
    {{ html()->select('is_popular', [0 => __('No'), 1 => __('Yes')], old('is_popular', $team->is_popular ?? false))
        ->id('is_popular')->class('form-control col select2')->attribute(disable_on_show()) }}
    {{ input_error($errors, 'is_popular') }}
</div>

<div class="clearfix"></div>
@push('footer')
    <script>
        var loadImage = function(event) {
            console.log('image');
            var output = document.getElementById('image');
            output.src = URL.createObjectURL(event.target.files[0]);
            output.onload = function() {
                URL.revokeObjectURL(output.src)
            }
        };
    </script>
@endpush
