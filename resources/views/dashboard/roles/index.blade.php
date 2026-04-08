@extends('dashboard.master.app')

@section('title')
    {{ __('Roles') }}
@endsection
@can('add roles')
@section('btn')
    @include('dashboard.master.layout.buttons._add', ['route' => route('dashboard.roles.create'), 'name' => 'Add'])
@endsection
@endcan
@section('content')
    <section id="column-selectors">
        <div class="row">

            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">@yield('title')</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body card-dashboard">
                            <div class="table-responsive">
                                @include('dashboard.roles.partials._table')
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
