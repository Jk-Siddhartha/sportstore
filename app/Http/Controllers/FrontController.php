<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Product;

class FrontController extends Controller
{
    public function index()
    {
        $Categories = Category::all();
        $Brands = Brand::all();
        $Products = Product::all();
        return view('frontend.pages.home', compact('Categories', 'Brands', 'Products'));
    }

    public function products()
    {
        $products = Product::with('category', 'brand')->paginate(12);
        $categories = Category::all();
        $brands = Brand::all();
        
        return view('frontend.pages.index', compact('products', 'categories', 'brands'));
    }

    public function byCategory(Category $category)
    {
        $products = Product::where('category_id', $category->id)->with('brand')->paginate(12);
        $categories = Category::all();
        $brands = Brand::all();
        
        return view('frontend.pages.index', compact('products', 'categories', 'brands', 'category'));
    }

    public function byBrand(Brand $brand)
    {
        $products = Product::where('brand_id', $brand->id)->with('category')->paginate(12);
        $categories = Category::all();
        $brands = Brand::all();
        
        return view('frontend.pages.index', compact('products', 'categories', 'brands', 'brand'));
    }
}
