<x-master-website-layout>

    <div x-data="{
        mobileFilters: false,
        priceMax: 200,
        selectedCategory: '{{ $products->first()?->category?->name ?? 'All' }}',
        selectedColor: '#0000FF',
        selectedSize: 'Large',
        selectedStyle: 'Casual'
    }" class="bg-white">

        <div class="container mx-auto px-4 py-6 md:py-10">
            {{-- Breadcrumbs --}}
            <nav class="flex items-center text-sm text-black/60 mb-6 gap-2">
                <a href="/" class="hover:text-black">Home</a>
                <i class="fa-solid fa-chevron-right text-[10px]"></i>
                <span class="text-black font-medium italic">Shop</span>
            </nav>

            <div class="flex flex-col lg:flex-row gap-8">

                {{-- Sidebar Filters --}}
                <aside :class="mobileFilters ? 'translate-y-0' : 'translate-y-full lg:translate-y-0'"
                    class="fixed inset-0 z-50 bg-white p-6 transition-transform duration-300 lg:static lg:z-0 lg:w-[295px] lg:border lg:border-black/10 lg:rounded-[20px] lg:h-fit overflow-y-auto">
                    <div class="flex justify-between items-center mb-6 pb-6 border-b border-black/10">
                        <h2 class="text-xl font-bold">Filters</h2>
                        <button @click="mobileFilters = false" class="lg:hidden text-2xl">&times;</button>
                        <i class="hidden lg:block fa-solid fa-sliders text-black/40"></i>
                    </div>

                    {{-- Categories List --}}
                    <div class="space-y-4">
                        <h3 class="text-xl font-bold mb-4">Categories</h3>
                        <ul class="space-y-2">
                            <li>
                                <a href="{{ route('shop') }}"
                                    class="flex justify-between items-center py-2 {{ !request('category') ? 'font-black text-black' : 'text-black/60' }}">
                                    All Products
                                    <i class="fa-solid fa-chevron-right text-xs"></i>
                                </a>
                            </li>
                            @foreach ($categories as $cat)
                                <li>
                                    <a href="{{ route('shop', ['category' => $cat->slug]) }}"
                                        class="flex justify-between items-center py-2 transition-all hover:text-black {{ request('category') == $cat->slug ? 'font-black text-black' : 'text-black/60' }}">
                                        {{ $cat->name }}
                                        <i class="fa-solid fa-chevron-right text-xs"></i>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    {{-- Price Filter --}}
                    <div class="py-6 border-b border-black/10">
                        <h3 class="text-xl font-bold mb-5">Price</h3>

                        {{-- Price Range Slider (0 to 200) --}}
                        <div class="px-2">
                            <input type="range" id="price-slider" min="0" max="200"
                                value="{{ request('max_price', 200) }}"
                                class="w-full h-1 bg-black/10 rounded-lg appearance-none cursor-pointer accent-black"
                                oninput="updatePriceLabel(this.value)">

                            <div class="flex justify-between mt-4 text-sm font-bold">
                                <span>$0</span>
                                <span id="price-label">${{ request('max_price', 200) }}</span>
                            </div>
                        </div>

                        {{-- <div class="py-6 border-b border-black/10">
                            <div class="flex justify-between items-center mb-5 font-bold">
                                <h3 class="text-xl font-bold mb-5">Colors</h3>
                            </div>
                            <div class="grid grid-cols-5 gap-3">
                                @foreach (['#00C12B', '#F50606', '#F5DD06', '#F57906', '#06CAF5', '#0000FF', '#7101E2', '#FF4DB8', '#FFFFFF', '#000000'] as $color)
                                    <button @click="selectedColor = '{{ $color }}'"
                                        class="w-9 h-9 rounded-full border border-black/10 flex items-center justify-center transition-all"
                                        :style="'background-color: {{ $color }}'">
                                        <template x-if="selectedColor === '{{ $color }}'">
                                            <i
                                                class="fa-solid fa-check {{ $color === '#FFFFFF' ? 'text-black' : 'text-white' }} text-[10px]"></i>
                                        </template>
                                    </button>
                                @endforeach
                            </div>
                        </div> --}}


                        {{-- Apply Filter Button (Design matching with your theme) --}}
                        <button onclick="applyPriceFilter()"
                            class="w-full mt-6 bg-black text-white py-3 rounded-full font-bold text-sm hover:bg-black/80 transition-all">
                            Apply Filter
                        </button>
                    </div>

                    <script>
                        // Label update karne ke liye jab slider move ho
                        function updatePriceLabel(val) {
                            document.getElementById('price-label').innerText = '$' + val;
                        }

                        // URL par filters bhejney ke liye
                        function applyPriceFilter() {
                            let maxPrice = document.getElementById('price-slider').value;
                            let url = new URL(window.location.href);

                            url.searchParams.set('min_price', '0');
                            url.searchParams.set('max_price', maxPrice);

                            window.location.href = url.href;
                        }
                    </script>
                </aside>

                {{-- Main Product Grid --}}
                <main class="flex-1">
                    <div class="flex items-center justify-between mb-6">
                        <h1 class="text-3xl font-black uppercase italic">{{ $pageTitle }}</h1>
                        <div class="flex items-center gap-4">
                            <button @click="mobileFilters = true"
                                class="lg:hidden bg-[#F0F0F0] w-10 h-10 rounded-full flex items-center justify-center">
                                <i class="fa-solid fa-sliders"></i>
                            </button>
                            <div class="hidden md:block text-sm">
                                <span class="text-black/60">
                                    Showing {{ $products->firstItem() ?? 0 }}-{{ $products->lastItem() ?? 0 }} of
                                    {{ $products->total() }} Products
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 lg:grid-cols-3 gap-x-4 gap-y-8 md:gap-x-5 md:gap-y-10">
                        @forelse($products as $p)
                            <div class="group">
                                <a href="{{ route('product.detail', $p->slug) }}" class="block">
                                    <div
                                        class="bg-[#F0EEED] rounded-[20px] aspect-square overflow-hidden mb-4 relative">
                                        @php
                                            // Bullet-proof Image Logic: Pehle check karein images relation exist karta hai ya nahi
                                            $displayImage = 'assets/website/images/no-image.png'; // Default fallback path

                                            if ($p->images()->get()) {
                                                $displayImage = $p->images()->get()->first()->image_path;
                                            }
                                        @endphp

                                        <img src="{{ asset($displayImage) }}" alt="{{ $p->name }}"
                                            class="w-full h-full object-cover group-hover:scale-110 transition-all duration-500">
                                    </div>

                                    <h3
                                        class="font-bold text-base md:text-lg truncate uppercase italic text-black group-hover:underline">
                                        {{ $p->name }}</h3>

                                    <div class="flex items-center gap-2 mt-2">
                                        @php
                                            // Sirf un reviews ka average jo approved hain
                                            $avgRating = $p->reviews()->where('is_approved', 1)->avg('rating') ?? 0;
                                            $totalReviews = $p->reviews()->where('is_approved', 1)->count();
                                        @endphp

                                        @if ($totalReviews > 0)
                                            <div class="flex text-yellow-400 text-sm">
                                                @for ($i = 1; $i <= 5; $i++)
                                                    <i
                                                        class="fa-{{ $i <= round($avgRating) ? 'solid' : 'regular' }} fa-star"></i>
                                                @endfor
                                            </div>
                                            <span
                                                class="text-xs font-medium text-black">{{ number_format($avgRating, 1) }}/<span
                                                    class="text-black/40">5</span></span>
                                        @else
                                            <span
                                                class="text-[10px] text-black/40 uppercase font-bold tracking-tighter">No
                                                reviews yet</span>
                                        @endif
                                    </div>

                                    <div class="flex items-center gap-2">
                                        <span
                                            class="font-bold text-xl md:text-2xl text-black">${{ number_format($p->price, 0) }}</span>
                                        @if ($p->old_price)
                                            <span
                                                class="text-black/40 font-bold text-xl line-through">${{ number_format($p->old_price, 0) }}</span>
                                            <span
                                                class="bg-[#FF3333]/10 text-[#FF3333] text-[10px] font-bold px-2 py-1 rounded-full">
                                                -{{ round((($p->old_price - $p->price) / $p->old_price) * 100) }}%
                                            </span>
                                        @endif
                                    </div>
                                </a>
                            </div>
                        @empty
                            <div class="col-span-full py-20 text-center">
                                <h2 class="text-2xl font-bold text-black/20 uppercase italic">No Products Found In This
                                    Category</h2>
                            </div>
                        @endforelse
                    </div>
                    <div class="mt-12 border-t border-black/10 pt-6">
                        {{ $products->links() }}
                    </div>
                </main>
            </div>
        </div>
    </div>
</x-master-website-layout>
