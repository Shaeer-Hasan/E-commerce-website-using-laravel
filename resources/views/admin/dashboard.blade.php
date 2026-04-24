<x-app-layout>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <div class="bg-white p-10 rounded-[40px] border border-black/5 shadow-sm hover:shadow-xl transition-all group">
            <div class="flex items-center justify-between mb-6">
                <div class="w-14 h-14 bg-black text-white rounded-[20px] flex items-center justify-center group-hover:scale-110 transition-transform">
                    <i class="fa-solid fa-box text-xl"></i>
                </div>
                <span class="text-green-500 font-black text-sm">Live</span>
            </div>
            <p class="text-black/30 text-[11px] font-black uppercase tracking-widest">Total Products</p>
            <h3 class="text-5xl font-black mt-2 tracking-tighter">{{ $totalProducts }}</h3>
        </div>

        <div class="bg-white p-10 rounded-[40px] border border-black/5 shadow-sm">
            <div class="flex items-center justify-between mb-6">
                <div class="w-14 h-14 bg-gray-100 text-black rounded-[20px] flex items-center justify-center">
                    <i class="fa-solid fa-list text-xl"></i>
                </div>
            </div>
            <p class="text-black/30 text-[11px] font-black uppercase tracking-widest">Categories</p>
            <h3 class="text-5xl font-black mt-2 tracking-tighter">{{ $totalCategories }}</h3>
        </div>
    </div>

    <div class="mt-12 bg-white rounded-[40px] p-10 border border-black/5">
        <div class="flex justify-between items-center mb-10">
            <h3 class="text-2xl font-black uppercase tracking-tighter">Recent Products</h3>
            <a href="{{ route('admin.products.create') }}" class="bg-black text-white px-8 py-4 rounded-full text-xs font-bold uppercase tracking-widest hover:scale-105 transition-all">
                + Add Product
            </a>
        </div>

       <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-black/5">
                        <th class="pb-6 text-[10px] font-black uppercase text-black/30 tracking-widest">Product Detail</th>
                        <th class="pb-6 text-[10px] font-black uppercase text-black/30 tracking-widest">Category</th>
                        <th class="pb-6 text-[10px] font-black uppercase text-black/30 tracking-widest">Price</th>
                        <th class="pb-6 text-[10px] font-black uppercase text-black/30 tracking-widest text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-black/5">
                    @forelse($recentProducts as $product)
                    <tr class="group hover:bg-gray-50/50 transition-all">
                        <td class="py-6">
                            <div class="flex items-center gap-4">
                                <div class="w-16 h-16 bg-[#F0F0F0] rounded-2xl overflow-hidden border border-black/5">
                                    @if($product->primaryImage)
                                        <img src="{{ asset($product->primaryImage->image_path) }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-[10px] text-black/20 font-bold">NO IMG</div>
                                    @endif
                                </div>
                                <div>
                                    <p class="font-black text-sm uppercase tracking-tight">{{ $product->name }}</p>
                                    <p class="text-[10px] text-black/40 font-bold uppercase tracking-tighter">SKU: {{ $product->sku }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="py-6">
                            <span class="text-xs font-bold bg-gray-100 px-3 py-1 rounded-full uppercase">{{ $product->category->name ?? 'Uncategorized' }}</span>
                        </td>
                        <td class="py-6">
                            <p class="font-black text-sm">${{ number_format($product->price, 2) }}</p>
                        </td>
                        <td class="py-6 text-right">
    <div class="flex justify-end gap-3">
        <button onclick="viewProduct({{ $product->toJson() }})" class="w-10 h-10 bg-blue-50 text-blue-600 flex items-center justify-center rounded-xl hover:bg-blue-600 hover:text-white transition-all">
            <i class="fa-regular fa-eye text-sm"></i>
        </button>
        <a href="{{ route('admin.products.edit', $product->id) }}" class="w-10 h-10 bg-gray-50 text-black flex items-center justify-center rounded-xl hover:bg-black hover:text-white transition-all">
            <i class="fa-regular fa-pen-to-square text-sm"></i>
        </a>

        <form action="{{ route('admin.products.delete', $product->id) }}" method="POST" onsubmit="return confirm('Do you Really want to delete this Product?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="w-10 h-10 bg-red-50 text-red-500 flex items-center justify-center rounded-xl hover:bg-red-500 hover:text-white transition-all">
                <i class="fa-regular fa-trash-can text-sm"></i>
            </button>
        </form>
    </div>
</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="py-20 text-center">
                            <p class="text-black/40 text-sm italic font-medium tracking-tight">No Product Added!</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div id="productModal" class="fixed inset-0 bg-black/60 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-4xl rounded-[40px] overflow-hidden shadow-2xl relative animate-in fade-in zoom-in duration-300">
        <button onclick="closeModal()" class="absolute top-6 right-6 w-10 h-10 bg-black text-white rounded-full flex items-center justify-center hover:scale-110 transition-transform z-10">
            <i class="fa-solid fa-xmark"></i>
        </button>

        <div class="flex flex-col md:flex-row h-full max-h-[90vh] overflow-y-auto">
            <div class="md:w-1/2 bg-[#F0F0F0] p-10 flex items-center justify-center">
                <img id="modalImage" src="" class="max-w-full h-auto rounded-3xl shadow-lg object-cover">
            </div>

            <div class="md:w-1/2 p-12 space-y-6">
                <div>
                    <span id="modalCategory" class="text-[10px] font-black uppercase tracking-[0.2em] text-black/30">Category</span>
                    <h2 id="modalTitle" class="text-4xl font-black uppercase tracking-tighter mt-2">Product Name</h2>
                </div>

                <div class="flex items-center gap-4">
                    <span id="modalPrice" class="text-3xl font-black">$0.00</span>
                    <span id="modalStock" class="bg-green-100 text-green-600 px-4 py-1 rounded-full text-[10px] font-black uppercase">In Stock: 0</span>
                </div>

                <div class="space-y-2">
                    <h4 class="text-[10px] font-black uppercase text-black/40 tracking-widest">Description</h4>
                    <p id="modalDesc" class="text-black/60 leading-relaxed text-sm">No description available.</p>
                </div>

                <div class="pt-6 border-t border-black/5 flex gap-4">
                    <div class="flex-1">
                        <p class="text-[10px] font-black uppercase text-black/20">SKU Code</p>
                        <p id="modalSKU" class="font-bold">N/A</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    function viewProduct(product) {
    // 1. Title, Price, Description (Wahi purana)
    document.getElementById('modalTitle').innerText = product.name;
    document.getElementById('modalPrice').innerText = '$' + parseFloat(product.price).toLocaleString();
    document.getElementById('modalDesc').innerText = product.description || 'No description provided.';
    document.getElementById('modalSKU').innerText = product.sku;


    const stockElement = document.getElementById('modalStock');
    const stockCount = product.stock || 0;

    if (stockCount > 0) {
        stockElement.innerText = 'In Stock: ' + stockCount;
        stockElement.className = 'bg-green-100 text-green-600 px-4 py-1 rounded-full text-[10px] font-black uppercase';
    } else {
        stockElement.innerText = 'Out of Stock';
        stockElement.className = 'bg-red-100 text-red-600 px-4 py-1 rounded-full text-[10px] font-black uppercase';
    }
    // 2. Category Handle (Ab ye 'General' nahi dikhayega)
    if (product.category) {
        document.getElementById('modalCategory').innerText = product.category.name;
    } else {
        document.getElementById('modalCategory').innerText = 'No Category';
    }

    // 3. Image Handle
    // Agar primaryImage relationship load ki hai to ye use karein
    let imageSrc = '/images/no-image.jpg';
    if (product.primary_image) {
        imageSrc = '/' + product.primary_image.image_path;
    }
    document.getElementById('modalImage').src = imageSrc;

    // Show Modal
    document.getElementById('productModal').classList.remove('hidden');
}

function closeModal() {
    document.getElementById('productModal').classList.add('hidden');
    document.body.style.overflow = 'auto'; // Resume scroll
}

// Close on background click
window.onclick = function(event) {
    const modal = document.getElementById('productModal');
    if (event.target == modal) {
        closeModal();
    }
}
</script>
</x-app-layout>
