@extends('frontend.layouts.app')

@section('title', 'Homepage')

@section('content')
<!-- Hero Section -->
<section class="relative bg-gray-900 text-white py-20">
    <div class="container mx-auto px-4 flex flex-col md:flex-row items-center">
        <div class="md:w-1/2 mb-10 md:mb-0">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">Gear Up For Victory</h1>
            <p class="text-xl mb-8 pr-10">Premium sports equipment for champions. Shop the latest gear from top brands.</p>
            <a href="#products" class="bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-8 rounded-lg transition duration-300 inline-block">
                Shop Now Here
            </a>
        </div>
        <div class="md:w-1/2">
            <img src="https://images.unsplash.com/photo-1547347298-4074fc3086f0?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" 
                 alt="Sports Equipment" 
                 class="rounded-lg shadow-2xl">
        </div>
    </div>
</section>

<!-- Featured Categories -->
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl font-bold text-center mb-12">Shop By Category</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            
            @foreach($Categories as $category)
                <a href="{{ route('products.index') .  '/category/' . $category->id }}" class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition duration-300">
                    <img src="{{ asset('storage/' . $category->logo) }}" 
                        alt="Football" 
                        class="w-full h-48 object-contain">
                    <div class="p-4">
                        <h3 class="font-semibold text-lg">Football</h3>
                        <p class="text-gray-600">120+ Products</p>
                    </div>
                </a>
            @endforeach

        </div>
    </div>
</section>

<!-- Top Brands -->
<section class="py-16">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl font-bold text-center mb-12">Top Brands</h2>
        <div class="grid grid-cols-6 md:grid-cols-5 gap-8 items-center">
            @foreach($Brands as $brand)
            <a href="{{ route('products.index') .  '/brand/' . $brand->id }}" class="flex justify-center">
                <img src="{{ asset('storage/' . $brand->logo) }}" alt="{{ $brand->name }}" class="h-16 object-contain opacity-70 hover:opacity-100 transition duration-300">
                </a>
            @endforeach
        </div>
    </div>
</section>

<!-- Featured Products -->
<section id="products" class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl font-bold text-center mb-12">Featured Products</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
            @foreach($Products->take(4) as $product)
            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition duration-300">
                <div class="relative">
                    <img src="{{ asset('storage/' . ($product->image1 ?? ($product->image2 ?? ($product->image3 ?? $product->image4)))) }}" 
                         alt="Football" 
                         class="w-full h-64 object-contain">
                    <div class="absolute top-2 right-2 bg-red-600 text-white text-xs font-bold px-2 py-1 rounded-full">SALE</div>
                </div>
                <div class="p-4">
                    <div class="flex items-center mb-2">
                        <span class="text-yellow-400">★★★★★</span>
                        <span class="text-gray-600 text-xs ml-1">(24)</span>
                    </div>
                    <h3 class="font-semibold text-lg mb-1">Professional Football</h3>
                    <p class="text-gray-600 text-sm mb-2">Nike</p>
                    <div class="flex justify-between items-center">
                        <span class="font-bold text-lg">$49.99</span>
                        <span class="text-gray-400 text-sm line-through">$59.99</span>
                    </div>
                    <button class="mt-4 w-full bg-blue-600 hover:bg-blue-700 text-white py-2 rounded transition duration-300">
                        Add to Cart
                    </button>
                </div>
            </div>
            @endforeach
        </div>
        <div class="text-center mt-10">
            <a href="{{ route('products.index') }}" class="inline-block px-6 py-3 border-2 border-blue-600 text-blue-600 font-medium rounded-lg hover:bg-blue-600 hover:text-white transition duration-300">
                View All Products
            </a>
        </div>
    </div>
</section>

<!-- Testimonials -->
<section class="py-16 bg-gray-900 text-white">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl font-bold text-center mb-12">What Our Customers Say</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Testimonial 1 -->
            <div class="bg-gray-800 rounded-lg p-6">
                <div class="flex items-center mb-4">
                    <img src="https://randomuser.me/api/portraits/men/32.jpg" 
                         alt="John D." 
                         class="w-12 h-12 rounded-full mr-4">
                    <div>
                        <h4 class="font-semibold">John D.</h4>
                        <div class="flex">
                            <span class="text-yellow-400">★★★★★</span>
                        </div>
                    </div>
                </div>
                <p class="text-gray-300">"The football I bought is of exceptional quality. Perfect grip and durability. Will definitely shop here again!"</p>
            </div>
            
            <!-- Testimonial 2 -->
            <div class="bg-gray-800 rounded-lg p-6">
                <div class="flex items-center mb-4">
                    <img src="https://randomuser.me/api/portraits/women/44.jpg" 
                         alt="Sarah K." 
                         class="w-12 h-12 rounded-full mr-4">
                    <div>
                        <h4 class="font-semibold">Sarah K.</h4>
                        <div class="flex">
                            <span class="text-yellow-400">★★★★★</span>
                        </div>
                    </div>
                </div>
                <p class="text-gray-300">"Best tennis racket I've ever used! Lightweight yet powerful. Shipping was super fast too."</p>
            </div>
            
            <!-- Testimonial 3 -->
            <div class="bg-gray-800 rounded-lg p-6">
                <div class="flex items-center mb-4">
                    <img src="https://randomuser.me/api/portraits/men/75.jpg" 
                         alt="Michael T." 
                         class="w-12 h-12 rounded-full mr-4">
                    <div>
                        <h4 class="font-semibold">Michael T.</h4>
                        <div class="flex">
                            <span class="text-yellow-400">★★★★☆</span>
                        </div>
                    </div>
                </div>
                <p class="text-gray-300">"Great selection of basketball gear. The shoes fit perfectly and have excellent ankle support for games."</p>
            </div>
        </div>
    </div>
</section>

<!-- Why Choose Us -->
<section class="py-16">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl font-bold text-center mb-12">Why Choose Our Store</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Feature 1 -->
            <div class="text-center">
                <div class="bg-blue-100 w-16 h-16 mx-auto rounded-full flex items-center justify-center mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
                <h3 class="font-semibold text-lg mb-2">Authentic Products</h3>
                <p class="text-gray-600">100% genuine sports equipment from top brands worldwide</p>
            </div>
            
            <!-- Feature 2 -->
            <div class="text-center">
                <div class="bg-blue-100 w-16 h-16 mx-auto rounded-full flex items-center justify-center mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h3 class="font-semibold text-lg mb-2">Fast Delivery</h3>
                <p class="text-gray-600">Get your gear within 2-3 business days with our express shipping</p>
            </div>
            
            <!-- Feature 3 -->
            <div class="text-center">
                <div class="bg-blue-100 w-16 h-16 mx-auto rounded-full flex items-center justify-center mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                    </svg>
                </div>
                <h3 class="font-semibold text-lg mb-2">Secure Payment</h3>
                <p class="text-gray-600">Multiple payment options with 100% secure checkout</p>
            </div>
        </div>
    </div>
</section>

<!-- Newsletter -->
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