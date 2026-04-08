@extends('dashboard.master.app')
@section('title'){!! __('Pages') !!}@endsection
@push('header')@endpush

@section('btn')
    @include('dashboard.master.layout.buttons._add', ['route' => route('dashboard.pages.create'), 'name' => 'Add'])
@endsection


@section('content')
    <section id="column-selectors">
        <div class="row">
            <div class="col-12">
                <div class="card">

                    <div class="card-content">
                        <div class="card-body card-dashboard">
                            <div class="table-responsive">
                                @include('dashboard.pages.partials._table')
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection

