<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'E-Shop | Quality Products')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

    @stack('styles')
</head>

<body class="bg-gray-50 font-sans">

    @include('website.layout.header')
    <!-- Page Heading -->
    @isset($header)
        <header class="bg-white shadow">
            <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                {{ $header }}
            </div>
        </header>
    @endisset
    <main>
        {{ $slot }}
    </main>

    @include('website.layout.footer')

    @stack('scripts')

</body>

<script>
    // Ye function kahin se bhi call ho sakta hai
    function updateHeaderCartCount(count) {
        const cartBadge = document.getElementById('cart-count');
        if (cartBadge) {
            cartBadge.innerText = count;
            if (count > 0) {
                cartBadge.classList.remove('hidden');
            } else {
                cartBadge.classList.add('hidden');
            }
        }
    }

    document.getElementById('main-search').addEventListener('input', function(e) {
        let query = e.target.value;
        let resultsDiv = document.getElementById('search-results');

        if (query.length > 2) { // 2 characters se zyada par search shuru ho
            fetch(`{{ route('products.search') }}?query=${query}`)
                .then(res => res.json())
                .then(data => {
                    resultsDiv.innerHTML = '';
                    if (data.length > 0) {
                        resultsDiv.classList.remove('hidden');
                        data.forEach(product => {
                            // Image handle karne ke liye (Aapka asset path)
                            let imageUrl =
                                `{{ asset('assets/products/') }}/${product.image || 'default.png'}`;

                            resultsDiv.innerHTML += `
                            <a href="/product/${product.slug}" class="flex items-center gap-4 p-4 hover:bg-[#F0F0F0] transition-all border-b border-black/5 last:border-0">
                                <img src="${imageUrl}" class="w-12 h-12 object-cover rounded-lg">
                                <div>
                                    <h4 class="font-bold text-sm text-black">${product.name}</h4>
                                    <p class="text-xs text-black/60">$${product.price}</p>
                                </div>
                            </a>
                        `;
                        });
                    } else {
                        resultsDiv.innerHTML =
                            '<p class="p-4 text-sm text-black/40">No products found.</p>';
                        resultsDiv.classList.remove('hidden');
                    }
                });
        } else {
            resultsDiv.classList.add('hidden');
        }
    });

    // Click outside to close results
    document.addEventListener('click', function(e) {
        if (!document.getElementById('main-search').contains(e.target)) {
            document.getElementById('search-results').classList.add('hidden');
        }
    });

    let currentSlide = 0;

    function slideTestimonials(direction) {
        const track = document.getElementById('testimonial-track');
        const cards = track.children;
        const cardWidth = cards[0].offsetWidth + 24; // Width + gap
        const maxSlides = cards.length - 1;

        if (direction === 'next' && currentSlide < maxSlides) {
            currentSlide++;
        } else if (direction === 'prev' && currentSlide > 0) {
            currentSlide--;
        }

        track.style.transform = `translateX(-${currentSlide * cardWidth}px)`;
    }
    // Toastr Settings
    toastr.options = {
        "closeButton": true,
        "progressBar": true,
        "positionClass": "toast-top-right", // Aap "toast-bottom-right" bhi kar sakte hain
        "timeOut": "3000",
    }
</script>

<script>
    @if (Session::has('success'))
        toastr.success("{{ Session::get('success') }}");
    @endif

    @if (Session::has('error'))
        toastr.error("{{ Session::get('error') }}");
    @endif

    @if (Session::has('info'))
        toastr.info("{{ Session::get('info') }}");
    @endif

    @if (Session::has('warning'))
        toastr.warning("{{ Session::get('warning') }}");
    @endif
</script>

</html>
