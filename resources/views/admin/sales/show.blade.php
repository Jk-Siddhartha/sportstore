@extends('admin.layouts.app')

@section('content')
<div class="p-4 border-2 border-gray-200 border-dashed rounded-lg mt-14">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-2xl font-semibold">Sale Details</h2>
        <a href="{{ route('admin.sales.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700">
            Back
        </a>
    </div>

    <div class="max-w-4xl mx-auto bg-white rounded-lg shadow-md p-6">
        <div class="space-y-4">
            <div class="flex justify-between border-b pb-2">
                <span class="font-medium">Product:</span>
                <span>{{ $sale->product->name }}</span>
            </div>
            <div class="flex justify-between border-b pb-2">
                <span class="font-medium">Actual Price:</span>
                <span>${{ number_format($sale->actual_price, 2) }}</span>
            </div>
            <div class="flex justify-between border-b pb-2">
                <span class="font-medium">Quantity:</span>
                <span>{{ $sale->qty }}</span>
            </div>
            <div class="flex justify-between border-b pb-2">
                <span class="font-medium">Subtotal:</span>
                <span>${{ number_format($sale->sub_total, 2) }}</span>
            </div>
            <div class="flex justify-between border-b pb-2">
                <span class="font-medium">Taxes:</span>
                <span>${{ number_format($sale->taxes, 2) }}</span>
            </div>
            <div class="flex justify-between border-b pb-2">
                <span class="font-medium">Total:</span>
                <span class="font-semibold">${{ number_format($sale->sub_total + $sale->taxes, 2) }}</span>
            </div>
            <div class="flex justify-between border-b pb-2">
                <span class="font-medium">Status:</span>
                <span class="px-2 py-1 text-xs rounded-full 
                    @if($sale->status == 'completed') bg-green-100 text-green-800
                    @elseif($sale->status == 'cancelled') bg-red-100 text-red-800
                    @else bg-yellow-100 text-yellow-800
                    @endif">
                    {{ ucfirst($sale->status) }}
                </span>
            </div>
            <div class="flex justify-between border-b pb-2">
                <span class="font-medium">Created At:</span>
                <span>{{ $sale->created_at->format('M d, Y H:i') }}</span>
            </div>
            <div class="flex justify-between border-b pb-2">
                <span class="font-medium">Updated At:</span>
                <span>{{ $sale->updated_at->format('M d, Y H:i') }}</span>
            </div>
        </div>
    </div>
</div>
@endsection