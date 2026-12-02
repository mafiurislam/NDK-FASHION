@extends('layouts.storefront')

@section('title', 'My Wishlist — Pantaloons')

@section('content')
<div class="ptl-container" style="padding:20px 24px 60px;">
    <nav class="ptl-breadcrumb">
        <a href="{{ route('home') }}">Home</a> <span>/</span> <strong style="color:#111;">My Wishlist</strong>
    </nav>

    <h1 style="font-family:var(--font-serif);font-size:28px;font-weight:500;margin:8px 0 22px;">
        My Wishlist ({{ $items->count() }} styles)
    </h1>

    @if($items->isEmpty())
        <div style="text-align:center;padding:56px 20px;background:#fafafa;border-radius:14px;">
            <h3 style="font-family:var(--font-serif);font-size:24px;margin:0 0 8px;">Your Wishlist is Empty</h3>
            <p style="color:#666;margin:0 0 20px;">Tap the heart icon on your favourite styles to save them for later.</p>
            <a href="{{ route('shop.index') }}" class="ptl-btn-pill">EXPLORE COLLECTIONS</a>
        </div>
    @else
        <div class="ptl-product-grid">
            @foreach($items as $w)
                <div>
                    @include('storefront.partials.product-card', ['product' => $w->product])
                    <form action="{{ route('cart.add') }}" method="POST" style="margin-top:8px;">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $w->product->id }}">
                        <button type="submit" class="ptl-btn-pill ptl-btn-outline" style="width:100%;padding:7px;font-size:11.5px;">MOVE TO BAG</button>
                    </form>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
