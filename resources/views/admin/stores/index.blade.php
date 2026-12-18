@extends('layouts.admin')

@section('title', 'Stores')
@section('page_title', 'Pantaloons Retail Stores & Instore Pickup')

@section('content')
<div class="adm-card">
    <div class="adm-card-head">
        <h2 class="adm-card-title">Store Directory</h2>
        <a href="{{ route('admin.stores.create') }}" class="adm-btn adm-btn-primary">+ Add Store</a>
    </div>
    <div class="adm-table-wrap">
        <table class="adm-table adm-mobile-cards">
            <thead>
                <tr><th>Store Name</th><th>City / State</th><th>Pincode</th><th>Phone</th><th>Timings</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @foreach($stores as $store)
                    <tr>
                        <td class="no-label"><strong>{{ $store->name }}</strong><div style="font-size:11.5px;color:#64748b;">{{ $store->address }}</div></td>
                        <td data-label="Location">{{ $store->city }}, {{ $store->state }}</td>
                        <td data-label="Pincode"><code>{{ $store->pincode }}</code></td>
                        <td data-label="Phone">{{ $store->phone ?: '—' }}</td>
                        <td data-label="Timings">{{ $store->timings }}</td>
                        <td data-label="">
                            <div style="display:flex;gap:6px;">
                                <a href="{{ route('admin.stores.edit', $store) }}" class="adm-btn adm-btn-indigo adm-btn-sm">Edit</a>
                                <form action="{{ route('admin.stores.destroy', $store) }}" method="POST" onsubmit="return confirm('Remove store?')">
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
</div>
@endsection
