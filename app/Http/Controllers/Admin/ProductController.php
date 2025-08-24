<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Brand;
use App\Models\Category;
use App\Models\BulkLog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\IOFactory;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::with(['brand', 'category'])->latest()->paginate(10);
        return view('admin.products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $brands = Brand::where('status', 'active')->get();
        $categories = Category::where('status', 'active')->get();
        return view('admin.products.create', compact('brands', 'categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:products',
            'price' => 'required|numeric|min:0',
            'sellingPrice' => 'required|numeric|min:0',
            'brand_id' => 'required|exists:brands,id',
            'category_id' => 'required|exists:categories,id',
            'image1' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'image2' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'image3' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'image4' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|in:active,inactive',
            'inventory' => 'required|integer|min:0',
        ]);

        $data = $request->except('_token');
        $data['slug'] = Str::slug($request->name);

        // Handle image uploads
        foreach (range(1, 4) as $index) {
            $field = "image{$index}";
            if ($request->hasFile($field)) {
                $data[$field] = $request->file($field)->store("products/{$field}", 'public');
            }
        }

        Product::create($data);

        return redirect()->route('admin.products.index')
            ->with('success', 'Product created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        return view('admin.products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        $brands = Brand::where('status', 'active')->get();
        $categories = Category::where('status', 'active')->get();
        return view('admin.products.edit', compact('product', 'brands', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:products,name,'.$product->id,
            'price' => 'required|numeric|min:0',
            'sellingPrice' => 'required|numeric|min:0',
            'brand_id' => 'required|exists:brands,id',
            'category_id' => 'required|exists:categories,id',
            'image1' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'image2' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'image3' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'image4' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|in:active,inactive',
            'inventory' => 'required|integer|min:0',
        ]);

        $data = $request->except(['_token', '_method']);

        // Handle image uploads and deletions
        foreach (range(1, 4) as $index) {
            $field = "image{$index}";
            if ($request->hasFile($field)) {
                // Delete old image if exists
                if ($product->$field) {
                    Storage::disk('public')->delete($product->$field);
                }
                $data[$field] = $request->file($field)->store("products/{$field}", 'public');
            }
        }

        $product->update($data);

        return redirect()->route('admin.products.index')
            ->with('success', 'Product updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        // Delete all associated images
        foreach (range(1, 4) as $index) {
            $field = "image{$index}";
            if ($product->$field) {
                Storage::disk('public')->delete($product->$field);
            }
        }
        
        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Product deleted successfully.');
    }


    private function uploadImage($imageFiles, $imageName, $field)
{
    try {
        // Check if $imageFiles is an array of files
        if (is_array($imageFiles)) {
            // Find the specific image file that matches the $imageName
            foreach ($imageFiles as $imageFile) {
                if ($imageFile->getClientOriginalName() === $imageName) {
                    $extension = $imageFile->getClientOriginalExtension();
                    $filename = uniqid() . '.' . $extension;
                    
                    $path = $imageFile->storeAs("products/{$field}", $filename, 'public');
                    
                    return $path;
                }
            }
        } 
        // If it's a single file object
        elseif ($imageFiles instanceof \Illuminate\Http\UploadedFile) {
            if ($imageFiles->getClientOriginalName() === $imageName) {
                $extension = $imageFiles->getClientOriginalExtension();
                $filename = uniqid() . '.' . $extension;
                
                $path = $imageFiles->storeAs("products/{$field}", $filename, 'public');
                
                return $path;
            }
        }
        
        return null; // Return null if no matching image found
    } catch (\Exception $e) {
        return null;
    }
}

    public function bulkUpdate(Request $request)
    {
        // Validate the request
        $request->validate([
            'excel_file' => 'required|file|mimes:xlsx',
            'product_images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        try {
            // Load the Excel file
            $file = $request->file('excel_file');
            $spreadsheet = IOFactory::load($file->getRealPath());
            $worksheet = $spreadsheet->getActiveSheet();
            $rows = $worksheet->toArray();

            // Check if file has data
            if (count($rows) <= 1) {
                return back()->with('error', 'The Excel file is empty.');
            }

            // Validate headers
            $headers = $rows[0];
            $expectedHeaders = [
                'name', 'brand', 'category', 'price', 'selling price', 
                'inventory', 'image 1', 'image 2', 'image 3', 'image 4'
            ];

            if ($headers !== $expectedHeaders) {
                return back()->with('error', 'Invalid Excel format. Please use the provided template.');
            }

            // Remove header row
            array_shift($rows);
            
            $processed = 0;
            $totalErrors = [];
            $successCount = 0;
            $successData = [];
            // Process each row
            foreach ($rows as $index => $row) {
                if(!empty($row)){
                    $processed++;
                    $errors = [];
                    $row = array_map('trim', $row);
                    
                    try {
                        if ($row[0] == "") {
                            $errors[] = "Column 1: Product name is required";
                        }
    
                        if ($row[1] == "") {
                            $errors[] = "Column 2: Brand is required";
                        }else{
                            $brand = Brand::where('name', $row[1])->first();
                            if (!$brand) {
                                $errors[] = "Column 2: Brand '$row[1]' does not exist";
                            }
                        }
    
                        if ($row[2] == "") {
                            $errors[] = "Column 3: Category is required";
                        }else{
                            $category = Category::where('name', $row[2])->first();
                            if (!$category) {
                                $errors[] = "Column 3: Category '$row[2]' does not exist";
                            }
                        }
    
                        if ($row[3] == "") {
                            $errors[] = "Column 4: Price is required";
                        }
    
                        if (!is_numeric($row[3]) || $row[3] < 0) {
                            $errors[] = "Column 5: Price must be a valid number";
                        }
    
                        if ($row[4] == "") {
                            $errors[] = "Column 6: Selling price is required";
                        }
    
                        if (!is_numeric($row[4]) || $row[4] < 0) {
                            $errors[] = "Column 7: Selling price must be a valid number";
                        }
    
                        if ($row[5] == "") {
                            $errors[] = "Column 8: Inventory name is required";
                        }
    
                        if (!is_numeric($row[5]) || $row[5] < 0) {
                            $errors[] = "Column 9: Inventory must be a valid number";
                        }
    
                        if ($row[6] != "") {
                            $imageName = $row[6];
                            $allowedExtensions = ['jpg', 'png', 'jpeg'];
                            $extension = strtolower(pathinfo($imageName, PATHINFO_EXTENSION));
                            if (!in_array($extension, $allowedExtensions)) {
                                $errors[] = "Column 1: Invalid image extension for '$imageName'. Allowed: jpg, png, jpeg";
                            }
                        }
    
                        if ($row[7] != "") {
                            $imageName = $row[7];
                            $allowedExtensions = ['jpg', 'png', 'jpeg'];
                            $extension = strtolower(pathinfo($imageName, PATHINFO_EXTENSION));
                            if (!in_array($extension, $allowedExtensions)) {
                                $errors[] = "Column 1: Invalid image extension for '$imageName'. Allowed: jpg, png, jpeg";
                            }
                        }
    
                        if ($row[8] != "") {
                            $imageName = $row[8];
                            $allowedExtensions = ['jpg', 'png', 'jpeg'];
                            $extension = strtolower(pathinfo($imageName, PATHINFO_EXTENSION));
                            if (!in_array($extension, $allowedExtensions)) {
                                $errors[] = "Column 1: Invalid image extension for '$imageName'. Allowed: jpg, png, jpeg";
                            }
                        }
    
                        if ($row[9] != "") {
                            $imageName = $row[9];
                            $allowedExtensions = ['jpg', 'png', 'jpeg'];
                            $extension = strtolower(pathinfo($imageName, PATHINFO_EXTENSION));
                            if (!in_array($extension, $allowedExtensions)) {
                                $errors[] = "Column 1: Invalid image extension for '$imageName'. Allowed: jpg, png, jpeg";
                            }
                        }
    
                        if (!empty($errors)) {
                            $totalErrors['Row ' . $index + 1] = $errors;
                            continue;
                        }
    
                        // Prepare product data
                        $productData = [
                            'name' => $row[0],
                            'slug' => Str::slug($row[0]),
                            'price' => $row[3],
                            'sellingPrice' => $row[4],
                            'image1' => $this->uploadImage($request->file('product_images'), $row[6], 'image1'),
                            'image2' => $this->uploadImage($request->file('product_images'), $row[7], 'image2'),
                            'image3' => $this->uploadImage($request->file('product_images'), $row[8], 'image3'),
                            'image4' => $this->uploadImage($request->file('product_images'), $row[9], 'image4'),
                            'brand_id' => $brand['id'],
                            'category_id' => $category['id'],
                            'inventory' => (int)$row[5],
                        ];
    
                        $product = Product::create($productData);
                        if($product){
                            $successCount++;
                            $successData[] = $productData;
                        }
                    } catch (\Exception $e) {
                        $totalErrors['Row ' . $index + 1] =$e->getMessage();
                    }
                }
            }

            $bulkLog = BulkLog::create([
                'section' => 'bulk_product_upload',
                'input' => json_encode($rows),
                'result' => json_encode(['processed' => $processed, 'success' => $successCount, 'failed' => count($totalErrors), 'errors' => $totalErrors, 'success_data' => $successData])
            ]);

            // Prepare response message
            $message = "Successfully processed $processed products, you can check the logs in the Bulk Logs Section";
            return back()->with('success', $message);

        } catch (\Exception $e) {
            return back()->with('error', 'Error processing file: ' . $e->getMessage());
        }
    }

    public function bulkLogs(Request $request)
    {
        $logs = BulkLog::all();
        return view('admin.pages.bulk_logs', compact('logs'));
    }

    public function getLogDetails(Request $request, $id)
    {
        $log = BulkLog::findOrFail($id);
        $result = json_decode($log->result, true);

        $html = view('admin.pages.bulk-log-details', [
            'log' => $log,
            'result' => $result
        ])->render();

        return response()->json(['html' => $html]);
    }

}