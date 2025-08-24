<div class="grid grid-cols-2 gap-4 mb-4">
    <div>
        <h4 class="font-semibold">Processed:</h4>
        <p>{{ $result['processed'] ?? 'N/A' }}</p>
    </div>
    <div>
        <h4 class="font-semibold">Successful:</h4>
        <p class="text-green-600">{{ $result['success'] ?? 'N/A' }}</p>
    </div>
    <div>
        <h4 class="font-semibold">Failed:</h4>
        <p class="text-red-600">{{ $result['failed'] ?? 'N/A' }}</p>
    </div>
    <div>
        <h4 class="font-semibold">Date:</h4>
        <p>{{ $log->created_at->format('M d, Y H:i') }}</p>
    </div>
</div>

@if(!empty($result['errors']))
<div class="mb-4">
    <h4 class="font-semibold text-red-600 mb-2">Errors:</h4>
    <div class="bg-red-50 p-4 rounded-lg max-h-60 overflow-y-auto">
        @foreach($result['errors'] as $row => $errors)
        <div class="mb-2">
            <p class="font-medium">{{ $row }}:</p>
            <ul class="list-disc list-inside ml-4">
                @foreach($errors as $error)
                <li class="text-red-700">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endforeach
    </div>
</div>
@endif

@if(!empty($result['success_data']))
<div>
    <h4 class="font-semibold text-green-600 mb-2">Successful Products:</h4>
    <div class="bg-green-50 p-4 rounded-lg max-h-60 overflow-y-auto">
        @foreach($result['success_data'] as $index => $product)
        <div class="mb-3 border-b border-green-200 pb-2 last:border-0">
            <p class="font-medium">{{ $index + 1 }}. {{ $product['name'] }}</p>
            <p class="text-sm">Price: ${{ number_format($product['price'], 2) }}</p>
            <p class="text-sm">Selling Price: ${{ number_format($product['sellingPrice'], 2) }}</p>
        </div>
        @endforeach
    </div>
</div>
@endif