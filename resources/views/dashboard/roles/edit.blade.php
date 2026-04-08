@extends('dashboard.master.app')
@section('title'){!! __('Edit role') !!}@endsection
@section('header')@endsection

{{--@section('breadcrumb')--}}
{{--    @include('dashboard.layouts.partials._breadcrumb',[--}}
{{--    'route'=>route('dashboard.roles.index'),--}}
{{--    'level'=>'Sliders'--}}
{{--    ])--}}
{{--@endsection--}}
@section('content')
    <section id="column-selectors">
        <div class="row">
            <div class="col-12">
                <div class="card">

                    <div class="card-content">
                        <div class="card-body card-dashboard">
                            {!! html()->modelForm($role, 'PUT', route('dashboard.roles.update', $role->id))
                                ->class('form form-vertical')
                                ->attribute('enctype', 'multipart/form-data')
                                ->open() !!}
                            @csrf
                            <div class="row">
                                @include('dashboard.roles.partials._form')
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
