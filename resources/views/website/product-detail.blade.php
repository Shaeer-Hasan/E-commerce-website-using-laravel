<x-master-website-layout>
    <nav class="container mx-auto px-4 py-6 text-black/60 text-sm md:text-base">
        <ol class="flex items-center gap-2">
            <li><a href="/" class="hover:text-black">Home</a></li>
            <li><i class="fa-solid fa-chevron-right text-[10px]"></i></li>
            <li><a href="{{ route('shop') }}" class="hover:text-black">Shop</a></li>
            <li><i class="fa-solid fa-chevron-right text-[10px]"></i></li>
            <li class="text-black font-medium">{{ $product->name }}</li>
        </ol>
    </nav>
    <section class="container mx-auto px-4 py-8">
        <div class="flex flex-col lg:flex-row gap-8 lg:gap-10">
            <div class="flex flex-col lg:flex-row-reverse gap-3 md:gap-4 lg:w-[610px]">
                <div class="flex-1 bg-[#F0EEED] rounded-[20px] overflow-hidden aspect-[0.9/1] md:aspect-square">
                    @php
                        // Use the null-safe operator ?-> to prevent "count() on null"

                        $primaryPath = $product->primaryImage?->image_path;
                        $firstPath = $product->images()?->get()->first()?->image_path;

                        $displayImage = $primaryPath ?? ($firstPath ?? 'uploads/placeholder.png');
                    @endphp

                    <img id="main-product-image" src="{{ asset($displayImage) }}" alt="{{ $product->name }}"
                        class="w-full h-full object-cover transition-all duration-300">
                </div>

                <div class="flex flex-row lg:flex-col gap-3 md:gap-4 w-full lg:w-[152px]">
                    @forelse ($product->images()->get() ?? [] as $image)
                        <button type="button" onclick="changeImage(this)"
                            class="thumbnail-btn flex-1 aspect-square bg-[#F0EEED] rounded-[20px] overflow-hidden border-2 {{ $loop->first ? 'border-black' : 'border-transparent' }} transition-all hover:border-black/50">
                            <img src="{{ asset($image->image_path) }}" alt="Thumbnail"
                                class="w-full h-full object-cover pointer-events-none">
                        </button>
                    @empty
                        <div
                            class="flex-1 aspect-square bg-[#F0EEED] rounded-[20px] border border-black/5 flex items-center justify-center text-xs">
                            No Images</div>
                    @endforelse
                </div>
            </div>

            <div class="flex flex-col flex-1">
                <h1 class="text-[32px] md:text-5xl font-black uppercase mb-3 tracking-tighter leading-tight text-black">
                    {{ $product->name }}
                </h1>

                <div class="flex items-center gap-3 mb-4">
                    @php
                        $avgRating = $product->reviews()->where('is_approved', 1)->avg('rating') ?? 0;
                        $totalReviews = $product->reviews()->where('is_approved', 1)->count();

                        $fullStars = floor($avgRating);
                        $hasHalfStar = $avgRating - $fullStars >= 0.5;
                    @endphp

                    <div class="flex text-[#FFC633] text-lg">
                        @if ($totalReviews > 0)
                            @for ($i = 1; $i <= 5; $i++)
                                @if ($i <= $fullStars)
                                    <i class="fa-solid fa-star"></i>
                                @elseif($hasHalfStar && $i == $fullStars + 1)
                                    <i class="fa-solid fa-star-half-stroke"></i>
                                    @php $hasHalfStar = false; @endphp {{-- Sirf ek baar half star dikhayen --}}
                                @else
                                    <i class="fa-regular fa-star"></i>
                                @endif
                            @endfor
                        @else
                            @for ($i = 1; $i <= 5; $i++)
                                <i class="fa-regular fa-star text-gray-300"></i>
                            @endfor
                        @endif
                    </div>

                    <span class="text-black text-sm md:text-base">
                        @if ($totalReviews > 0)
                            {{ number_format($avgRating, 1) }}/<span class="text-black/60">5</span>
                        @else
                            <span class="text-black/40 italic">No ratings yet</span>
                        @endif
                    </span>
                </div>

                <div class="flex items-center gap-3 mb-6">
                    <span
                        class="text-2xl md:text-[32px] font-bold text-black">${{ number_format($product->price) }}</span>
                    @if ($product->old_price)
                        <span
                            class="text-2xl md:text-[32px] font-bold text-black/30 line-through">${{ number_format($product->old_price) }}</span>
                        <span
                            class="bg-[#FF3333]/10 text-[#FF3333] px-3.5 py-1.5 rounded-full text-xs md:text-sm font-medium">
                            -{{ round((($product->old_price - $product->price) / $product->old_price) * 100) }}%
                        </span>
                    @endif
                </div>

                <p class="text-black/60 text-sm md:text-base leading-relaxed mb-6 border-b border-black/10 pb-6">
                    {{ $product->description }}
                </p>

                <form action="{{ route('cart.add') }}" method="POST" id="addToCartForm">
                    @csrf
                    <input type="hidden" name="id" value="{{ $product->id }}">
                    <input type="hidden" name="name" value="{{ $product->name }}">
                    <input type="hidden" name="price" value="{{ $product->price }}">
                    <input type="hidden" name="image" value="{{ $displayImage }}">
                    {{-- <input type="hidden" name="color" id="selected_color_input" value="#4F4631"> --}}
                    <input type="hidden" name="size" id="selected_size_input" value="Medium">
                    <input type="hidden" name="quantity" id="quantity_input" value="1">

                    {{-- <div class="mb-6 border-b border-black/10 pb-6">
                        <h3 class="text-black/60 text-sm md:text-base mb-4 font-medium">Select Colors</h3>
                        <div class="flex gap-4">
                            <button type="button" onclick="selectColor(this, '#4F4631')"
                                class="w-9 h-9 md:w-10 md:h-10 rounded-full bg-[#4F4631] flex items-center justify-center text-white ring-2 ring-offset-2 ring-black">
                                <i class="fa-solid fa-check"></i>
                            </button>
                            <button type="button" onclick="selectColor(this, '#314F4A')"
                                class="w-9 h-9 md:w-10 md:h-10 rounded-full bg-[#314F4A] flex items-center justify-center text-white"></button>
                            <button type="button" onclick="selectColor(this, '#31344F')"
                                class="w-9 h-9 md:w-10 md:h-10 rounded-full bg-[#31344F] flex items-center justify-center text-white"></button>
                        </div>
                    </div> --}}
                    <div class="mb-6 border-b border-black/10 pb-6">
                        <h3 class="text-black/60 text-sm md:text-base mb-4 font-medium">Choose Size</h3>
                        <div class="flex flex-wrap gap-2 md:gap-3">
                            @foreach (['Small', 'Medium', 'Large', 'X-Large'] as $size)
                                <button type="button" onclick="selectSize(this, '{{ $size }}')"
                                    class="size-btn px-6 md:px-7 py-2.5 md:py-3 rounded-full text-sm md:text-base transition-all {{ $size == 'Medium' ? 'bg-black text-white' : 'bg-[#F0F0F0] text-black/60 hover:bg-black hover:text-white' }}">
                                    {{ $size }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <div class="flex gap-3 md:gap-5">
                        <div
                            class="flex items-center justify-between w-[110px] md:w-[170px] bg-[#F0F0F0] rounded-full px-4 md:px-5 py-3 md:py-4">
                            <button type="button" onclick="updateQty(-1)"
                                class="text-xl md:text-2xl font-medium">-</button>
                            <span id="quantity_display" class="text-sm md:text-base font-bold">1</span>
                            <button type="button" onclick="updateQty(1)"
                                class="text-xl md:text-2xl font-medium">+</button>
                        </div>
                        <button type="submit"
                            class="flex-1 bg-black text-white rounded-full py-3 md:py-4 font-medium text-sm md:text-base hover:bg-black/90 transition-all active:scale-95 uppercase">
                            Add to Cart
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <div class="container mx-auto px-4 mt-12 md:mt-20">
        <div class="flex border-b border-black/10">
            <button onclick="switchTab(event, 'details')"
                class="tab-btn flex-1 pb-4 text-center transition-all text-base md:text-xl text-black/60 hover:text-black">
                Product Details
            </button>
            <button onclick="switchTab(event, 'reviews')"
                class="tab-btn flex-1 pb-4 text-center transition-all text-base md:text-xl text-black border-b-2 border-black font-medium">
                Rating & Reviews
            </button>
            <button onclick="switchTab(event, 'faqs')"
                class="tab-btn flex-1 pb-4 text-center transition-all text-base md:text-xl text-black/60 hover:text-black">
                FAQs
            </button>
        </div>

        <div id="details" class="tab-content hidden py-12">
            <div class="flex flex-col lg:flex-row gap-12 items-start">
                <div class="lg:w-1/2 space-y-8">
                    <div>
                        <h3 class="text-2xl font-black uppercase tracking-tighter mb-4 italic">Product Specifications
                        </h3>
                        <p class="text-black/60 text-sm md:text-base leading-relaxed">
                            {{ $product->description }} {{ $product->long_description }}
                        </p>
                    </div>
                    <div class="grid grid-cols-2 gap-y-6 gap-x-4 border-t border-black/5 pt-8">
                        <div>
                            <h4 class="font-bold text-sm uppercase mb-1">Category</h4>
                            <p class="text-black/60 text-sm">{{ $product->category->name ?? 'General' }}</p>
                        </div>
                        <div>
                            <h4 class="font-bold text-sm uppercase mb-1">Availability</h4>
                            <p class="text-black/60 text-sm">{{ $product->stock > 0 ? 'In Stock' : 'Out of Stock' }}
                            </p>
                        </div>
                    </div>
                </div>
                <div class="lg:w-1/2 grid grid-cols-2 gap-4">
                    @if ($product->images()->get())
                        @foreach ($product->images()->get()->take(2) as $img)
                            <div class="aspect-[4/5] bg-[#F0EEED] rounded-[20px] overflow-hidden">
                                <img src="{{ asset($img->image_path) }}" class="w-full h-full object-cover">
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>

        <div id="reviews" class="tab-content py-10">
            <div class="mt-8 border-t border-black/10 pt-8">
                <div class="flex items-center justify-between mb-8">
                    <h3 class="text-2xl font-black uppercase italic">All Reviews
                        ({{ $product->reviews->where('is_approved', 1)->count() }})</h3>
                    <button onclick="openReviewModal()"
                        class="bg-black text-white px-6 py-3 rounded-full text-sm font-bold">Write a Review</button>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @forelse($product->reviews->where('is_approved', 1) as $review)
                        @include('partials.review-card', ['review' => $review])
                    @empty
                        <div class="col-span-full py-10 text-center bg-gray-50 rounded-[20px]">
                            <p class="text-black/40 italic">No reviews yet for this product. Be the first to review!
                            </p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <div id="faqs" class="tab-content hidden py-10 max-w-4xl mx-auto space-y-4">
            @php
                $faqs = [
                    [
                        'q' => 'What is the estimated delivery time?',
                        'a' => 'Standard delivery takes 3-5 business days within the country.',
                    ],
                    [
                        'q' => 'Can I change my order after it\'s been placed?',
                        'a' => 'Orders can be modified within 2 hours of placement.',
                    ],
                    [
                        'q' => 'What is your return policy?',
                        'a' => 'We offer a 30-day easy return policy for all unused items.',
                    ],
                ];
            @endphp
            @foreach ($faqs as $faq)
                <div class="border border-black/10 rounded-[20px] overflow-hidden">
                    <button onclick="toggleAccordion(this)"
                        class="w-full px-6 py-5 flex items-center justify-between text-left font-bold text-lg hover:bg-black/5 transition-all">
                        {{ $faq['q'] }}
                        <i class="fa-solid fa-plus transition-transform duration-300"></i>
                    </button>
                    <div class="max-h-0 overflow-hidden transition-all duration-300 ease-in-out bg-gray-50/50">
                        <p class="px-6 py-5 text-black/60">{{ $faq['a'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <section class="container mx-auto px-4 py-16">
        <h2 class="text-3xl md:text-5xl font-black text-center uppercase mb-10">You Might Also Like</h2>
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 md:gap-5 mb-12">
            @forelse( $relatedProducts as $related)
                <a href="{{ route('product.detail', $related->slug) }}" class="group">
                    <div
                        class="bg-[#F0EEED] rounded-[20px] aspect-square overflow-hidden mb-4 transition-transform duration-300 group-hover:scale-105">
                        @php
                            $relImg = $related->images()->get()
                                ? $related->images()->get()->first()->image_path
                                : 'assets/website/images/no-image.png';
                        @endphp
                        <img src="{{ asset($relImg) }}" class="w-full h-full object-cover">
                    </div>
                    <h3 class="font-bold text-base md:text-xl mb-1 text-black truncate italic uppercase">
                        {{ $related->name }}</h3>
                    <div class="flex items-center gap-2 mt-2">
                        @php
                            // Sirf un reviews ka average jo approved hain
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
                    <div class="font-bold text-xl md:text-2xl text-black">${{ number_format($related->price) }}</div>
                </a>
            @empty
                <p class="col-span-full text-center text-black/40 italic">No related products found.</p>
            @endforelse
        </div>
        <div class="flex justify-center">
            <a href="{{ route('shop') }}"
                class="px-14 py-4 border border-black/10 rounded-full font-medium hover:bg-black hover:text-white transition-all uppercase text-sm tracking-widest">
                View All
            </a>
        </div>
    </section>
    <div id="reviewModal"
        class="fixed inset-0 z-[100] hidden items-center justify-center bg-black/50 backdrop-blur-sm px-4">
        <div class="bg-white rounded-[20px] w-full max-w-lg overflow-hidden shadow-2xl">
            <div class="flex justify-between items-center p-6 border-b border-gray-100">
                <h3 class="text-xl font-black uppercase italic">Write a Review</h3>
                <button onclick="closeReviewModal()" class="text-gray-400 hover:text-black transition-colors">
                    <i class="fa-solid fa-xmark text-xl"></i>
                </button>
            </div>

            <form action="{{ route('reviews.store') }}" method="POST" class="p-6">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">

                <div class="mb-5">
                    <label class="block text-sm font-bold uppercase mb-2">Rating</label>
                    <select name="rating" required
                        class="w-full bg-[#F0F0F0] border-none rounded-xl py-3 px-4 focus:ring-2 focus:ring-black">
                        <option value="5">5 Stars - Excellent</option>
                        <option value="4">4 Stars - Very Good</option>
                        <option value="3">3 Stars - Good</option>
                        <option value="2">2 Stars - Poor</option>
                        <option value="1">1 Star - Very Poor</option>
                    </select>
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-bold uppercase mb-2">Your Review</label>
                    <textarea name="comment" rows="4" required
                        class="w-full bg-[#F0F0F0] border-none rounded-xl py-3 px-4 focus:ring-2 focus:ring-black"
                        placeholder="Tell us what you think about this product..."></textarea>
                </div>

                <button type="submit"
                    class="w-full bg-black text-white py-4 rounded-full font-bold uppercase tracking-widest hover:bg-black/90 transition-all active:scale-95">
                    Submit Review
                </button>
            </form>
        </div>
    </div>

    <script>
        let currentQty = 1;

        function updateQty(val) {
            currentQty += val;
            if (currentQty < 1) currentQty = 1;
            document.getElementById('quantity_display').innerText = currentQty;
            document.getElementById('quantity_input').value = currentQty;
        }

        function switchTab(evt, tabName) {
            const contents = document.getElementsByClassName("tab-content");
            for (let i = 0; i < contents.length; i++) contents[i].classList.add("hidden");
            const buttons = document.getElementsByClassName("tab-btn");
            for (let i = 0; i < buttons.length; i++) {
                buttons[i].classList.remove("text-black", "border-b-2", "border-black", "font-medium");
                buttons[i].classList.add("text-black/60");
            }
            document.getElementById(tabName).classList.remove("hidden");
            evt.currentTarget.classList.add("text-black", "border-b-2", "border-black", "font-medium");
            evt.currentTarget.classList.remove("text-black/60");
        }

        function changeImage(btn) {
            const mainImg = document.getElementById('main-product-image');
            const newSrc = btn.querySelector('img').src;
            mainImg.src = newSrc;
            btn.parentElement.querySelectorAll('button').forEach(b => b.classList.replace('border-black',
                'border-transparent'));
            btn.classList.replace('border-transparent', 'border-black');
        }

        function selectSize(btn, size) {
            document.querySelectorAll('.size-btn').forEach(b => {
                b.className =
                    "size-btn px-6 md:px-7 py-2.5 md:py-3 bg-[#F0F0F0] rounded-full text-black/60 text-sm md:text-base hover:bg-black hover:text-white transition-all";
            });
            btn.className = "size-btn px-6 md:px-7 py-2.5 md:py-3 bg-black rounded-full text-white text-sm md:text-base";
            document.getElementById('selected_size_input').value = size;
        }

        // function selectColor(btn, colorCode) {
        //     btn.parentElement.querySelectorAll('button').forEach(b => {
        //         b.classList.remove('ring-2', 'ring-offset-2', 'ring-black');
        //         b.innerHTML = "";
        //     });
        //     btn.classList.add('ring-2', 'ring-offset-2', 'ring-black');
        //     btn.innerHTML = '<i class="fa-solid fa-check"></i>';
        //     document.getElementById('selected_color_input').value = colorCode;
        // }

        function toggleAccordion(btn) {
            const content = btn.nextElementSibling;
            const icon = btn.querySelector('i');
            if (content.style.maxHeight) {
                content.style.maxHeight = null;
                icon.classList.replace('fa-minus', 'fa-plus');
            } else {
                content.style.maxHeight = content.scrollHeight + "px";
                icon.classList.replace('fa-plus', 'fa-minus');
            }
        }

        document.getElementById('addToCartForm').addEventListener('submit', function(e) {
            e.preventDefault();

            let formData = new FormData(this);

            fetch("{{ route('cart.add') }}", {
                    method: "POST",
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': "{{ csrf_token() }}"
                    }
                })
                .then(res => res.json())
                .then(data => {
                    if (data.status === 'success') {
                        toastr.success(data.message);
                        updateHeaderCartCount(data.cartCount);
                    }
                });
        });

        function openReviewModal() {
            const modal = document.getElementById('reviewModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.style.overflow = 'hidden'; // Scroll rokne ke liye
        }

        function closeReviewModal() {
            const modal = document.getElementById('reviewModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.style.overflow = 'auto'; // Scroll wapas on karne ke liye
        }

        // Modal ke baahir click karne par band ho jaye
        window.onclick = function(event) {
            const modal = document.getElementById('reviewModal');
            if (event.target == modal) {
                closeReviewModal();
            }
        }
    </script>
</x-master-website-layout>
