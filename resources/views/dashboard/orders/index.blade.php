@extends('dashboard.master.app')

@section('title')
    {{ __('Orders') }}
@endsection

@section('btn')
    @include('dashboard.master.layout.buttons._add', ['route' => route('dashboard.orders.create'), 'name' => 'Add'])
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
                                @include('dashboard.orders.partials._form_filter')
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary waves-effect waves-light">{{ __('Filter') }}</button>
                                    <a href="{{ route('dashboard.orders.index') }}" class="ml-1 btn btn-warning waves-effect waves-light">{{ __('Reset filter') }}</a>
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
                                <table class="table">
                                    <thead>
                                    <tr>
                                        <th>{{ __('ID') }}</th>
                                        <th>{{ __('Event') }}</th>
                                        <th>{{ __('Client') }}</th>
                                        <th>{{ __('Status') }}</th>
                                        <th>{{ __('Pay Status') }}</th>
                                        <th>{{ __('Total') }}</th>
                                        <th></th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($orders as $order)
                                        <tr>
                                            <td>{{ $order->id }}</td>
                                            <td>{{ optional($order->event)->name }}</td>
                                            <td>{{ optional($order->user)->email }}</td>
                                            <td>{{ $order->status }}</td>
                                            <td>{{ $order->pay_status }}</td>
                                            <td>{{ currency_symbol(optional($order->event)->currency_code) }}{{ $order->final_total }}</td>
                                            <td><a href="{{ route('dashboard.orders.show', $order) }}">{{ __('View') }}</a></td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                                {{ $orders->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
