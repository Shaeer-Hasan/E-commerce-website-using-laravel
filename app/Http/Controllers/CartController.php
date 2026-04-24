<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Mail;
use App\Mail\OrderReceived;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Stripe\Stripe;
use Stripe\Checkout\Session;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        return view('website.cart', compact('cart'));
    }

    public function add(Request $request)
    {
        $product = Product::findOrFail($request->id);
        $cart = session()->get('cart', []);

        // Unique key for same product with different size/color
        $cartKey = $request->id . '_' . $request->size . '_' . str_replace('#', '', $request->color);

        if (isset($cart[$cartKey])) {
            $cart[$cartKey]['quantity'] += $request->quantity;
        } else {
            $cart[$cartKey] = [
                "id" => $product->id,
                "name" => $product->name,
                "quantity" => $request->quantity,
                "price" => $product->price,
                "image" => $request->image,
                "size" => $request->size,
                "color" => $request->color
            ];
        }

        session()->put('cart', $cart);

        return response()->json([
            'status' => 'success',
            'cartCount' => count($cart), // Header update ke liye
            'message' => 'Product added to cart!'
        ]);
    }

    public function update(Request $request)
    {
        $cart = session()->get('cart');

        if (isset($cart[$request->id])) {
            $cart[$request->id]['quantity'] += $request->change;

            if ($cart[$request->id]['quantity'] < 1) {
                $cart[$request->id]['quantity'] = 1;
            }

            session()->put('cart', $cart);

            // --- Naya Calculation Logic ---
            $subtotal = 0;
            foreach ($cart as $item) {
                $subtotal += $item['price'] * $item['quantity'];
            }
            $discount = $subtotal * 0.20;
            $shipping = $subtotal > 0 ? 15 : 0;
            $total = ($subtotal - $discount) + $shipping;

            return response()->json([
                'success' => true,
                'message' => 'Cart updated!',
                'newQuantity' => $cart[$request->id]['quantity'], // JS isay use karega
                'subtotal' => number_format($subtotal),           // JS isay use karega
                'total' => number_format($total),                 // JS isay use karega
                'cartCount' => count($cart)
            ]);
        }

        return response()->json(['success' => false], 404);
    }

    public function remove(Request $request)
    {
        $cart = session()->get('cart');

        if (isset($cart[$request->id])) {
            // Item ko cart se nikalna
            unset($cart[$request->id]);
            session()->put('cart', $cart);

            // --- Naya Calculation Logic (Bina reload ke update karne ke liye) ---
            $subtotal = 0;
            foreach ($cart as $item) {
                $subtotal += $item['price'] * $item['quantity'];
            }

            // 20% Discount aur $15 Delivery fee (Wahi logic jo update mein hai)
            $discount = $subtotal * 0.20;
            $shipping = $subtotal > 0 ? 15 : 0;
            $total = ($subtotal - $discount) + $shipping;



            return response()->json([
                'success' => true,
                'message' => 'Item removed from cart!',
                'subtotal' => number_format($subtotal),
                'discount' => number_format($discount),
                'total' => number_format($total),
                'cartCount' => count($cart) // Agar cart 0 ho jaye toh refresh ke liye zaroori hai
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Item not found in cart'
        ], 404);
    }

    public function checkout()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Your Cart is Empty!');
        }

        return view('website.checkout', compact('cart'));
    }

    public function placeOrder(Request $request)
    {
        $cart = session()->get('cart');
        if (!$cart) {
            return response()->json(['success' => false, 'message' => 'Cart is empty'], 400);
        }

        // Calculations
        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }
        $discount = $subtotal * 0.20;
        $shipping = 15;
        $total = ($subtotal - $discount) + $shipping;

        DB::beginTransaction();
        try {
            // 1. Address Save
            $addressId = DB::table('tbl_addresses')->insertGetId([
                'user_id' => auth()->id(),
                'name' => $request->first_name . ' ' . $request->last_name,
                'phone' => $request->phone ?? '00000000',
                'address_line1' => $request->address,
                'city' => $request->city,
                'state' => $request->state ?? 'N/A',
                'zip' => $request->zip,
                'country' => 'Pakistan',
            ]);

            // 2. Order Data
            $orderData = [
                'user_id' => auth()->id(),
                'order_number' => 'ORD-' . strtoupper(Str::random(10)),
                // 'name' => $request->first_name . ' ' . $request->last_name,
                'subtotal' => $subtotal,
                'discount' => $discount,
                'shipping' => $shipping,
                'total' => $total,
                'payment_method' => $request->payment_method,
                'shipping_address' => $request->address,
                'billing_address' => $request->address,
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ];

            $orderId = DB::table('tbl_orders')->insertGetId($orderData);

            // 3. Items Save
            foreach ($cart as $item) {
                DB::table('tbl_order_items')->insert([
                    'order_id' => $orderId,
                    'product_id' => $item['id'],
                    'name' => $item['name'],
                    'price' => $item['price'],
                    'quantity' => $item['quantity'],
                    'subtotal' => $item['price'] * $item['quantity'],
                ]);
            }

            DB::commit(); // Pehle DB mein data pakka karein

            // 4. Email Try-Catch (Zaroori)
            try {
                $orderObject = (object) $orderData;

                // ✅ Ye line add karein:
                // Chunkay humne database mein 'name' nahi bachaya,
                // isliye hum yahan manually naam de rahe hain taake Email mein naam nazar aaye.
                $orderObject->name = $request->first_name . ' ' . $request->last_name;

                $userEmail = $request->email ?? auth()->user()->email;

                if ($userEmail) {
                    Mail::to($userEmail)->send(new OrderReceived($orderObject));
                }
            } catch (\Exception $e) {
                // Agar email na bhi jaye, order to place ho chuka hai
                // \Log::error('Email failed: ' . $e->getMessage());
            }
            session()->forget('cart');
            return response()->json(['success' => true]);

        } catch (\Exception $e) {
            DB::rollback();
            // Console mein check karne ke liye asli error bhej raha hoon
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function stripePayment(Request $request)
    {
        $cart = session()->get('cart');
        if (!$cart)
            return redirect()->back();

        // Stripe Secret Key set karein
        Stripe::setApiKey(env('STRIPE_SECRET'));

        $line_items = [];
        foreach ($cart as $item) {
            $line_items[] = [
                'price_data' => [
                    'currency' => 'usd',
                    'product_data' => [
                        'name' => $item['name'],
                    ],
                    'unit_amount' => $item['price'] * 100, // Stripe cents mein amount leta hai
                ],
                'quantity' => $item['quantity'],
            ];
        }

        // Checkout Session create karein
        $session = Session::create([
            'payment_method_types' => ['card'],
            'line_items' => [$line_items],
            'mode' => 'payment',
            'success_url' => route('stripe.success') . "?session_id={CHECKOUT_SESSION_ID}&order_id=" . $request->order_id,
            'cancel_url' => route('cart.index'),
        ]);

        return redirect($session->url);
    }
}
