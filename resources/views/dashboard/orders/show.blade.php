@extends('dashboard.master.app')

@section('title')
    {{ __('Order') }} #{{ $order->id }}
@endsection

@section('content')
    <div class="row g-2 dashboard-order-show">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header pb-0">
                    <h4 class="card-title mb-0">{{ __('Order Overview') }}</h4>
                </div>
                <div class="card-body">
                    <div class="row g-2">
                        <div class="col-md-6">
                            <div class="dashboard-kpi">
                                <div class="dashboard-kpi__label">{{ __('Client') }}</div>
                                <div class="dashboard-kpi__value">
                                    {{ trim(($order->first_name ?? '') . ' ' . ($order->last_name ?? '')) ?: ($order->user->name ?? '-') }}
                                </div>
                                <small class="text-muted d-block mt-25">{{ $order->email ?? ($order->user->email ?? '-') }}</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="dashboard-kpi">
                                <div class="dashboard-kpi__label">{{ __('Status') }}</div>
                                <div class="dashboard-kpi__value">
                                    <span class="badge bg-light-primary text-primary text-capitalize">{{ str_replace('_', ' ', $order->status) }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="dashboard-kpi">
                                <div class="dashboard-kpi__label">{{ __('Pay Status') }}</div>
                                <div class="dashboard-kpi__value">
                                    <span class="badge {{ $order->pay_status === 'paid' ? 'bg-light-success text-success' : 'bg-light-warning text-warning' }} text-capitalize">{{ str_replace('_', ' ', $order->pay_status) }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="dashboard-kpi">
                                <div class="dashboard-kpi__label">{{ __('Total') }}</div>
                                <div class="dashboard-kpi__value">{{ currency_symbol(optional($order->event)->currency_code) }}{{ number_format((float) $order->final_total, 2) }}</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="dashboard-kpi">
                                <div class="dashboard-kpi__label">{{ __('Promo Code') }}</div>
                                <div class="dashboard-kpi__value">{{ $order->promoCode->code ?? '-' }}</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="dashboard-kpi">
                                <div class="dashboard-kpi__label">{{ __('Transaction ID') }}</div>
                                <div class="dashboard-kpi__value">{{ $order->stripe_transaction_id ?: '-' }}</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="dashboard-kpi">
                                <div class="dashboard-kpi__label">{{ __('Created At') }}</div>
                                <div class="dashboard-kpi__value">{{ optional($order->created_at)->format('Y-m-d H:i') ?: '-' }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header pb-0">
                    <h4 class="card-title mb-0">{{ __('Tickets') }}</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                            <tr>
                                <th>{{ __('Ticket') }}</th>
                                <th>{{ __('Quantity') }}</th>
                                <th>{{ __('Unit Price') }}</th>
                                <th>{{ __('Total') }}</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($order->tickets as $ticket)
                                <tr>
                                    <td>{{ $ticket->ticket->display_name ?? ('#' . ($ticket->ticket->id ?? '')) }}</td>
                                    <td>{{ $ticket->quantity }}</td>
                                    <td>{{ currency_symbol(optional($ticket->ticket)->currency_code) }}{{ number_format((float) $ticket->unit_price, 2) }}</td>
                                    <td>{{ currency_symbol(optional($ticket->ticket)->currency_code) }}{{ number_format((float) $ticket->total_price, 2) }}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-header pb-0">
                    <h4 class="card-title mb-0 text-primary fw-bold">{{ __('Checkout Details') }}</h4>
                </div>
                <div class="card-body">
                    <div class="row g-1">
                        <div class="col-12">
                            <small class="text-primary fw-bold d-block">{{ __('First Name') }}</small>
                            <div class="fw-semibold">{{ $order->first_name ?: '-' }}</div>
                        </div>
                        <div class="col-12">
                            <small class="text-primary fw-bold d-block">{{ __('Last Name') }}</small>
                            <div class="fw-semibold">{{ $order->last_name ?: '-' }}</div>
                        </div>
                        <div class="col-12">
                            <small class="text-primary fw-bold d-block">{{ __('Email') }}</small>
                            <div class="fw-semibold">{{ $order->email ?: '-' }}</div>
                        </div>
                        <div class="col-12">
                            <small class="text-primary fw-bold d-block">{{ __('Phone') }}</small>
                            <div class="fw-semibold">{{ $order->phone ?: '-' }}</div>
                        </div>
                        <div class="col-12">
                            <small class="text-primary fw-bold d-block">{{ __('Address') }}</small>
                            <div class="fw-semibold">{{ $order->address ?: '-' }}</div>
                        </div>
                        <div class="col-6">
                            <small class="text-primary fw-bold d-block">{{ __('City') }}</small>
                            <div class="fw-semibold">{{ $order->city ?: '-' }}</div>
                        </div>
                        <div class="col-6">
                            <small class="text-primary fw-bold d-block">{{ __('Postcode') }}</small>
                            <div class="fw-semibold">{{ $order->postcode ?: '-' }}</div>
                        </div>
                        <div class="col-6">
                            <small class="text-primary fw-bold d-block">{{ __('Country') }}</small>
                            <div class="fw-semibold">{{ $order->country ?: '-' }}</div>
                        </div>
                        <div class="col-6">
                            <small class="text-primary fw-bold d-block">{{ __('Address Type') }}</small>
                            <div class="fw-semibold text-capitalize">{{ $order->address_type ?: '-' }}</div>
                        </div>
                        <div class="col-12">
                            <small class="text-primary fw-bold d-block">{{ __('Newsletter') }}</small>
                            <div class="fw-semibold">{{ $order->subscribe_newsletter ? __('Yes') : __('No') }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header pb-0">
                    <h4 class="card-title mb-0">{{ __('Update Status') }}</h4>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('dashboard.orders.update', $order) }}" class="mb-0" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="mb-1">
                            <label class="form-label" for="status">{{ __('Status') }}</label>
                            <select id="status" name="status" class="form-control mb-1">
                                @foreach(\App\Models\Order::STATUSES as $status)
                                    <option value="{{ $status }}" @selected($order->status === $status)>{{ ucfirst(str_replace('_', ' ', $status)) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-1">
                            <label class="form-label" for="status_note">{{ __('Note') }}</label>
                            <textarea id="status_note" name="status_note" class="form-control mb-1" rows="4" placeholder="{{ __('Write note...') }}">{{ old('status_note', $order->status_note) }}</textarea>
                        </div>
                        <div class="mb-1">
                            <label class="form-label" for="ticket_file">{{ __('Ticket File (PDF/Image)') }}</label>
                            @if(filled($order->ticket_file_path))
                                <div class="alert alert-light-success py-50 px-75 mb-50">
                                    <div class="small fw-semibold">{{ __('Current file') }}: {{ $order->ticket_file_name ?: basename($order->ticket_file_path) }}</div>
                                    <div class="small text-muted">{{ __('Uploaded at') }}: {{ optional($order->ticket_uploaded_at)->format('Y-m-d H:i') ?? __('N/A') }}</div>
                                    <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($order->ticket_file_path) }}" target="_blank" rel="noopener" class="small text-primary">{{ __('Preview current file') }}</a>
                                </div>
                            @endif
                            <input id="ticket_file" name="ticket_file" type="file" accept=".pdf,.jpg,.jpeg,.png,.webp" class="form-control mb-1">
                            @error('ticket_file')
                                <span class="text-danger small d-block">{{ $message }}</span>
                            @enderror
                            <small class="text-muted d-block mt-25">{{ __('Upload ticket file before setting status to delivered.') }}</small>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">{{ __('Update') }}</button>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-header pb-0">
                    <h4 class="card-title mb-0">{{ __('Status Notes') }}</h4>
                </div>
                <div class="card-body">
                    @if($order->statusNotes->isNotEmpty())
                        <ul class="dashboard-timeline list-unstyled mb-0">
                            @foreach($order->statusNotes as $note)
                                <li class="dashboard-timeline__item">
                                    <div class="dashboard-timeline__dot"></div>
                                    <div>
                                        <div class="dashboard-timeline__meta">{{ $note->created_at->format('Y-m-d H:i') }}</div>
                                        <div class="dashboard-timeline__title">{{ ucfirst(str_replace('_', ' ', $note->status)) }}</div>
                                        @if(!empty($note->note))
                                            <div class="dashboard-timeline__body">{{ $note->note }}</div>
                                        @endif
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-muted mb-0">{{ __('No status updates yet.') }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

