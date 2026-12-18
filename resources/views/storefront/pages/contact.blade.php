@extends('layouts.storefront')

@section('title', 'Contact Customer Support — Pantaloons')

@section('content')
<div class="ptl-container" style="padding:28px 24px 70px;max-width:920px;">
    <h1 style="font-family:var(--font-serif);font-size:30px;font-weight:500;margin:0 0 8px;">Customer Support</h1>
    <p style="color:#666;margin:0 0 26px;">We’re here 7 days a week ({{ $siteSettings['support_hours'] ?? '10am to 10pm' }}) to help with orders, returns, Greencard &amp; styling.</p>

    <div style="display:grid;grid-template-columns:1.25fr 0.75fr;gap:28px;">
        <form action="{{ route('pages.contact.submit') }}" method="POST" style="border:1px solid #e6e6e6;border-radius:14px;padding:24px;background:#fff;">
            @csrf
            <div style="margin-bottom:12px;">
                <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:4px;">Your Name *</label>
                <input type="text" name="name" required style="width:100%;border:1px solid #d5d5d5;border-radius:8px;padding:10px 12px;">
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:12px;">
                <div>
                    <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:4px;">Email *</label>
                    <input type="email" name="email" required style="width:100%;border:1px solid #d5d5d5;border-radius:8px;padding:10px 12px;">
                </div>
                <div>
                    <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:4px;">Phone</label>
                    <input type="tel" name="phone" style="width:100%;border:1px solid #d5d5d5;border-radius:8px;padding:10px 12px;">
                </div>
            </div>
            <div style="margin-bottom:12px;">
                <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:4px;">Subject *</label>
                <input type="text" name="subject" required style="width:100%;border:1px solid #d5d5d5;border-radius:8px;padding:10px 12px;">
            </div>
            <div style="margin-bottom:16px;">
                <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:4px;">Message *</label>
                <textarea name="message" rows="4" required style="width:100%;border:1px solid #d5d5d5;border-radius:8px;padding:10px 12px;"></textarea>
            </div>
            <button type="submit" class="ptl-btn-pill">SEND MESSAGE</button>
        </form>

        <div style="background:var(--ptl-teal-tint);border-radius:14px;padding:24px;height:fit-content;">
            <h3 style="font-family:var(--font-serif);font-size:20px;margin:0 0 12px;">Reach Pantaloons Care</h3>
            <p style="font-size:13.5px;margin:0 0 10px;"><strong>Toll Free:</strong> {{ $siteSettings['support_phone'] ?? '1800-103-7527' }}</p>
            <p style="font-size:13.5px;margin:0 0 10px;"><strong>Timings:</strong> {{ $siteSettings['support_hours'] ?? '10am to 10pm' }}</p>
            <p style="font-size:13.5px;margin:0 0 10px;"><strong>Email:</strong> {{ $siteSettings['support_email'] ?? 'customercare@abfrl.adityabirla.com' }}</p>
            @if(($siteSettings['whatsapp_enabled'] ?? '1') === '1' && !empty($siteSettings['whatsapp_number']))
                @php $waDigitsContact = preg_replace('/[^0-9]/', '', $siteSettings['whatsapp_number']); @endphp
                <p style="font-size:13.5px;margin:0;"><strong>WhatsApp:</strong> <a href="https://wa.me/{{ $waDigitsContact }}" target="_blank" style="color:var(--ptl-teal-dark);font-weight:700;">+{{ $waDigitsContact }}</a></p>
            @endif
        </div>
    </div>
</div>
@endsection
