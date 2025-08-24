@extends('admin.layouts.app')

@section('content')
<div class="p-4 border-2 border-gray-200 border-dashed rounded-lg mt-14">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-2xl font-semibold">Product Details</h2>
        <a href="{{ route('admin.products.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700">
            Back
        </a>
    </div>

    <div class="max-w-4xl mx-auto bg-white rounded-lg shadow-md p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Product Images -->
            <div class="space-y-4">
                @foreach(range(1, 4) as $index)
                    @php $field = "image{$index}"; @endphp
                    @if($product->$field)
                        <div class="border rounded-lg overflow-hidden">
                            <img src="{{ asset('storage/'.$product->$field) }}" alt="Product Image {{ $index }}" class="w-full h-48 object-cover">
                        </div>
                    @endif
                @endforeach
            </div>

            <!-- Product Details -->
            <div class="space-y-4">
                <h3 class="text-2xl font-semibold">{{ $product->name }}</h3>
                
                <div class="flex items-center space-x-4">
                    <span class="text-gray-500 line-through">${{ number_format($product->price, 2) }}</span>
                    <span class="text-2xl font-bold text-green-600">${{ number_format($product->sellingPrice, 2) }}</span>
                </div>

                <div class="space-y-2">
                    <div class="flex justify-between border-b pb-2">
                        <span class="font-medium">Brand:</span>
                        <span>{{ $product->brand->name }}</span>
                    </div>
                    <div class="flex justify-between border-b pb-2">
                        <span class="font-medium">Category:</span>
                        <span>{{ $product->category->name }}</span>
                    </div>
                    <div class="flex justify-between border-b pb-2">
                        <span class="font-medium">Status:</span>
                        <span class="px-2 py-1 text-xs rounded-full {{ $product->status == 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ ucfirst($product->status) }}
                        </span>
                    </div>
                    <div class="flex justify-between border-b pb-2">
                        <span class="font-medium">Created At:</span>
                        <span>{{ $product->created_at->format('M d, Y') }}</span>
                    </div>
                    <div class="flex justify-between border-b pb-2">
                        <span class="font-medium">Updated At:</span>
                        <span>{{ $product->updated_at->format('M d, Y') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection