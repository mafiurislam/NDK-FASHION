@extends('layouts.admin')

@section('title', $brand->exists ? 'Edit Brand' : 'Add Brand')
@section('page_title', $brand->exists ? 'Edit Brand' : 'Add New Brand')

@section('content')
<div class="adm-card">
    <div class="adm-card-head">
        <h2 class="adm-card-title">Brand Details</h2>
        <a href="{{ route('admin.brands.index') }}" class="adm-btn adm-btn-light adm-btn-sm">&larr; Back</a>
    </div>
    <div class="adm-card-body">
        <form action="{{ $brand->exists ? route('admin.brands.update', $brand) : route('admin.brands.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @if($brand->exists) @method('PUT') @endif

            <div class="adm-form-grid">
                <div class="adm-field">
                    <label>Brand Name *</label>
                    <input type="text" name="name" required value="{{ old('name', $brand->name) }}" class="adm-input">
                </div>
                <div class="adm-field">
                    <label>Tagline</label>
                    <input type="text" name="tagline" value="{{ old('tagline', $brand->tagline) }}" class="adm-input">
                </div>
                <div class="adm-field">
                    <label>Upload Brand Showcase Image</label>
                    <input type="file" name="banner_file" accept="image/*" class="adm-input" onchange="if(this.files[0]){document.getElementById('brandImgPreview').src=URL.createObjectURL(this.files[0]);document.getElementById('brandImgPreview').style.display='block';}">
                    <img id="brandImgPreview" src="{{ $brand->banner_image ? $brand->banner_url : '' }}" alt="" style="width:68px;height:68px;object-fit:cover;border-radius:10px;margin-top:8px;{{ $brand->banner_image ? '' : 'display:none;' }}">
                </div>
                <div class="adm-field">
                    <label>OR Image URL</label>
                    <input type="text" name="banner_url" value="{{ old('banner_url', $brand->banner_image) }}" class="adm-input">
                </div>
                <div class="adm-field">
                    <label>Sort Order</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $brand->sort_order ?? 0) }}" class="adm-input">
                </div>
            </div>

            <div style="display:flex;gap:18px;margin-bottom:20px;">
                <label style="display:flex;align-items:center;gap:6px;font-weight:600;"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $brand->is_featured))> Show in "Brands You Love"</label>
                <label style="display:flex;align-items:center;gap:6px;font-weight:600;"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $brand->is_active ?? true))> Active</label>
            </div>

            <button type="submit" class="adm-btn adm-btn-primary">Save Brand</button>
        </form>
    </div>
</div>
@endsection
