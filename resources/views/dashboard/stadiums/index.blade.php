@extends('dashboard.master.app')
@section('title'){!! __('Stadiums') !!}@endsection
@push('header')@endpush

@section('btn')
    @include('dashboard.master.layout.buttons._add', ['route' => route('dashboard.stadiums.create'), 'name' => 'Add'])
    <a href="{{ route('dashboard.stadiums.map.assign.index') }}" class="btn btn-secondary ml-1">{{ __('Assign Maps') }}</a>
@endsection

@section('content')
    <section id="column-selectors">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-content">
                        <div class="card-body card-dashboard">
                            {!! html()->form('GET')
                                ->class('form form-vertical')
                                ->attribute('enctype', 'multipart/form-data')
                                ->open() !!}
                            <div class="row">
                                @include('dashboard.stadiums.partials._form_filter')
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary waves-effect waves-light">{{ __('Filter') }}</button>
                                    <a href="{{ route('dashboard.stadiums.index') }}" class="ml-1 btn btn-warning waves-effect waves-light">{{ __('Reset filter') }}</a>
                                </div>
                            </div>
                            {!! html()->closeModelForm() !!}
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12" style="height: 15px;"></div>
            <div class="col-12">
                <div class="card">
                    <div class="card-content">
                        <div class="card-body card-dashboard">
                            <div class="table-responsive">
                                @include('dashboard.stadiums.partials._table')
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

