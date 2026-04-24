<div class="bg-black text-white py-2 text-[12px] md:text-sm relative">
    <div class="container mx-auto text-center px-10">
        <p>Sign up and get 20% off to your first order.
            <a href="{{ route('register') }}" class="font-bold underline hover:text-gray-300 transition">Sign Up Now</a>
        </p>
    </div>
    <button onclick="this.parentElement.style.display='none'"
        class="absolute right-4 top-1/2 -translate-y-1/2 text-white hover:text-gray-400">
        <i class="fa-solid fa-xmark"></i>
    </button>
</div>

<header class="bg-white border-b border-gray-100 sticky top-0 z-50">
    <div class="container mx-auto px-4 py-5 flex items-center justify-between gap-4 md:gap-8">

        <div class="flex items-center gap-4">
            <button onclick="toggleMobileMenu()" class="md:hidden text-2xl text-black">
                <i class="fa-solid fa-bars"></i>
            </button>

            <a href="{{ route('home') }}" class="text-2xl md:text-3xl font-black tracking-tighter text-black uppercase">
                SHOP.CO
            </a>
        </div>

        <nav class="hidden md:flex items-center gap-6 text-black font-normal">
            <a href="{{ route('shop') }}" class="hover:text-gray-600 transition">Shop</a>
            <a href="{{ url('/checkout') }}" class="hover:text-gray-600 transition">Checkout</a>
        </nav>

        <div class="relative w-full max-w-[600px] hidden md:block">
            <div class="relative group">
                <i
                    class="fa-solid fa-magnifying-glass
                absolute left-4 top-1/2 -translate-y-1/2 text-black/40"></i>
                <input type="text" id="main-search" placeholder="Search for products..."
                    class="w-full bg-[#F0F0F0] pl-12 pr-5 py-3 rounded-full outline-none border-none focus:ring-1 focus:ring-black/10"
                    autocomplete="off">

                <div id="search-results"
                    class="absolute top-full left-0 right-0 mt-2 bg-white rounded-2xl shadow-xl border border-black/5 overflow-hidden z-[999] hidden">
                </div>
            </div>
        </div>

        <div class="flex items-center gap-3 md:gap-4 text-xl text-black">
            <button class="md:hidden"><i class="fa-solid fa-magnifying-glass"></i></button>

            <a href="{{ route('cart.index') }}" class="relative inline-block">
                <i class="fa-solid fa-cart-shopping text-2xl"></i>
                @php $cartCount = session('cart') ? count(session('cart')) : 0; @endphp
                <span id="cart-count"
                    class="absolute -top-2 -right-2 bg-black text-white text-[10px] font-bold rounded-full w-4 h-4 flex items-center justify-center {{ $cartCount > 0 ? '' : 'hidden' }}">
                    {{ $cartCount }}
                </span>
            </a>

            <div class="relative group">
                <button class="hover:text-gray-600 transition pt-1">
                    <i class="fa-regular fa-circle-user text-2xl"></i>
                </button>

                <div
                    class="absolute right-0 hidden group-hover:block bg-white shadow-2xl border mt-0 py-3 w-56 rounded-xl z-50">
                    @if (Auth::guard('web')->check())
                        {{-- Sirf Customer check --}}
                        <div class="px-4 py-2 border-b border-gray-50 mb-2">
                            <p class="text-xs text-gray-400">Customer Account</p>
                            <p class="text-sm font-bold truncate">{{ Auth::user()->name }}</p>
                        </div>
                        {{-- <a href="{{ url('/my-orders') }}" class="block px-4 py-2 hover:bg-gray-100 text-sm">
                            <i class="fa-solid fa-box mr-2"></i> My Orders
                        </a> --}}
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                class="w-full text-left px-4 py-2 hover:bg-gray-100 text-sm text-red-500">
                                Logout
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}"
                            class="block px-4 py-2 hover:bg-gray-100 text-sm font-medium text-center">
                            Login / Register
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div id="mobile-menu" class="fixed inset-0 bg-black bg-opacity-50 z-[60] hidden transition-opacity">
        <div class="bg-white w-3/4 h-full p-6 flex flex-col gap-6 shadow-xl">
            <div class="flex justify-between items-center">
                <span class="text-xl font-bold uppercase tracking-tighter">SHOP.CO</span>
                <button onclick="toggleMobileMenu()" class="text-2xl"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <nav class="flex flex-col gap-4 text-lg font-medium">
                <a href="{{ route('shop') }}" class="border-b pb-2">Shop</a>
                <a href="{{ url('/checkout') }}" class="border-b pb-2">Checkout</a>
                @auth
                    @if (Auth::user()->role == 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="border-b pb-2 text-red-600">Admin Panel</a>
                    @endif
                @endauth
            </nav>
        </div>
    </div>

    <script>
        // Hidden Admin Portal Shortcut
        document.addEventListener('keydown', function(e) {
            // Ctrl + Shift + A (Admin login ke liye)
            if (e.ctrlKey && e.shiftKey && e.keyCode === 65) {
                window.location.href = "{{ url('/admin/login') }}";
            }
        });

        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('main-search');
            const resultsBox = document.getElementById('search-results');

            let controller; // Purani request cancel karne ke liye
            let debounceTimer; // Typing delay ke liye

            searchInput.addEventListener('input', function() {
                let query = this.value.trim();

                // Typing ke beech mein purana timer clear karein (Performance boost)
                clearTimeout(debounceTimer);

                if (query.length > 2) {
                    // 1. Agar koi purani request chal rahi hai, usay abort (cancel) kar dein
                    if (controller) controller.abort();

                    // 2. Naya controller banayein
                    controller = new AbortController();
                    const signal = controller.signal;

                    // 3. Debounce: User ke rukne ka 300ms intezar karein
                    debounceTimer = setTimeout(() => {
                        fetch("{{ route('products.search') }}?q=" + encodeURIComponent(query), {
                                signal
                            })
                            .then(res => res.json())
                            .then(data => {
                                resultsBox.innerHTML = "";

                                if (data.length > 0) {
                                    data.forEach(product => {
                                        let imgPath = product.image ?
                                            `/storage/${product.image}` :
                                            '/images/no-image.png';

                                        resultsBox.innerHTML += `
                                    <a href="/product/${product.slug}" class="flex items-center gap-4 p-3 hover:bg-gray-50 border-b border-gray-100 last:border-0 transition-all">
                                        <img src="${imgPath}" class="w-10 h-10 object-cover rounded-lg" onerror="this.src='/images/no-image.png'">
                                        <div class="overflow-hidden">
                                            <p class="font-bold text-sm text-black truncate">${product.name}</p>
                                            <p class="text-xs text-black/50 font-medium">$${parseFloat(product.price).toFixed(2)}</p>
                                        </div>
                                    </a>
                                `;
                                    });
                                    resultsBox.classList.remove('hidden');
                                } else {
                                    resultsBox.innerHTML =
                                        "<div class='p-4 text-sm text-gray-400 text-center italic'>No products found.</div>";
                                    resultsBox.classList.remove('hidden');
                                }
                            })
                            .catch(err => {
                                if (err.name === 'AbortError') {
                                    console.log('Previous request aborted');
                                } else {
                                    console.error("Search Error:", err);
                                }
                            });
                    }, 300); // 300ms ka gap (typing smooth karne ke liye)
                } else {
                    resultsBox.classList.add('hidden');
                    resultsBox.innerHTML = "";
                }
            });

            // Close on outside click
            document.addEventListener('click', function(e) {
                if (!searchInput.contains(e.target) && !resultsBox.contains(e.target)) {
                    resultsBox.classList.add('hidden');
                }
            });
        });
    </script>
</header>
