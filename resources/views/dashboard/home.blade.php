@extends('dashboard.master.app')

@section('title')
    {!! __('Dashboard Home') !!}
@endsection

@section('btn')
    <form action="{{ route('dashboard.update-data') }}" method="POST" style="display:inline;">
        @csrf
        <button type="submit" class="btn btn-primary shadow-sm hover:translate-y-[-2px] transition-transform" style="border-radius: 8px;">
            <i data-feather="refresh-cw" class="me-50"></i>{{ __('Update Data') }}
        </button>
    </form>
@endsection

@section('content')
<div class="content-body" style="font-family: 'Plus Jakarta Sans', sans-serif;">
    <!-- Welcome Header -->
    <div class="row align-items-center mb-4">
        <div class="col-12 col-md-8">
            <h2 class="fw-bolder mb-0" style="color: #191c1e; font-style: italic;">{{ __('Welcome Back, ') }} {{ auth()->user()->name ?? 'Admin' }}! 👋</h2>
            <p class="text-muted mt-50" style="font-size: 15px;">{{ __('Here is what is happening with TicketGoo today.') }}</p>
        </div>
    </div>

    @if(!empty($newCommentsCount) && $newCommentsCount > 0)
        <div class="alert alert-info d-flex align-items-center p-2 mb-3" style="border-radius: 12px; background-color: #f8faff; border: 1px solid #c5c6cd;" role="alert">
            <i data-feather="message-circle" class="me-1 text-primary"></i>
            <div>
                {{ __('You have ') }} <strong>{{ $newCommentsCount }}</strong> {{ __(' new comments.') }}
                <a href="{{ route('dashboard.comments.index') }}" class="fw-bolder text-primary ms-1" style="text-decoration: underline;">{{ __('Review Now') }}</a>
            </div>
        </div>
    @endif

    <!-- Key Metrics Cards -->
    <div class="row match-height">
        <!-- Revenue Card -->
        <div class="col-xl-3 col-md-4 col-sm-6">
            <div class="card shadow-sm border-0" style="border-radius: 16px; transition: transform 0.3s ease; cursor: pointer;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted fw-bold mb-50 text-uppercase" style="letter-spacing: 1px; font-size: 12px;">{{ __('Total Revenue') }}</p>
                            <h2 class="fw-bolder mb-0" style="color: #1D4ED8;">${{ number_format(\App\Models\Order::where('pay_status', 'paid')->sum('final_total'), 2) }}</h2>
                        </div>
                        <div class="avatar bg-light-primary p-50 m-0" style="border-radius: 12px;">
                            <div class="avatar-content">
                                <i data-feather="dollar-sign" class="font-medium-5 text-primary"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Orders Card -->
        <div class="col-xl-3 col-md-4 col-sm-6">
            <div class="card shadow-sm border-0" style="border-radius: 16px; transition: transform 0.3s ease; cursor: pointer;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted fw-bold mb-50 text-uppercase" style="letter-spacing: 1px; font-size: 12px;">{{ __('Total Orders') }}</p>
                            <h2 class="fw-bolder mb-0" style="color: #F97316;">{{ \App\Models\Order::count() }}</h2>
                        </div>
                        <div class="avatar" style="background-color: #fff1e6; border-radius: 12px; padding: 0.5rem;">
                            <div class="avatar-content">
                                <i data-feather="shopping-cart" style="color: #F97316;" class="font-medium-5"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Clients Card -->
        <div class="col-xl-3 col-md-4 col-sm-6">
            <div class="card shadow-sm border-0" style="border-radius: 16px; transition: transform 0.3s ease; cursor: pointer;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted fw-bold mb-50 text-uppercase" style="letter-spacing: 1px; font-size: 12px;">{{ __('Total Clients') }}</p>
                            <h2 class="fw-bolder mb-0" style="color: #191c1e;">{{ \App\Models\User::count() }}</h2>
                        </div>
                        <div class="avatar bg-light-info p-50 m-0" style="border-radius: 12px;">
                            <div class="avatar-content">
                                <i data-feather="users" class="font-medium-5 text-info"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Events Card -->
        <div class="col-xl-3 col-md-4 col-sm-6">
            <div class="card shadow-sm border-0" style="border-radius: 16px; transition: transform 0.3s ease; cursor: pointer;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted fw-bold mb-50 text-uppercase" style="letter-spacing: 1px; font-size: 12px;">{{ __('Active Events') }}</p>
                            <h2 class="fw-bolder mb-0" style="color: #191c1e;">{{ \App\Models\Event::whereDate('date', '>=', now())->count() }}</h2>
                        </div>
                        <div class="avatar bg-light-success p-50 m-0" style="border-radius: 12px;">
                            <div class="avatar-content">
                                <i data-feather="calendar" class="font-medium-5 text-success"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Layout section for Charts / Recent Orders -->
    <div class="row">
        <!-- System Quick Stats -->
        <div class="col-lg-4 col-12">
            <div class="card shadow-sm border-0" style="border-radius: 16px; min-height: 400px;">
                <div class="card-header pt-2 pb-1 border-0">
                    <h4 class="card-title fw-bolder">{{ __('Platform Overview') }}</h4>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div class="d-flex align-items-center">
                            <div class="avatar bg-light-primary me-2">
                                <div class="avatar-content"><i data-feather="ticket"></i></div>
                            </div>
                            <div>
                                <h6 class="mb-0 fw-bolder">{{ __('Total Tickets') }}</h6>
                                <small class="text-muted">{{ __('In Inventory') }}</small>
                            </div>
                        </div>
                        <h5 class="mb-0 fw-bolder">{{ \App\Models\Ticket::count() }}</h5>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-2 mt-3">
                        <div class="d-flex align-items-center">
                            <div class="avatar bg-light-warning me-2">
                                <div class="avatar-content"><i data-feather="clock"></i></div>
                            </div>
                            <div>
                                <h6 class="mb-0 fw-bolder">{{ __('Pending Reviews') }}</h6>
                                <small class="text-muted">{{ __('Orders needing action') }}</small>
                            </div>
                        </div>
                        <h5 class="mb-0 fw-bolder">{{ \App\Models\Order::where('status', 'in_review')->count() }}</h5>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-2 mt-3">
                        <div class="d-flex align-items-center">
                            <div class="avatar bg-light-success me-2">
                                <div class="avatar-content"><i data-feather="map-pin"></i></div>
                            </div>
                            <div>
                                <h6 class="mb-0 fw-bolder">{{ __('Stadiums') }}</h6>
                                <small class="text-muted">{{ __('Registered Venues') }}</small>
                            </div>
                        </div>
                        <h5 class="mb-0 fw-bolder">{{ \App\Models\Stadium::count() }}</h5>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div class="d-flex align-items-center">
                            <div class="avatar bg-light-info me-2">
                                <div class="avatar-content"><i data-feather="award"></i></div>
                            </div>
                            <div>
                                <h6 class="mb-0 fw-bolder">{{ __('Leagues & Teams') }}</h6>
                                <small class="text-muted">{{ __('Registered Groups') }}</small>
                            </div>
                        </div>
                        <h5 class="mb-0 fw-bolder">{{ \App\Models\League::count() }} / {{ \App\Models\Team::count() }}</h5>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Orders Table -->
        <div class="col-lg-8 col-12">
            <div class="card shadow-sm border-0" style="border-radius: 16px; min-height: 400px;">
                <div class="card-header pt-2 pb-1 border-0 d-flex justify-content-between">
                    <h4 class="card-title fw-bolder">{{ __('Recent Orders') }}</h4>
                    <a href="{{ route('dashboard.orders.index') ?? '#' }}" class="btn btn-outline-primary btn-sm" style="border-radius: 8px;">{{ __('View All') }}</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead style="background-color: #f8faff;">
                            <tr>
                                <th class="text-uppercase text-muted" style="border-bottom: 0;">{{ __('Order ID') }}</th>
                                <th class="text-uppercase text-muted" style="border-bottom: 0;">{{ __('Customer') }}</th>
                                <th class="text-uppercase text-muted" style="border-bottom: 0;">{{ __('Amount') }}</th>
                                <th class="text-uppercase text-muted" style="border-bottom: 0;">{{ __('Status') }}</th>
                                <th class="text-uppercase text-muted" style="border-bottom: 0;">{{ __('Action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse(\App\Models\Order::with('user')->latest()->take(5)->get() as $order)
                                <tr>
                                    <td><span class="fw-bold">#{{ $order->id }}</span></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar bg-light-primary me-1">
                                                <div class="avatar-content text-uppercase">{{ substr($order->user->name ?? $order->email ?? 'C', 0, 1) }}</div>
                                            </div>
                                            <div>
                                                <h6 class="mb-0 fw-bolder">{{ $order->user->name ?? 'Guest' }}</h6>
                                                <small class="text-muted">{{ $order->email }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="fw-bolder text-dark">${{ number_format($order->final_total, 2) }}</span>
                                    </td>
                                    <td>
                                        @if($order->status === 'accepted')
                                            <span class="badge rounded-pill bg-light-success px-1 py-50">{{ __('Accepted') }}</span>
                                        @elseif($order->status === 'rejected')
                                            <span class="badge rounded-pill bg-light-danger px-1 py-50">{{ __('Rejected') }}</span>
                                        @else
                                            <span class="badge rounded-pill bg-light-warning px-1 py-50">{{ __('In Review') }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if(Route::has('dashboard.orders.show'))
                                            <a href="{{ route('dashboard.orders.show', $order->id) }}" class="text-primary hover:text-dark">
                                                <i data-feather="eye" class="font-medium-2"></i>
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">
                                        <i data-feather="inbox" class="font-large-1 mb-1"></i>
                                        <p>{{ __('No recent orders found.') }}</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
