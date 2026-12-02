@extends('layouts.admin')

@section('title', 'Support Inbox')
@section('page_title', 'Customer Contact Messages')

@section('content')
<div class="adm-card">
    <div class="adm-card-head"><h2 class="adm-card-title">Support Inquiries</h2></div>
    <div class="adm-table-wrap">
        <table class="adm-table">
            <thead><tr><th>Sender</th><th>Subject &amp; Message</th><th>Status</th><th>Received</th><th>Actions</th></tr></thead>
            <tbody>
                @forelse($messages as $msg)
                    <tr>
                        <td><strong>{{ $msg->name }}</strong><div style="font-size:11.5px;color:#64748b;">{{ $msg->email }}<br>{{ $msg->phone }}</div></td>
                        <td style="max-width:360px;"><strong>{{ $msg->subject }}</strong><div style="font-size:12.5px;color:#475569;margin-top:3px;">{{ $msg->message }}</div></td>
                        <td><span class="adm-badge {{ $msg->status === 'replied' ? 'badge-green' : 'badge-amber' }}">{{ $msg->status }}</span></td>
                        <td>{{ $msg->created_at->format('d M Y') }}</td>
                        <td>
                            <div style="display:flex;gap:6px;">
                                @if($msg->status !== 'replied')
                                    <form action="{{ route('admin.messages.replied', $msg) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="adm-btn adm-btn-primary adm-btn-sm">Mark Replied</button>
                                    </form>
                                @endif
                                <form action="{{ route('admin.messages.destroy', $msg) }}" method="POST" onsubmit="return confirm('Delete message?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="adm-btn adm-btn-danger adm-btn-sm">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" style="text-align:center;color:#64748b;padding:24px;">Inbox is clean!</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
