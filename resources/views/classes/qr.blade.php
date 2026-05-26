@extends('layouts.app')
@section('title', 'QR Code — '.$classroom->name)
@section('content')
<div class="page-header">
    <div class="page-title">Class QR Code</div>
    <div class="page-subtitle">{{ $classroom->name }} — students scan to join</div>
</div>

<div class="page-body">
    <div style="max-width:360px;">
        <div class="card" style="text-align:center;padding:40px 24px;">
            <div id="qr" style="display:flex;justify-content:center;margin-bottom:24px;"></div>
            <div class="code-chip" style="font-size:28px;letter-spacing:.18em;margin-bottom:8px;">{{ $classroom->code }}</div>
            <div class="text-sm text-muted">Share this code or let students scan the QR</div>
        </div>
        <a href="{{ route('classes.show', $classroom) }}" class="btn btn-ghost mt-4" style="width:100%;justify-content:center;">← Back to class</a>
    </div>
</div>

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
    const joinUrl = "{{ route('classes.join') }}?code={{ $classroom->code }}";
    new QRCode(document.getElementById('qr'), {
        text: joinUrl,
        width: 220, height: 220,
        colorDark: '#e8e8e8',
        colorLight: '#1a1a1a',
        correctLevel: QRCode.CorrectLevel.H
    });
</script>
@endpush
@endsection
