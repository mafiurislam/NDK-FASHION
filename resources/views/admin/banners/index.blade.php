@extends('layouts.admin')

@section('title', 'Banners & Homepage Sections')
@section('page_title', 'Homepage Banners & Editorial Sections')

@section('content')
<div class="adm-card">
    <div class="adm-card-head">
        <div style="display:flex;gap:6px;flex-wrap:wrap;">
            <a href="{{ route('admin.banners.index') }}" class="adm-btn adm-btn-sm {{ $activePlacement === '' ? 'adm-btn-primary' : 'adm-btn-light' }}">All</a>
            @foreach($placements as $key => $label)
                <a href="{{ route('admin.banners.index', ['placement' => $key]) }}" class="adm-btn adm-btn-sm {{ $activePlacement === $key ? 'adm-btn-primary' : 'adm-btn-light' }}">{{ $label }}</a>
            @endforeach
        </div>
        <a href="{{ route('admin.banners.create') }}" class="adm-btn adm-btn-primary">+ Add Banner</a>
    </div>

    <div class="adm-table-wrap">
        <table class="adm-table adm-mobile-cards">
            <thead>
                <tr>
                    <th>Preview &amp; Title</th>
                    <th>Section Placement</th>
                    <th>Link URL</th>
                    <th>Order</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($banners as $banner)
                    <tr>
                        <td class="no-label">
                            <div style="display:flex;align-items:center;gap:12px;">
                                <img src="{{ $banner->desktop_image_url }}" alt="" style="width:74px;height:48px;border-radius:8px;object-fit:cover;">
                                <div>
                                    <div style="font-weight:700;">{{ $banner->title }}</div>
                                    <div style="font-size:11.5px;color:#64748b;">{{ $banner->subtitle }}</div>
                                </div>
                            </div>
                        </td>
                        <td data-label="Section"><span class="adm-badge badge-purple">{{ $placements[$banner->placement] ?? $banner->placement }}</span></td>
                        <td data-label="Link"><code>{{ $banner->link_url }}</code></td>
                        <td data-label="Order">{{ $banner->sort_order }}</td>
                        <td data-label="Status"><span class="adm-badge {{ $banner->is_active ? 'badge-green' : 'badge-slate' }}">{{ $banner->is_active ? 'Live' : 'Hidden' }}</span></td>
                        <td data-label="">
                            <div style="display:flex;gap:6px;">
                                <a href="{{ route('admin.banners.edit', $banner) }}" class="adm-btn adm-btn-indigo adm-btn-sm">Edit</a>
                                <form action="{{ route('admin.banners.destroy', $banner) }}" method="POST" onsubmit="return confirm('Delete this banner?')">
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
    <div style="padding:14px 20px;">{{ $banners->links() }}</div>
</div>
@endsection
