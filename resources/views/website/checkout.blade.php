<x-master-website-layout>
    <div class="container mx-auto px-4 py-8 md:py-12" x-data="{
        isSubmitting: false,
        paymentMethod: 'cod',
        showConfirmModal: false,
        showSuccessModal: false,
        submitFinalOrder() {
            if (this.isSubmitting) return;
            this.isSubmitting = true;
    
            let form = document.getElementById('maincheckoutForm');
            let formData = new FormData(form);
            formData.append('payment_method', this.paymentMethod);
    
            fetch('{{ route('order.place') }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: formData
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        // Agar Stripe/PayPal ka redirect URL aaya hai toh wahan bhej dein
                        if (data.redirect_url) {
                            window.location.href = data.redirect_url;
                        } else {
                            this.showConfirmModal = false;
                            this.showSuccessModal = true;
                        }
                    } else {
                        toastr.error(data.message);
                        this.isSubmitting = false;
                    }
                })
                .catch(err => {
                    this.isSubmitting = false;
                    console.error('Error:', err);
                });
        }
    }">

        <h1 class="text-3xl md:text-4xl font-black uppercase mb-8">Checkout</h1>
        <form id="maincheckoutForm" action="{{ route('order.place') }}" method="POST"
            @submit.prevent="showConfirmModal = true">
            @csrf
            <div class="flex flex-col lg:flex-row gap-10">
                <div class="flex-1 space-y-10">
                    <section>
                        <h2 class="text-xl font-bold mb-6 flex items-center gap-2">
                            <span
                                class="w-8 h-8 bg-black text-white rounded-full flex items-center justify-center text-sm">1</span>
                            Shipping Address
                        </h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <input type="text" name="first_name" required placeholder="First Name"
                                class="w-full bg-[#F0F0F0] px-5 py-4 rounded-full outline-none">
                            <input type="text" name="last_name" required placeholder="Last Name"
                                class="w-full bg-[#F0F0F0] px-5 py-4 rounded-full outline-none">
                            <input type="email" name="email" required placeholder="Email Address"
                                class="w-full bg-[#F0F0F0] px-5 py-4 rounded-full outline-none md:col-span-2">
                            <input type="text" name="address" required placeholder="Street Address"
                                class="w-full bg-[#F0F0F0] px-5 py-4 rounded-full outline-none md:col-span-2">
                            <input type="text" name="city" required placeholder="City"
                                class="w-full bg-[#F0F0F0] px-5 py-4 rounded-full outline-none">
                            <input type="text" name="zip" required placeholder="Postal Code"
                                class="w-full bg-[#F0F0F0] px-5 py-4 rounded-full outline-none">
                        </div>
                    </section>

                    <section>
                        <h2 class="text-xl font-bold mb-6 flex items-center gap-2">
                            <span
                                class="w-8 h-8 bg-black text-white rounded-full flex items-center justify-center text-sm">2</span>
                            Payment Method
                        </h2>

                        <div class="space-y-4">
                            <div class="grid grid-cols-1 gap-4">
                                {{-- Stripe Option --}}
                                <div @click="paymentMethod = 'stripe'"
                                    :class="paymentMethod === 'stripe' ? 'border-black ring-1 ring-black' : 'border-black/10'"
                                    class="border p-5 rounded-[20px] cursor-pointer transition-all flex items-center justify-between">
                                    <div class="flex items-center gap-4">
                                        <div
                                            class="w-6 h-6 border-2 border-black rounded-full flex items-center justify-center">
                                            <div x-show="paymentMethod === 'stripe'"
                                                class="w-3 h-3 bg-black rounded-full"></div>
                                        </div>
                                        <span class="font-bold">Stripe</span>
                                    </div>
                                    <div class="flex gap-2 text-2xl text-black/60">
                                        <i class="fa-brands fa-cc-stripe"></i>
                                    </div>
                                </div>
                                {{-- PayPal Option --}}
                                <div @click="paymentMethod = 'paypal'"
                                    :class="paymentMethod === 'paypal' ? 'border-black ring-1 ring-black' : 'border-black/10'"
                                    class="border p-5 rounded-[20px] cursor-pointer transition-all flex items-center justify-between">
                                    <div class="flex items-center gap-4">
                                        <div
                                            class="w-6 h-6 border-2 border-black rounded-full flex items-center justify-center">
                                            <div x-show="paymentMethod === 'paypal'"
                                                class="w-3 h-3 bg-black rounded-full">
                                            </div>
                                        </div>
                                        <span class="font-bold">PayPal</span>
                                    </div>
                                    <div class="flex gap-2 text-2xl text-black/60">
                                        <i class="fa-brands fa-cc-paypal"></i>
                                    </div>
                                </div>

                                {{-- COD Option --}}
                                <div @click="paymentMethod = 'cod'"
                                    :class="paymentMethod === 'cod' ? 'border-black ring-1 ring-black' : 'border-black/10'"
                                    class="border p-5 rounded-[20px] cursor-pointer transition-all flex items-center justify-between">
                                    <div class="flex items-center gap-4">
                                        <div
                                            class="w-6 h-6 border-2 border-black rounded-full flex items-center justify-center">
                                            <div x-show="paymentMethod === 'cod'" class="w-3 h-3 bg-black rounded-full">
                                            </div>
                                        </div>
                                        <span class="font-bold">Cash on Delivery</span>
                                    </div>
                                    <i class="fa-solid fa-money-bill-1-wave text-xl text-black/60"></i>
                                </div>
                            </div>
                    </section>
                </div>

                <aside class="lg:w-[450px]">
                    <div class="border border-black/10 rounded-[20px] p-6 md:p-8 sticky top-6 bg-white">
                        <h2 class="text-2xl font-bold mb-8">Order Summary</h2>
                        <div class="space-y-4 mb-8 max-h-[300px] overflow-y-auto pr-2">
                            @foreach (session('cart', []) as $item)
                                <div class="flex items-center gap-4">
                                    <div class="w-16 h-16 bg-[#F0EEED] rounded-lg overflow-hidden flex-shrink-0">
                                        <img src="{{ asset($item['image']) }}" class="w-full h-full object-cover">
                                    </div>
                                    <div class="flex-1">
                                        <h4 class="font-bold text-sm truncate">{{ $item['name'] }}</h4>
                                        <p class="text-xs text-black/60">Qty: {{ $item['quantity'] }}</p>
                                    </div>
                                    <span
                                        class="font-bold text-sm">${{ number_format($item['price'] * $item['quantity']) }}</span>
                                </div>
                            @endforeach
                        </div>

                        @php
                            $subtotal = 0;
                            foreach (session('cart', []) as $item) {
                                $subtotal += $item['price'] * $item['quantity'];
                            }
                            $discount = $subtotal * 0.2;
                            $total = $subtotal - $discount + 15;
                        @endphp

                        <input type="hidden" name="total_amount" value="{{ $total }}">
                        <input type="hidden" name="payment_method" :value="paymentMethod">

                        <div class="space-y-4 pt-6 border-t border-black/10 text-lg">
                            <div class="flex justify-between text-black/60"><span>Subtotal</span> <span
                                    class="text-black font-bold">${{ $subtotal }}</span></div>
                            <div class="flex justify-between text-black/60"><span>Discount (-20%)</span> <span
                                    class="text-red-500 font-bold">-${{ $discount }}</span></div>
                            <div class="flex justify-between text-black/60"><span>Delivery Fee</span> <span
                                    class="text-black font-bold">$15</span></div>
                            <hr class="border-black/10 my-6">
                            <div class="flex justify-between text-2xl font-black uppercase"><span>Total</span>
                                <span>${{ $total }}</span>
                            </div>
                        </div>

                        <button type="submit"
                            class="w-full bg-black text-white py-5 rounded-full font-bold text-lg mt-8 hover:bg-black/90 active:scale-95 transition-all shadow-lg">
                            Complete Order
                        </button>
                    </div>
                </aside>
            </div>
        </form>

        <div x-show="showConfirmModal" x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4">
            <div class="bg-white rounded-[30px] p-8 max-w-md w-full text-center">
                <h3 class="text-2xl font-bold mb-4">Confirm Your Order?</h3>
                <p class="text-black/60 mb-8">Are you sure you want to place this order via <span
                        class="font-bold uppercase" x-text="paymentMethod"></span>?</p>
                <div class="flex gap-4">
                    <button @click="showConfirmModal = false" type="button"
                        class="flex-1 py-4 border border-black/10 rounded-full font-bold">Cancel</button>
                    <button type="button" @click="submitFinalOrder()" :disabled="isSubmitting"
                        class="flex-1 py-4 bg-black text-white rounded-full font-bold disabled:opacity-50">
                        <span x-show="!isSubmitting">Yes, Order</span>
                        <span x-show="isSubmitting">Processing...</span>
                    </button>
                </div>
            </div>
        </div>

        <div x-show="showSuccessModal" x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4">
            <div class="bg-white rounded-[30px] p-8 max-w-md w-full text-center">
                <div
                    class="w-20 h-20 bg-green-100 text-green-600 rounded-full flex items-center justify-center mx-auto mb-6 text-4xl">
                    <i class="fa-solid fa-check"></i>
                </div>
                <h3 class="text-2xl font-bold mb-4">Order Successful!</h3>
                <p class="text-black/60 mb-8">Thank you for shopping. Your order has been placed successfully.</p>
                <a href="{{ url('/') }}"
                    class="block w-full py-4 bg-black text-white rounded-full font-bold uppercase">Back to Home</a>
            </div>
        </div>
    </div>
</x-master-website-layout>
