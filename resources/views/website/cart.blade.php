<x-master-website-layout>
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-black uppercase mb-8">Your Cart</h1>

        <div class="flex flex-col lg:flex-row gap-8">
            {{-- Left Side: Cart Items --}}
            <div class="flex-1 border border-black/10 rounded-[20px] p-4 md:p-6 space-y-6">
                @php $subtotal = 0; @endphp

                @if (session('cart') && count(session('cart')) > 0)
                    @foreach (session('cart') as $id => $details)
                        @php
                            $itemTotal = $details['price'] * $details['quantity'];
                            $subtotal += $itemTotal;
                        @endphp
                        <div class="flex gap-4 items-center pb-6 border-b border-black/10 last:border-0 last:pb-0 cart-item-row"
                            data-id="{{ $id }}">
                            <div class="w-[100px] h-[100px] bg-[#F0EEED] rounded-[10px] overflow-hidden flex-shrink-0">
                                {{-- Image path fixing --}}
                                <img src="{{ asset($details['image']) }}" class="w-full h-full object-cover">
                            </div>

                            <div class="flex-1 flex flex-col justify-between h-[100px]">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <h3 class="font-bold text-base md:text-xl">{{ $details['name'] }}</h3>
                                        <p class="text-xs md:text-sm text-black/60">Size: <span
                                                class="text-black/40">{{ $details['size'] }}</span></p>
                                        {{-- <p class="text-xs md:text-sm text-black/60">Color: <span
                                                class="text-black/40">{{ $details['color'] }}</span></p> --}}
                                    </div>
                                    <button onclick="removeFromCart('{{ $id }}')"
                                        class="text-[#FF3333] text-xl hover:scale-110 transition-transform">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </div>

                                <div class="flex justify-between items-center">
                                    <span
                                        class="text-xl md:text-2xl font-bold">${{ number_format($details['price']) }}</span>
                                    <div
                                        class="flex items-center gap-4 bg-[#F0F0F0] px-4 py-2 rounded-full font-medium">
                                        <button onclick="updateQuantity('{{ $id }}', -1)"
                                            class="text-xl">-</button>
                                        <span class="qty-display">{{ $details['quantity'] }}</span>
                                        <button onclick="updateQuantity('{{ $id }}', 1)"
                                            class="text-xl">+</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="py-10 text-center">
                        <p class="text-black/60 mb-6">Your Cart is empty</p>
                        <a href="{{ route('shop') }}"
                            class="bg-black text-white px-8 py-3 rounded-full uppercase text-sm">Start Shopping</a>
                    </div>
                @endif
            </div>

            {{-- Right Side: Order Summary --}}
            <aside class="lg:w-[400px] border border-black/10 rounded-[20px] p-6 h-fit bg-white">
                <h2 class="text-xl font-bold mb-6">Order Summary</h2>

                @php
                    $discount = $subtotal > 0 ? $subtotal * 0.2 : 0; // 20% Discount logic
                    $deliveryFee = $subtotal > 0 ? 15 : 0; // Delivery fee only if cart has items
                    $total = $subtotal - $discount + $deliveryFee;
                @endphp

                <div class="space-y-4 text-base md:text-lg">
                    <div class="flex justify-between text-black/60">
                        <span>Subtotal</span>
                        <span class="text-black font-bold subtotal-val">${{ number_format($subtotal) }}</span>
                    </div>

                    <div class="flex justify-between text-black/60">
                        <span>Discount (-20%)</span>
                        <span class="text-red-500 font-bold">-${{ number_format($discount) }}</span>
                    </div>

                    <div class="flex justify-between text-black/60">
                        <span>Delivery Fee</span>
                        <span class="text-black font-bold">${{ number_format($deliveryFee) }}</span>
                    </div>

                    <hr class="border-black/10">

                    <div class="flex justify-between text-xl font-bold">
                        <span>Total</span>
                        <span class="total-val">${{ number_format($total) }}</span>
                    </div>
                </div>

                <form action="{{ route('checkout') }}" method="GET">
                    <button {{ $subtotal <= 0 ? 'disabled' : '' }}
                        class="w-full bg-black text-white py-4 rounded-full font-medium mt-6 flex items-center justify-center gap-2 hover:bg-black/90 active:scale-95 transition-all disabled:bg-gray-400 disabled:scale-100">
                        Go to Checkout <i class="fa-solid fa-arrow-right"></i>
                    </button>
                </form>
            </aside>
        </div>

        <div id="delete-modal"
            class="fixed inset-0 z-[100] hidden items-center justify-center bg-black/50 backdrop-blur-sm p-4">
            <div class="bg-white rounded-[30px] p-8 max-w-sm w-full text-center shadow-2xl scale-95 transition-transform duration-300"
                id="modal-content">
                <div
                    class="w-20 h-20 bg-red-100 text-red-600 rounded-full flex items-center justify-center mx-auto mb-6 text-3xl">
                    <i class="fa-solid fa-trash-can"></i>
                </div>
                <h3 class="text-2xl font-bold mb-2">Remove Item?</h3>
                <p class="text-black/60 mb-8">Are you sure you want to remove this product from your cart?</p>
                <div class="flex gap-4">
                    <button onclick="closeDeleteModal()"
                        class="flex-1 py-4 border border-black/10 rounded-full font-bold hover:bg-gray-50 transition">Cancel</button>
                    <button id="confirm-delete-btn"
                        class="flex-1 py-4 bg-red-600 text-white rounded-full font-bold hover:bg-red-700 transition shadow-lg">Yes,
                        Remove</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function updateQuantity(id, change) {
            fetch("{{ route('cart.update') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({
                        id: id,
                        change: change
                    })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        // 1. Quantity text update karein (us specific row ki)
                        const row = document.querySelector(`.cart-item-row[data-id="${id}"]`);
                        row.querySelector('.qty-display').innerText = data.newQuantity;

                        // 2. Summary values update karein
                        document.querySelector('.subtotal-val').innerText = '$' + data.subtotal;
                        document.querySelector('.total-val').innerText = '$' + data.total;

                        showToast("Cart Updated", "success");
                    }
                });
        }

        let itemToDelete = null; // Jo ID delete karni hai usay store karne ke liye

        function removeFromCart(id) {
            itemToDelete = id; // ID save karein
            const modal = document.getElementById('delete-modal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            // Halki si animation ke liye
            setTimeout(() => {
                document.getElementById('modal-content').classList.remove('scale-95');
            }, 10);
        }

        function closeDeleteModal() {
            const modal = document.getElementById('delete-modal');
            document.getElementById('modal-content').classList.add('scale-95');
            setTimeout(() => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }, 200);
            itemToDelete = null;
        }

        // "Yes, Remove" button par click ka event listener
        document.getElementById('confirm-delete-btn').addEventListener('click', function() {
            if (itemToDelete) {
                confirmDeletion(itemToDelete);
                closeDeleteModal();
            }
        });

        function confirmDeletion(id) {
            fetch("{{ route('cart.remove') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({
                        id: id
                    })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        // Toastr use karein (jo humne pehle setup kiya tha)
                        toastr.error("Item removed from cart");

                        const cartCountElement = document.getElementById('cart-count');
                        if (cartCountElement) {
                            cartCountElement.innerText = data.cartCount;
                            if (data.cartCount === 0) cartCountElement.classList.add('hidden');
                        }

                        const row = document.querySelector(`.cart-item-row[data-id="${id}"]`);
                        if (row) row.remove();

                        document.querySelector('.subtotal-val').innerText = '$' + data.subtotal;
                        document.querySelector('.total-val').innerText = '$' + data.total;

                        if (data.cartCount === 0) {
                            location.reload();
                        }
                    }
                });
        }
        window.onclick = function(event) {
            const modal = document.getElementById('delete-modal');
            if (event.target == modal) {
                closeDeleteModal();
            }
        }
    </script>
</x-master-website-layout>
