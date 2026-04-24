<x-app-layout>
    <div class="p-6 lg:p-12 bg-[#FBFBFB] min-h-screen">
        <div class="max-w-5xl mx-auto">
            <div class="flex items-center gap-4 mb-10">
                <a href="{{ route('admin.dashboard') }}"
                    class="w-12 h-12 bg-white border border-black/5 rounded-2xl flex items-center justify-center hover:shadow-xl transition-all group">
                    <i class="fa-solid fa-chevron-left text-black/30 group-hover:text-black transition-colors"></i>
                </a>
                <div>
                    <h2 class="text-3xl font-black uppercase tracking-tighter text-black">Add New Product</h2>
                    <p class="text-[10px] text-black/40 font-bold uppercase tracking-widest">Inventory Management</p>
                </div>
            </div>
            @if ($errors->any())
                <div style="color: red; border: 1px solid red; padding: 10px;">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data"
                class="grid grid-cols-1 lg:grid-cols-3 gap-10">
                @csrf

                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-white p-8 rounded-[32px] shadow-sm border border-black/5">
                        <div class="space-y-6">
                            <div>
                                <label
                                    class="block text-xs font-black uppercase text-black/40 mb-2 tracking-widest">Product
                                    Title</label>
                                <input type="text" name="name" required
                                    class="w-full bg-[#F0F0F0] border-none rounded-2xl py-4 px-6 focus:ring-2 focus:ring-black/5">
                            </div>
                            <div>
                                <label
                                    class="block text-xs font-black uppercase text-black/40 mb-2 tracking-widest">Description</label>
                                <textarea name="description" rows="6"
                                    class="w-full bg-[#F0F0F0] border-none rounded-[24px] py-4 px-6 focus:ring-2 focus:ring-black/5 resize-none"></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white p-8 rounded-[32px] shadow-sm border border-black/5 grid grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-black uppercase text-black/40 mb-2 tracking-widest">Price
                                ($)</label>
                            <input type="number" name="price" step="0.01" required
                                class="w-full bg-[#F0F0F0] border-none rounded-2xl py-4 px-6">
                        </div>
                        <div>
                            <label class="block text-xs font-black uppercase text-black/40 mb-2 tracking-widest">SKU
                                Code</label>
                            <input type="text" name="sku" required
                                class="w-full bg-[#F0F0F0] border-none rounded-2xl py-4 px-6">
                        </div>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="bg-white p-8 rounded-[32px] shadow-sm border border-black/5 space-y-6">
                        <div>
                            <label
                                class="block text-xs font-black uppercase text-black/40 mb-2 tracking-widest">Category</label>
                            <select name="category_id"
                                class="w-full bg-[#F0F0F0] border-none rounded-2xl py-4 px-6 appearance-none">
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label
                                class="block text-xs font-black uppercase text-black/40 mb-2 tracking-widest">Stock</label>
                            <input type="number" name="stock" value="10"
                                class="w-full bg-[#F0F0F0] border-none rounded-2xl py-4 px-6">
                        </div>
                    </div>

                    <div class="bg-white p-8 rounded-[32px] shadow-sm border border-black/5">
                        <label
                            class="block text-xs font-black uppercase text-black/40 mb-4 tracking-widest text-center">Product
                            Media</label>
                        <div
                            class="border-2 border-dashed border-black/10 rounded-[24px] p-6 text-center bg-gray-50 hover:bg-gray-100 transition-all cursor-pointer relative">
                            <i class="fa-solid fa-cloud-arrow-up text-2xl text-black/20 mb-2"></i>
                            <input type="file" name="images[]" id="images" multiple
                                class="absolute inset-0 opacity-0 cursor-pointer" required>
                            <p class="text-[10px] font-bold text-black/40">Drop images or click to upload</p>
                        </div>
                    </div>

                    <button type="submit"
                        class="w-full bg-black text-white py-5 rounded-[24px] font-black uppercase tracking-widest hover:scale-[1.02] transition-transform shadow-xl shadow-black/10">
                        Publish Product
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
