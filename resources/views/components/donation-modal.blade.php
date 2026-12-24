@props([
    'qrAvailable' => null,
    'qrImage' => null,
    'qrPath' => null,
    'message' => null,
])

@php
    $resolvedQrPath = $qrPath ?: ltrim((string) config('donation.qr_image', 'images/donasi-qr.png'), '/');
    $resolvedQrFullPath = public_path($resolvedQrPath);
    $resolvedQrAvailable = $qrAvailable ?? is_file($resolvedQrFullPath);
    $resolvedQrImage = $qrImage ?: asset($resolvedQrPath).($resolvedQrAvailable ? '?v='.filemtime($resolvedQrFullPath) : '');
    $resolvedMessage = $message ?: (string) config('donation.message', 'BikinCV gratis dan tanpa iklan. Kalau terbantu, kamu bisa dukung pengembangan lewat QR code di bawah ini.');
@endphp

<div id="donation-modal" class="no-print fixed inset-0 z-[100] hidden items-center justify-center p-4 sm:p-6"
     data-donation-modal
     role="dialog"
     aria-modal="true"
     aria-labelledby="donation-modal-title"
     aria-describedby="donation-modal-description">
    <div class="absolute inset-0 bg-neutral-950/60 backdrop-blur-sm" data-close-donation></div>

    <div class="relative z-10 w-full max-w-sm rounded-3xl border border-neutral-200 bg-white p-6 text-center shadow-2xl shadow-neutral-950/30 dark:border-neutral-800 dark:bg-neutral-900">
        <button type="button" data-close-donation aria-label="Tutup popup donasi"
                class="absolute right-4 top-4 inline-flex h-8 w-8 items-center justify-center rounded-lg text-neutral-400 transition-colors hover:bg-neutral-100 hover:text-neutral-700 cursor-pointer dark:hover:bg-neutral-800 dark:hover:text-neutral-200">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>

        <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-rose-50 text-rose-500 dark:bg-rose-500/10 dark:text-rose-300">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                <path d="M11.645 20.91l-.007-.003-.022-.012a15.247 15.247 0 01-.383-.218 25.18 25.18 0 01-4.244-3.17C4.688 15.36 2.25 12.174 2.25 8.25 2.25 5.322 4.714 3 7.688 3A5.5 5.5 0 0112 5.052 5.5 5.5 0 0116.313 3c2.973 0 5.437 2.322 5.437 5.25 0 3.925-2.438 7.111-4.739 9.256a25.175 25.175 0 01-4.244 3.17 15.247 15.247 0 01-.383.219l-.022.012-.007.004-.003.001a.752.752 0 01-.704 0l-.003-.001z" />
            </svg>
        </span>

        <h2 id="donation-modal-title" class="mt-4 text-lg font-extrabold tracking-tight text-neutral-950 dark:text-white">Dukung BikinCV</h2>
        <p id="donation-modal-description" class="mt-2 text-xs leading-relaxed text-neutral-500 dark:text-neutral-400">
            {{ $resolvedMessage }}
        </p>

        <div class="mx-auto mt-5 w-full max-w-[240px] rounded-2xl border border-neutral-200 bg-white p-3 dark:border-neutral-700">
            @if ($resolvedQrAvailable)
                <img src="{{ $resolvedQrImage }}" alt="QR code donasi BikinCV" width="240" height="240" loading="lazy" decoding="async"
                     class="aspect-square w-full rounded-xl object-contain">
            @else
                <div class="flex aspect-square flex-col items-center justify-center rounded-xl border border-dashed border-neutral-300 bg-neutral-50 px-4 text-center dark:border-neutral-700 dark:bg-neutral-800">
                    <svg class="h-9 w-9 text-neutral-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <rect x="3" y="3" width="7" height="7" rx="1" />
                        <rect x="14" y="3" width="7" height="7" rx="1" />
                        <rect x="3" y="14" width="7" height="7" rx="1" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14 14h3v3h-3zM18 18h3v3h-3zM14 19h2M19 14h2" />
                    </svg>
                    <p class="mt-2 text-[11px] font-semibold text-neutral-700 dark:text-neutral-200">QR code belum tersedia</p>
                    <p class="mt-1 text-[10px] leading-relaxed text-neutral-400">
                        Upload gambar QR ke
                        <code class="rounded bg-neutral-100 px-1 py-0.5 font-mono text-[9px] text-neutral-600 dark:bg-neutral-700 dark:text-neutral-300">public/{{ $resolvedQrPath }}</code>
                    </p>
                </div>
            @endif
        </div>

        <p class="mt-4 text-[11px] leading-relaxed text-neutral-500 dark:text-neutral-400">
            Scan QR dari aplikasi pembayaran favoritmu. Terima kasih sudah mendukung BikinCV.
        </p>

        <button type="button" data-close-donation
                class="mt-5 inline-flex h-10 w-full items-center justify-center rounded-xl bg-neutral-900 px-4 text-xs font-semibold text-white transition-colors hover:bg-neutral-800 cursor-pointer dark:bg-white dark:text-neutral-950 dark:hover:bg-neutral-200">
            Tutup
        </button>
    </div>
</div>
