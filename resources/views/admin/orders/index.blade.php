{{-- <x-app-layout>
    <div class="p-6">
        <!-- Header -->
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Order Management</h1>
                <p class="text-sm text-gray-500">Track and confirm customer orders from here.</p>
            </div>
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white p-6 rounded-2xl border shadow-sm">
                <p class="text-sm text-gray-500">Total Orders</p>
                <h3 class="text-2xl font-bold">{{ count($orders) }}</h3>
            </div>

            <div class="bg-white p-6 rounded-2xl border shadow-sm">
                <p class="text-sm text-gray-500">Pending Orders</p>
                <h3 class="text-2xl font-bold text-yellow-600">
                    {{ $orders->where('status', 'pending')->count() }}
                </h3>
            </div>

            <div class="bg-white p-6 rounded-2xl border shadow-sm">
                <p class="text-sm text-gray-500">Confirmed Orders</p>
                <h3 class="text-2xl font-bold text-green-600">
                    {{ $orders->where('status', 'confirmed')->count() }}
                </h3>
            </div>
        </div>

        <!-- Table + Modal Wrapper -->
        <div x-data="{ openDetail: false, selectedOrder: null }">

            <div class="bg-white rounded-2xl border shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="bg-gray-50 border-b">
                            <tr>
                                <th class="p-4">Order ID</th>
                                <th class="p-4">Customer</th>
                                <th class="p-4">Date</th>
                                <th class="p-4">Amount</th>
                                <th class="p-4">Status</th>
                                <th class="p-4 text-center">Action</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y">
                            @forelse($orders as $order)
                                <tr class="hover:bg-gray-50">
                                    <td class="p-4 font-bold">#{{ $order->order_number }}</td>

                                    <td class="p-4">{{ $order->user_name }}</td>

                                    <td class="p-4 text-sm text-gray-500">
                                        {{ date('M d, Y', strtotime($order->created_at)) }}
                                    </td>

                                    <td class="p-4 font-semibold">
                                        ${{ number_format($order->total, 2) }}
                                    </td>

                                    <!-- Status -->
                                    <td class="p-4">
                                        <form action="{{ route('admin.orders.updateStatus', $order->id) }}"
                                            method="POST">
                                            @csrf
                                            <select name="status" onchange="this.form.submit()"
                                                class="text-xs rounded-full px-3 py-1
                                                {{ $order->status == 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                                {{ $order->status == 'confirmed' ? 'bg-blue-100 text-blue-800' : '' }}
                                                {{ $order->status == 'shipped' ? 'bg-green-100 text-green-800' : '' }}
                                                {{ $order->status == 'cancelled' ? 'bg-red-100 text-red-800' : '' }}">

                                                <option value="pending"
                                                    {{ $order->status == 'pending' ? 'selected' : '' }}>
                                                    Pending
                                                </option>

                                                <option value="confirmed"
                                                    {{ $order->status == 'confirmed' ? 'selected' : '' }}>
                                                    Confirmed
                                                </option>

                                                <option value="shipped"
                                                    {{ $order->status == 'shipped' ? 'selected' : '' }}>
                                                    Shipped
                                                </option>

                                                <option value="cancelled"
                                                    {{ $order->status == 'cancelled' ? 'selected' : '' }}>
                                                    Cancelled
                                                </option>
                                            </select>
                                        </form>
                                    </td>

                                    <!-- Button -->
                                    <td class="p-4 text-center">
                                        <button @click="openDetail = true; selectedOrder = {{ json_encode($order) }}"
                                            class="text-blue-600 hover:text-blue-800">

                                            <i class="fa-solid fa-eye text-lg"></i>
                                        </button>
                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="6" class="text-center p-6 text-gray-500">
                                        No orders found
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Modal -->
            <div x-show="openDetail"
                class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm" x-cloak>
                <div class="bg-white rounded-2xl w-full max-w-2xl p-6 shadow-2xl max-h-[90vh] overflow-y-auto">

                    <div class="flex justify-between items-center mb-6 border-b pb-4">
                        <h3 class="text-xl font-bold text-gray-900">
                            Order Details <span class="text-blue-600" x-text="'#' + selectedOrder?.order_number"></span>
                        </h3>
                        <button @click="openDetail = false" class="text-gray-400 hover:text-gray-600">
                            <i class="fa-solid fa-xmark text-xl"></i>
                        </button>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div class="bg-gray-50 p-4 rounded-xl">
                            <h4 class="text-xs font-bold text-gray-400 uppercase mb-2">Customer Info</h4>
                            <p class="text-sm"><strong>Name:</strong> <span x-text="selectedOrder?.user_name"></span>
                            </p>
                            <p class="text-sm"><strong>Email:</strong> <span x-text="selectedOrder?.user_email"></span>
                            </p>
                            <p class="text-sm"><strong>Phone:</strong> <span
                                    x-text="selectedOrder?.phone || 'N/A'"></span></p>
                        </div>

                        <div class="bg-gray-50 p-4 rounded-xl">
                            <h4 class="text-xs font-bold text-gray-400 uppercase mb-2">Shipping Details</h4>
                            <p class="text-sm"><strong>Address:</strong> <span
                                    x-text="selectedOrder?.shipping_address"></span></p>
                            <p class="text-sm"><strong>City/Zip:</strong> <span
                                    x-text="(selectedOrder?.city || '') + ' - ' + (selectedOrder?.zip_code || '')"></span>
                            </p>
                        </div>
                    </div>

                    <div class="mb-6">
                        <h4 class="text-sm font-bold text-gray-900 mb-4 border-b pb-2">Items Ordered</h4>
                        <div class="space-y-4">
                            <template x-for="item in selectedOrder?.items" :key="item.id">
                                <div class="flex items-center gap-4 py-2 border-b border-gray-50 last:border-0">
                                    <img :src="'/storage/' + item.image"
                                        class="w-16 h-16 object-cover rounded-lg border"
                                        @error="$el.src='https://via.placeholder.com/150?text=Product'">

                                    <div class="flex-1">
                                        <p class="text-sm font-bold text-gray-900" x-text="item.name"></p>
                                        <p class="text-xs text-gray-500"
                                            x-text="'Price: $' + item.price + ' | Qty: ' + item.quantity"></p>
                                    </div>

                                    <div class="text-right">
                                        <p class="text-sm font-bold text-blue-600"
                                            x-text="'$' + (item.price * item.quantity).toFixed(2)"></p>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>

                    <div class="border-t pt-4 space-y-2">
                        <div class="flex justify-between text-sm text-gray-600">
                            <span>Subtotal:</span>
                            <span x-text="'$' + (selectedOrder?.subtotal || selectedOrder?.total)"></span>
                        </div>
                        <div class="flex justify-between text-lg font-black text-gray-900 pt-2 border-t">
                            <span>Total Amount:</span>
                            <span class="text-green-600" x-text="'$' + selectedOrder?.total"></span>
                        </div>
                    </div>

                    <div class="mt-6 text-right">
                        <button @click="openDetail = false"
                            class="bg-black text-white px-6 py-2 rounded-xl font-bold hover:bg-gray-800 transition">
                            Close
                        </button>
                    </div>

                </div>
            </div>

        </div>
    </div>
</x-app-layout> --}}


<x-app-layout>
    <div class="p-6">
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Order Management</h1>
                <p class="text-sm text-gray-500">Track and confirm customer orders from here.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white p-6 rounded-2xl border shadow-sm">
                <p class="text-sm text-gray-500">Total Orders</p>
                <h3 class="text-2xl font-bold">{{ count($orders) }}</h3>
            </div>

            <div class="bg-white p-6 rounded-2xl border shadow-sm">
                <p class="text-sm text-gray-500">Pending Orders</p>
                <h3 class="text-2xl font-bold text-yellow-600">
                    {{ $orders->where('status', 'pending')->count() }}
                </h3>
            </div>

            <div class="bg-white p-6 rounded-2xl border shadow-sm">
                <p class="text-sm text-gray-500">Confirmed Orders</p>
                <h3 class="text-2xl font-bold text-green-600">
                    {{ $orders->where('status', 'confirmed')->count() }}
                </h3>
            </div>
        </div>

        <div x-data="{ openDetail: false, selectedOrder: null }">

            <div class="bg-white rounded-2xl border shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="bg-gray-50 border-b">
                            <tr>
                                <th class="p-4">Order ID</th>
                                <th class="p-4">Customer</th>
                                <th class="p-4">Date</th>
                                <th class="p-4">Amount</th>
                                <th class="p-4">Status</th>
                                <th class="p-4 text-center">View</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y">
                            @forelse($orders as $order)
                                <tr class="hover:bg-gray-50">
                                    <td class="p-4 font-bold">#{{ $order->order_number }}</td>
                                    <td class="p-4">{{ $order->user_name }}</td>
                                    <td class="p-4 text-sm text-gray-500">
                                        {{ date('M d, Y', strtotime($order->created_at)) }}
                                    </td>
                                    <td class="p-4 font-semibold">
                                        ${{ number_format($order->total, 2) }}
                                    </td>

                                    <td class="p-4">
                                        <form action="{{ route('admin.orders.updateStatus', $order->id) }}"
                                            method="POST">
                                            @csrf
                                            <select name="status" onchange="this.form.submit()"
                                                class="text-xs rounded-full px-3 py-1
                                                {{ $order->status == 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                                {{ $order->status == 'confirmed' ? 'bg-blue-100 text-blue-800' : '' }}
                                                {{ $order->status == 'shipped' ? 'bg-green-100 text-green-800' : '' }}
                                                {{ $order->status == 'cancelled' ? 'bg-red-100 text-red-800' : '' }}">
                                                <option value="pending"
                                                    {{ $order->status == 'pending' ? 'selected' : '' }}>Pending
                                                </option>
                                                <option value="confirmed"
                                                    {{ $order->status == 'confirmed' ? 'selected' : '' }}>Confirmed
                                                </option>
                                                <option value="shipped"
                                                    {{ $order->status == 'shipped' ? 'selected' : '' }}>Shipped
                                                </option>
                                                <option value="cancelled"
                                                    {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled
                                                </option>
                                            </select>
                                        </form>
                                    </td>

                                    <td class="p-4 text-center">
                                        <button
                                            x-on:click="openDetail = true; selectedOrder = {{ json_encode($order) }}"
                                            class="text-blue-600 hover:text-blue-800">
                                            <i class="fa-solid fa-eye text-lg"></i>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center p-6 text-gray-500">No orders found</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div x-show="openDetail" style="display: none;"
                class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm" x-cloak>
                <div class="bg-white rounded-2xl w-full max-w-2xl p-6 shadow-2xl max-h-[90vh] overflow-y-auto"
                    x-on:click.away="openDetail = false">

                    <div class="flex justify-between items-center mb-6 border-b pb-4">
                        <h3 class="text-xl font-bold text-gray-900">
                            Order Details <span class="text-blue-600"
                                x-text="'#' + (selectedOrder ? selectedOrder.order_number : '')"></span>
                        </h3>
                        <button x-on:click="openDetail = false" class="text-gray-400 hover:text-gray-600">
                            <i class="fa-solid fa-xmark text-xl"></i>
                        </button>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div class="bg-gray-50 p-4 rounded-xl">
                            <h4 class="text-xs font-bold text-gray-400 uppercase mb-2">Customer Info</h4>
                            <p class="text-sm"><strong>Name:</strong> <span x-text="selectedOrder?.user_name"></span>
                            </p>
                            <p class="text-sm"><strong>Email:</strong> <span x-text="selectedOrder?.user_email"></span>
                            </p>
                            <p class="text-sm"><strong>Phone:</strong> <span
                                    x-text="selectedOrder?.phone || 'N/A'"></span></p>
                        </div>

                        <div class="bg-gray-50 p-4 rounded-xl">
                            <h4 class="text-xs font-bold text-gray-400 uppercase mb-2">Shipping Details</h4>
                            <p class="text-sm"><strong>Address:</strong> <span
                                    x-text="selectedOrder?.shipping_address"></span></p>
                            <p class="text-sm"><strong>City/Zip:</strong> <span
                                    x-text="(selectedOrder?.city || '') + ' - ' + (selectedOrder?.zip_code || '')"></span>
                            </p>
                        </div>
                    </div>

                    <div class="mb-6">
                        <h4 class="text-sm font-bold text-gray-900 mb-4 border-b pb-2">Items Ordered</h4>
                        <div class="space-y-4">
                            <template x-for="item in (selectedOrder ? selectedOrder.items : [])" :key="item.id">
                                <div class="flex items-center gap-4 py-2 border-b border-gray-50 last:border-0">
                                    <img x-bind:src="'/storage/' + item.image"
                                        class="w-16 h-16 object-cover rounded-lg border"
                                        x-on:error="$el.src='https://via.placeholder.com/150?text=Product'">

                                    <div class="flex-1">
                                        <p class="text-sm font-bold text-gray-900" x-text="item.name"></p>
                                        <p class="text-xs text-gray-500"
                                            x-text="'Price: $' + item.price + ' | Qty: ' + item.quantity"></p>
                                    </div>

                                    <div class="text-right">
                                        <p class="text-sm font-bold text-blue-600"
                                            x-text="'$' + (item.price * item.quantity).toFixed(2)"></p>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>

                    <div class="border-t pt-4 space-y-2">
                        <div class="flex justify-between text-sm text-gray-600">
                            <span>Subtotal:</span>
                            <span x-text="'$' + (selectedOrder?.subtotal || selectedOrder?.total || '0.00')"></span>
                        </div>
                        <div class="flex justify-between text-lg font-black text-gray-900 pt-2 border-t">
                            <span>Total Amount:</span>
                            <span class="text-green-600"
                                x-text="'$' + (selectedOrder ? selectedOrder.total : '0.00')"></span>
                        </div>
                    </div>

                    <div class="mt-6 text-right">
                        <button x-on:click="openDetail = false"
                            class="bg-black text-white px-6 py-2 rounded-xl font-bold hover:bg-gray-800 transition">
                            Close
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
