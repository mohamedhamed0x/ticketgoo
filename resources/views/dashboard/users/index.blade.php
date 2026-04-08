@extends('dashboard.master.app')
@section('title')
    {{ __('Clients') }}
@endsection

@section('btn')
    @include('dashboard.master.layout.buttons._add', ['route' => route('dashboard.users.create'), 'name' => 'Add'])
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
                                @include('dashboard.users.partials._form_filter')
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary waves-effect waves-light">{{ __('Filter') }}</button>
                                    <a href="{{ route('dashboard.users.index') }}" class="ml-1 btn btn-warning waves-effect waves-light">{{ __('Reset filter') }}</a>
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
                    <div class="card-header">
                        <h4 class="card-title">@yield('title')</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body card-dashboard">
                            <div class="table-responsive">
                                @include('dashboard.users.partials._table')
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
