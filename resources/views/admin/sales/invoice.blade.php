<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #{{ $sale->id }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f9fafb;
        }
        
        .invoice-container {
            max-width: 850px;
            margin: 0 auto;
            padding: 2.5rem;
            background: white;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            border-radius: 0.75rem;
        }
        
        .header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 2.5rem;
            padding-bottom: 1.5rem;
            border-bottom: 2px solid #e5e7eb;
        }
        
        .company-info {
            flex: 1;
        }
        
        .invoice-info {
            text-align: right;
        }
        
        .status-badge {
            display: inline-block;
            padding: 0.35rem 1rem;
            border-radius: 9999px;
            font-size: 0.875rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .status-completed {
            background-color: #dcfce7;
            color: #16a34a;
        }
        
        .status-pending {
            background-color: #fef3c7;
            color: #d97706;
        }
        
        .status-cancelled {
            background-color: #fee2e2;
            color: #dc2626;
        }
        
        .client-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin-bottom: 2.5rem;
            padding: 1.75rem;
            background: linear-gradient(to right, #f9fafb, #f3f4f6);
            border-radius: 0.75rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }
        
        .info-card {
            background: white;
            padding: 1.25rem;
            border-radius: 0.5rem;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
        }
        
        .info-card h3 {
            font-size: 1rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: 0.75rem;
            padding-bottom: 0.5rem;
            border-bottom: 1px solid #e5e7eb;
        }
        
        .product-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 2.5rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            border-radius: 0.5rem;
            overflow: hidden;
        }
        
        .product-table thead {
            background: linear-gradient(to right, #4f46e5, #6366f1);
            color: white;
        }
        
        .product-table th {
            padding: 1rem 1.25rem;
            text-align: left;
            font-weight: 600;
            font-size: 0.95rem;
        }
        
        .product-table td {
            padding: 1.25rem;
            border-bottom: 1px solid #f3f4f6;
            background-color: white;
        }
        
        .product-table tr:last-child td {
            border-bottom: none;
        }
        
        .product-image {
            width: 60px;
            height: 60px;
            border-radius: 0.5rem;
            object-fit: cover;
            border: 1px solid #e5e7eb;
        }
        
        .totals-table {
            width: 60%;
            margin-left: auto;
            border-collapse: collapse;
        }
        
        .totals-table tr:last-child {
            border-top: 2px solid #e5e7eb;
            font-weight: 600;
            background-color: #f9fafb;
        }
        
        .totals-table td {
            padding: 0.75rem 1rem;
        }
        
        .totals-table tr:last-child td {
            padding-top: 1rem;
            font-size: 1.1rem;
            color: #4f46e5;
        }
        
        .footer {
            margin-top: 3.5rem;
            padding-top: 2rem;
            border-top: 2px solid #e5e7eb;
            text-align: center;
            color: #6b7280;
            font-size: 0.9rem;
        }
        
        .payment-badge {
            display: inline-block;
            padding: 0.3rem 0.8rem;
            border-radius: 0.375rem;
            font-size: 0.8rem;
            font-weight: 500;
            background-color: #e0e7ff;
            color: #3730a3;
            margin-top: 0.5rem;
        }
        
        @media print {
            body {
                background-color: white;
            }
            
            .invoice-container {
                box-shadow: none;
                padding: 0;
            }
            
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="invoice-container">
        <!-- Header -->
        <div class="header">
            <div class="company-info">
                <h1 class="text-2xl font-bold text-gray-800">Your Company Name</h1>
                <p class="text-gray-600">123 Business Street</p>
                <p class="text-gray-600">Business City, BC 12345</p>
                <p class="text-gray-600">Phone: (123) 456-7890</p>
                <p class="text-gray-600">Email: company@example.com</p>
            </div>
            
            <div class="invoice-info">
                <h2 class="text-3xl font-bold text-blue-600">INVOICE</h2>
                <p class="text-gray-600 mt-2">Invoice #: <span class="font-medium">{{ $sale->id }}</span></p>
                <p class="text-gray-600">Date: <span class="font-medium">{{ $sale->created_at->format('M d, Y') }}</span></p>
                <p class="text-gray-600">Status: 
                    <span class="status-badge status-{{ $sale->status }}">
                        {{ ucfirst($sale->status) }}
                    </span>
                </p>
            </div>
        </div>
        
        <!-- Client Information -->
        @php
            $customerData = json_decode($sale->customer_data, true);
            $billingData = json_decode($sale->billing_data, true);
        @endphp
        
        <div class="client-info">
            <div class="info-card">
                <h3>Bill To:</h3>
                <p class="text-gray-800 font-medium">{{ $customerData['name'] }}</p>
                <p class="text-gray-600">{{ $billingData['address'] }}</p>
                <p class="text-gray-600">{{ $billingData['city'] }}, {{ $billingData['state'] }}, {{ $billingData['pincode'] }}</p>
                <p class="text-gray-600">{{ $billingData['country'] }}</p>
                <p class="text-gray-600 mt-2">{{ $customerData['mobile'] }}</p>
                
                <div class="payment-badge">
                    Payment: {{ str_replace('_', ' ', ucfirst($customerData['payment_mode'])) }}
                </div>
            </div>
            
            <div class="info-card">
                <h3>Shipping To:</h3>
                <p class="text-gray-800 font-medium">{{ $customerData['name'] }}</p>
                <p class="text-gray-600">{{ $billingData['address'] }}</p>
                <p class="text-gray-600">{{ $billingData['city'] }}, {{ $billingData['state'] }}, {{ $billingData['pincode'] }}</p>
                <p class="text-gray-600">{{ $billingData['country'] }}</p>
            </div>
        </div>
        
        <!-- Product Details -->
        <table class="product-table">
            <thead>
                <tr>
                    <th style="width: 45%;">Product</th>
                    <th style="width: 15%;">Price</th>
                    <th style="width: 15%;">Quantity</th>
                    <th style="width: 25%;">Total</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <div class="flex items-center">
                            @if($sale->product->image1)
                            <img src="{{ storage_path('app/public/' . $sale->product->image1) }}" 
                                 alt="{{ $sale->product->name }}" 
                                 class="product-image mr-4">
                            @else
                            <div class="w-16 h-16 rounded-md bg-gray-200 flex items-center justify-center mr-4">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                            @endif
                            <div>
                                <p class="font-semibold text-gray-900 text-lg">{{ $sale->product->name }}</p>
                                <p class="text-sm text-gray-500">SKU: {{ $sale->product->sku ?? 'N/A' }}</p>
                                <p class="text-sm text-gray-500 mt-1">Category: {{ $sale->product->category->name ?? 'N/A' }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="text-gray-900 font-medium">${{ number_format($sale->actual_price, 2) }}</td>
                    <td class="text-gray-900 font-medium">{{ $sale->qty }}</td>
                    <td class="font-semibold text-blue-600 text-lg">${{ number_format($sale->sub_total, 2) }}</td>
                </tr>
            </tbody>
        </table>
        
        <!-- Totals -->
        <table class="totals-table">
            <tr>
                <td>Subtotal:</td>
                <td class="text-right">${{ number_format($sale->sub_total, 2) }}</td>
            </tr>
            <tr>
                <td>Tax ({{ $sale->taxes > 0 ? number_format(($sale->taxes / $sale->sub_total) * 100, 2) : '0' }}%):</td>
                <td class="text-right">${{ number_format($sale->taxes, 2) }}</td>
            </tr>
            <tr>
                <td class="pt-2">Grand Total:</td>
                <td class="text-right pt-2">${{ number_format($sale->sub_total + $sale->taxes, 2) }}</td>
            </tr>
        </table>
        
        <!-- Footer -->
        <div class="footer">
            <p class="text-lg font-medium text-gray-800">Thank you for your business!</p>
            <p class="mt-2">Terms: Payment due within 30 days of invoice date</p>
            <p class="mt-6 text-xs">If you have any questions about this invoice, please contact</p>
            <p class="text-xs">company@example.com or (123) 456-7890</p>
        </div>
    
    </div>
</body>
</html>