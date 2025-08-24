@extends('admin.layouts.app')

@section('content')
<div class="p-4 border-2 border-gray-200 border-dashed rounded-lg mt-14">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-2xl font-semibold">Category Details</h2>
        <a href="{{ route('admin.categories.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700">
            Back
        </a>
    </div>

    <div class="max-w-4xl mx-auto bg-white rounded-lg shadow-md p-6">
        <div class="mb-4">
            @if($category->logo)
                <img src="{{ asset('storage/'.$category->logo) }}" alt="{{ $category->name }}" class="h-32 w-32 object-cover mx-auto">
            @endif
        </div>
        
        <div class="mb-4">
            <h3 class="text-xl font-semibold text-center">{{ $category->name }}</h3>
        </div>

        <div class="space-y-4">
            <div class="flex justify-between border-b pb-2">
                <span class="font-medium">Slug:</span>
                <span>{{ $category->slug }}</span>
            </div>
            <div class="flex justify-between border-b pb-2">
                <span class="font-medium">Status:</span>
                <span class="px-2 py-1 text-xs rounded-full {{ $category->status == 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                    {{ ucfirst($category->status) }}
                </span>
            </div>
            <div class="flex justify-between border-b pb-2">
                <span class="font-medium">Created At:</span>
                <span>{{ $category->created_at->format('M d, Y') }}</span>
            </div>
            <div class="flex justify-between border-b pb-2">
                <span class="font-medium">Updated At:</span>
                <span>{{ $category->updated_at->format('M d, Y') }}</span>
            </div>
        </div>
    </div>
</div>
@endsection