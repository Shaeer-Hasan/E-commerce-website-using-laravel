<x-app-layout>
    <div class="max-w-6xl mx-auto space-y-10">
        <h2 class="text-3xl font-black uppercase tracking-tighter">Manage Categories</h2>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
            <div class="bg-white p-8 rounded-[32px] border border-black/5 shadow-sm h-fit">
                <h3 class="font-bold text-lg mb-6 tracking-tight">Add New Category</h3>
                <form action="{{ route('admin.categories.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-black uppercase text-black/40 mb-2 tracking-widest">Category Name</label>
                        <input type="text" name="name" placeholder="e.g. T-Shirts" required
                            class="w-full bg-[#F0F0F0] border-none rounded-2xl py-4 px-6 focus:ring-1 focus:ring-black">
                    </div>
                    <button type="submit" class="w-full bg-black text-white py-4 rounded-2xl font-bold uppercase text-xs tracking-widest hover:scale-[1.02] transition-transform shadow-xl shadow-black/10">
                        Add Category
                    </button>
                </form>
            </div>

            <div class="lg:col-span-2 bg-white rounded-[32px] border border-black/5 shadow-sm overflow-hidden">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-50/50">
                        <tr>
                            <th class="px-8 py-5 text-[10px] font-black uppercase text-black/30 tracking-widest">ID</th>
                            <th class="px-8 py-5 text-[10px] font-black uppercase text-black/30 tracking-widest">Category Name</th>
                            <th class="px-8 py-5 text-[10px] font-black uppercase text-black/30 tracking-widest">Slug</th>
                            <th class="px-8 py-5 text-[10px] font-black uppercase text-black/30 tracking-widest text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-black/5">
                        @foreach($categories as $category)
                        <tr class="hover:bg-gray-50 transition-all">
                            <td class="px-8 py-5 text-sm font-bold text-black/30">#{{ $category->id }}</td>
                            <td class="px-8 py-5 text-sm font-bold">{{ $category->name }}</td>
                            <td class="px-8 py-5 text-xs text-black/40 font-medium">{{ $category->slug }}</td>
                            <td class="px-8 py-5 text-right">
                                <button class="text-red-500 hover:text-red-700 text-sm font-bold">Delete</button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
