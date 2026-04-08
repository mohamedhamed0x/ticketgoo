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
    <label for="league_id" class="form-label"> {{ __('League') }} </label>
    {!! html()->select('league_id', $leagues, request()->league_id)
        ->id('league_id')
        ->class('form-control')
        ->placeholder(__('All')) !!}
    {{ input_error($errors, 'league_id') }}
</div>
<div class="py-1 col-md-3">
    <label for="football_ticket_net_event" class="form-label"> {{ __('Football tickets net event') }} </label>
    {!! html()->select('football_ticket_net_event', ['0' => __('No'), '1' => __('Yes')], request()->football_ticket_net_event ?? 0)
        ->id('football_ticket_net_event')
        ->class('form-control') !!}
    {{ input_error($errors, 'football_ticket_net_event') }}
</div>
<div class="py-1 col-md-3">
    <label for="is_hot" class="form-label"> {{ __('Hot event') }} </label>
    {!! html()->select('is_hot', ['' => __('All'), '1' => __('Yes'), '0' => __('No')], request()->is_hot)
        ->id('is_hot')
        ->class('form-control') !!}
    {{ input_error($errors, 'is_hot') }}
</div>
