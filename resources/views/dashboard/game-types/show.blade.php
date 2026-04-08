@extends('dashboard.master.app')
@section('title')
    {{ __('Show game type') }}
@endsection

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
                            {!! html()->modelForm($gameType)
                                ->class('form')
                                ->open() !!}
                            @csrf
                            <div class="row">
                                @include('dashboard.game-types.partials._form')
                            </div>
                            {!! html()->closeModelForm() !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

