@extends('layouts.admin')

@section('title', 'Customers')
@section('page_title', 'Registered Customers')

@section('content')
<div class="adm-card">
    <div class="adm-card-head"><h2 class="adm-card-title">Customer Accounts</h2></div>
    <div class="adm-table-wrap">
        <table class="adm-table adm-mobile-cards">
            <thead>
                <tr><th>Name</th><th>Email / Phone</th><th>Orders</th><th>Status</th><th>Joined</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @forelse($customers as $c)
                    <tr>
                        <td class="no-label"><strong>{{ $c->name }}</strong></td>
                        <td data-label="Contact">{{ $c->email }}<div style="font-size:11.5px;color:#64748b;">{{ $c->phone ?: '—' }}</div></td>
                        <td data-label="Orders"><span class="adm-badge badge-blue">{{ $c->orders_count }}</span></td>
                        <td data-label="Status"><span class="adm-badge {{ $c->is_active ? 'badge-green' : 'badge-red' }}">{{ $c->is_active ? 'Active' : 'Blocked' }}</span></td>
                        <td data-label="Joined">{{ $c->created_at->format('d M Y') }}</td>
                        <td data-label="">
                            <div style="display:flex;gap:6px;">
                                <form action="{{ route('admin.customers.toggle', $c) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="adm-btn adm-btn-light adm-btn-sm">{{ $c->is_active ? 'Block' : 'Activate' }}</button>
                                </form>
                                <form action="{{ route('admin.customers.destroy', $c) }}" method="POST" onsubmit="return confirm('Delete customer?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="adm-btn adm-btn-danger adm-btn-sm">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" style="text-align:center;color:#64748b;padding:24px;">No customers yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
