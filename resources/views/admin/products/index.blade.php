@extends('admin.layouts.app')

@section('content')
<div class="p-4 border-2 border-gray-200 border-dashed rounded-lg mt-14">
    <div class="flex justify-between items-center mb-4">
        <!-- Left side -->
        <h2 class="text-2xl font-semibold">Products</h2>

        <!-- Right side buttons -->
        <div class="flex space-x-2">
            <a href="{{ asset('storage/products/Product.xlsx') }}"
                class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                Download Sample Sheet
            </a>

            <button type="button" id="bulkUploadButton"
                class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                Bulk Product Upload
            </button>

            <a href="{{ route('admin.products.create') }}"
                class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                Add New Product
            </a>
        </div>
    </div>

    @if(session('success'))
    <div class="p-4 mb-4 text-sm text-green-700 bg-green-100 rounded-lg">
        {{ session('success') }}
    </div>
    @endif

    <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
        <table class="w-full text-sm text-left text-gray-500">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                <tr>
                    <th scope="col" class="px-6 py-3">ID</th>
                    <th scope="col" class="px-6 py-3">Name</th>
                    <th scope="col" class="px-6 py-3">Brand</th>
                    <th scope="col" class="px-6 py-3">Category</th>
                    <th scope="col" class="px-6 py-3">Price</th>
                    <th scope="col" class="px-6 py-3">Inventory</th>
                    <th scope="col" class="px-6 py-3">Status</th>
                    <th scope="col" class="px-6 py-3">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                <tr class="bg-white border-b hover:bg-gray-50">
                    <td class="px-6 py-4">{{ $product->id }}</td>
                    <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                        {{ $product->name }}
                    </td>
                    <td class="px-6 py-4">{{ $product->brand->name }}</td>
                    <td class="px-6 py-4">{{ $product->category->name }}</td>
                    <td class="px-6 py-4">
                        <span class="line-through text-gray-400 mr-2">${{ number_format($product->price, 2) }}</span>
                        <span
                            class="text-green-600 font-semibold">${{ number_format($product->sellingPrice, 2) }}</span>
                    </td>
                    <td class="px-6 py-4">
                        <span
                            class="{{ $product->inventory <= 0 ? 'text-red-600' : ($product->inventory <= 10 ? 'text-yellow-600' : 'text-green-600') }} font-semibold">
                            {{ $product->inventory }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <span
                            class="px-2 py-1 text-xs rounded-full {{ $product->status == 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ ucfirst($product->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <a href="{{ route('admin.products.edit', $product->id) }}"
                            class="font-medium text-blue-600 hover:underline mr-2">Edit</a>
                        <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="font-medium text-red-600 hover:underline"
                                onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $products->links() }}
    </div>

</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('bulkUploadModal');
    const bulkUploadBtn = document.getElementById('bulkUploadButton');
    const closeBtn = document.getElementById('closeModal');
    const cancelBtn = document.getElementById('cancelButton');

    const excelInput = document.getElementById('excel_file');
    const excelFileName = document.getElementById('excel-file-name');
    const imageInput = document.getElementById('product_images');
    const imageCount = document.getElementById('image-count');


    // Open modal
    bulkUploadBtn.addEventListener('click', function() {
        modal.classList.remove('hidden');
        modal.classList.add('flex'); // Add flex to make it visible
    });

    // Close modal events
    function closeModal() {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    closeBtn.addEventListener('click', closeModal);
    cancelBtn.addEventListener('click', closeModal);

    // Close modal if clicked outside
    window.addEventListener('click', function(e) {
        if (e.target === modal) {
            closeModal();
        }
    });

    // Handle Excel file selection
    excelInput.addEventListener('change', function() {
        if (this.files.length > 0) {
            excelFileName.textContent = this.files[0].name;
        } else {
            excelFileName.textContent = '';
        }
    });

    // Handle image files selection
    imageInput.addEventListener('change', function() {
        if (this.files.length > 0) {
            imageCount.textContent = `${this.files.length} image(s) selected`;
        } else {
            imageCount.textContent = 'No images selected';
        }
    });

    // Prevent form submission from closing the modal until complete
    document.getElementById('bulkUploadForm').addEventListener('submit', function(e) {
        // You could add a loading spinner here
        // The modal will close when the page refreshes after submission
    });
});
</script>
@endsection