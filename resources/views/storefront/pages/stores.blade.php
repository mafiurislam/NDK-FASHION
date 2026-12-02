@extends('layouts.storefront')

@section('title', 'Store Locator — Pantaloons')

@section('content')
<div class="ptl-container" style="padding:24px 24px 60px;">
    <h1 style="font-family:var(--font-serif);font-size:30px;font-weight:500;margin:0 0 8px;">Pantaloons Store Locator</h1>
    <p style="color:#666;margin:0 0 22px;">Find your nearest Pantaloons store for in-store shopping &amp; express order pickup.</p>

    <form method="GET" action="{{ route('pages.stores') }}" style="display:flex;gap:10px;max-width:480px;margin-bottom:28px;">
        <input type="text" name="city" value="{{ $selectedCity }}" placeholder="Search by city or pincode (e.g. Mumbai, Kolkata)"
               style="flex:1;border:1px solid #d5d5d5;border-radius:999px;padding:10px 18px;font-size:13.5px;outline:none;">
        <button type="submit" class="ptl-btn-pill" style="padding:10px 22px;">SEARCH</button>
    </form>

    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(310px,1fr));gap:18px;">
        @forelse($stores as $store)
            <div style="border:1px solid #e6e6e6;border-radius:14px;padding:20px;background:#fff;">
                <span style="background:var(--ptl-teal-tint);color:var(--ptl-teal-dark);font-size:11px;font-weight:700;padding:3px 10px;border-radius:999px;">{{ $store->city }}, {{ $store->state }}</span>
                <h3 style="font-family:var(--font-serif);font-size:19px;margin:10px 0 6px;">{{ $store->name }}</h3>
                <p style="font-size:13px;color:#555;margin:0 0 8px;">{{ $store->address }} — {{ $store->pincode }}</p>
                <div style="font-size:12.5px;color:#666;">📞 {{ $store->phone ?: '1800-103-7527' }} &nbsp;|&nbsp; 🕒 {{ $store->timings }}</div>
            </div>
        @empty
            <p style="color:#666;">No stores matched that city or pincode.</p>
        @endforelse
    </div>
</div>
@endsection
