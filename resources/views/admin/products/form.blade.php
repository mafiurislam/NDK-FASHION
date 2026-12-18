@extends('layouts.admin')

@section('title', $product->exists ? 'Edit Product' : 'Add Product')
@section('page_title', $product->exists ? 'Edit Product: '.$product->name : 'Create New Product')

@section('content')
<div style="margin-bottom:14px;">
    <a href="{{ route('admin.products.index') }}" class="adm-btn adm-btn-light adm-btn-sm">&larr; Back to Products</a>
</div>

<form action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @if($product->exists) @method('PUT') @endif

    {{-- Essential Product Details --}}
    <div class="adm-card">
        <div class="adm-card-head" style="background:linear-gradient(90deg, rgba(139,92,246,0.08), rgba(6,182,212,0.08));">
            <div>
                <h2 class="adm-card-title">1. Essential Product Details</h2>
                <div style="font-size:12px;color:#64748b;">Upload photo, set name, category, price, and stock — works for Fashion, Grocery &amp; Oils.</div>
            </div>
        </div>
        <div class="adm-card-body">
            <div class="adm-field">
                <label>Product Primary Image *</label>
                <div class="adm-upload-box">
                    <img id="prodImgPreview"
                         src="{{ $product->image ? $product->image_url : asset('uploads/products/sunflower-oil.jpg') }}"
                         alt="Product Preview"
                         class="adm-upload-preview"
                         style="width:86px;height:102px;">
                    <div style="flex:1;min-width:210px;">
                        <input type="file"
                               name="image_file"
                               accept="image/*"
                               class="adm-input"
                               onchange="if(this.files[0]){document.getElementById('prodImgPreview').src=URL.createObjectURL(this.files[0]);}">
                        <div style="font-size:11.5px;color:#64748b;margin-top:6px;">
                            OR paste Image URL:
                            <input type="text" name="image_url" value="{{ old('image_url', $product->image) }}" placeholder="uploads/products/... or https://..." class="adm-input" style="margin-top:4px;">
                        </div>
                    </div>
                </div>
            </div>

            <div class="adm-form-grid">
                <div class="adm-field">
                    <label>Product Name *</label>
                    <input type="text" name="name" required value="{{ old('name', $product->name) }}" placeholder="e.g. Cold-Pressed Mustard Oil (1L)" class="adm-input">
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
                    <label>Selling Price (₹) *</label>
                    <input type="number" step="0.01" name="price" required value="{{ old('price', $product->price) }}" class="adm-input">
                </div>
                <div class="adm-field">
                    <label>MRP (₹) *</label>
                    <input type="number" step="0.01" name="mrp" required value="{{ old('mrp', $product->mrp) }}" class="adm-input">
                </div>
                <div class="adm-field">
                    <label>Stock Quantity *</label>
                    <input type="number" name="stock" required value="{{ old('stock', $product->stock ?? 25) }}" class="adm-input">
                </div>
                <div class="adm-field">
                    <label>Department / Gender *</label>
                    <select name="gender" required class="adm-select">
                        @foreach(['Women', 'Men', 'Boys', 'Girls', 'Unisex', 'Baby', 'Beauty', 'Home', 'Grocery', 'Oils & Ghee', 'Pantry'] as $g)
                            <option value="{{ $g }}" @selected(old('gender', $product->gender ?: 'Unisex') === $g)>{{ $g }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="adm-field">
                    <label>Sizes or Pack Weights (Comma separated)</label>
                    <input type="text" name="sizes_csv" value="{{ old('sizes_csv', implode(',', $product->sizes ?? ['XS','S','M','L','XL'])) }}" placeholder="XS,S,M,L,XL or 500ml,1L,5L" class="adm-input">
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
                    <label>Color / Variant Label *</label>
                    <input type="text" name="color" required value="{{ old('color', $product->color ?: 'Standard') }}" class="adm-input">
                </div>
                <div class="adm-field">
                    <label>Card Badge (Optional: Just In, Best Seller, Pure &amp; Organic)</label>
                    <input type="text" name="badge" value="{{ old('badge', $product->badge) }}" class="adm-input">
                </div>
            </div>

            <div class="adm-field">
                <label>Product Description</label>
                <textarea name="description" rows="3" class="adm-textarea">{{ old('description', $product->description) }}</textarea>
            </div>

            <div style="display:flex;gap:18px;flex-wrap:wrap;padding:12px 16px;background:#f8fafc;border-radius:12px;margin-bottom:18px;">
                <label class="adm-switch"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active ?? true))> <span>Active on Storefront</span></label>
                <label class="adm-switch"><input type="checkbox" name="is_just_in" value="1" @checked(old('is_just_in', $product->is_just_in))> <span>Show in "Just In"</span></label>
                <label class="adm-switch"><input type="checkbox" name="is_fresh_find" value="1" @checked(old('is_fresh_find', $product->is_fresh_find))> <span>Show in "Fresh Finds"</span></label>
                <label class="adm-switch"><input type="checkbox" name="is_best_seller" value="1" @checked(old('is_best_seller', $product->is_best_seller))> <span>Show in "Best Sellers"</span></label>
                <label class="adm-switch"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $product->is_featured))> <span>Featured</span></label>
            </div>

            <button type="submit" class="adm-btn adm-btn-primary" style="padding:13px 28px;font-size:14.5px;">
                {{ $product->exists ? '💾 Save Product Changes' : '🚀 Create Product' }}
            </button>
        </div>
    </div>

    {{-- Optional Gallery & Specifications --}}
    <div class="adm-card">
        <div class="adm-card-head"><h2 class="adm-card-title">2. Optional Specifications &amp; Gallery</h2></div>
        <div class="adm-card-body">
            <div class="adm-form-grid">
                <div class="adm-field">
                    <label>SKU (Auto-generated if blank)</label>
                    <input type="text" name="sku" value="{{ old('sku', $product->sku) }}" class="adm-input">
                </div>
                <div class="adm-field">
                    <label>Color Hex Swatch</label>
                    <input type="color" name="color_hex" value="{{ old('color_hex', $product->color_hex ?: '#111111') }}" class="adm-input" style="height:42px;padding:4px;">
                </div>
                <div class="adm-field">
                    <label>Material / Ingredients</label>
                    <input type="text" name="material" value="{{ old('material', $product->material) }}" placeholder="e.g. Viscose Rayon or 100% Cold-Pressed Mustard" class="adm-input">
                </div>
                <div class="adm-field">
                    <label>Fit / Grade / Purity</label>
                    <input type="text" name="fit" value="{{ old('fit', $product->fit) }}" placeholder="e.g. Regular Fit or Grade A Pure" class="adm-input">
                </div>
                <div class="adm-field">
                    <label>Occasion / Usage</label>
                    <input type="text" name="occasion" value="{{ old('occasion', $product->occasion) }}" placeholder="Casual, Festive, Daily Cooking" class="adm-input">
                </div>
                <div class="adm-field">
                    <label>Pattern / Neck / Sleeve (Apparel Optional)</label>
                    <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:8px;">
                        <input type="text" name="pattern" value="{{ old('pattern', $product->pattern) }}" placeholder="Pattern" class="adm-input">
                        <input type="text" name="neck" value="{{ old('neck', $product->neck) }}" placeholder="Neck" class="adm-input">
                        <input type="text" name="sleeve" value="{{ old('sleeve', $product->sleeve) }}" placeholder="Sleeve" class="adm-input">
                    </div>
                </div>
            </div>
            <div class="adm-field">
                <label>Extra Gallery Image URLs (One per line)</label>
                <textarea name="gallery_urls" rows="3" class="adm-textarea">{{ old('gallery_urls', implode("\n", $product->gallery ?? [])) }}</textarea>
            </div>
        </div>
    </div>
</form>
@endsection
