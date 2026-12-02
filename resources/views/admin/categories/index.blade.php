@extends('layouts.admin')

@section('title', 'Categories & Mega-Menu')
@section('page_title', 'Categories & Navigation Menu')

@section('content')
<div class="adm-card">
    <div class="adm-card-head">
        <h2 class="adm-card-title">All Categories</h2>
        <a href="{{ route('admin.categories.create') }}" class="adm-btn adm-btn-primary">+ Add Category</a>
    </div>
    <div class="adm-table-wrap">
        <table class="adm-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Parent / Menu Group</th>
                    <th>Slug</th>
                    <th>Products</th>
                    <th>Navbar</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($categories as $cat)
                    <tr>
                        <td><strong>{{ $cat->parent ? '↳ ' : '' }}{{ $cat->name }}</strong></td>
                        <td>{{ $cat->parent?->name ?? 'Top-Level' }} @if($cat->section_group)<span class="adm-badge badge-slate">{{ $cat->section_group }}</span>@endif</td>
                        <td><code>/c/{{ $cat->slug }}</code></td>
                        <td>{{ $cat->products_count }}</td>
                        <td>{!! $cat->show_in_nav ? '<span class="adm-badge badge-blue">Top Nav</span>' : '<span style="color:#94a3b8;">Sub</span>' !!}</td>
                        <td><span class="adm-badge {{ $cat->is_active ? 'badge-green' : 'badge-slate' }}">{{ $cat->is_active ? 'Active' : 'Hidden' }}</span></td>
                        <td>
                            <div style="display:flex;gap:6px;">
                                <a href="{{ route('admin.categories.edit', $cat) }}" class="adm-btn adm-btn-indigo adm-btn-sm">Edit</a>
                                <form action="{{ route('admin.categories.destroy', $cat) }}" method="POST" onsubmit="return confirm('Delete category?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="adm-btn adm-btn-danger adm-btn-sm">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div style="padding:14px 20px;">{{ $categories->links() }}</div>
</div>
@endsection
