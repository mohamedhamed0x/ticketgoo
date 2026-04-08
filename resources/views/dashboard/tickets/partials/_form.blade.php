@if($errors->any())
    {!! implode('', $errors->all('<div>:message</div>')) !!}
@endif

@php
    $categoryNameValue = old('category_name', $ticket->category_label ?? null);
    $rawSplitTypeValue = strtolower((string) old('split_type', $ticket->split_type ?? 'pair'));
    $splitTypeValue = str_contains($rawSplitTypeValue, 'single') ? 'single' : 'pair';
@endphp

<div class="form-group py-1 col-md-6">
    <label class="form-label">{{ __('Price') }}</label>
    {!! html()->text('price')
        ->value(old('price', $ticket->price ?? null))
        ->class('form-control col')->attribute(disable_on_show())
        ->placeholder(__('Price')) !!}
    {{ input_error($errors, 'price') }}
</div>

<div class="form-group py-1 col-md-6">
    <label class="form-label">{{ __('Currency code') }}</label>
    {!! html()->select('currency_code', [
            'USD' => 'USD',
            'EUR' => 'EUR',
            'GBP' => 'GBP',
        ], old('currency_code', $ticket->currency_code ?? null))
        ->class('form-control col')->attribute(disable_on_show())
        ->placeholder(__('Select currency code')) !!}
    {{ input_error($errors, 'currency_code') }}
</div>

<div class="form-group py-1 col-md-6">
    <label class="form-label">{{ __('Fee') }}</label>
    {!! html()->text('fee')
        ->value(old('fee', $ticket->fee ?? null))
        ->class('form-control col')->attribute(disable_on_show())
        ->placeholder(__('Fee')) !!}
    {{ input_error($errors, 'fee') }}
</div>

<div class="form-group py-1 col-md-6">
    <label class="form-label">{{ __('Max Tickets') }}</label>
    {!! html()->text('max_tickets')
        ->value(old('max_tickets', $ticket->max_tickets ?? null))
        ->class('form-control col')->attribute(disable_on_show())
        ->placeholder(__('Max Tickets')) !!}
    {{ input_error($errors, 'max_tickets') }}
</div>

<div class="form-group py-1 col-md-6">
    <label class="form-label">{{ __('Link') }}</label>
    {!! html()->text('link')
        ->value(old('link', $ticket->link ?? null))
        ->class('form-control col')->attribute(disable_on_show())
        ->placeholder(__('Link')) !!}
    {{ input_error($errors, 'link') }}
</div>

<div class="form-group py-1 col-md-6">
    <label class="form-label">{{ __('Custom Price') }}</label>
    {!! html()->text('custom_price')
        ->value(old('custom_price', $ticket->custom_price ?? null))
        ->class('form-control col')->attribute(disable_on_show())
        ->placeholder(__('Custom Price')) !!}
    {{ input_error($errors, 'custom_price') }}
</div>

<div class="form-group py-1 col-md-6">
    <label class="form-label">{{ __('Ticket Delivery Type') }}</label>
    {!! html()->select('type', [
            'Electronic Ticket' => 'E-Ticket',
            'Mobile Ticket' => 'M-Ticket',
            'Physical Ticket' => 'Physical Ticket',
        ], old('type', $ticket->type ?? null))
        ->class('form-control col')->attribute(disable_on_show())
        ->placeholder(__('Select Ticket Type')) !!}
    {{ input_error($errors, 'type') }}
</div>

<div class="form-group py-1 col-md-6">
    <label class="form-label">{{ __('Split Type') }}</label>
    {!! html()->select('split_type', [
            'single' => __('Single'),
            'pair' => __('Pair'),
        ], $splitTypeValue)
        ->class('form-control col')->attribute(disable_on_show())
        ->placeholder(__('Select split type')) !!}
    {{ input_error($errors, 'split_type') }}
</div>

<div class="form-group py-1 col-md-6">
    <label class="form-label">{{ __('Category Name') }}</label>
    {!! html()->text('category_name')
        ->value($categoryNameValue)
        ->class('form-control col')->attribute(disable_on_show())
        ->placeholder(__('Example: Category 1')) !!}
    {{ input_error($errors, 'category_name') }}
</div>

<div class="form-group py-1 col-md-6">
    <label class="form-label">{{ __('Stadium Section') }}</label>
    {!! html()->select('stadium_map_section_id', ($sections ?? collect())->pluck('name', 'id'), old('stadium_map_section_id', $ticket->stadium_map_section_id ?? null))
        ->class('form-control col')->placeholder(__('Select a Section'))->attribute(disable_on_show()) !!}
    <small class="text-muted d-block">{{ __('This link controls section-to-category hover highlighting on the ticket selection page.') }}</small>
    {{ input_error($errors, 'stadium_map_section_id') }}
</div>

<div class="form-group py-1 col-md-6">
    <label class="form-label">{{ __('Color') }}</label>
    <input type="color" name="color" value="{{ old('color', $ticket->color ?? '#000000') }}" class="form-control col" {{ disable_on_show() }}>
    {{ input_error($errors, 'color') }}
</div>

<div class="form-group py-1 col-md-6">
    <label class="form-label">{{ __('Sold Out') }}</label>
    <input type="checkbox" name="is_sold_out" value="1" @if(old('is_sold_out', $ticket->is_sold_out ?? false)) checked @endif>
</div>

<div class="clearfix"></div>
