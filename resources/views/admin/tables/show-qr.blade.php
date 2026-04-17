@extends('layouts.app')

@section('title', 'QR Code - Table ' . $table->table_number)
@section('header', 'QR Code for Table ' . $table->table_number)

@section('content')
<div class="py-12">
    <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900 text-center">
                <div class="mb-6">
                    <h2 class="text-2xl font-bold mb-2">Table {{ $table->table_number }}</h2>
                    <p class="text-gray-600">Scan this QR code to access the menu</p>
                </div>
                
                <div class="flex justify-center mb-6">
                    <div class="p-4 bg-white border rounded-lg shadow-lg">
                        {!! $qrCode !!}
                    </div>
                </div>
                
                <div class="mb-6 p-4 bg-gray-50 rounded-lg">
                    <p class="text-sm text-gray-600 mb-2">Or use this URL:</p>
                    <div class="flex gap-2">
                        <input type="text" value="{{ $url }}" readonly 
                               class="flex-1 text-xs border rounded p-2 bg-white font-mono break-all">
                        <button onclick="copyToClipboard('{{ $url }}')" 
                                class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                            <i class="fas fa-copy"></i> Copy
                        </button>
                    </div>
                </div>
                
                <div class="flex justify-center gap-4">
                    <a href="{{ route('admin.tables.qr.download', $table) }}" 
                       class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 transition">
                        <i class="fas fa-download mr-2"></i>Download QR Code
                    </a>
                    <a href="{{ $url }}" target="_blank" 
                       class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
                        <i class="fas fa-external-link-alt mr-2"></i>Open Menu Page
                    </a>
                    <a href="{{ route('admin.tables.index') }}" 
                       class="bg-gray-600 text-white px-6 py-2 rounded-lg hover:bg-gray-700 transition">
                        <i class="fas fa-arrow-left mr-2"></i>Back to Tables
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(function() {
        alert('URL copied to clipboard!');
    }, function() {
        alert('Failed to copy URL');
    });
}
</script>
@endsection