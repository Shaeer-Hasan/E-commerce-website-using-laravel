<x-master-website-layout>

    @section('title', 'SHOP.CO | Find Clothes That Matches Your Style')

    <section class="relative bg-[#F2F0F1] overflow-hidden">
        <div class="container mx-auto px-4 flex flex-col lg:flex-row items-center">
            <div class="w-full lg:w-1/2 pt-10 md:pt-20 lg:pb-32 z-10 text-left">
                <h1
                    class="text-[36px] leading-[1.0] md:text-6xl lg:text-7xl font-black text-black tracking-tighter uppercase mb-4">
                    Find Products <br> That Matches <br> Your Style
                </h1>

                <p class="mt-4 text-gray-500 text-sm md:text-base max-w-lg leading-relaxed">
                    Browse through our diverse range of meticulously crafted essentials, designed to bring out your
                    individuality and cater to your sense of style.
                </p>

                <div class="mt-8 mb-10">
                    <a href="{{ url('/category/casual') }}"
                        class="inline-block bg-black text-white px-14 py-4 rounded-full font-medium text-base hover:bg-gray-800 transition-all w-full md:w-auto text-center">
                        Shop Now
                    </a>
                </div>

                <div class="flex flex-wrap justify-between md:justify-start gap-y-6 md:gap-x-12 mb-12">
                    <div class="w-[45%] md:w-auto border-r border-gray-300 pr-2 md:pr-12">
                        <h3 class="text-2xl md:text-4xl font-bold text-black">200+</h3>
                        <p class="text-gray-500 text-[12px] md:text-sm">International Brands</p>
                    </div>
                    <div class="w-[45%] md:w-auto md:border-r border-gray-300 pl-2 md:pl-0 md:pr-12">
                        <h3 class="text-2xl md:text-4xl font-bold text-black">2,000+</h3>
                        <p class="text-gray-500 text-[12px] md:text-sm">High-Quality Products</p>
                    </div>
                    <div class="w-full md:w-auto flex flex-col items-center md:items-start pt-2 md:pt-0">
                        <h3 class="text-2xl md:text-4xl font-bold text-black">30,000+</h3>
                        <p class="text-gray-500 text-[12px] md:text-sm">Happy Customers</p>
                    </div>
                </div>
            </div>

            <div class="w-full lg:w-1/2 relative flex items-end justify-center">
                <img src="{{ asset('assets/website/images/Main.png') }}" alt="Shop.co Models"
                    class="w-full h-auto object-contain z-10">

                <div class="absolute top-10 right-4 md:right-10 z-20">
                    <img src="{{ asset('assets/website/images/Vector (1).png') }}" alt="Star"
                        class="w-12 h-12 md:w-24 md:h-24">
                </div>
                <div class="absolute top-[40%] left-6 md:left-10 z-20">
                    <img src="{{ asset('assets/website/images/Vector.png') }}" alt="Star"
                        class="w-8 h-8 md:w-14 md:h-14">
                </div>
            </div>
        </div>
    </section>

    <div class="bg-black py-8 overflow-hidden">
        <div class="container mx-auto px-4">
            <div id="brand-container" class="relative flex items-center overflow-hidden">
                <div id="brand-slider"
                    class="flex items-center space-x-12 md:space-x-24 transition-transform ease-linear">
                    <img src="{{ asset('assets/website/images/Group.png') }}" alt="Versace"
                        class="h-6 md:h-8 shrink-0">
                    <img src="{{ asset('assets/website/images/zara-logo-1 1.png') }}" alt="Zara"
                        class="h-6 md:h-8 shrink-0">
                    <img src="{{ asset('assets/website/images/gucci-logo-1 1.png') }}" alt="Gucci"
                        class="h-6 md:h-8 shrink-0">
                    <img src="{{ asset('assets/website/images/prada-logo-1 1.png') }}" alt="Prada"
                        class="h-6 md:h-8 shrink-0">
                    <img src="{{ asset('assets/website/images/Group (1).png') }}" alt="Calvin Klein"
                        class="h-6 md:h-8 shrink-0">

                    <img src="{{ asset('assets/website/images/Group.png') }}" alt="Versace"
                        class="h-6 md:h-8 shrink-0">
                    <img src="{{ asset('assets/website/images/zara-logo-1 1.png') }}" alt="Zara"
                        class="h-6 md:h-8 shrink-0">
                    <img src="{{ asset('assets/website/images/gucci-logo-1 1.png') }}" alt="Gucci"
                        class="h-6 md:h-8 shrink-0">
                    <img src="{{ asset('assets/website/images/prada-logo-1 1.png') }}" alt="Prada"
                        class="h-6 md:h-8 shrink-0">
                    <img src="{{ asset('assets/website/images/Group (1).png') }}" alt="Calvin Klein"
                        class="h-6 md:h-8 shrink-0">
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const slider = document.getElementById('brand-slider');
            let scrollAmount = 0;

            function step() {
                scrollAmount += 1;
                if (scrollAmount >= slider.scrollWidth / 2) {
                    scrollAmount = 0;
                }
                slider.style.transform = `translateX(-${scrollAmount}px)`;
                requestAnimationFrame(step);
            }

            requestAnimationFrame(step);
        });
    </script>

    <section class="max-w-7xl mx-auto px-4 py-20 border-b border-black/10">
        <h2 class="text-4xl font-black uppercase text-center mb-12 italic tracking-tighter">New Arrivals</h2>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            @foreach ($newArrivals as $product)
                <div class="group cursor-pointer">
                    <a href="{{ route('product.detail', $product->id) }}" class="block">
                        <div
                            class="aspect-square bg-[#F0EEED] rounded-[20px] overflow-hidden mb-4 border border-black/5">
                            @if ($product->primaryImage)
                                <img src="{{ asset($product->primaryImage->image_path) }}"
                                    class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                            @else
                                <div
                                    class="w-full h-full flex items-center justify-center text-black/20 font-bold uppercase">
                                    No Image</div>
                            @endif
                        </div>

                        <h3 class="font-bold text-lg mb-1 truncate">{{ $product->name }}</h3>

                        <div class="flex items-center gap-2 mt-2">
                            @php
                                $avgRating = $product->reviews()->where('is_approved', 1)->avg('rating') ?? 0;
                                $totalReviews = $product->reviews()->where('is_approved', 1)->count();
                            @endphp

                            @if ($totalReviews > 0)
                                <div class="flex text-yellow-400 text-sm">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <i class="fa-{{ $i <= round($avgRating) ? 'solid' : 'regular' }} fa-star"></i>
                                    @endfor
                                </div>
                                <span class="text-xs font-medium text-black">{{ number_format($avgRating, 1) }}/<span
                                        class="text-black/40">5</span></span>
                            @else
                                <span class="text-[10px] text-black/40 uppercase font-bold tracking-tighter">No reviews
                                    yet</span>
                            @endif
                        </div>

                        <div class="flex items-center gap-3">
                            <span class="text-xl font-bold">${{ number_format($product->price, 2) }}</span>
                            @if ($product->sale_price)
                                <span
                                    class="text-xl font-bold text-black/40 line-through">${{ $product->sale_price }}</span>
                                <span
                                    class="bg-red-100 text-red-500 text-[10px] px-2 py-1 rounded-full font-bold">-20%</span>
                            @endif
                        </div>
                    </a>
                </div>
            @endforeach
        </div>

        <div class="text-center mt-12">
            <a href="{{ route('shop') }}"
                class="px-14 py-4 border border-black/10 rounded-full font-bold hover:bg-black hover:text-white transition-all">View
                All</a>
        </div>
    </section>

    <style>
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>

    <section class="max-w-7xl mx-auto px-4 py-20 border-b border-black/10">
        <div class="container mx-auto px-4">
            <h2 class="text-4xl font-black uppercase text-center mb-12 italic tracking-tighter">
                Top Selling
            </h2>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                @foreach ($topSelling as $product)
                    <div class="group cursor-pointer">
                        <a href="{{ route('product.detail', $product->slug) }}" class="block">
                            <div
                                class="aspect-square bg-[#F0EEED] rounded-[20px] overflow-hidden mb-4 border border-black/5">
                                @if ($product->primaryImage)
                                    <img src="{{ asset($product->primaryImage->image_path) }}"
                                        class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                @else
                                    <div
                                        class="w-full h-full flex items-center justify-center text-black/20 font-bold uppercase">
                                        No Image
                                    </div>
                                @endif
                            </div>

                            <h3 class="font-bold text-lg mb-1 truncate uppercase tracking-tight">{{ $product->name }}
                            </h3>

                            <div class="flex items-center gap-2 mt-2">
                                @php
                                    $avgRating = $product->reviews()->where('is_approved', 1)->avg('rating') ?? 0;
                                    $totalReviews = $product->reviews()->where('is_approved', 1)->count();
                                @endphp

                                @if ($totalReviews > 0)
                                    <div class="flex text-yellow-400 text-sm">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <i
                                                class="fa-{{ $i <= round($avgRating) ? 'solid' : 'regular' }} fa-star"></i>
                                        @endfor
                                    </div>
                                    <span class="text-xs font-medium text-black">
                                        {{ number_format($avgRating, 1) }}/<span class="text-black/40">5</span>
                                    </span>
                                @else
                                    <span class="text-[10px] text-black/40 uppercase font-bold tracking-tighter">No
                                        reviews yet</span>
                                @endif
                            </div>

                            <div class="flex items-center gap-3">
                                <span class="text-xl font-bold">${{ number_format($product->price, 2) }}</span>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>

            <div class="text-center mt-12">
                <a href="{{ route('shop') }}"
                    class="px-14 py-4 border border-black/10 rounded-full font-bold hover:bg-black hover:text-white transition-all">
                    View All
                </a>
            </div>
        </div>
    </section>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-5">

        <a href="{{ route('shop', ['category' => 'casual']) }}"
            class="relative group bg-white rounded-[20px] overflow-hidden h-[190px] md:h-[289px] flex">
            <span
                class="absolute top-4 left-6 md:top-6 md:left-8 text-2xl md:text-4xl font-bold text-black z-20">Casual</span>
            <img src="{{ asset('assets/website/images/casual.png') }}" alt="Casual Style"
                class="absolute right-0 top-0 w-full h-full object-cover md:object-right-top group-hover:scale-105 transition-transform duration-700 z-10">
        </a>

        <a href="{{ route('shop', ['category' => 'formal']) }}"
            class="relative group bg-white rounded-[20px] overflow-hidden h-[190px] md:h-[289px] md:col-span-2 flex">
            <span
                class="absolute top-4 left-6 md:top-6 md:left-8 text-2xl md:text-4xl font-bold text-black z-20">Formal</span>
            <img src="{{ asset('assets/website/images/formal.png') }}" alt="Formal Style"
                class="absolute right-0 top-0 w-full h-full object-cover md:object-right-top group-hover:scale-105 transition-transform duration-700 z-10">
        </a>

        <a href="{{ route('shop', ['category' => 'party']) }}"
            class="relative group bg-white rounded-[20px] overflow-hidden h-[190px] md:h-[289px] md:col-span-2 flex">
            <span
                class="absolute top-4 left-6 md:top-6 md:left-8 text-2xl md:text-4xl font-bold text-black z-20">Party</span>
            <img src="{{ asset('assets/website/images/party.png') }}" alt="Party Style"
                class="absolute right-0 top-0 w-full h-full object-cover md:object-right-top group-hover:scale-105 transition-transform duration-700 z-10">
        </a>

        <a href="{{ route('shop', ['category' => 'gym']) }}"
            class="relative group bg-white rounded-[20px] overflow-hidden h-[190px] md:h-[289px] flex">
            <span
                class="absolute top-4 left-6 md:top-6 md:left-8 text-2xl md:text-4xl font-bold text-black z-20">Gym</span>
            <img src="{{ asset('assets/website/images/gym.png') }}" alt="Gym Style"
                class="absolute right-0 top-0 w-full h-full object-cover md:object-right-top group-hover:scale-105 transition-transform duration-700 z-10">
        </a>

    </div>

    <section class="container mx-auto px-4 py-12 md:py-20 overflow-hidden">
        <div class="flex items-end justify-between mb-8 md:mb-10">
            <h2 class="text-[32px] md:text-5xl font-black text-black uppercase tracking-tighter">Our Happy Customers
            </h2>
            <div class="flex gap-4">
                <button onclick="slideTestimonials('prev')"
                    class="text-xl md:text-2xl hover:text-gray-400 transition-colors">
                    <i class="fa-solid fa-arrow-left"></i>
                </button>
                <button onclick="slideTestimonials('next')"
                    class="text-xl md:text-2xl hover:text-gray-400 transition-colors">
                    <i class="fa-solid fa-arrow-right"></i>
                </button>
            </div>
        </div>

        <div class="relative">
            <div id="testimonial-track" class="flex gap-4 md:gap-6 transition-transform duration-500 ease-in-out">
                @forelse($testimonials as $review)
                    @include('partials.review-card', ['review' => $review])
                @empty
                    <p class="text-black/40 italic">No testimonials yet.</p>
                @endforelse
            </div>
        </div>
    </section>

    @push('scripts')
        <script>
            let currentSlide = 0;
            const track = document.getElementById('testimonial-track');

            function slideTestimonials(direction) {
                const isMobile = window.innerWidth < 768;
                const cardWidth = isMobile ? 340 + 16 : 400 + 24; // Card width + gap
                const visibleCards = isMobile ? 1 : 3;
                const maxSlides = track.children.length - visibleCards;

                if (direction === 'next' && currentSlide < maxSlides) {
                    currentSlide++;
                } else if (direction === 'prev' && currentSlide > 0) {
                    currentSlide--;
                }

                track.style.transform = `translateX(-${currentSlide * cardWidth}px)`;
            }

            window.addEventListener('resize', () => {
                currentSlide = 0;
                track.style.transform = `translateX(0)`;
            });
        </script>
    @endpush.

</x-master-website-layout>
