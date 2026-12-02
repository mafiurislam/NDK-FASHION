@extends('layouts.admin')

@section('title', $product->exists ? 'Edit Product' : 'Add Product')
@section('page_title', $product->exists ? 'Edit Product: '.$product->name : 'Create New Product')

@section('content')
<div class="adm-card">
    <div class="adm-card-head">
        <h2 class="adm-card-title">Product Details</h2>
        <a href="{{ route('admin.products.index') }}" class="adm-btn adm-btn-light adm-btn-sm">&larr; Back to Products</a>
    </div>
    <div class="adm-card-body">
        <form action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @if($product->exists) @method('PUT') @endif

            <div class="adm-form-grid">
                <div class="adm-field">
                    <label>Product Name *</label>
                    <input type="text" name="name" required value="{{ old('name', $product->name) }}" class="adm-input">
                </div>
                <div class="adm-field">
                    <label>SKU (Leave blank to auto-generate)</label>
                    <input type="text" name="sku" value="{{ old('sku', $product->sku) }}" class="adm-input">
                </div>
                <div class="adm-field">
                    <label>Category *</label>
                    <select name="category_id" required class="adm-select">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" @selected(old('category_id', $product->category_id) == $cat->id)>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="adm-field">
                    <label>Brand</label>
                    <select name="brand_id" class="adm-select">
                        <option value="">-- Select Brand --</option>
                        @foreach($brands as $brand)
                            <option value="{{ $brand->id }}" @selected(old('brand_id', $product->brand_id) == $brand->id)>{{ $brand->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="adm-field">
                    <label>Gender / Department *</label>
                    <select name="gender" required class="adm-select">
                        @foreach(['Women', 'Men', 'Boys', 'Girls', 'Unisex', 'Baby', 'Beauty', 'Home'] as $g)
                            <option value="{{ $g }}" @selected(old('gender', $product->gender ?: 'Women') === $g)>{{ $g }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="adm-field">
                    <label>Card Badge (e.g. Just In, Best Seller, Online Special Price)</label>
                    <input type="text" name="badge" value="{{ old('badge', $product->badge) }}" class="adm-input">
                </div>
                <div class="adm-field">
                    <label>Selling Price (₹) *</label>
                    <input type="number" step="0.01" name="price" required value="{{ old('price', $product->price) }}" class="adm-input">
                </div>
                <div class="adm-field">
                    <label>MRP (₹) *</label>
                    <input type="number" step="0.01" name="mrp" required value="{{ old('mrp', $product->mrp) }}" class="adm-input">
                </div>
                <div class="adm-field">
                    <label>Color Name *</label>
                    <input type="text" name="color" required value="{{ old('color', $product->color ?: 'Black') }}" class="adm-input">
                </div>
                <div class="adm-field">
                    <label>Color Hex Code</label>
                    <input type="color" name="color_hex" value="{{ old('color_hex', $product->color_hex ?: '#111111') }}" class="adm-input" style="height:42px;padding:4px;">
                </div>
                <div class="adm-field">
                    <label>Sizes (Comma separated, e.g. XS,S,M,L,XL)</label>
                    <input type="text" name="sizes_csv" value="{{ old('sizes_csv', implode(',', $product->sizes ?? ['XS','S','M','L','XL'])) }}" class="adm-input">
                </div>
                <div class="adm-field">
                    <label>Stock Quantity *</label>
                    <input type="number" name="stock" required value="{{ old('stock', $product->stock ?? 25) }}" class="adm-input">
                </div>
                <div class="adm-field">
                    <label>Material</label>
                    <input type="text" name="material" value="{{ old('material', $product->material) }}" placeholder="e.g. Viscose Rayon" class="adm-input">
                </div>
                <div class="adm-field">
                    <label>Fit</label>
                    <input type="text" name="fit" value="{{ old('fit', $product->fit) }}" placeholder="e.g. Regular Fit" class="adm-input">
                </div>
                <div class="adm-field">
                    <label>Occasion</label>
                    <input type="text" name="occasion" value="{{ old('occasion', $product->occasion) }}" placeholder="Casual, Party, Festive, Work Wear" class="adm-input">
                </div>
                <div class="adm-field">
                    <label>Pattern / Neck / Sleeve</label>
                    <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:8px;">
                        <input type="text" name="pattern" value="{{ old('pattern', $product->pattern) }}" placeholder="Pattern" class="adm-input">
                        <input type="text" name="neck" value="{{ old('neck', $product->neck) }}" placeholder="Neck" class="adm-input">
                        <input type="text" name="sleeve" value="{{ old('sleeve', $product->sleeve) }}" placeholder="Sleeve" class="adm-input">
                    </div>
                </div>
            </div>

            <div class="adm-form-grid" style="margin-top:8px;">
                <div class="adm-field">
                    <label>Upload Primary Image (Saved to public/uploads)</label>
                    <input type="file" name="image_file" accept="image/*" class="adm-input">
                    @if($product->image)
                        <img src="{{ $product->image_url }}" alt="" style="width:66px;height:88px;object-fit:cover;border-radius:8px;margin-top:8px;">
                    @endif
                </div>
                <div class="adm-field">
                    <label>OR Primary Image URL</label>
                    <input type="text" name="image_url" value="{{ old('image_url', $product->image) }}" placeholder="https://imagescdn.pantaloons.com/..." class="adm-input">
                </div>
            </div>

            <div class="adm-field">
                <label>Gallery Image URLs (One URL per line)</label>
                <textarea name="gallery_urls" rows="3" class="adm-textarea">{{ old('gallery_urls', implode("\n", $product->gallery ?? [])) }}</textarea>
            </div>

            <div class="adm-field">
                <label>Product Description</label>
                <textarea name="description" rows="3" class="adm-textarea">{{ old('description', $product->description) }}</textarea>
            </div>

            <div style="display:flex;gap:18px;flex-wrap:wrap;padding:12px 16px;background:#f8fafc;border-radius:12px;margin-bottom:20px;">
                <label style="display:flex;align-items:center;gap:6px;cursor:pointer;font-weight:600;"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active ?? true))> Active on Storefront</label>
                <label style="display:flex;align-items:center;gap:6px;cursor:pointer;font-weight:600;"><input type="checkbox" name="is_just_in" value="1" @checked(old('is_just_in', $product->is_just_in))> Show in "Just In"</label>
                <label style="display:flex;align-items:center;gap:6px;cursor:pointer;font-weight:600;"><input type="checkbox" name="is_fresh_find" value="1" @checked(old('is_fresh_find', $product->is_fresh_find))> Show in "Fresh Finds"</label>
                <label style="display:flex;align-items:center;gap:6px;cursor:pointer;font-weight:600;"><input type="checkbox" name="is_best_seller" value="1" @checked(old('is_best_seller', $product->is_best_seller))> Show in "Best Sellers"</label>
                <label style="display:flex;align-items:center;gap:6px;cursor:pointer;font-weight:600;"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $product->is_featured))> Featured</label>
            </div>

            <button type="submit" class="adm-btn adm-btn-primary">{{ $product->exists ? 'Save Product Changes' : 'Create Product' }}</button>
        </form>
    </div>
</div>
@endsection
