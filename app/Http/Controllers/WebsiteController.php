<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class WebsiteController extends Controller
{
    public function index()
    {
        // 1. New Arrivals
        $newArrivals = Product::with('primaryImage')
            ->where('is_active', 1)
            ->latest()
            ->take(4)
            ->get();

        // 2. Top Selling
        $topSelling = Product::with('primaryImage')
            ->where('is_active', 1)
            ->inRandomOrder()
            ->take(4)
            ->get();

        // 3. Categories (Is line ko upar le aayein aur return ek hi baar karein)
        $categories = Category::where('is_active', 1)->get();

        $testimonials = \App\Models\Review::with('user')
            ->where('is_approved', 1)
            ->latest()
            ->take(10)
            ->get();

        // Aik hi return mein saara data bhejein
        return view('website.index', compact('newArrivals', 'topSelling', 'categories', 'testimonials'));
    }

    public function shop(Request $request)
    {
        // 1. Base Query shuru karein
        $query = Product::with('primaryImage')->where('is_active', 1);

        // 2. Agar URL mein category ka slug hai (e.g. ?category=casual)
        if ($request->has('category')) {
            $categorySlug = $request->category;

            // Category table se ID nikaalein slug ke zariye
            $category = Category::where('slug', $categorySlug)->first();

            if ($category) {
                $query->where('category_id', $category->id);
                $currentCategoryName = $category->name; // Heading ke liye
            }
        }
        if ($request->has('min_price') && $request->has('max_price')) {
            $min = $request->min_price;
            $max = $request->max_price;
            $query->whereBetween('price', [$min, $max]);
        }

        // 3. Products fetch karein
        $products = $query->latest()->paginate(12);

        // 4. Sidebar ke liye sari categories
        $categories = Category::all();

        // 5. Heading set karein
        $pageTitle = isset($currentCategoryName) ? $currentCategoryName : 'All Products';

        return view('website.category', compact('products', 'categories', 'pageTitle'));
    }

    public function productDetail($id)
    {
        $product = Product::with(['images', 'primaryImage', 'category']) // 👈 ADD THIS
            ->where('id', $id)
            ->orWhere('slug', $id)
            ->first();

        if (!$product) {
            abort(404, 'Product is not available!');
        }
        $relatedProducts = Product::with('images')
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('is_active', 1)
            ->take(4)
            ->get();

        return view('website.product-detail', compact('product', 'relatedProducts'));
    }
}
