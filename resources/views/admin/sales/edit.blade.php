@extends('admin.layouts.app')

@section('styles')
<style>
.dropdown-option.selected {
    background-color: #3b82f6;
    color: white;
}
</style>
@endsection

@section('content')
<div class="p-4 border-2 border-gray-200 border-dashed rounded-lg mt-14">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-2xl font-semibold">Edit Sale</h2>
        <a href="{{ route('admin.sales.index') }}"
            class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700">
            Back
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

    <form action="{{ route('admin.sales.update', $sale->id) }}" method="POST" class="max-w-6xl mx-auto">
        @csrf
        @method('PUT')

        <!-- Product Information Section -->
        <div class="col-span-1 md:col-span-2">
            <h3 class="text-lg font-medium mb-4 border-b pb-2">Product Information</h3>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="mb-4">
                <label for="product_id" class="block mb-2 text-sm font-medium text-gray-900">Product *</label>
                
                <!-- Hidden select for form submission -->
                <select id="product_id" name="product_id" required class="hidden">
                    <option value="">Select Product</option>
                    @foreach($products as $product)
                    <option value="{{ $product->id }}" {{ old('product_id', $sale->product_id) == $product->id ? 'selected' : '' }}
                        data-image="{{ asset('storage/' . ($product->image1 ?? ($product->image2 ?? ($product->image3 ?? $product->image4)))) }}"
                        data-price="{{ number_format($product->sellingPrice, 2) }}">
                        {{ $product->name }} (${{ number_format($product->sellingPrice, 2) }})
                    </option>
                    @endforeach
                </select>

                <!-- Custom dropdown -->
                <div class="relative">
                    <button type="button" id="custom-dropdown-toggle"
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 text-left flex items-center justify-between">
                        <span id="selected-option-text">
                            @if($sale->product)
                                <div class="flex items-center space-x-3">
                                    <img src="{{ asset('storage/' . ($sale->product->image1 ?? ($sale->product->image2 ?? ($sale->product->image3 ?? $sale->product->image4)))) }}" 
                                         alt="{{ $sale->product->name }}" class="w-6 h-6 rounded object-cover">
                                    <span>{{ $sale->product->name }} (${{ number_format($sale->product->sellingPrice, 2) }})</span>
                                </div>
                            @else
                                Select Product
                            @endif
                        </span>
                        <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7">
                            </path>
                        </svg>
                    </button>

                    <div id="custom-dropdown-menu"
                        class="absolute z-10 hidden w-full bg-white border border-gray-300 rounded-lg mt-1 max-h-60 overflow-y-auto">
                        @foreach($products as $product)
                        <div class="dropdown-option cursor-pointer p-3 hover:bg-gray-100 flex items-center space-x-3 {{ old('product_id', $sale->product_id) == $product->id ? 'selected' : '' }}"
                            data-value="{{ $product->id }}">
                            <img src="{{ asset('storage/' . ($product->image1 ?? ($product->image2 ?? ($product->image3 ?? $product->image4)))) }}"
                                alt="{{ $product->name }}" class="w-8 h-8 rounded object-cover">
                            <div>
                                <div class="text-sm font-medium">{{ $product->name }}</div>
                                <div class="text-xs text-gray-500">${{ number_format($product->sellingPrice, 2) }}</div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                @error('product_id')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="actual_price" class="block mb-2 text-sm font-medium text-gray-900">Actual Price *</label>
                <input type="number" step="0.01" id="actual_price" name="actual_price" value="{{ old('actual_price', $sale->actual_price) }}"
                    required
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                @error('actual_price')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            
            <div class="mb-4">
                <label for="qty" class="block mb-2 text-sm font-medium text-gray-900">Quantity *</label>
                <input type="number" id="qty" name="qty" value="{{ old('qty', $sale->qty) }}" min="1" required
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                @error('qty')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="taxes" class="block mb-2 text-sm font-medium text-gray-900">Taxes *</label>
                <input type="number" step="0.01" id="taxes" name="taxes" value="{{ old('taxes', $sale->taxes) }}" min="0" required
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                @error('taxes')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="status" class="block mb-2 text-sm font-medium text-gray-900">Status *</label>
                <select id="status" name="status" required
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                    <option value="pending" {{ old('status', $sale->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="completed" {{ old('status', $sale->status) == 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="cancelled" {{ old('status', $sale->status) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
                @error('status')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>
        
        <!-- Customer Information Section -->
        <div class="col-span-1 md:col-span-2 mt-6">
            <h3 class="text-lg font-medium mb-4 border-b pb-2">Customer Information</h3>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @php
                $customerData = $sale->customer_data ? json_decode($sale->customer_data, true) : [];
                $customerName = old('customer_name', $customerData['name'] ?? '');
                $customerMobile = old('customer_mobile', $customerData['mobile'] ?? '');
                $paymentMode = old('payment_mode', $customerData['payment_mode'] ?? '');
            @endphp
            
            <div class="mb-4">
                <label for="customer_name" class="block mb-2 text-sm font-medium text-gray-900">Customer Name *</label>
                <input type="text" id="customer_name" name="customer_name" value="{{ $customerName }}" required
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                @error('customer_name')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            
            <div class="mb-4">
                <label for="customer_mobile" class="block mb-2 text-sm font-medium text-gray-900">Customer Mobile *</label>
                <input type="text" id="customer_mobile" name="customer_mobile" value="{{ $customerMobile }}" required
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                @error('customer_mobile')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            
            <div class="mb-4">
                <label for="payment_mode" class="block mb-2 text-sm font-medium text-gray-900">Payment Mode *</label>
                <select id="payment_mode" name="payment_mode" required
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                    <option value="cash" {{ $paymentMode == 'cash' ? 'selected' : '' }}>Cash</option>
                    <option value="card" {{ $paymentMode == 'card' ? 'selected' : '' }}>Card</option>
                    <option value="bank_transfer" {{ $paymentMode == 'bank_transfer' ? 'selected' : '' }}>Bank Transfer</option>
                    <option value="upi" {{ $paymentMode == 'upi' ? 'selected' : '' }}>UPI</option>
                    <option value="other" {{ $paymentMode == 'other' ? 'selected' : '' }}>Other</option>
                </select>
                @error('payment_mode')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>
    
        <!-- Billing Information Section -->
        <div class="col-span-1 md:col-span-2 mt-6">
            <h3 class="text-lg font-medium mb-4 border-b pb-2">Billing Information</h3>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @php
                $billingData = $sale->billing_data ? json_decode($sale->billing_data, true) : [];
                $billingAddress = old('billing_address', $billingData['address'] ?? '');
                $billingCity = old('billing_city', $billingData['city'] ?? '');
                $billingState = old('billing_state', $billingData['state'] ?? '');
                $billingCountry = old('billing_country', $billingData['country'] ?? 'India');
                $billingPincode = old('billing_pincode', $billingData['pincode'] ?? '');
            @endphp
            
            <div class="mb-4">
                <label for="billing_address" class="block mb-2 text-sm font-medium text-gray-900">Billing Address *</label>
                <textarea id="billing_address" name="billing_address" required rows="3"
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">{{ $billingAddress }}</textarea>
                @error('billing_address')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            
            <div class="mb-4">
                <label for="billing_city" class="block mb-2 text-sm font-medium text-gray-900">Billing City *</label>
                <input type="text" id="billing_city" name="billing_city" value="{{ $billingCity }}" required
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                @error('billing_city')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="billing_state" class="block mb-2 text-sm font-medium text-gray-900">Billing State *</label>
                <input type="text" id="billing_state" name="billing_state" value="{{ $billingState }}" required
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                @error('billing_state')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            
            <div class="mb-4">
                <label for="billing_country" class="block mb-2 text-sm font-medium text-gray-900">Billing Country *</label>
                <input type="text" id="billing_country" name="billing_country" value="{{ $billingCountry }}" required
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                @error('billing_country')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            
            <div class="mb-4">
                <label for="billing_pincode" class="block mb-2 text-sm font-medium text-gray-900">Billing Pincode *</label>
                <input type="text" id="billing_pincode" name="billing_pincode" value="{{ $billingPincode }}" required
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                @error('billing_pincode')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <button type="submit"
            class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm w-full sm:w-auto px-5 py-2.5 text-center mt-6">
            Update Sale
        </button>
    </form>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const toggle = document.getElementById('custom-dropdown-toggle');
    const menu = document.getElementById('custom-dropdown-menu');
    const hiddenSelect = document.getElementById('product_id');
    const selectedOptionText = document.getElementById('selected-option-text');
    const actualPriceInput = document.getElementById('actual_price');

    // Toggle dropdown
    toggle.addEventListener('click', function() {
        menu.classList.toggle('hidden');
    });

    // Close dropdown when clicking outside
    document.addEventListener('click', function(event) {
        if (!toggle.contains(event.target) && !menu.contains(event.target)) {
            menu.classList.add('hidden');
        }
    });

    // Handle option selection
    document.querySelectorAll('.dropdown-option').forEach(option => {
        option.addEventListener('click', function() {
            const value = this.getAttribute('data-value');
            const optionText = this.querySelector('div').textContent;
            const img = this.querySelector('img').src;
            const price = hiddenSelect.querySelector(`option[value="${value}"]`).getAttribute('data-price');

            // Update hidden select
            hiddenSelect.value = value;

            // Update displayed selection with image
            selectedOptionText.innerHTML = `
                <div class="flex items-center space-x-3">
                    <img src="${img}" alt="" class="w-6 h-6 rounded object-cover">
                    <span>${optionText}</span>
                </div>
            `;

            // Update actual price
            actualPriceInput.value = price;

            // Update visual selection
            document.querySelectorAll('.dropdown-option').forEach(opt => {
                opt.classList.remove('selected');
            });
            this.classList.add('selected');

            // Close dropdown
            menu.classList.add('hidden');

            // Trigger change event for inventory check
            const event = new Event('change');
            hiddenSelect.dispatchEvent(event);
        });
    });

    // Preselect if there's a previous value
    if (hiddenSelect.value) {
        const selectedOption = hiddenSelect.options[hiddenSelect.selectedIndex];
        const selectedDiv = document.querySelector(`.dropdown-option[data-value="${hiddenSelect.value}"]`);

        if (selectedDiv) {
            const img = selectedDiv.querySelector('img').src;
            const text = selectedDiv.querySelector('div').textContent;

            selectedOptionText.innerHTML = `
                <div class="flex items-center space-x-3">
                    <img src="${img}" alt="" class="w-6 h-6 rounded object-cover">
                    <span>${text}</span>
                </div>
            `;
            selectedDiv.classList.add('selected');
        }
    }

    // Inventory check functionality
    hiddenSelect.addEventListener('change', function() {
        const productId = this.value;
        if (productId) {
            fetch(`/admin/products/${productId}/inventory`)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('available-inventory').textContent = data.inventory;
                });
        } else {
            document.getElementById('available-inventory').textContent = 'N/A';
        }
    });
});
</script>
@endsection