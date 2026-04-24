<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Models\Order;
use App\Models\OrderItem;
use Srmklive\PayPal\Services\PayPal as PayPalClient;
use Exception;
use App\Mail\OrderConfirmed;
use App\Mail\OrderShipped;
use App\Mail\OrderReceived;
use Log;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        // Pehle data validate kar lein
        $request->validate([
            'user_name' => 'required',
            'user_email' => 'required|email',
            // baki fields...
        ]);

        try {
            // Order Save Karein
            $order = new Order();
            $order->order_number = 'ORD-' . strtoupper(uniqid());
            $order->user_name = $request->user_name;
            $order->user_email = $request->user_email;
            $order->shipping_address = $request->shipping_address;
            $order->total = $request->total;
            $order->status = 'pending';
            $order->save();

            // Email Sending Logic
            try {
                // Aapka Mailable: OrderReceived
                \Mail::to($order->user_email)->send(new OrderReceived($order));
            } catch (Exception $mailError) {
                // Agar email fail ho, to sirf error log ho, order cancel na ho
                Log::error("Mail Error: " . $mailError->getMessage());
            }

            return redirect()->back()->with('success', 'Order placed and confirmation email sent!');

        } catch (Exception $e) {
            // Agar database ya kisi aur wajah se order save na ho
            return redirect()->back()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }

    public function index()
    {
        // Sab orders uthayen aur unke saath users ka naam bhi join karlein
        $orders = DB::table('tbl_orders')
            ->join('users', 'tbl_orders.user_id', '=', 'users.id')
            ->select('tbl_orders.*', 'users.name as user_name')
            ->orderBy('tbl_orders.created_at', 'desc')
            ->get();
        foreach ($orders as $order) {
            $order->items = DB::table('tbl_order_items')
                ->where('order_id', $order->id)
                ->get();
        }

        return view('orders.index', compact('orders'));
    }

    public function updateStatus(Request $request, $id)
    {
        $newStatus = $request->status;

        // 1. Fetch Order using Eloquent Model with Relationships
        // Isse 'save()' bhi chalega aur '$order->items' bhi mil jayenge
        $order = Order::with('items')->find($id);

        if (!$order) {
            return back()->with('error', 'Order not found!');
        }

        // --- Safety Validations ---

        // 1. Confirm se pehle Shipped nahi hosakta
        if ($newStatus == 'shipped' && $order->status != 'confirmed') {
            return back()->with('error', 'Order must be confirmed before shipping!');
        }

        // 2. Shipped ke baad Cancel nahi hosakta
        if ($newStatus == 'cancelled' && $order->status == 'shipped') {
            return back()->with('error', 'Cannot cancel an order that has already been shipped!');
        }

        // --- Transaction Start ---
        \DB::beginTransaction();
        try {
            // Status Update using Eloquent (Automatic updated_at handling)
            $order->status = $newStatus;
            $order->save();

            // --- Email Logic ---
            if ($newStatus == 'confirmed') {
                \Mail::to($order->user->email)->send(new OrderConfirmed($order));
            } elseif ($newStatus == 'shipped') {
                \Mail::to($order->user->email)->send(new OrderShipped($order));
            }

            \DB::commit();
            return back()->with('success', "Order status updated to " . ucfirst($newStatus));

        } catch (Exception $e) {
            DB::rollback();
            Log::error("Status Update Failed", ['error' => $e->getMessage()]);
            return back()->with('error', 'Failed to update status. Error: ' . $e->getMessage());
        }
    }

    public function placeOrder(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'email' => 'required|email',
            'address' => 'required',
            'payment_method' => 'required|in:paypal,cod,stripe'
        ]);

        DB::beginTransaction();

        try {
            if (!session()->has('cart') || count(session('cart')) == 0) {
                throw new Exception('Your cart is empty');
            }

            $cart = session()->get('cart', []);
            $calculatedSubtotal = 0;

            foreach ($cart as $item) {
                $calculatedSubtotal += $item['price'] * $item['quantity'];
            }

            // Logic sync: 20% discount + $15 delivery
            $discount = $calculatedSubtotal * 0.20;
            $totalAmount = ($calculatedSubtotal - $discount) + 15;

            $orderNumber = 'ORD-' . strtoupper(uniqid());

            $order = Order::create([
                'order_number' => $orderNumber,
                'user_id' => auth()->id() ?? null,
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'email' => $request->email,
                'shipping_address' => $request->address,
                'billing_address' => $request->address,
                'city' => $request->city,
                'zip' => $request->zip,
                'total' => $totalAmount,
                'subtotal' => $calculatedSubtotal,
                'payment_method' => $request->payment_method,
                'status' => 'pending',
                'payment_status' => 'pending', // Default pending
            ]);

            foreach ($cart as $key => $details) {
                $realProductId = explode('_', $key)[0];
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $realProductId,
                    'name' => $details['name'],
                    'quantity' => $details['quantity'],
                    'price' => $details['price'],
                    'subtotal' => $details['price'] * $details['quantity'],
                ]);
            }

            // --- PAYMENT LOGIC ---

            // 1. STRIPE
            if ($request->payment_method == 'stripe') {
                \Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));

                $session = \Stripe\Checkout\Session::create([
                    'payment_method_types' => ['card'],
                    'line_items' => [
                        [
                            'price_data' => [
                                'currency' => 'usd',
                                'product_data' => ['name' => 'Order ' . $orderNumber],
                                'unit_amount' => $totalAmount * 100,
                            ],
                            'quantity' => 1,
                        ]
                    ],
                    'mode' => 'payment',
                    'success_url' => route('stripe.success') . '?order_id=' . $order->id,
                    'cancel_url' => route('cart.index'),
                ]);

                DB::commit();
                return response()->json(['success' => true, 'redirect_url' => $session->url]);
            }

            // 2. PAYPAL
            elseif ($request->payment_method == 'paypal') {
                $provider = new PayPalClient;
                $provider->setApiCredentials(config('paypal'));
                $paypalToken = $provider->getAccessToken();

                if (!isset($paypalToken['access_token'])) {
                    throw new Exception('PayPal Access Token failure.');
                }

                $response = $provider->createOrder([
                    "intent" => "CAPTURE",
                    "application_context" => [
                        "return_url" => route('paypal.success', ['order_id' => $order->id]),
                        "cancel_url" => route('paypal.cancel'),
                    ],
                    "purchase_units" => [
                        [
                            "amount" => [
                                "currency_code" => "USD",
                                "value" => number_format($totalAmount, 2, '.', '')
                            ]
                        ]
                    ]
                ]);

                if (isset($response['id']) && $response['id'] != null) {
                    foreach ($response['links'] as $links) {
                        if ($links['rel'] == 'approve') {
                            DB::commit();
                            return response()->json(['success' => true, 'redirect_url' => $links['href']]);
                        }
                    }
                }
                throw new Exception('PayPal Link Generation Failed.');
            }

            // 3. COD
            else {
                DB::commit();

                return response()->json([
                    'success' => true,
                    'payment_mode' => 'cod',
                    'redirect_url' => route('cod.success', ['order_id' => $order->id])
                ]);
            }

        } catch (Exception $e) {
            DB::rollBack();
            Log::error("Order Error: " . $e->getMessage());
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
    public function paypalSuccess(Request $request)
    {
        $provider = new PayPalClient;
        $provider->setApiCredentials(config('paypal'));
        $provider->getAccessToken();

        $response = $provider->capturePaymentOrder($request->token);

        if (isset($response['status']) && $response['status'] == 'COMPLETED') {
            $order = Order::find($request->order_id);
            $user_email = Auth::user()->email;
            $order->status = 'pending';
            $order->payment_status = 'paid';
            $order->save();

            // --- YAHAN CART EMPTY KAREIN ---
            session()->forget('cart');

            try {
                \Mail::to($user_email)->send(new OrderReceived($order));
            } catch (Exception $e) {
                Log::error("Mail Error on PayPal Success: " . $e->getMessage());
            }

            return redirect()->route('home')->with('success', 'Payment successful and order placed!');
        }

        return redirect()->route('checkout')->with('error', 'Payment failed or cancelled.');
    }
    public function stripeSuccess(Request $request)
    {
        $order = Order::find($request->order_id);

        if (!$order) {
            return redirect()->route('home')->with('error', 'Order not found.');
        }

        try {
            \Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));
            // 1. Order Status Update
            $order->status = 'pending';
            $order->payment_status = 'paid';
            $order->save();

            // 2. Cart Empty Karein
            session()->forget('cart');

            // 3. Email trigger karein
            $user_email = Auth::user()->email;
            try {
                \Mail::to($user_email)->send(new OrderReceived($order));
            } catch (Exception $e) {
                Log::error("Mail Error on Stripe Success: " . $e->getMessage());
            }

            return redirect()->route('home')->with('success', 'Payment successful via Stripe!');

        } catch (Exception $e) {
            Log::error("Stripe Success Error: " . $e->getMessage());
            return redirect()->route('checkout')->with('error', 'Something went wrong with Stripe.');
        }
    }
    public function codSuccess(Request $request)
    {
        $order = Order::find($request->order_id);

        if (!$order) {
            return redirect()->route('home')->with('error', 'Order details not found.');
        }

        try {
            $order->status = 'pending';
            $order->payment_status = 'pending';
            $order->save();

            // 2. Cart Empty Karein
            session()->forget('cart');

            $user_email = Auth::check() ? Auth::user()->email : $order->email;

            try {
                if ($user_email) {
                    \Mail::to($user_email)->send(new OrderReceived($order));
                } else {
                    Log::error("Mail Error: No email found for Order ID " . $order->id);
                }
            } catch (Exception $e) {
                Log::error("Mail Error on COD Success: " . $e->getMessage());
            }

            return redirect()->route('home')->with('success', 'Order placed successfully! Confirmation sent to your email.');

        } catch (Exception $e) {
            Log::error("COD Success Error: " . $e->getMessage());
            return redirect()->route('home')->with('error', 'Something went wrong.');
        }
    }
}
