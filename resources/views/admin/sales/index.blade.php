@extends('admin.layouts.app')

@section('content')
<div class="p-4 border-2 border-gray-200 border-dashed rounded-lg mt-14">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-2xl font-semibold">Sales</h2>
        <a href="{{ route('admin.sales.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
            Add New Sale
        </a>
    </div>

    @if(session('success'))
        <div class="p-4 mb-4 text-sm text-green-700 bg-green-100 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="p-4 mb-4 text-sm text-red-700 bg-red-100 rounded-lg">
            {{ session('error') }}
        </div>
    @endif

    <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
        <table class="w-full text-sm text-left text-gray-500">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                <tr>
                    <th scope="col" class="px-6 py-3">ID</th>
                    <th scope="col" class="px-6 py-3">Product</th>
                    <th scope="col" class="px-6 py-3">Price</th>
                    <th scope="col" class="px-6 py-3">Qty</th>
                    <th scope="col" class="px-6 py-3">Subtotal</th>
                    <th scope="col" class="px-6 py-3">Taxes</th>
                    <th scope="col" class="px-6 py-3">Status</th>
                    <th scope="col" class="px-6 py-3">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($sales as $sale)
                <tr class="bg-white border-b hover:bg-gray-50">
                    <td class="px-6 py-4">{{ $sale->id }}</td>
                    <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                        {{ $sale->product->name }}
                    </td>
                    <td class="px-6 py-4">${{ number_format($sale->actual_price, 2) }}</td>
                    <td class="px-6 py-4">{{ $sale->qty }}</td>
                    <td class="px-6 py-4">${{ number_format($sale->sub_total, 2) }}</td>
                    <td class="px-6 py-4">${{ number_format($sale->taxes, 2) }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 text-xs rounded-full 
                            @if($sale->status == 'completed') bg-green-100 text-green-800
                            @elseif($sale->status == 'cancelled') bg-red-100 text-red-800
                            @else bg-yellow-100 text-yellow-800
                            @endif">
                            {{ ucfirst($sale->status) }}
                        </span>
                    </td>
                    
                    <td class="py-4 flex justify-center space-x-2">
                        <a href="{{ route('admin.sales.invoice', $sale->id) }}" 
                            class="text-green-600 hover:text-green-900" title="Download Invoice">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                            </svg>
                        </a>
                        <a href="{{ route('admin.sales.edit', $sale->id) }}" class="font-medium text-blue-600 hover:underline mr-2">Edit</a>
                        <form action="{{ route('admin.sales.destroy', $sale->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="font-medium text-red-600 hover:underline" onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $sales->links() }}
    </div>
</div>
@endsection