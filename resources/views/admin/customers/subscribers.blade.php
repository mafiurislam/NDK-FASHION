@extends('layouts.admin')

@section('title', 'Newsletter Subscribers')
@section('page_title', 'Newsletter Subscribers')

@section('content')
<div class="adm-card">
    <div class="adm-card-head"><h2 class="adm-card-title">Subscribed Emails ({{ $subscribers->total() }})</h2></div>
    <div class="adm-table-wrap">
        <table class="adm-table">
            <thead><tr><th>Email Address</th><th>Subscribed On</th><th>Action</th></tr></thead>
            <tbody>
                @forelse($subscribers as $sub)
                    <tr>
                        <td><strong>{{ $sub->email }}</strong></td>
                        <td>{{ $sub->created_at->format('d M Y, h:i A') }}</td>
                        <td>
                            <form action="{{ route('admin.subscribers.destroy', $sub) }}" method="POST" onsubmit="return confirm('Remove subscriber?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="adm-btn adm-btn-danger adm-btn-sm">Remove</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" style="text-align:center;color:#64748b;padding:24px;">No subscribers yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
