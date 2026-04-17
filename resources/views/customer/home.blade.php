@extends('customer.layouts.app')

@section('title', 'Welcome - Cafe QR System')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-500 to-purple-600">
    <div class="text-center text-white px-4">
        <div class="mb-8">
            <i class="fas fa-qrcode text-8xl mb-4"></i>
            <h1 class="text-4xl font-bold mb-2">Welcome to Our Cafe</h1>
            <p class="text-xl opacity-90">Scan QR Code on your table to start ordering</p>
        </div>
        
        <div class="mt-12">
            <p class="text-sm opacity-75">
                <i class="fas fa-utensils"></i> Easy ordering &nbsp;|&nbsp;
                <i class="fas fa-credit-card"></i> Multiple payments &nbsp;|&nbsp;
                <i class="fas fa-clock"></i> Fast service
            </p>
        </div>
        
        <div class="mt-8">
            <div class="bg-white rounded-lg p-4 inline-block">
                <p class="text-gray-600 text-sm">Demo QR Code Scanner</p>
                <div id="reader" style="width: 300px; height: 300px;"></div>
                <p class="text-gray-500 text-xs mt-2">Or use the QR code on your table</p>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
    const html5QrCode = new Html5Qrcode("reader");
    const qrCodeSuccessCallback = (decodedText, decodedResult) => {
        if (decodedText) {
            window.location.href = decodedText;
        }
    };
    
    const config = { fps: 10, qrbox: { width: 250, height: 250 } };
    
    html5QrCode.start({ facingMode: "environment" }, config, qrCodeSuccessCallback)
        .catch(err => console.log("Unable to start scanning", err));
</script>
@endpush
@endsection