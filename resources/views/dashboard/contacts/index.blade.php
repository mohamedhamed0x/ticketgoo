@extends('dashboard.master.app')
@section('title'){{ __('Contact Messages') }}@endsection
@push('header')@endpush

@section('content')
    <section id="column-selectors">
        <div class="row">
            <div class="col-12">
                <div class="card">

                    <div class="card-content">
                        <div class="card-body card-dashboard">
                            <div class="table-responsive">
                                @include('dashboard.contacts.partials._table')
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
