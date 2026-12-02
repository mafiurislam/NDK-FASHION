@extends('layouts.admin')

@section('title', 'Coupons')
@section('page_title', 'Coupons & Promo Offers')

@section('content')
<div class="adm-card">
    <div class="adm-card-head">
        <h2 class="adm-card-title">Active &amp; Scheduled Coupons</h2>
        <a href="{{ route('admin.coupons.create') }}" class="adm-btn adm-btn-primary">+ Create Coupon</a>
    </div>
    <div class="adm-table-wrap">
        <table class="adm-table">
            <thead>
                <tr><th>Code</th><th>Title</th><th>Discount</th><th>Min Order</th><th>Used</th><th>Expires</th><th>Status</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @foreach($coupons as $c)
                    <tr>
                        <td><strong style="color:#00b0b5;letter-spacing:0.8px;">{{ $c->code }}</strong></td>
                        <td>{{ $c->title }}</td>
                        <td>{{ $c->discount_type === 'percent' ? $c->discount_value.'%' : '₹ '.number_format((float)$c->discount_value,0) }}</td>
                        <td>₹ {{ number_format((float)$c->min_order_amount,0) }}</td>
                        <td>{{ $c->used_count }}</td>
                        <td>{{ $c->expires_at?->format('d M Y') ?? 'No Expiry' }}</td>
                        <td><span class="adm-badge {{ $c->is_active ? 'badge-green' : 'badge-slate' }}">{{ $c->is_active ? 'Active' : 'Off' }}</span></td>
                        <td>
                            <div style="display:flex;gap:6px;">
                                <a href="{{ route('admin.coupons.edit', $c) }}" class="adm-btn adm-btn-indigo adm-btn-sm">Edit</a>
                                <form action="{{ route('admin.coupons.destroy', $c) }}" method="POST" onsubmit="return confirm('Delete coupon?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="adm-btn adm-btn-danger adm-btn-sm">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
