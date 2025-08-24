<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class SaleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sales = Sale::with('product')->latest()->paginate(10);
        return view('admin.sales.index', compact('sales'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $products = Product::where('status', 'active')->get();
        return view('admin.sales.create', compact('products'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'actual_price' => 'required|numeric|min:0',
            'qty' => 'required|integer|min:1',
            'taxes' => 'required|numeric|min:0',
            'status' => 'required|in:pending,completed,cancelled',
            'customer_name' => 'required|string|max:255',
            'customer_mobile' => 'required|string|max:20',
            'payment_mode' => 'required|in:cash,card,bank_transfer,upi,other',
            'billing_address' => 'required|string',
            'billing_city' => 'required|string|max:255',
            'billing_country' => 'required|string|max:255',
            'billing_pincode' => 'required|string|max:20',
            'billing_state' => 'required|string|max:255',
        ]);



        DB::beginTransaction();
        try {
            $product = Product::findOrFail($request->product_id);
            
            // Validate inventory
            if ($request->qty > $product->inventory) {
                throw new \Exception('Quantity exceeds available inventory');
            }

            if ($request->actual_price > $product->sellingPrice) {
                throw new \Exception('Actual price cannot greater than selling price');
            }

            $data = $request->all();

            $customerData = [
                'name' => $request->customer_name,
                'mobile' => $request->customer_mobile,
                'payment_mode' => $request->payment_mode,
            ];

            $billingData = [
                'address' => $request->billing_address,
                'city' => $request->billing_city,
                'state' => $request->billing_state,
                'country' => $request->billing_country,
                'pincode' => $request->billing_pincode,
            ];

            // Create the sale
            $sale = Sale::create([
                'product_id' => $request->product_id,
                'actual_price' => $request->actual_price,
                'qty' => $request->qty,
                'sub_total' => $request->actual_price * $request->qty,
                'taxes' => $request->taxes,
                'status' => $request->status,
                'billing_data' => json_encode($billingData),
                'customer_data' => json_encode($customerData)
            ]);
            
            // Update inventory if sale is completed
            if ($request->status === 'completed') {
                $product->decrement('inventory', $request->qty);
            }
            
            DB::commit();
            
            return redirect()->route('admin.sales.index')
                ->with('success', 'Sale created successfully.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to create sale: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Sale $sale)
    {
        return view('admin.sales.show', compact('sale'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Sale $sale)
    {
        $products = Product::where('status', 'active')->get();
        return view('admin.sales.edit', compact('sale', 'products'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Sale $sale)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'actual_price' => 'required|numeric|min:0',
            'qty' => 'required|integer|min:1',
            'taxes' => 'required|numeric|min:0',
            'status' => 'required|in:pending,completed,cancelled',
            'customer_name' => 'required|string|max:255',
            'customer_mobile' => 'required|string|max:20',
            'payment_mode' => 'required|in:cash,card,bank_transfer,upi,other',
            'billing_address' => 'required|string',
            'billing_city' => 'required|string|max:255',
            'billing_country' => 'required|string|max:255',
            'billing_pincode' => 'required|string|max:20',
            'billing_state' => 'required|string|max:255',
        ]);

        DB::beginTransaction();
        try {
            $product = Product::findOrFail($request->product_id);
            
            // Calculate inventory difference
            $inventoryChange = 0;
            if ($sale->status === 'completed') {
                $inventoryChange += $sale->qty; // Return original quantity
            }
            if ($request->status === 'completed') {
                $inventoryChange -= $request->qty; // Deduct new quantity
            }
            
            // Validate inventory for new quantity
            if ($request->status === 'completed' && 
                ($product->inventory + ($sale->status === 'completed' ? $sale->qty : 0)) < $request->qty) {
                throw new \Exception('Quantity exceeds available inventory');
            }

            if ($request->actual_price > $product->sellingPrice) {
                throw new \Exception('Actual price cannot be greater than selling price');
            }

            // Prepare customer and billing data
            $customerData = [
                'name' => $request->customer_name,
                'mobile' => $request->customer_mobile,
                'payment_mode' => $request->payment_mode,
            ];

            $billingData = [
                'address' => $request->billing_address,
                'city' => $request->billing_city,
                'state' => $request->billing_state,
                'country' => $request->billing_country,
                'pincode' => $request->billing_pincode,
            ];

            // Update the sale
            $sale->update([
                'product_id' => $request->product_id,
                'actual_price' => $request->actual_price,
                'qty' => $request->qty,
                'sub_total' => $request->actual_price * $request->qty,
                'taxes' => $request->taxes,
                'status' => $request->status,
                'billing_data' => json_encode($billingData),
                'customer_data' => json_encode($customerData)
            ]);
            
            // Update inventory if status changed
            if ($inventoryChange != 0) {
                $product->increment('inventory', $inventoryChange);
            }
            
            DB::commit();
            
            return redirect()->route('admin.sales.index')
                ->with('success', 'Sale updated successfully.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to update sale: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Sale $sale)
    {
        DB::beginTransaction();
        try {
            // Return inventory if sale was completed
            if ($sale->status === 'completed') {
                $product = Product::find($sale->product_id);
                if ($product) {
                    $product->increment('inventory', $sale->qty);
                }
            }
            
            $sale->delete();
            
            DB::commit();
            
            return redirect()->route('admin.sales.index')
                ->with('success', 'Sale deleted successfully.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to delete sale: ' . $e->getMessage());
        }
    }

    public function invoice(Sale $sale)
    {
        // Load the invoice view and pass the sale data
        $pdf = PDF::loadView('admin.sales.invoice', compact('sale'));
        
        // Set paper size and orientation
        $pdf->setPaper('A4', 'portrait');
        
        // Download the PDF with a filename
        return $pdf->download('invoice-' . $sale->id . '.pdf');
    }
}