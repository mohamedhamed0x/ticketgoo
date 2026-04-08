@extends('dashboard.master.app')
@section('title'){!! __('Create page') !!}@endsection
@push('header')@endpush

@section('content')
    <section id="column-selectors">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-content">
                        <div class="card-body card-dashboard">
                            {!! html()->form('POST', route('dashboard.pages.store'))
                                ->class('form form-vertical')
                                ->attribute('enctype', 'multipart/form-data')
                                ->open() !!}
                            @csrf
                            <div class="row">
                                @include('dashboard.pages.partials._form')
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

