@extends('layouts.admin')

@section('title', 'Products')
@section('page_title', 'Products Management')

@section('content')
<div class="adm-card">
    <div class="adm-card-head">
        <form method="GET" style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Search product, SKU, color..." class="adm-input" style="width:240px;">
            <select name="gender" class="adm-select" style="width:140px;" onchange="this.form.submit()">
                <option value="">All Genders</option>
                @foreach(['Women', 'Men', 'Boys', 'Girls', 'Unisex', 'Baby', 'Beauty', 'Home'] as $g)
                    <option value="{{ $g }}" @selected(request('gender') === $g)>{{ $g }}</option>
                @endforeach
            </select>
            <button type="submit" class="adm-btn adm-btn-light">Filter</button>
        </form>
        <a href="{{ route('admin.products.create') }}" class="adm-btn adm-btn-primary">+ Add Product</a>
    </div>

    <div class="adm-table-wrap">
        <table class="adm-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Category / Brand</th>
                    <th>Price / MRP</th>
                    <th>Stock</th>
                    <th>Sections</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr>
                        <td>
                            <div style="display:flex;align-items:center;gap:12px;">
                                <img src="{{ $product->image_url }}" alt="" style="width:44px;height:58px;border-radius:8px;object-fit:cover;">
                                <div>
                                    <div style="font-weight:700;">{{ $product->name }}</div>
                                    <div style="font-size:11.5px;color:#64748b;">SKU: {{ $product->sku }} • {{ $product->gender }} • {{ $product->color }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div>{{ $product->category?->name ?? '—' }}</div>
                            <div style="font-size:11.5px;color:#64748b;">{{ $product->brand?->name ?? 'Pantaloons' }}</div>
                        </td>
                        <td>
                            <strong>₹ {{ number_format((float) $product->price, 0) }}</strong>
                            <div style="font-size:11.5px;color:#64748b;text-decoration:line-through;">₹ {{ number_format((float) $product->mrp, 0) }}</div>
                        </td>
                        <td><span class="adm-badge {{ $product->stock <= 10 ? 'badge-red' : 'badge-green' }}">{{ $product->stock }}</span></td>
                        <td>
                            <div style="display:flex;gap:4px;flex-wrap:wrap;">
                                @if($product->is_just_in)<span class="adm-badge badge-blue">Just In</span>@endif
                                @if($product->is_best_seller)<span class="adm-badge badge-purple">Best Seller</span>@endif
                                @if($product->is_fresh_find)<span class="adm-badge badge-amber">Fresh</span>@endif
                            </div>
                        </td>
                        <td><span class="adm-badge {{ $product->is_active ? 'badge-green' : 'badge-slate' }}">{{ $product->is_active ? 'Active' : 'Hidden' }}</span></td>
                        <td>
                            <div style="display:flex;gap:6px;">
                                <a href="{{ route('product.show', $product->slug) }}" target="_blank" class="adm-btn adm-btn-light adm-btn-sm">View</a>
                                <a href="{{ route('admin.products.edit', $product) }}" class="adm-btn adm-btn-indigo adm-btn-sm">Edit</a>
                                <form action="{{ route('admin.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Delete this product?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="adm-btn adm-btn-danger adm-btn-sm">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" style="text-align:center;color:#64748b;padding:28px;">No products found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="padding:14px 20px;">{{ $products->links() }}</div>
</div>
@endsection
