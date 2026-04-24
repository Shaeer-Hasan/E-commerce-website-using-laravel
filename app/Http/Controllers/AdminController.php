<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Models\Order;
use App\Mail\OrderConfirmed;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    // Dashboard Main Page
    public function index()
    {
        $totalProducts = Product::count();
        $totalCategories = Category::count();

        // Naye added products uthayein (Latest 5)
        $recentProducts = Product::with(['category', 'primaryImage'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('totalProducts', 'totalCategories', 'recentProducts'));
    }
    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'category_id' => 'required',
            'price' => 'required|numeric',
            'sku' => 'required|unique:tbl_products,sku',
            'images' => 'required', // Ye lazmi check karein ke images ka array aa raha hai
            'images.*' => 'image|mimes:jpeg,png,jpg,webp|max:5120'
        ]);



        // 1. Save Product in tbl_products
        $product = Product::create([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'sku' => $request->sku,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock ?? 0,
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $key => $image) {
                $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('uploads/products'), $imageName);

                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => 'uploads/products/' . $imageName,
                    'is_primary' => ($key == 0) ? 1 : 0, // Pehli image main hogi
                ]);
            }
        }

        return redirect()->route('admin.dashboard')->with('success', 'Product Added Successfully!');
    }
    // 1. Edit Form Dikhanay ke liye
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    // 2. Data Update Karne ke liye
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'category_id' => 'required',
            'price' => 'required|numeric',
            'sku' => 'required|unique:tbl_products,sku,' . $id,
        ]);

        $product->update([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'slug' => \Illuminate\Support\Str::slug($request->name),
            'sku' => $request->sku,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Product Updated!');
    }

    // 3. Delete Karne ke liye
    public function destroy($id)
    {
        $product = Product::with('images')->findOrFail($id);

        // Safety Check: Sirf tab loop chalayein agar images null na hon
        if ($product->images && $product->images->count() > 0) {
            foreach ($product->images as $img) {
                if (file_exists(public_path($img->image_path))) {
                    @unlink(public_path($img->image_path)); // @ symbol errors ko suppress karta hai
                }
                $img->delete();
            }
        }

        $product->delete();
        return redirect()->back()->with('success', 'Product Deleted Successfully!');
    }
    public function updateStatus(Request $request, $id)
    {
        $order = Order::find($id);
        $order->status = $request->status; // 'confirmed'
        $order->save();

        if ($order->status == 'confirmed') {
            Mail::to($order->user->email)->send(new OrderConfirmed($order));
        }

        return back()->with('success', 'Order status updated and email sent!');
    }
}
