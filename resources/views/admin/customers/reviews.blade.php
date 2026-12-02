@extends('layouts.admin')

@section('title', 'Product Reviews')
@section('page_title', 'Customer Reviews Moderation')

@section('content')
<div class="adm-card">
    <div class="adm-card-head"><h2 class="adm-card-title">All Product Reviews</h2></div>
    <div class="adm-table-wrap">
        <table class="adm-table">
            <thead><tr><th>Product</th><th>Reviewer</th><th>Rating</th><th>Comment</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
                @forelse($reviews as $rev)
                    <tr>
                        <td><strong>{{ $rev->product?->name ?? 'Deleted Product' }}</strong></td>
                        <td>{{ $rev->reviewer_name }}</td>
                        <td style="color:#d97706;font-weight:700;">{{ str_repeat('★', $rev->rating) }}</td>
                        <td style="max-width:300px;">{{ $rev->comment }}</td>
                        <td><span class="adm-badge {{ $rev->is_approved ? 'badge-green' : 'badge-amber' }}">{{ $rev->is_approved ? 'Approved' : 'Hidden' }}</span></td>
                        <td>
                            <div style="display:flex;gap:6px;">
                                <form action="{{ route('admin.reviews.toggle', $rev) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="adm-btn adm-btn-light adm-btn-sm">{{ $rev->is_approved ? 'Hide' : 'Approve' }}</button>
                                </form>
                                <form action="{{ route('admin.reviews.destroy', $rev) }}" method="POST" onsubmit="return confirm('Delete review?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="adm-btn adm-btn-danger adm-btn-sm">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" style="text-align:center;color:#64748b;padding:24px;">No reviews yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
