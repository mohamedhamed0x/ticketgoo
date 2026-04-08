@extends('dashboard.master.app')

@section('title', 'Super Admin - Tenants')

@section('content')
<section>
    <div class="row">
        <!-- Revenue Metrics -->
        <div class="col-lg-6 col-md-12">
            <div class="card">
                <div class="card-header text-center pb-0">
                    <h4 class="card-title">Total Active Tenants</h4>
                    <h2 class="text-primary mt-1">{{ $activeTenants }}</h2>
                </div>
            </div>
        </div>
        <div class="col-lg-6 col-md-12">
            <div class="card">
                <div class="card-header text-center pb-0">
                    <h4 class="card-title">Platform Revenue (Cut)</h4>
                    <h2 class="text-success mt-1">${{ number_format($totalRevenue, 2) }}</h2>
                </div>
            </div>
        </div>
    </div>

    <!-- Active Tenants Table -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">All Tenants</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Joined At</th>
                                    <th>Status (Subscription)</th>
                                    <th>Stripe ID</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($tenants as $tenant)
                                    <tr>
                                        <td>{{ $tenant->id }}</td>
                                        <td>{{ $tenant->created_at->format('Y-m-d') }}</td>
                                        <td>
                                            @if($tenant->subscription('default')?->active())
                                                <span class="badge badge-success">Active</span>
                                            @else
                                                <span class="badge badge-danger">Inactive</span>
                                            @endif
                                        </td>
                                        <td>{{ $tenant->stripe_id ?? 'N/A' }}</td>
                                        <td>
                                            <a href="{{ route('dashboard.admin.tenants.impersonate', $tenant->id) }}" class="btn btn-sm btn-info">Impersonate</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center">No tenants found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
