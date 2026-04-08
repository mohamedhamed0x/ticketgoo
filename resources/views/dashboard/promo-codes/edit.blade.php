@extends('dashboard.master.app')

@section('title')
    {{ __('Edit Promo Code') }}
@endsection

@section('content')
    <div class="card">
        <div class="card-content">
            <div class="card-body">
                <form method="POST" action="{{ route('dashboard.promo-codes.update', $promoCode) }}">
                    @csrf
                    @method('PUT')
                    @include('dashboard.promo-codes.partials.form')
                    <button type="submit" class="btn btn-primary">{{ __('Save') }}</button>
                </form>
            </div>
        </div>
    </div>
@endsection

