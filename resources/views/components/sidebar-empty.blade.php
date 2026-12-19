@props(['show', 'title', 'description'])

<div x-show="{{ $show }}" class="rounded-xl border border-dashed border-neutral-200 bg-white/70 px-3 py-4 text-center">
    <p class="text-[11px] font-medium text-neutral-600">{{ $title }}</p>
    <p class="mt-1 text-[10px] leading-relaxed text-neutral-400">{{ $description }}</p>
</div>
