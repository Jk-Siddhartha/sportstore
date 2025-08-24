@extends('admin.layouts.app')

@section('content')
<div class="p-4 border-2 border-gray-200 border-dashed rounded-lg mt-14">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-2xl font-semibold">Edit Category</h2>
        <a href="{{ route('admin.categories.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700">
            Back
        </a>
    </div>

    <form action="{{ route('admin.categories.update', $category->id) }}" method="POST" enctype="multipart/form-data" class="max-w-4xl mx-auto">
        @csrf
        @method('PUT')
        
        <div class="mb-4">
            <label for="name" class="block mb-2 text-sm font-medium text-gray-900">Category Name *</label>
            <input type="text" id="name" name="name" value="{{ old('name', $category->name) }}" 
                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
            @error('name')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="logo" class="block mb-2 text-sm font-medium text-gray-900">Logo</label>
            @if($category->logo)
                <div class="mb-2">
                    <img src="{{ asset('storage/'.$category->logo) }}" alt="{{ $category->name }}" class="h-20 w-20 object-cover">
                </div>
            @endif
            <input type="file" id="logo" name="logo" 
                class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 focus:outline-none">
            @error('logo')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="status" class="block mb-2 text-sm font-medium text-gray-900">Status *</label>
            <select id="status" name="status" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                <option value="active" {{ old('status', $category->status) == 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ old('status', $category->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
            @error('status')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm w-full sm:w-auto px-5 py-2.5 text-center">
            Update
        </button>
    </form>
</div>
@endsection