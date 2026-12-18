@extends('layouts.admin')

@section('title', 'Brands')
@section('page_title', 'Brands You Love')

@section('content')
<div class="adm-card">
    <div class="adm-card-head">
        <h2 class="adm-card-title">All Brands</h2>
        <a href="{{ route('admin.brands.create') }}" class="adm-btn adm-btn-primary">+ Add Brand</a>
    </div>
    <div class="adm-table-wrap">
        <table class="adm-table adm-mobile-cards">
            <thead>
                <tr>
                    <th>Brand</th>
                    <th>Tagline</th>
                    <th>Products</th>
                    <th>Featured on Home</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($brands as $brand)
                    <tr>
                        <td class="no-label">
                            <div style="display:flex;align-items:center;gap:12px;">
                                <img src="{{ $brand->banner_url }}" alt="" style="width:42px;height:52px;border-radius:8px;object-fit:cover;">
                                <strong>{{ $brand->name }}</strong>
                            </div>
                        </td>
                        <td data-label="Tagline">{{ $brand->tagline ?: '—' }}</td>
                        <td data-label="Products">{{ $brand->products_count }}</td>
                        <td data-label="Featured">{!! $brand->is_featured ? '<span class="adm-badge badge-purple">Featured</span>' : '—' !!}</td>
                        <td data-label="Status"><span class="adm-badge {{ $brand->is_active ? 'badge-green' : 'badge-slate' }}">{{ $brand->is_active ? 'Active' : 'Hidden' }}</span></td>
                        <td data-label="">
                            <div style="display:flex;gap:6px;">
                                <a href="{{ route('admin.brands.edit', $brand) }}" class="adm-btn adm-btn-indigo adm-btn-sm">Edit</a>
                                <form action="{{ route('admin.brands.destroy', $brand) }}" method="POST" onsubmit="return confirm('Delete brand?')">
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
    <div style="padding:14px 20px;">{{ $brands->links() }}</div>
</div>
@endsection
