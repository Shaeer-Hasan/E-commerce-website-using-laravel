<div class="min-w-[340px] md:min-w-[400px] border border-black/10 rounded-[20px] p-6 md:p-8 flex flex-col gap-3">
    <div class="flex text-yellow-400 text-base md:text-lg mb-1">
        @for ($i = 1; $i <= 5; $i++)
            <i class="fa-{{ $i <= $review->rating ? 'solid' : 'regular' }} fa-star"></i>
        @endfor
    </div>

    <div class="flex items-center gap-2">
        <span class="font-bold text-lg md:text-xl text-black">
            {{ $review->user->name ?? 'Anonymous' }}
        </span>
        <div class="bg-[#01AB31] rounded-full p-0.5 flex items-center justify-center w-5 h-5">
            <i class="fa-solid fa-check text-[10px] text-white"></i>
        </div>
    </div>

    @if ($review->title)
        <h4 class="font-bold text-black text-sm md:text-base italic">"{{ $review->title }}"</h4>
    @endif
    <p class="text-black/60 text-sm md:text-base leading-relaxed">
        "{{ $review->comment }}"
    </p>
</div>
