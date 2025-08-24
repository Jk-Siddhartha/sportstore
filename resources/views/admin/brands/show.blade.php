@extends('admin.layouts.app')

@section('content')
<div class="p-4 border-2 border-gray-200 border-dashed rounded-lg">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-2xl font-semibold">Brand Details</h2>
        <a href="{{ route('admin.brands.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700">
            Back
        </a>
    </div>

    <div class="max-w-lg mx-auto bg-white rounded-lg shadow-md p-6">
        <div class="mb-4">
            @if($brand->logo)
                <img src="{{ asset('storage/'.$brand->logo) }}" alt="{{ $brand->name }}" class="h-32 w-32 object-cover mx-auto">
            @endif
        </div>
        
        <div class="mb-4">
            <h3 class="text-xl font-semibold text-center">{{ $brand->name }}</h3>
        </div>

        <div class="space-y-4">
            <div class="flex justify-between border-b pb-2">
                <span class="font-medium">Slug:</span>
                <span>{{ $brand->slug }}</span>
            </div>
            <div class="flex justify-between border-b pb-2">
                <span class="font-medium">Status:</span>
                <span class="px-2 py-1 text-xs rounded-full {{ $brand->status == 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                    {{ ucfirst($brand->status) }}
                </span>
            </div>
            <div class="flex justify-between border-b pb-2">
                <span class="font-medium">Created At:</span>
                <span>{{ $brand->created_at->format('M d, Y') }}</span>
            </div>
            <div class="flex justify-between border-b pb-2">
                <span class="font-medium">Updated At:</span>
                <span>{{ $brand->updated_at->format('M d, Y') }}</span>
            </div>
        </div>
    </div>
</div>
@endsection