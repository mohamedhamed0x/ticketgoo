@extends('dashboard.master.app')
@section('title'){{ __('Edit client') }}@endsection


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
                            {!! html()->modelForm($user, 'PUT', route('dashboard.users.update', $user->id))
                                ->class('form form-vertical')
                                ->attribute('enctype', 'multipart/form-data')
                                ->open() !!}
                            @csrf
                            <div class="row">
                                @include('dashboard.users.partials._form')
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

{{--@section('js-validation')--}}
{{--    <script type="text/javascript" src="{{ asset('vendor/jsvalidation/js/jsvalidation.js')}}"></script>--}}
{{--    {!! JsValidator::formRequest('App\Http\Requests\Dashboard\AdminRequest', '.form') !!}--}}
{{--@endsection--}}
