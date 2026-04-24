<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel | Shop.co</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Satoshi:wght@300;400;500;700;900&display=swap" rel="stylesheet">
    <style>body { font-family: 'Satoshi', sans-serif; }</style>
</head>
<body class="bg-[#FBFBFB] flex h-screen overflow-hidden text-[#1A1A1A]">

    <aside class="w-[280px] bg-white border-r border-black/5 flex flex-col shrink-0">
        <div class="p-8">
            <h1 class="text-2xl font-black uppercase tracking-tighter">Shop.co</h1>
            <p class="text-[10px] text-black/40 font-bold uppercase tracking-[2px] mt-1">Management Portal</p>
        </div>

        <nav class="flex-1 px-6 space-y-1">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3.5 {{ request()->routeIs('admin.dashboard') ? 'bg-black text-white shadow-lg shadow-black/10' : 'text-black/60 hover:bg-gray-50' }} rounded-2xl transition-all font-medium">
                <i class="fa-solid fa-grid-2 text-sm"></i> Dashboard Overview
            </a>

            <div class="pt-4 pb-2 px-4 text-[11px] font-bold text-black/30 uppercase tracking-widest">Inventory</div>

            <a href="#" class="flex items-center gap-3 px-4 py-3.5 text-black/60 hover:bg-gray-50 rounded-2xl transition-all font-medium">
                <i class="fa-solid fa-boxes-stacked text-sm"></i> All Products
            </a>
            <a href="{{ route('admin.products.create') }}" class="flex items-center gap-3 px-4 py-3.5 {{ request()->routeIs('admin.products.create') ? 'bg-black text-white' : 'text-black/60 hover:bg-gray-50' }} rounded-2xl transition-all font-medium">
                <i class="fa-solid fa-plus-circle text-sm"></i> Add New Product
            </a>
            <a href="#" class="flex items-center gap-3 px-4 py-3.5 text-black/60 hover:bg-gray-50 rounded-2xl transition-all font-medium">
                <i class="fa-solid fa-layer-group text-sm"></i> Categories
            </a>

            <div class="pt-4 pb-2 px-4 text-[11px] font-bold text-black/30 uppercase tracking-widest">Sales</div>

            <a href="#" class="flex items-center gap-3 px-4 py-3.5 text-black/60 hover:bg-gray-50 rounded-2xl transition-all font-medium">
                <i class="fa-solid fa-receipt text-sm"></i> Order List
                <span class="ml-auto bg-red-500 text-white text-[10px] px-2 py-0.5 rounded-full">5</span>
            </a>
        </nav>

        <div class="p-6 border-t border-black/5">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 text-red-500 font-bold hover:bg-red-50 rounded-2xl transition-all text-sm">
                    <i class="fa-solid fa-power-off"></i> Logout
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1 flex flex-col overflow-hidden">
        <header class="h-[80px] bg-white border-b border-black/5 flex items-center justify-between px-10 shrink-0">
            <div>
                <h2 class="text-xl font-bold">@yield('page_title')</h2>
                <p class="text-xs text-black/40">Welcome back, {{ Auth::user()->name }}</p>
            </div>

            <div class="flex items-center gap-6">
                <div class="relative">
                    <i class="fa-regular fa-bell text-xl text-black/40 cursor-pointer"></i>
                    <span class="absolute -top-1 -right-1 w-2 h-2 bg-red-500 rounded-full border-2 border-white"></span>
                </div>
                <div class="h-10 w-[1px] bg-black/5"></div>
                <div class="flex items-center gap-3">
                    <div class="text-right">
                        <p class="text-sm font-bold leading-none">{{ Auth::user()->name }}</p>
                        <p class="text-[10px] text-black/40 uppercase font-bold tracking-tighter">Administrator</p>
                    </div>
                    <div class="w-11 h-11 bg-[#F0F0F0] rounded-2xl flex items-center justify-center font-bold text-black/30">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                </div>
            </div>
        </header>

        <section class="flex-1 p-10 overflow-y-auto bg-[#FBFBFB]">
            @yield('content')
        </section>
    </main>

</body>
</html>
