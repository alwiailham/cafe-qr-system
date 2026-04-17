@extends('layouts.app')

@section('title', 'Edit Table')
@section('header', 'Edit Table')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <form method="POST" action="{{ route('admin.tables.update', $table) }}">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-4">
                        <label for="table_number" class="block text-sm font-medium text-gray-700">Table Number</label>
                        <input type="text" name="table_number" id="table_number" value="{{ old('table_number', $table->table_number) }}" 
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" 
                               placeholder="e.g., 1, 2, 3, or A1, B2" required>
                        @error('table_number')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div class="mb-4">
                        <label for="capacity" class="block text-sm font-medium text-gray-700">Capacity (Number of People)</label>
                        <input type="number" name="capacity" id="capacity" value="{{ old('capacity', $table->capacity) }}" 
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" 
                               min="1" max="20" required>
                        @error('capacity')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div class="mb-4">
                        <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
                        <select name="status" id="status" 
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="available" {{ old('status', $table->status) == 'available' ? 'selected' : '' }}>Available</option>
                            <option value="occupied" {{ old('status', $table->status) == 'occupied' ? 'selected' : '' }}>Occupied</option>
                        </select>
                        @error('status')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">QR Code Token</label>
                        <div class="mt-1 p-2 bg-gray-50 rounded border text-sm font-mono break-all">
                            {{ $table->qr_code_token }}
                        </div>
                        <p class="mt-1 text-xs text-gray-500">Token is auto-generated and cannot be edited</p>
                    </div>
                    
                    <div class="flex justify-end gap-4">
                        <a href="{{ route('admin.tables.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600">
                            Cancel
                        </a>
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                            Update Table
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection