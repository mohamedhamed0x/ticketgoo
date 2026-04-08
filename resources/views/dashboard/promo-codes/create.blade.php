@extends('dashboard.master.app')

@section('title')
    {{ __('Add Promo Code') }}
@endsection

@section('content')
    <div class="card">
        <div class="card-content">
            <div class="card-body">
                <form method="POST" action="{{ route('dashboard.promo-codes.store') }}">
                    @csrf
                    @include('dashboard.promo-codes.partials.form', ['promoCode' => new \App\Models\PromoCode()])
                    <button type="submit" class="btn btn-primary">{{ __('Save') }}</button>
                </form>
            </div>
        </div>
    </div>
@endsection

