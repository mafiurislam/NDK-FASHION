@extends('layouts.admin')

@section('title', 'Categories & Menu')
@section('page_title', 'Categories & Navigation Menu')

@section('content')
<div class="adm-card">
    <div class="adm-card-head">
        <form method="GET" style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Search categories..." class="adm-input" style="width:220px;">
            <button type="submit" class="adm-btn adm-btn-light">Search</button>
        </form>
        <a href="{{ route('admin.categories.create') }}" class="adm-btn adm-btn-primary">+ Add Category</a>
    </div>
    <div class="adm-table-wrap">
        <table class="adm-table adm-mobile-cards">
            <thead>
                <tr>
                    <th>Category</th>
                    <th>Parent / Menu Group</th>
                    <th>Slug</th>
                    <th>Products</th>
                    <th>Navbar</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $cat)
                    <tr>
                        <td class="no-label">
                            <div style="display:flex;align-items:center;gap:12px;">
                                <img src="{{ $cat->image_url }}" alt="" style="width:44px;height:44px;border-radius:10px;object-fit:cover;border:1px solid #e2e8f0;flex-shrink:0;">
                                <div>
                                    <div style="font-weight:800;">{{ $cat->parent ? '↳ ' : '' }}{{ $cat->name }}</div>
                                    <div style="font-size:11.5px;color:#64748b;">{{ $cat->parent?->name ?? 'Top-Level Menu' }}</div>
                                </div>
                            </div>
                        </td>
                        <td data-label="Menu Group">{{ $cat->parent?->name ?? 'Top-Level' }} @if($cat->section_group)<span class="adm-badge badge-slate">{{ $cat->section_group }}</span>@endif</td>
                        <td data-label="Slug"><code>/c/{{ $cat->slug }}</code></td>
                        <td data-label="Products"><span class="adm-badge badge-blue">{{ $cat->products_count }}</span></td>
                        <td data-label="Navbar">{!! $cat->show_in_nav ? '<span class="adm-badge badge-blue">Top Nav</span>' : '<span style="color:#94a3b8;">Sub</span>' !!}</td>
                        <td data-label="Status"><span class="adm-badge {{ $cat->is_active ? 'badge-green' : 'badge-slate' }}">{{ $cat->is_active ? 'Active' : 'Hidden' }}</span></td>
                        <td data-label="">
                            <div style="display:flex;gap:8px;flex-wrap:wrap;">
                                <a href="{{ route('category.show', $cat->slug) }}" target="_blank" class="adm-btn adm-btn-light adm-btn-sm">View</a>
                                <a href="{{ route('admin.categories.edit', $cat) }}" class="adm-btn adm-btn-indigo adm-btn-sm">Edit</a>
                                <form action="{{ route('admin.categories.destroy', $cat) }}" method="POST" onsubmit="return confirm('Delete category?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="adm-btn adm-btn-danger adm-btn-sm">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" style="text-align:center;color:#64748b;padding:24px;">No categories found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="padding:14px 20px;">{{ $categories->links() }}</div>
</div>
@endsection
