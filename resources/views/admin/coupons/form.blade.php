@extends('layouts.admin')

@section('title', $coupon->exists ? 'Edit Coupon' : 'Create Coupon')
@section('page_title', $coupon->exists ? 'Edit Coupon' : 'Create New Promo Coupon')

@section('content')
<div class="adm-card">
    <div class="adm-card-head">
        <h2 class="adm-card-title">Coupon Rules</h2>
        <a href="{{ route('admin.coupons.index') }}" class="adm-btn adm-btn-light adm-btn-sm">&larr; Back</a>
    </div>
    <div class="adm-card-body">
        <form action="{{ $coupon->exists ? route('admin.coupons.update', $coupon) : route('admin.coupons.store') }}" method="POST">
            @csrf
            @if($coupon->exists) @method('PUT') @endif

            <div class="adm-form-grid">
                <div class="adm-field">
                    <label>Coupon Code *</label>
                    <input type="text" name="code" required value="{{ old('code', $coupon->code) }}" placeholder="e.g. PTEXTRA1000" class="adm-input" style="text-transform:uppercase;">
                </div>
                <div class="adm-field">
                    <label>Display Title *</label>
                    <input type="text" name="title" required value="{{ old('title', $coupon->title) }}" placeholder="Flat ₹ 1000 OFF" class="adm-input">
                </div>
                <div class="adm-field">
                    <label>Discount Type *</label>
                    <select name="discount_type" class="adm-select">
                        <option value="fixed" @selected(old('discount_type', $coupon->discount_type) === 'fixed')>Fixed Amount (₹)</option>
                        <option value="percent" @selected(old('discount_type', $coupon->discount_type) === 'percent')>Percentage (%)</option>
                    </select>
                </div>
                <div class="adm-field">
                    <label>Discount Value *</label>
                    <input type="number" step="0.01" name="discount_value" required value="{{ old('discount_value', $coupon->discount_value) }}" class="adm-input">
                </div>
                <div class="adm-field">
                    <label>Minimum Order Amount (₹) *</label>
                    <input type="number" step="0.01" name="min_order_amount" required value="{{ old('min_order_amount', $coupon->min_order_amount) }}" class="adm-input">
                </div>
                <div class="adm-field">
                    <label>Max Discount Cap (₹, optional)</label>
                    <input type="number" step="0.01" name="max_discount" value="{{ old('max_discount', $coupon->max_discount) }}" class="adm-input">
                </div>
                <div class="adm-field">
                    <label>Expiry Date (Optional)</label>
                    <input type="date" name="expires_at" value="{{ old('expires_at', $coupon->expires_at?->format('Y-m-d')) }}" class="adm-input">
                </div>
                <div class="adm-field">
                    <label>Description</label>
                    <input type="text" name="description" value="{{ old('description', $coupon->description) }}" class="adm-input">
                </div>
            </div>

            <div style="margin-bottom:20px;">
                <label style="display:flex;align-items:center;gap:6px;font-weight:600;"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $coupon->is_active ?? true))> Coupon Active</label>
            </div>

            <button type="submit" class="adm-btn adm-btn-primary">Save Coupon</button>
        </form>
    </div>
</div>
@endsection
