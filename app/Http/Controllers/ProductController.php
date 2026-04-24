<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('tbl_products as p')
            ->join('tbl_categories as c', 'p.category_id', '=', 'c.id')
            ->select('p.*', 'c.name as category_name', 'c.slug as category_slug')
            ->where('p.is_active', 1);

        // Filter by Category (Slug se)
        if ($request->has('category')) {
            $query->where('c.slug', $request->category);
        }

        // Filter by Search (Header bar se)
        if ($request->has('search')) {
            $query->where('p.name', 'LIKE', '%' . $request->search . '%');
        }

        // Price Sorting
        if ($request->sort == 'price_low') {
            $query->orderBy('p.price', 'asc');
        } elseif ($request->sort == 'price_high') {
            $query->orderBy('p.price', 'desc');
        } else {
            $query->orderBy('p.created_at', 'desc');
        }

        $products = $query->paginate(12);
        $categories = DB::table('tbl_categories')->where('is_active', 1)->get();

        return view('website.shop', compact('products', 'categories'));
    }

    public function show($slug)
    {
        // Product ki main details
        $product = DB::table('tbl_products')
            ->where('slug', $slug)
            ->where('is_active', 1)
            ->first();

        if (!$product) {
            abort(404);
        }

        // Product ki multiple images (tbl_product_images table se)
        $productImages = DB::table('tbl_product_images')
            ->where('product_id', $product->id)
            ->orderBy('sort_order', 'asc')
            ->get();

        // Related Products (Same category ke doosre products)
        $relatedProducts = DB::table('tbl_products')
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->limit(4)
            ->get();

        return view('website.product-detail', compact('product', 'productImages', 'relatedProducts'));
    }

    public function search(Request $request)
    {
        $term = $request->get('query');

        if (!$term) {
            return response()->json([]);
        }

        // Search in Name and Description
        $products = DB::table('tbl_products')
            ->select('id', 'name', 'slug', 'price', 'images')
            ->where('is_active', 1)
            ->where(function ($q) use ($term) {
                $q->where('name', 'LIKE', "%{$term}%")
                    ->orWhere('description', 'LIKE', "%{$term}%");
            })
            ->limit(6)
            ->get();

        // Image path fix (kyunke images JSON ya string format mein hosakti hain)
        foreach ($products as $product) {
            // Agar aap main image column use kar rahe hain
            $imgArray = json_decode($product->images, true);
            $product->image_url = (is_array($imgArray) && count($imgArray) > 0)
                ? asset('assets/products/' . $imgArray[0])
                : asset('assets/products/default.png');
        }

        return response()->json($products);
    }


}
