@extends('dashboard.master.app')

@section('title')
    {{ __('Promo Codes') }}
@endsection

@section('btn')
    <a href="{{ route('dashboard.promo-codes.create') }}" class="btn btn-primary">{{ __('Add') }}</a>
@endsection

@section('content')
    <div class="card">
        <div class="card-content">
            <div class="card-body">
                <table class="table">
                    <thead>
                    <tr>
                        <th>{{ __('Code') }}</th>
                        <th>{{ __('Type') }}</th>
                        <th>{{ __('Amount') }}</th>
                        <th>{{ __('Ends At') }}</th>
                        <th>{{ __('League') }}</th>
                        <th>{{ __('Team') }}</th>
                        <th></th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($promoCodes as $promoCode)
                        <tr>
                            <td>{{ $promoCode->code }}</td>
                            <td>{{ $promoCode->discount_type }}</td>
                            <td>{{ $promoCode->discount_amount }}</td>
                            <td>{{ optional($promoCode->ends_at)->toDateString() }}</td>
                            <td>{{ $promoCode->league?->name }}</td>
                            <td>{{ $promoCode->team?->name }}</td>
                            <td>
                                <a href="{{ route('dashboard.promo-codes.edit', $promoCode) }}">{{ __('Edit') }}</a>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
                {{ $promoCodes->links() }}
            </div>
        </div>
    </div>
@endsection

