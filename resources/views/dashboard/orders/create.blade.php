@extends('dashboard.master.app')

@section('title')
    {{ __('Create order') }}
@endsection

@section('content')
    <section id="column-selectors">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-content">
                        <div class="card-body card-dashboard">
                            {!! html()->form('POST', route('dashboard.orders.store'))
                                ->class('form form-vertical')
                                ->attribute('enctype', 'multipart/form-data')
                                ->open() !!}
                            @csrf
                            <div class="row">
                                <div class="form-group py-1 col-md-6">
                                    <label for="user_id" class="form-label">{{ __('Client') }}</label>
                                    {{ html()->select('user_id', $clients, old('user_id'))
                                        ->id('user_id')->class('form-control col select2')->placeholder(__('Select')) }}
                                    {{ input_error($errors, 'user_id') }}
                                </div>

                                <div class="form-group py-1 col-md-6">
                                    <label for="event_id" class="form-label">{{ __('Event') }}</label>
                                    {{ html()->select('event_id', $events, old('event_id'))
                                        ->id('event_id')->class('form-control col select2')->placeholder(__('Select')) }}
                                    {{ input_error($errors, 'event_id') }}
                                </div>

                                <div class="form-group py-1 col-md-6">
                                    <label for="ticket_id" class="form-label">{{ __('Ticket') }}</label>
                                    {{ html()->select('ticket_id', $tickets, old('ticket_id'))
                                        ->id('ticket_id')->class('form-control col select2')->placeholder(__('Select')) }}
                                    {{ input_error($errors, 'ticket_id') }}
                                </div>

                                <div class="form-group py-1 col-md-6">
                                    <label for="quantity" class="form-label">{{ __('Quantity') }}</label>
                                    {!! html()->number('quantity')->value(old('quantity', 1))->class('form-control col')->attribute('min', 1) !!}
                                    {{ input_error($errors, 'quantity') }}
                                </div>

                                <div class="form-group py-1 col-md-6">
                                    <label for="promo_code_id" class="form-label">{{ __('Promo code') }}</label>
                                    {{ html()->select('promo_code_id', $promoCodes, old('promo_code_id'))
                                        ->id('promo_code_id')->class('form-control col select2')->placeholder(__('Select')) }}
                                    {{ input_error($errors, 'promo_code_id') }}
                                </div>

                                @component('dashboard.master.layout.buttons._save_button',[])
                                @endcomponent
                            </div>
                            {!! html()->closeModelForm() !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('footer')
    <script>
        $(document).ready(function () {
            function fetchTickets(eventId, selected) {
                var ticketSelect = $('#ticket_id');
                ticketSelect.empty();

                if (!eventId) {
                    ticketSelect.trigger('change');
                    return;
                }

                var url = '{{ route("dashboard.orders.event-tickets", ':id') }}';
                url = url.replace(':id', eventId);

                $.get(url, function (data) {
                    ticketSelect.append(new Option('{{ __('Select') }}', ''));
                    data.forEach(function (ticket) {
                        var option = new Option(ticket.text, ticket.id, false, ticket.id == selected);
                        ticketSelect.append(option);
                    });
                    ticketSelect.trigger('change');
                });
            }

            $('#event_id').on('change', function () {
                fetchTickets($(this).val(), '');
            });

            var oldEvent = '{{ old('event_id') }}';
            if (oldEvent) {
                fetchTickets(oldEvent, '{{ old('ticket_id') }}');
            }
        });
    </script>
@endpush

