@extends('dashboard.master.app')
@section('title')
    {{ __('General settings') }}
@endsection

@section('content')
    <section id="column-selectors">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-content">
                        <div class="card-body card-dashboard">
                            @foreach(\App\Models\Option::GROUP as $group)
                                <a class="btn btn-sm btn-primary m-1" href="{{route('dashboard.system-options.index',['group'=>$group])}}">{{__($group)}}</a>
                            @endforeach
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
                                @include('dashboard.system-options.partials._table')
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection

