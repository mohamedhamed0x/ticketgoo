@extends('dashboard.master.app')
@section('title'){!! __('Tickets') !!}@endsection
@push('header')@endpush

@section('btn')
    @include('dashboard.master.layout.buttons._add', ['route' => route('dashboard.events.tickets.create', $event->id), 'name' => 'Add'])
@endsection

@section('content')
    <section id="column-selectors">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-content">
                        <div class="card-body card-dashboard">
                            <div class="table-responsive">
                                <table class="table table-striped dataex-html5-selectors">
                                    <thead>
                                    <tr>
                                        <th scope="col">{{__('#') }}</th>
                                        <th scope="col">{{ __('Price') }}</th>
                                        <th scope="col">{{ __('Currency') }}</th>
                                        <th scope="col">{{ __('Options') }}</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($tickets as $ticket)
                                        <tr>
                                            <td>{{ $tickets->firstItem() + $loop->index }}</td>
                                            <td>{{ $ticket->price }}</td>
                                            <td>{{ $ticket->currency_code }}</td>
                                            <td>
                                                @component('dashboard.master.layout.buttons._edit_button', [
                                                    'route' => route('dashboard.events.tickets.edit', [$event->id, $ticket->id]),
                                                    'tooltip' => __('Edit'),
                                                ])
                                                @endcomponent

                                                @component('dashboard.master.layout.buttons._delete_button', [
                                                    'id' => $ticket->id,
                                                    'route' => route('dashboard.events.tickets.destroy', [$event->id, $ticket->id]),
                                                    'tooltip' => __('Delete'),
                                                ])
                                                @endcomponent
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                                {{ $tickets->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
