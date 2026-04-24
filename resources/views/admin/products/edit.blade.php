<x-app-layout>
    <div class="p-6 lg:p-12">
        <div class="max-w-5xl mx-auto">
            <h2 class="text-3xl font-black uppercase tracking-tighter mb-10">Edit Product</h2>

            <form action="{{ route('admin.products.update', $product->id) }}" method="POST" class="grid grid-cols-1 lg:grid-cols-3 gap-10">
                @csrf
                @method('PUT')

                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-white p-8 rounded-[32px] shadow-sm border border-black/5">
                        <div class="space-y-6">
                            <div>
                                <label class="block text-[10px] font-black uppercase text-black/40 mb-2">Product Title</label>
                                <input type="text" name="name" value="{{ $product->name }}" required class="w-full bg-[#F0F0F0] border-none rounded-2xl py-4 px-6">
                            </div>
                            <div>
                                <label class="block text-[10px] font-black uppercase text-black/40 mb-2">Description</label>
                                <textarea name="description" rows="6" class="w-full bg-[#F0F0F0] border-none rounded-[24px] py-4 px-6">{{ $product->description }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="bg-white p-8 rounded-[32px] shadow-sm border border-black/5 space-y-6">
                        <div>
                            <label class="block text-[10px] font-black uppercase text-black/40 mb-2">Price ($)</label>
                            <input type="number" name="price" value="{{ $product->price }}" required class="w-full bg-[#F0F0F0] border-none rounded-2xl py-4 px-6">
                        </div>
                        <button type="submit" class="w-full bg-black text-white py-5 rounded-[24px] font-black uppercase tracking-widest hover:scale-[1.02] transition-transform shadow-xl shadow-black/10">
                            Update Product
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
