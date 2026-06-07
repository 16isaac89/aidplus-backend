@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <p class="aidplus-eyebrow mb-1">Finance</p>
        <h2 class="h4 mb-1">Service Provider Wallets</h2>
        <p class="text-muted mb-0">Track provider balances funded from approved and paid claims.</p>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle aidplus-datatable">
                <thead><tr><th>Provider</th><th>Balance</th><th>Last Updated</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
                    @foreach($wallets as $wallet)
                        <tr>
                            <td>{{ $wallet->serviceProvider->name }}</td>
                            <td>{{ number_format($wallet->balance, 2) }}</td>
                            <td>{{ $wallet->updated_at?->format('Y-m-d H:i') }}</td>
                            <td class="text-end"><a href="{{ route('admin.wallets.show', $wallet->serviceProvider) }}" class="btn btn-sm btn-outline-secondary">View Wallet</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
