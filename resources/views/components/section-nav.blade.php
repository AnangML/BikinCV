@props(['section'])

<div class="mt-3 flex items-center justify-between gap-2 border-t border-neutral-200/70 pt-3">
    <template x-if="getPreviousSection('{{ $section }}')">
        <button type="button" @click="openSection(getPreviousSection('{{ $section }}'))"
                class="inline-flex h-7 items-center gap-1 rounded-md border border-neutral-200 bg-white px-2 text-[10px] font-medium text-neutral-600 transition-all hover:bg-neutral-100 hover:text-neutral-900 active:scale-[0.98] cursor-pointer">
            <span aria-hidden="true">←</span>
            <span>Sebelumnya</span>
        </button>
    </template>
    <span x-show="!getPreviousSection('{{ $section }}')"></span>

    <template x-if="getNextSection('{{ $section }}')">
        <button type="button" @click="openSection(getNextSection('{{ $section }}'))"
                class="inline-flex h-7 items-center gap-1 rounded-md bg-neutral-900 px-2.5 text-[10px] font-semibold text-white shadow-2xs transition-all hover:bg-neutral-800 active:scale-[0.98] cursor-pointer">
            <span class="truncate max-w-[165px]" x-text="'Lanjut: ' + sidebarSectionLabel(getNextSection('{{ $section }}'))"></span>
            <span aria-hidden="true">→</span>
        </button>
    </template>
    <template x-if="!getNextSection('{{ $section }}')">
        <button type="button" @click="showAtsAuditModal = true"
                class="inline-flex h-7 items-center gap-1 rounded-md bg-emerald-600 px-2.5 text-[10px] font-semibold text-white shadow-2xs transition-all hover:bg-emerald-700 active:scale-[0.98] cursor-pointer">
            <span>Selesai · Audit ATS</span>
            <span aria-hidden="true">→</span>
        </button>
    </template>
</div>
