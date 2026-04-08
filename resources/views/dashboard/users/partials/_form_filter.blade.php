<div class="py-1 col-md-12">
    <label for="text" class="form-label"> {{ __('Search') }} </label>
    {!! html()->text('text', request()->text ?? null)
        ->id('text')
        ->class('form-control col')!!}
    {{ input_error($errors, 'text') }}
</div>


