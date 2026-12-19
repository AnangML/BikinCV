@props(['show', 'maxWidth' => 'max-w-lg', 'close' => null])

@php
    $closeCode = $close ?? "{$show} = false";
@endphp

<div x-show="{{ $show }}" x-cloak class="relative z-[70] no-print" role="dialog" aria-modal="true"
     x-on:keydown.escape.window="{{ $closeCode }}">
    <div class="fixed inset-0 bg-neutral-950/45 backdrop-blur-[2px]" x-on:click="{{ $closeCode }}"></div>
    <div class="fixed inset-0 z-10 flex items-center justify-center overflow-y-auto p-4 sm:p-6">
        <div {{ $attributes->merge(['class' => "flex max-h-[88vh] w-full {$maxWidth} flex-col overflow-hidden rounded-2xl border border-neutral-200 bg-white shadow-2xl shadow-neutral-950/15"]) }}
             x-on:click.away="{{ $closeCode }}">
            {{ $slot }}
        </div>
    </div>
</div>
