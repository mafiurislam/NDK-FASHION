@extends('layouts.admin')

@section('title', $category->exists ? 'Edit Category' : 'Add Category')
@section('page_title', $category->exists ? 'Edit Category: '.$category->name : 'Add New Category')

@section('content')
<div style="margin-bottom:14px;">
    <a href="{{ route('admin.categories.index') }}" class="adm-btn adm-btn-light adm-btn-sm">&larr; All Categories</a>
</div>

<form action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @if($category->exists) @method('PUT') @endif

    {{-- Step 1: Simple Category Upload (Image + Name -> Upload!) --}}
    <div class="adm-card">
        <div class="adm-card-head" style="background:linear-gradient(90deg, rgba(16,185,129,0.08), rgba(6,182,212,0.08));">
            <div>
                <h2 class="adm-card-title">1. Quick Category Upload</h2>
                <div style="font-size:12px;color:#64748b;">Upload category image, enter category name, and click Save Category.</div>
            </div>
        </div>
        <div class="adm-card-body">
            <div class="adm-field">
                <label>Category Image *</label>
                <div class="adm-upload-box">
                    <img id="catImgPreview"
                         src="{{ $category->image ? $category->image_url : asset('uploads/categories/grocery-essentials.jpg') }}"
                         alt="Category Preview"
                         class="adm-upload-preview">
                    <div style="flex:1;min-width:210px;">
                        <input type="file"
                               name="image_file"
                               accept="image/*"
                               class="adm-input"
                               onchange="if(this.files[0]){document.getElementById('catImgPreview').src=URL.createObjectURL(this.files[0]);}">
                        <div style="font-size:11.5px;color:#64748b;margin-top:6px;">
                            OR paste image URL:
                            <input type="text" name="image_url" value="{{ old('image_url', $category->image) }}" placeholder="uploads/categories/..." class="adm-input" style="margin-top:4px;">
                        </div>
                    </div>
                </div>
            </div>

            <div class="adm-form-grid">
                <div class="adm-field">
                    <label>Category Name *</label>
                    <input type="text" name="name" required value="{{ old('name', $category->name) }}" placeholder="e.g. Cooking Oils & Ghee" class="adm-input">
                </div>
                <div class="adm-field">
                    <label>Parent Category (Leave blank for Main Menu Category)</label>
                    <select name="parent_id" class="adm-select">
                        <option value="">-- Top-Level Main Category --</option>
                        @foreach($parents as $p)
                            <option value="{{ $p->id }}" @selected(old('parent_id', $category->parent_id) == $p->id)>{{ $p->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div style="display:flex;gap:18px;flex-wrap:wrap;padding:12px 14px;background:#f8fafc;border-radius:12px;margin-bottom:18px;">
                <label class="adm-switch"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $category->is_active ?? true))> <span>Active on Website</span></label>
                <label class="adm-switch"><input type="checkbox" name="show_in_nav" value="1" @checked(old('show_in_nav', $category->show_in_nav ?? true))> <span>Show in Menu</span></label>
                <label class="adm-switch"><input type="checkbox" name="show_in_story" value="1" @checked(old('show_in_story', $category->show_in_story))> <span>Show in Story Strip</span></label>
            </div>

            <button type="submit" class="adm-btn adm-btn-primary" style="padding:13px 28px;font-size:14.5px;">
                {{ $category->exists ? '💾 Update Category' : '🚀 Upload & Save Category' }}
            </button>
        </div>
    </div>

    {{-- Optional Settings --}}
    <div class="adm-card">
        <div class="adm-card-head">
            <h2 class="adm-card-title">2. Optional Menu &amp; SEO Settings</h2>
        </div>
        <div class="adm-card-body">
            <div class="adm-form-grid">
                <div class="adm-field">
                    <label>URL Slug (Auto-generated if blank)</label>
                    <input type="text" name="slug" value="{{ old('slug', $category->slug) }}" class="adm-input">
                </div>
                <div class="adm-field">
                    <label>Menu Column Group (e.g. OILS &amp; GHEE, WESTERNWEAR)</label>
                    <input type="text" name="section_group" value="{{ old('section_group', $category->section_group) }}" class="adm-input">
                </div>
                <div class="adm-field">
                    <label>Story Strip Short Label</label>
                    <input type="text" name="story_label" value="{{ old('story_label', $category->story_label) }}" placeholder="e.g. Cooking Oils" class="adm-input">
                </div>
                <div class="adm-field">
                    <label>Sort Order</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $category->sort_order ?? 0) }}" class="adm-input">
                </div>
                <div class="adm-field">
                    <label>Upload Banner Image (Optional)</label>
                    <input type="file" name="banner_file" accept="image/*" class="adm-input">
                </div>
                <div class="adm-field">
                    <label>OR Banner Image URL</label>
                    <input type="text" name="banner_url" value="{{ old('banner_url', $category->banner_image) }}" class="adm-input">
                </div>
            </div>
            <div class="adm-field">
                <label>Description</label>
                <textarea name="description" rows="2" class="adm-textarea">{{ old('description', $category->description) }}</textarea>
            </div>
        </div>
    </div>
</form>
@endsection
