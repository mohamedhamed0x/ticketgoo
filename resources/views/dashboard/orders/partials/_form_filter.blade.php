<div class="py-1 col-md-3">
    <label for="text" class="form-label"> {{ __('Search') }} </label>
    {!! html()->text('text', request()->text)
        ->id('text')
        ->class('form-control') !!}
    {{ input_error($errors, 'text') }}
</div>
<div class="py-1 col-md-3">
    <label for="date_from" class="form-label"> {{ __('Date from') }} </label>
    {!! html()->text('date_from', request()->date_from)
        ->id('date_from')
        ->attribute('type', 'date')
        ->class('form-control') !!}
    {{ input_error($errors, 'date_from') }}
</div>
<div class="py-1 col-md-3">
    <label for="date_to" class="form-label"> {{ __('Date to') }} </label>
    {!! html()->text('date_to', request()->date_to)
        ->id('date_to')
        ->attribute('type', 'date')
        ->class('form-control') !!}
    {{ input_error($errors, 'date_to') }}
</div>
<div class="py-1 col-md-3">
    <label for="status" class="form-label"> {{ __('Status') }} </label>
    {!! html()->select('status', array_combine($statuses, $statuses), request()->status)
        ->id('status')
        ->class('form-control')
        ->placeholder(__('All')) !!}
    {{ input_error($errors, 'status') }}
</div>
