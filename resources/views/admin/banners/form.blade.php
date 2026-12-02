@extends('layouts.admin')

@section('title', $banner->exists ? 'Edit Banner' : 'Add Banner')
@section('page_title', $banner->exists ? 'Edit Homepage Banner' : 'Add Banner / Section Card')

@section('content')
<div class="adm-card">
    <div class="adm-card-head">
        <h2 class="adm-card-title">Banner Configuration</h2>
        <a href="{{ route('admin.banners.index') }}" class="adm-btn adm-btn-light adm-btn-sm">&larr; Back</a>
    </div>
    <div class="adm-card-body">
        <form action="{{ $banner->exists ? route('admin.banners.update', $banner) : route('admin.banners.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @if($banner->exists) @method('PUT') @endif

            <div class="adm-form-grid">
                <div class="adm-field">
                    <label>Section Placement *</label>
                    <select name="placement" required class="adm-select">
                        @foreach($placements as $key => $label)
                            <option value="{{ $key }}" @selected(old('placement', $banner->placement) === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="adm-field">
                    <label>Title *</label>
                    <input type="text" name="title" required value="{{ old('title', $banner->title) }}" class="adm-input">
                </div>
                <div class="adm-field">
                    <label>Subtitle</label>
                    <input type="text" name="subtitle" value="{{ old('subtitle', $banner->subtitle) }}" class="adm-input">
                </div>
                <div class="adm-field">
                    <label>Badge Text (e.g. NEW ARRIVALS)</label>
                    <input type="text" name="badge_text" value="{{ old('badge_text', $banner->badge_text) }}" class="adm-input">
                </div>
                <div class="adm-field">
                    <label>CTA Button Text (e.g. SHOP NOW)</label>
                    <input type="text" name="cta_text" value="{{ old('cta_text', $banner->cta_text) }}" class="adm-input">
                </div>
                <div class="adm-field">
                    <label>Target Link URL *</label>
                    <input type="text" name="link_url" required value="{{ old('link_url', $banner->link_url ?: '/shop') }}" class="adm-input">
                </div>
                <div class="adm-field">
                    <label>Upload Desktop Image</label>
                    <input type="file" name="image_desktop_file" accept="image/*" class="adm-input">
                </div>
                <div class="adm-field">
                    <label>OR Desktop Image URL</label>
                    <input type="text" name="image_desktop_url" value="{{ old('image_desktop_url', $banner->image_desktop) }}" class="adm-input">
                </div>
                <div class="adm-field">
                    <label>Upload Mobile Image (Optional)</label>
                    <input type="file" name="image_mobile_file" accept="image/*" class="adm-input">
                </div>
                <div class="adm-field">
                    <label>OR Mobile Image URL</label>
                    <input type="text" name="image_mobile_url" value="{{ old('image_mobile_url', $banner->image_mobile) }}" class="adm-input">
                </div>
                <div class="adm-field">
                    <label>Meta (MP4 Video URL for Video Banner or @handle for Instagram)</label>
                    <input type="text" name="meta" value="{{ old('meta', $banner->meta) }}" class="adm-input">
                </div>
                <div class="adm-field">
                    <label>Sort Order</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $banner->sort_order ?? 1) }}" class="adm-input">
                </div>
            </div>

            <div style="margin-bottom:20px;">
                <label style="display:flex;align-items:center;gap:6px;font-weight:600;"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $banner->is_active ?? true))> Active &amp; Visible on Storefront</label>
            </div>

            <button type="submit" class="adm-btn adm-btn-primary">Save Banner</button>
        </form>
    </div>
</div>
@endsection
