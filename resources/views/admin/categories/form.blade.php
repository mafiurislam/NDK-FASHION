@extends('layouts.admin')

@section('title', $category->exists ? 'Edit Category' : 'Add Category')
@section('page_title', $category->exists ? 'Edit Category: '.$category->name : 'Add New Category')

@section('content')
<div class="adm-card">
    <div class="adm-card-head">
        <h2 class="adm-card-title">Category Configuration</h2>
        <a href="{{ route('admin.categories.index') }}" class="adm-btn adm-btn-light adm-btn-sm">&larr; Back</a>
    </div>
    <div class="adm-card-body">
        <form action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @if($category->exists) @method('PUT') @endif

            <div class="adm-form-grid">
                <div class="adm-field">
                    <label>Category Name *</label>
                    <input type="text" name="name" required value="{{ old('name', $category->name) }}" class="adm-input">
                </div>
                <div class="adm-field">
                    <label>URL Slug (optional — auto-generated if blank)</label>
                    <input type="text" name="slug" value="{{ old('slug', $category->slug) }}" class="adm-input">
                </div>
                <div class="adm-field">
                    <label>Parent Category (Blank = Top-Level Nav)</label>
                    <select name="parent_id" class="adm-select">
                        <option value="">-- Top-Level Category --</option>
                        @foreach($parents as $p)
                            <option value="{{ $p->id }}" @selected(old('parent_id', $category->parent_id) == $p->id)>{{ $p->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="adm-field">
                    <label>Mega-Menu Column Group (e.g. WESTERNWEAR, ETHNICWEAR)</label>
                    <input type="text" name="section_group" value="{{ old('section_group', $category->section_group) }}" class="adm-input">
                </div>
                <div class="adm-field">
                    <label>Sort Order</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $category->sort_order ?? 0) }}" class="adm-input">
                </div>
                <div class="adm-field">
                    <label>Story Strip Label (Optional)</label>
                    <input type="text" name="story_label" value="{{ old('story_label', $category->story_label) }}" placeholder="e.g. Autumn Winter" class="adm-input">
                </div>
                <div class="adm-field">
                    <label>Upload Category Thumbnail Image</label>
                    <input type="file" name="image_file" accept="image/*" class="adm-input">
                    @if($category->image)
                        <img src="{{ $category->image_url }}" alt="" style="width:64px;height:64px;object-fit:cover;border-radius:10px;margin-top:8px;border:1px solid #e2e8f0;">
                    @endif
                </div>
                <div class="adm-field">
                    <label>OR Category Image URL</label>
                    <input type="text" name="image_url" value="{{ old('image_url', $category->image) }}" class="adm-input">
                </div>
                <div class="adm-field">
                    <label>Upload Category Banner Image (Optional)</label>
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

            <div style="display:flex;gap:22px;flex-wrap:wrap;padding:12px 16px;background:#f8fafc;border-radius:12px;margin-bottom:20px;">
                <label class="adm-switch"><input type="checkbox" name="show_in_nav" value="1" @checked(old('show_in_nav', $category->show_in_nav))> <span>Show in Top Navigation Bar</span></label>
                <label class="adm-switch"><input type="checkbox" name="show_in_story" value="1" @checked(old('show_in_story', $category->show_in_story))> <span>Show in Story Strip</span></label>
                <label class="adm-switch"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $category->is_active ?? true))> <span>Active</span></label>
            </div>

            <button type="submit" class="adm-btn adm-btn-primary">Save Category</button>
        </form>
    </div>
</div>
@endsection
