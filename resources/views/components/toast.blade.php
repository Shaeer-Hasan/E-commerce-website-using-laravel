<div x-data="{
    show: false,
    message: '',
    type: 'success'
}" x-init="@if (session()->has('success')) show = true; message = '{{ session('success') }}'; type = 'success';
            setTimeout(() => show = false, 4000);
        @elseif(session()->has('error'))
            show = true; message = '{{ session('error') }}'; type = 'error';
            setTimeout(() => show = false, 4000); @endif" x-show="show"
    x-transition:enter="transform ease-out duration-300 transition"
    x-transition:enter-start="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-2"
    x-transition:enter-end="translate-y-0 opacity-100 sm:translate-x-0"
    x-transition:leave="transition ease-in duration-100" x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    class="fixed top-5 right-5 z-[200] max-w-sm w-full shadow-lg rounded-[15px] pointer-events-auto ring-1 ring-black ring-opacity-5 overflow-hidden"
    :class="type === 'success' ? 'bg-white border-l-4 border-green-500' : 'bg-white border-l-4 border-red-500'"
    style="display: none;">

    <div class="p-4">
        <div class="flex items-start">
            <div class="flex-shrink-0">
                <template x-if="type === 'success'">
                    <i class="fa-solid fa-circle-check text-green-500 text-xl"></i>
                </template>
                <template x-if="type === 'error'">
                    <i class="fa-solid fa-circle-xmark text-red-500 text-xl"></i>
                </template>
            </div>
            <div class="ml-3 w-0 flex-1 pt-0.5">
                <p class="text-sm font-bold text-gray-900 uppercase tracking-tight"
                    x-text="type === 'success' ? 'Success' : 'Error'"></p>
                <p class="mt-1 text-sm text-gray-500" x-text="message"></p>
            </div>
            <div class="ml-4 flex-shrink-0 flex">
                <button @click="show = false"
                    class="rounded-md inline-flex text-gray-400 hover:text-gray-500 focus:outline-none">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        </div>
    </div>
</div>
