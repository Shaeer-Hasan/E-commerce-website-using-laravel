<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Shop.co Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>

<body class="font-sans antialiased bg-[#FBFBFB] text-[#1A1A1A]">
    <x-toast />
    <div class="flex h-screen overflow-hidden">

        <aside class="w-[280px] bg-white border-r border-black/5 flex flex-col shrink-0 hidden lg:flex">
            <div class="p-8">
                <h1 class="text-2xl font-black uppercase tracking-tighter">Shop.co</h1>
                <p class="text-[10px] text-black/40 font-bold uppercase tracking-widest mt-1">Admin Panel</p>
            </div>

            <nav class="flex-1 px-6 space-y-2">
                <a href="{{ route('admin.dashboard') }}"
                    class="flex items-center gap-3 px-4 py-3.5 {{ request()->routeIs('admin.dashboard') ? 'bg-black text-white shadow-lg shadow-black/10' : 'text-black/60 hover:bg-gray-50' }} rounded-2xl transition-all font-medium">
                    <i class="fa-solid fa-chart-line"></i> Dashboard
                </a>
                <a href="{{ route('admin.products.create') }}"
                    class="flex items-center gap-3 px-4 py-3.5 {{ request()->routeIs('admin.products.create') ? 'bg-black text-white' : 'text-black/60 hover:bg-gray-50' }} rounded-2xl transition-all font-medium">
                    <i class="fa-solid fa-plus-circle"></i> Add Product
                </a>
                <a href="{{ route('admin.categories.index') }}"
                    class="flex items-center gap-3 px-4 py-3.5 {{ request()->routeIs('admin.categories.index') ? 'bg-black text-white shadow-lg' : 'text-black/60 hover:bg-gray-50' }} rounded-2xl transition-all font-medium">
                    <i class="fa-solid fa-layer-group text-sm"></i> Categories
                </a>
                <a href="{{ route('admin.orders.index') }}"
                    class="flex items-center gap-3 px-4 py-3.5 {{ request()->routeIs('admin.orders.index') ? 'bg-black text-white shadow-lg' : 'text-black/60 hover:bg-gray-50' }} rounded-2xl transition-all font-medium">
                    <i class="fa-solid fa-cart-shopping mr-2"></i> Manage Orders
                </a>
                {{-- <a href="#"
                    class="flex items-center gap-3 px-4 py-3.5 text-black/60 hover:bg-gray-50 rounded-2xl transition-all font-medium">
                    <i class="fa-solid fa-boxes-stacked"></i> Inventory List
                </a> --}}
            </nav>

            <div class="p-6 border-t border-black/5">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="w-full flex items-center gap-3 px-4 py-3 text-red-500 font-bold hover:bg-red-50 rounded-2xl transition-all text-sm">
                        <i class="fa-solid fa-power-off"></i> Logout
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex-1 flex flex-col overflow-hidden">
            <header class="h-[80px] bg-white border-b border-black/5 flex items-center justify-between px-10 shrink-0">
                <div class="flex items-center gap-6">
                    <a href="javascript:history.back()"
                        class="group flex items-center gap-2 text-black/40 hover:text-black transition-all">
                        <div
                            class="w-8 h-8 rounded-full border border-black/5 flex items-center justify-center group-hover:bg-black group-hover:text-white transition-all">
                            <i class="fa-solid fa-arrow-left text-xs"></i>
                        </div>
                    </a>

                    <h2 class="font-bold text-xl uppercase tracking-tighter text-black">Management Console</h2>
                </div>

                <div class="flex items-center gap-4 text-sm font-bold">
                    {{ Auth::user()->name }}
                    <div
                        class="w-10 h-10 bg-black text-white rounded-full flex items-center justify-center font-black text-xs">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                </div>
            </header>

            <main class="flex-1 overflow-y-auto p-10 bg-[#FBFBFB]">
                {{ $slot }} </main>
        </div>
    </div>
    <script>
        // Ye function har page par available hona chahiye
        window.showToast = function(message, type = 'success') {
            // Alpine.js component ko select karein
            const toast = document.querySelector('[x-data]');
            if (toast && toast.__x) {
                toast.__x.$data.message = message;
                toast.__x.$data.type = type;
                toast.__x.$data.show = true;

                // 4 seconds baad gayab ho jaye
                setTimeout(() => {
                    toast.__x.$data.show = false;
                }, 4000);
            } else {
                // Backup agar Alpine load nahi hua
                console.error("Toast component or Alpine.js not found!");
            }
        }
    </script>
</body>

</html>
