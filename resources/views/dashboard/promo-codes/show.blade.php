@extends('dashboard.master.app')

@section('title')
    {{ $promoCode->code }}
@endsection

@section('content')
    <div class="card">
        <div class="card-content">
            <div class="card-body">
                <p>{{ __('Type') }}: {{ $promoCode->discount_type }}</p>
                <p>{{ __('Amount') }}: {{ $promoCode->discount_amount }}</p>
                <p>{{ __('Ends At') }}: {{ optional($promoCode->ends_at)->toDateString() }}</p>
                <p>{{ __('League') }}: {{ $promoCode->league?->name }}</p>
                <p>{{ __('Team') }}: {{ $promoCode->team?->name }}</p>
            </div>
        </div>
    </div>
@endsection

