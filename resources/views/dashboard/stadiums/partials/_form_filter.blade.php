<div class="py-1 col-md-6">
    <label for="text" class="form-label"> {{ __('Search') }} </label>
    {!! html()->text('text', request()->text ?? null)
        ->id('text')
        ->class('form-control col')!!}
    {{ input_error($errors, 'text') }}
</div>
<div class="py-1 col-md-6">
    <label for="city" class="form-label"> {{ __('City') }} </label>
    {!! html()->text('city', request()->city ?? null)
        ->id('city')
        ->class('form-control col')!!}
    {{ input_error($errors, 'city') }}
</div>
<div class="py-1 col-md-6">
    <label for="has_map" class="form-label"> {{ __('Has map') }} </label>
    {!! html()->select('has_map', ['1' => __('Yes'), '0' => __('No')], request()->has_map)
        ->id('has_map')
        ->class('form-control col')
        ->placeholder(__('All')) !!}
    {{ input_error($errors, 'has_map') }}
</div>
