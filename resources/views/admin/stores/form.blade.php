@extends('layouts.admin')

@section('title', $store->exists ? 'Edit Store' : 'Add Store')
@section('page_title', $store->exists ? 'Edit Retail Store' : 'Add Pantaloons Store')

@section('content')
<div class="adm-card">
    <div class="adm-card-head">
        <h2 class="adm-card-title">Store Information</h2>
        <a href="{{ route('admin.stores.index') }}" class="adm-btn adm-btn-light adm-btn-sm">&larr; Back</a>
    </div>
    <div class="adm-card-body">
        <form action="{{ $store->exists ? route('admin.stores.update', $store) : route('admin.stores.store') }}" method="POST">
            @csrf
            @if($store->exists) @method('PUT') @endif

            <div class="adm-form-grid">
                <div class="adm-field"><label>Store Name *</label><input type="text" name="name" required value="{{ old('name', $store->name) }}" class="adm-input"></div>
                <div class="adm-field"><label>City *</label><input type="text" name="city" required value="{{ old('city', $store->city) }}" class="adm-input"></div>
                <div class="adm-field"><label>State *</label><input type="text" name="state" required value="{{ old('state', $store->state) }}" class="adm-input"></div>
                <div class="adm-field"><label>Pincode *</label><input type="text" name="pincode" required value="{{ old('pincode', $store->pincode) }}" class="adm-input"></div>
                <div class="adm-field"><label>Phone</label><input type="text" name="phone" value="{{ old('phone', $store->phone) }}" class="adm-input"></div>
                <div class="adm-field"><label>Opening Timings</label><input type="text" name="timings" value="{{ old('timings', $store->timings) }}" class="adm-input"></div>
            </div>
            <div class="adm-field"><label>Full Address *</label><textarea name="address" rows="2" required class="adm-textarea">{{ old('address', $store->address) }}</textarea></div>
            <div style="margin-bottom:20px;"><label style="display:flex;align-items:center;gap:6px;font-weight:600;"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $store->is_active ?? true))> Active Store</label></div>
            <button type="submit" class="adm-btn adm-btn-primary">Save Store</button>
        </form>
    </div>
</div>
@endsection
