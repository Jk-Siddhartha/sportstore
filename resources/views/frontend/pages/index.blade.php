@extends('frontend.layouts.app')

@section('title', 'Products')

@section('content')
<!-- Hero Section -->
<section class="relative bg-gray-900 text-white py-16">
    <div class="container mx-auto px-4 text-center">
        <h1 class="text-4xl md:text-5xl font-bold mb-4">
            @if(isset($category))
                {{ $category->name }} Products
            @elseif(isset($brand))
                {{ $brand->name }} Products
            @else
                All Products
            @endif
        </h1>
        <p class="text-sm max-w-3xl mx-auto">
            Discover our premium collection of sports equipment and gear
        </p>
        <a href="{{ route('front.index') }}" class="mt-8 inline-block px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition duration-300">
            Back to home
        </a>
    </div>
</section>

<!-- Products Section -->
<section class="py-12 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="flex flex-col md:flex-row gap-8">
            <!-- Filters Sidebar -->
            <div class="md:w-1/4">
                <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                    <h3 class="font-bold text-lg mb-4 border-b pb-2">Categories</h3>
                    <ul class="space-y-2">
                        <li>
                            <a href="{{ route('products.index') }}" 
                               class="text-blue-600 hover:text-blue-800 font-medium block py-1">
                                All Categories
                            </a>
                        </li>
                        @foreach($categories as $cat)
                        <li>
                            <a href="{{ route('products.byCategory', $cat) }}" 
                               class="text-gray-700 hover:text-blue-600 block py-1 {{ isset($category) && $category->id == $cat->id ? 'font-medium text-blue-600' : '' }}">
                                {{ $cat->name }}
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </div>

                <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                    <h3 class="font-bold text-lg mb-4 border-b pb-2">Brands</h3>
                    <ul class="space-y-2">
                        <li>
                            <a href="{{ route('products.index') }}" 
                               class="text-blue-600 hover:text-blue-800 font-medium block py-1">
                                All Brands
                            </a>
                        </li>
                        @foreach($brands as $br)
                        <li>
                            <a href="{{ route('products.byBrand', $br) }}" 
                               class="text-gray-700 hover:text-blue-600 block py-1 {{ isset($brand) && $brand->id == $br->id ? 'font-medium text-blue-600' : '' }}">
                                {{ $br->name }}
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </div>

                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="font-bold text-lg mb-4 border-b pb-2">Filter By Price</h3>
                    <div class="space-y-4">
                        <div>
                            <input type="range" min="0" max="1000" class="w-full" id="priceRange">
                            <div class="flex justify-between text-sm text-gray-600 mt-2">
                                <span>$0</span>
                                <span>$1000</span>
                            </div>
                        </div>
                        <button class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 rounded transition duration-300">
                            Apply Filters
                        </button>
                    </div>
                </div>
            </div>

            <!-- Products Listing -->
            <div class="md:w-3/4">
                <div class="flex flex-col sm:flex-row justify-between items-center mb-6">
                    <p class="text-gray-600 mb-4 sm:mb-0">
                        Showing {{ $products->firstItem() }} - {{ $products->lastItem() }} of {{ $products->total() }} products
                    </p>
                    <div class="flex items-center">
                        <span class="text-gray-600 mr-2">Sort by:</span>
                        <select class="border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option>Newest First</option>
                            <option>Price: Low to High</option>
                            <option>Price: High to Low</option>
                            <option>Highest Rated</option>
                        </select>
                    </div>
                </div>

                @if($products->count() > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($products as $product)
                    <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition duration-300">
                        <div class="relative">
                            <img src="{{ asset('storage/' . ($product->image1 ?? ($product->image2 ?? ($product->image3 ?? $product->image4)))) }}" 
                                 alt="{{ $product->name }}" 
                                 class="w-full h-64 object-contain p-4">
                            @if($product->sale_price)
                            <div class="absolute top-2 right-2 bg-red-600 text-white text-xs font-bold px-2 py-1 rounded-full">SALE</div>
                            @endif
                        </div>
                        <div class="p-4">
                            <div class="flex items-center mb-2">
                                <span class="text-yellow-400">★★★★★</span>
                                <span class="text-gray-600 text-xs ml-1">({{ rand(5, 50) }})</span>
                            </div>
                            <h3 class="font-semibold text-lg mb-1">{{ $product->name }}</h3>
                            <p class="text-gray-600 text-sm mb-2">{{ $product->brand->name }}</p>
                            <div class="flex justify-between items-center">
                                @if($product->sale_price)
                                <span class="font-bold text-lg">${{ number_format($product->sale_price, 2) }}</span>
                                <span class="text-gray-400 text-sm line-through">${{ number_format($product->price, 2) }}</span>
                                @else
                                <span class="font-bold text-lg">${{ number_format($product->price, 2) }}</span>
                                @endif
                            </div>
                            <button class="mt-4 w-full bg-blue-600 hover:bg-blue-700 text-white py-2 rounded transition duration-300">
                                Add to Cart
                            </button>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-8">
                    {{ $products->links() }}
                </div>
                @else
                <div class="bg-white rounded-lg shadow-md p-8 text-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mx-auto text-gray-400 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <h3 class="text-xl font-semibold text-gray-700 mb-2">No products found</h3>
                    <p class="text-gray-600">Try adjusting your filters or browse other categories</p>
                    <a href="{{ route('products.index') }}" class="inline-block mt-4 px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition duration-300">
                        Browse All Products
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>
</section>

<!-- Newsletter Section -->
<section class="py-16 bg-blue-600 text-white">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-3xl font-bold mb-4">Stay Updated</h2>
        <p class="text-sm mb-8 max-w-3xl mx-auto">Subscribe to our newsletter for the latest products, deals, and sports news</p>
        <form class="max-w-md mx-auto flex">
            <input type="email" placeholder="Your email address" 
                   class="flex-grow px-4 py-3 rounded-l-lg focus:outline-none text-gray-900">
            <button type="submit" 
                    class="bg-blue-800 hover:bg-blue-900 px-6 py-3 rounded-r-lg font-medium transition duration-300">
                Subscribe
            </button>
        </form>
    </div>
</section>
@endsection

@section('scripts')
<script>
        document.addEventListener('DOMContentLoaded', function() {
            const filterToggle = document.getElementById('filterToggle');
            const filtersSidebar = document.getElementById('filtersSidebar');
            
            if (filterToggle && filtersSidebar) {
                filterToggle.addEventListener('click', function() {
                    filtersSidebar.classList.toggle('hidden');
                    filtersSidebar.classList.toggle('block');
                });
            }
        });
    </script>
@endsection