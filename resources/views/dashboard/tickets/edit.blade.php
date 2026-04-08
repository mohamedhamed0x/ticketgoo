@extends('dashboard.master.app')
@section('title'){!! __('Edit ticket') !!}@endsection
@push('header')@endpush

@section('content')
    <section id="column-selectors">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-content">
                        <div class="card-body card-dashboard">
                            {!! html()->form('PUT', route('dashboard.events.tickets.update', [$event->id, $ticket->id]))
                                ->class('form form-vertical')
                                ->open() !!}
                            @csrf
                            <div class="row">
                                @include('dashboard.tickets.partials._form')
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
