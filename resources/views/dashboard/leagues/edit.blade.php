@extends('dashboard.master.app')
@section('title'){!! __('Edit league') !!}@endsection
@push('header')@endpush

@section('content')
    <section id="column-selectors">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-content">
                        <div class="card-body card-dashboard">
                            {!! html()->modelForm($league, 'PUT', route('dashboard.leagues.update', $league->id))
                                ->class('form form-vertical')
                                ->attribute('enctype', 'multipart/form-data')
                                ->open() !!}
                            @csrf
                            <div class="row">
                                @include('dashboard.leagues.partials._form')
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
