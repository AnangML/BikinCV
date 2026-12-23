@props(['id'])

<svg data-wireframe-id="{{ $id }}" viewBox="0 0 36 48" fill="none" aria-hidden="true"
     class="h-12 w-9 shrink-0 rounded border border-neutral-200 bg-white shadow-2xs">
    @switch($id)
        @case('classic')
            <rect x="9" y="5" width="18" height="2.8" rx="0.8" fill="currentColor" class="text-neutral-800" />
            <rect x="12" y="9.2" width="12" height="1.2" rx="0.6" fill="currentColor" class="text-neutral-400" />
            <line x1="4" y1="13" x2="32" y2="13" stroke="currentColor" stroke-width="1" class="text-neutral-700" />
            <rect x="4" y="16" width="11" height="1.6" rx="0.6" fill="currentColor" class="text-neutral-700" />
            <rect x="4" y="19.2" width="28" height="1.2" rx="0.6" fill="currentColor" class="text-neutral-300" />
            <rect x="4" y="21.8" width="25" height="1.2" rx="0.6" fill="currentColor" class="text-neutral-300" />
            <rect x="4" y="26" width="13" height="1.6" rx="0.6" fill="currentColor" class="text-neutral-700" />
            <rect x="4" y="29.2" width="28" height="1.2" rx="0.6" fill="currentColor" class="text-neutral-300" />
            <rect x="4" y="31.8" width="23" height="1.2" rx="0.6" fill="currentColor" class="text-neutral-300" />
            <rect x="4" y="36" width="10" height="1.6" rx="0.6" fill="currentColor" class="text-neutral-700" />
            <rect x="4" y="39.2" width="26" height="1.2" rx="0.6" fill="currentColor" class="text-neutral-300" />
            @break

        @case('modern')
            <rect x="4" y="4.5" width="7" height="7" rx="1.5" fill="currentColor" class="text-neutral-200" />
            <rect x="13" y="5.5" width="16" height="2.6" rx="0.8" fill="currentColor" class="text-neutral-800" />
            <rect x="13" y="9.5" width="11" height="1.2" rx="0.6" fill="currentColor" class="text-neutral-400" />
            <line x1="4" y1="14" x2="32" y2="14" stroke="currentColor" stroke-width="1" class="text-neutral-800" />
            <rect x="4" y="17" width="12" height="1.6" rx="0.6" fill="currentColor" class="text-neutral-700" />
            <rect x="4" y="20" width="28" height="1.2" rx="0.6" fill="currentColor" class="text-neutral-300" />
            <rect x="4" y="22.5" width="24" height="1.2" rx="0.6" fill="currentColor" class="text-neutral-300" />
            <rect x="4" y="27" width="11" height="1.6" rx="0.6" fill="currentColor" class="text-neutral-700" />
            <rect x="4" y="30" width="28" height="1.2" rx="0.6" fill="currentColor" class="text-neutral-300" />
            <rect x="4" y="32.5" width="26" height="1.2" rx="0.6" fill="currentColor" class="text-neutral-300" />
            <rect x="4" y="37" width="10" height="1.6" rx="0.6" fill="currentColor" class="text-neutral-700" />
            <rect x="4" y="40" width="22" height="1.2" rx="0.6" fill="currentColor" class="text-neutral-300" />
            @break

        @case('tech')
            <rect x="4" y="5" width="16" height="2.6" rx="0.8" fill="currentColor" class="text-neutral-800" />
            <rect x="4" y="8.8" width="24" height="1.2" rx="0.6" fill="currentColor" class="text-neutral-400" />
            <rect x="4" y="12.5" width="28" height="9" rx="1.5" fill="currentColor" class="text-neutral-100" />
            <rect x="6" y="14.5" width="8" height="1.4" rx="0.5" fill="currentColor" class="text-neutral-700" />
            <rect x="6" y="17.2" width="22" height="1.1" rx="0.5" fill="currentColor" class="text-neutral-400" />
            <rect x="6" y="19.3" width="18" height="1.1" rx="0.5" fill="currentColor" class="text-neutral-400" />
            <rect x="4" y="24.5" width="12" height="1.5" rx="0.6" fill="currentColor" class="text-neutral-700" />
            <rect x="4" y="27.5" width="28" height="1.2" rx="0.6" fill="currentColor" class="text-neutral-300" />
            <rect x="4" y="30" width="24" height="1.2" rx="0.6" fill="currentColor" class="text-neutral-300" />
            <rect x="4" y="34" width="11" height="1.5" rx="0.6" fill="currentColor" class="text-neutral-700" />
            <rect x="4" y="37" width="28" height="1.2" rx="0.6" fill="currentColor" class="text-neutral-300" />
            <rect x="4" y="39.5" width="20" height="1.2" rx="0.6" fill="currentColor" class="text-neutral-300" />
            @break

        @case('compact')
            <rect x="4" y="4.5" width="14" height="2.4" rx="0.6" fill="currentColor" class="text-neutral-800" />
            <rect x="4" y="8" width="20" height="1" rx="0.5" fill="currentColor" class="text-neutral-400" />
            <rect x="26.5" y="4" width="5.5" height="5.5" rx="1" fill="currentColor" class="text-neutral-200" />
            <line x1="4" y1="11" x2="32" y2="11" stroke="currentColor" stroke-width="0.9" class="text-neutral-700" />
            @foreach ([13.5, 16, 18.5, 22, 24.5, 27, 29.5, 33, 35.5, 38, 40.5] as $y)
                <rect x="4" y="{{ $y }}" width="{{ in_array($y, [13.5, 22, 33]) ? 10 : ($y % 2 === 0 ? 25 : 28) }}" height="{{ in_array($y, [13.5, 22, 33]) ? 1.4 : 1 }}" rx="0.4" fill="currentColor" class="{{ in_array($y, [13.5, 22, 33]) ? 'text-neutral-700' : 'text-neutral-300' }}" />
            @endforeach
            @break

        @case('academic')
            <rect x="4" y="5" width="18" height="2.8" rx="0.6" fill="currentColor" class="text-neutral-800" />
            <rect x="4" y="9" width="22" height="1.1" rx="0.5" fill="currentColor" class="text-neutral-400" />
            <line x1="4" y1="12.2" x2="32" y2="12.2" stroke="currentColor" stroke-width="0.7" class="text-neutral-700" />
            <line x1="4" y1="13.8" x2="32" y2="13.8" stroke="currentColor" stroke-width="0.4" class="text-neutral-400" />
            <rect x="4" y="16.5" width="13" height="1.6" rx="0.5" fill="currentColor" class="text-neutral-800" />
            <rect x="4" y="19.5" width="28" height="1.2" rx="0.5" fill="currentColor" class="text-neutral-400" />
            <rect x="4" y="22" width="22" height="1.2" rx="0.5" fill="currentColor" class="text-neutral-300" />
            <rect x="4" y="26.5" width="11" height="1.6" rx="0.5" fill="currentColor" class="text-neutral-800" />
            <rect x="4" y="29.5" width="28" height="1.2" rx="0.5" fill="currentColor" class="text-neutral-300" />
            <rect x="4" y="32" width="26" height="1.2" rx="0.5" fill="currentColor" class="text-neutral-300" />
            <rect x="4" y="36.5" width="12" height="1.6" rx="0.5" fill="currentColor" class="text-neutral-800" />
            <rect x="4" y="39.5" width="24" height="1.2" rx="0.5" fill="currentColor" class="text-neutral-300" />
            @break

        @case('nordic')
            <rect x="4" y="6" width="15" height="2.4" rx="0.8" fill="currentColor" class="text-neutral-800" />
            <rect x="4" y="10" width="10" height="1.1" rx="0.5" fill="currentColor" class="text-neutral-400" />
            <line x1="4" y1="14" x2="32" y2="14" stroke="currentColor" stroke-width="0.6" class="text-neutral-300" />
            <rect x="4" y="18" width="9" height="1.2" rx="0.6" fill="currentColor" class="text-neutral-500" />
            <rect x="4" y="21" width="27" height="1.1" rx="0.5" fill="currentColor" class="text-neutral-300" />
            <rect x="4" y="23.8" width="23" height="1.1" rx="0.5" fill="currentColor" class="text-neutral-300" />
            <rect x="4" y="29" width="10" height="1.2" rx="0.6" fill="currentColor" class="text-neutral-500" />
            <rect x="4" y="32" width="28" height="1.1" rx="0.5" fill="currentColor" class="text-neutral-300" />
            <rect x="4" y="34.8" width="21" height="1.1" rx="0.5" fill="currentColor" class="text-neutral-300" />
            <rect x="4" y="39.5" width="9" height="1.2" rx="0.6" fill="currentColor" class="text-neutral-500" />
            @break

        @case('finance')
            <rect x="9" y="5" width="18" height="2.6" rx="0.6" fill="currentColor" class="text-neutral-900" />
            <rect x="7" y="9" width="22" height="1.1" rx="0.5" fill="currentColor" class="text-neutral-400" />
            <line x1="4" y1="12.5" x2="32" y2="12.5" stroke="currentColor" stroke-width="0.9" class="text-neutral-900" />
            <rect x="4" y="15.5" width="13" height="1.4" rx="0.5" fill="currentColor" class="text-neutral-900" />
            <line x1="4" y1="17.8" x2="32" y2="17.8" stroke="currentColor" stroke-width="0.5" class="text-neutral-600" />
            <rect x="4" y="20" width="20" height="1.2" rx="0.5" fill="currentColor" class="text-neutral-400" />
            <rect x="26" y="20" width="6" height="1.2" rx="0.5" fill="currentColor" class="text-neutral-300" />
            <rect x="4" y="25" width="12" height="1.4" rx="0.5" fill="currentColor" class="text-neutral-900" />
            <line x1="4" y1="27.3" x2="32" y2="27.3" stroke="currentColor" stroke-width="0.5" class="text-neutral-600" />
            <rect x="4" y="29.5" width="28" height="1.2" rx="0.5" fill="currentColor" class="text-neutral-300" />
            <rect x="4" y="32" width="25" height="1.2" rx="0.5" fill="currentColor" class="text-neutral-300" />
            <rect x="4" y="36.5" width="10" height="1.4" rx="0.5" fill="currentColor" class="text-neutral-900" />
            <rect x="4" y="39.5" width="26" height="1.2" rx="0.5" fill="currentColor" class="text-neutral-300" />
            @break

        @case('corporate')
            <rect x="4" y="5" width="14" height="2.8" rx="0.6" fill="currentColor" class="text-neutral-800" />
            <rect x="22" y="5.5" width="10" height="1.1" rx="0.5" fill="currentColor" class="text-neutral-400" />
            <rect x="24" y="8" width="8" height="1.1" rx="0.5" fill="currentColor" class="text-neutral-300" />
            <line x1="4" y1="12" x2="32" y2="12" stroke="currentColor" stroke-width="1.2" class="text-neutral-800" />
            <rect x="4" y="15" width="28" height="3.2" rx="0.5" fill="currentColor" class="text-neutral-100" />
            <rect x="4" y="15" width="1.6" height="3.2" fill="currentColor" class="text-neutral-800" />
            <rect x="4" y="20" width="28" height="1.2" rx="0.5" fill="currentColor" class="text-neutral-300" />
            <rect x="4" y="22.5" width="24" height="1.2" rx="0.5" fill="currentColor" class="text-neutral-300" />
            <rect x="4" y="26.5" width="28" height="3.2" rx="0.5" fill="currentColor" class="text-neutral-100" />
            <rect x="4" y="26.5" width="1.6" height="3.2" fill="currentColor" class="text-neutral-800" />
            <rect x="4" y="31.5" width="28" height="1.2" rx="0.5" fill="currentColor" class="text-neutral-300" />
            <rect x="4" y="34" width="22" height="1.2" rx="0.5" fill="currentColor" class="text-neutral-300" />
            @break

        @case('bold')
            <rect x="3" y="3.5" width="30" height="12" rx="2" fill="currentColor" class="text-neutral-100" />
            <rect x="3" y="3.5" width="30" height="2" rx="1" fill="currentColor" class="text-neutral-800" />
            <rect x="5.5" y="7" width="6" height="6" rx="1.2" fill="currentColor" class="text-neutral-300" />
            <rect x="13.5" y="7.5" width="14" height="2.4" rx="0.6" fill="currentColor" class="text-neutral-800" />
            <rect x="13.5" y="11" width="7" height="1.6" rx="0.6" fill="currentColor" class="text-neutral-400" />
            <rect x="21.5" y="11" width="7" height="1.6" rx="0.6" fill="currentColor" class="text-neutral-300" />
            <rect x="4" y="19" width="2" height="2.8" rx="0.4" fill="currentColor" class="text-neutral-800" />
            <rect x="7.5" y="19.6" width="10" height="1.5" rx="0.5" fill="currentColor" class="text-neutral-700" />
            <rect x="4" y="23.5" width="28" height="1.2" rx="0.5" fill="currentColor" class="text-neutral-300" />
            <rect x="4" y="26" width="24" height="1.2" rx="0.5" fill="currentColor" class="text-neutral-300" />
            <rect x="4" y="30.5" width="2" height="2.8" rx="0.4" fill="currentColor" class="text-neutral-800" />
            <rect x="7.5" y="31.1" width="12" height="1.5" rx="0.5" fill="currentColor" class="text-neutral-700" />
            <rect x="4" y="35" width="28" height="1.2" rx="0.5" fill="currentColor" class="text-neutral-300" />
            <rect x="4" y="37.5" width="22" height="1.2" rx="0.5" fill="currentColor" class="text-neutral-300" />
            @break

        @case('editorial')
            <rect x="4" y="3.5" width="10" height="0.9" rx="0.4" fill="currentColor" class="text-neutral-300" />
            <rect x="24" y="3.5" width="8" height="0.9" rx="0.4" fill="currentColor" class="text-neutral-300" />
            <rect x="4" y="6.8" width="16" height="3.2" rx="0.6" fill="currentColor" class="text-neutral-900" />
            <rect x="4" y="11.2" width="11" height="1.2" rx="0.5" fill="currentColor" class="text-neutral-500" />
            <rect x="25.5" y="6" width="6.5" height="7.5" rx="1" fill="currentColor" class="text-neutral-200" />
            <line x1="4" y1="15.5" x2="32" y2="15.5" stroke="currentColor" stroke-width="0.6" class="text-neutral-400" />
            <line x1="4" y1="17.8" x2="32" y2="17.8" stroke="currentColor" stroke-width="0.6" class="text-neutral-400" />
            <rect x="4" y="21" width="11" height="1.5" rx="0.5" fill="currentColor" class="text-neutral-800" />
            <rect x="4" y="24" width="28" height="1.2" rx="0.5" fill="currentColor" class="text-neutral-300" />
            <rect x="4" y="26.6" width="25" height="1.2" rx="0.5" fill="currentColor" class="text-neutral-300" />
            <rect x="4" y="31" width="12" height="1.5" rx="0.5" fill="currentColor" class="text-neutral-800" />
            <rect x="4" y="34" width="28" height="1.2" rx="0.5" fill="currentColor" class="text-neutral-300" />
            <rect x="4" y="36.6" width="22" height="1.2" rx="0.5" fill="currentColor" class="text-neutral-300" />
            @break

        @case('harvard')
            <rect x="9" y="4.5" width="18" height="2.6" rx="0.5" fill="currentColor" class="text-neutral-900" />
            <rect x="5" y="8.4" width="26" height="1" rx="0.4" fill="currentColor" class="text-neutral-400" />
            <rect x="4" y="12.2" width="11" height="1.4" rx="0.4" fill="currentColor" class="text-neutral-900" />
            <line x1="4" y1="14.5" x2="32" y2="14.5" stroke="currentColor" stroke-width="0.6" class="text-neutral-800" />
            <rect x="4" y="16.4" width="18" height="1.2" rx="0.4" fill="currentColor" class="text-neutral-600" />
            <rect x="25" y="16.4" width="7" height="1.1" rx="0.4" fill="currentColor" class="text-neutral-400" />
            <rect x="4" y="19" width="25" height="1" rx="0.4" fill="currentColor" class="text-neutral-300" />
            <rect x="4" y="23" width="12" height="1.4" rx="0.4" fill="currentColor" class="text-neutral-900" />
            <line x1="4" y1="25.3" x2="32" y2="25.3" stroke="currentColor" stroke-width="0.6" class="text-neutral-800" />
            <rect x="4" y="27.2" width="28" height="1" rx="0.4" fill="currentColor" class="text-neutral-300" />
            <rect x="4" y="29.6" width="24" height="1" rx="0.4" fill="currentColor" class="text-neutral-300" />
            <rect x="4" y="33.8" width="10" height="1.4" rx="0.4" fill="currentColor" class="text-neutral-900" />
            <line x1="4" y1="36.1" x2="32" y2="36.1" stroke="currentColor" stroke-width="0.6" class="text-neutral-800" />
            <rect x="4" y="38.2" width="26" height="1" rx="0.4" fill="currentColor" class="text-neutral-300" />
            <rect x="4" y="40.6" width="20" height="1" rx="0.4" fill="currentColor" class="text-neutral-300" />
            @break

        @case('formal')
            <rect x="4" y="4" width="10" height="1" rx="0.4" fill="currentColor" class="text-neutral-400" />
            <rect x="4" y="6.2" width="16" height="2.6" rx="0.5" fill="currentColor" class="text-neutral-900" />
            <rect x="4" y="10" width="9" height="1" rx="0.4" fill="currentColor" class="text-neutral-400" />
            <rect x="14.5" y="10" width="8.5" height="1" rx="0.4" fill="currentColor" class="text-neutral-300" />
            <rect x="4" y="12.2" width="9" height="1" rx="0.4" fill="currentColor" class="text-neutral-300" />
            <rect x="25.5" y="4.2" width="6.5" height="8" rx="0.5" fill="currentColor" class="text-neutral-200" />
            <line x1="4" y1="15" x2="32" y2="15" stroke="currentColor" stroke-width="1" class="text-neutral-800" />
            <rect x="4" y="17.8" width="28" height="2.8" rx="0.4" fill="currentColor" class="text-neutral-100" />
            <rect x="4" y="17.8" width="1.6" height="2.8" fill="currentColor" class="text-neutral-800" />
            <rect x="4" y="22.4" width="28" height="1.1" rx="0.4" fill="currentColor" class="text-neutral-300" />
            <rect x="4" y="24.8" width="22" height="1.1" rx="0.4" fill="currentColor" class="text-neutral-300" />
            <rect x="4" y="28.6" width="28" height="2.8" rx="0.4" fill="currentColor" class="text-neutral-100" />
            <rect x="4" y="28.6" width="1.6" height="2.8" fill="currentColor" class="text-neutral-800" />
            <rect x="4" y="33.2" width="28" height="1.1" rx="0.4" fill="currentColor" class="text-neutral-300" />
            <rect x="4" y="35.6" width="25" height="1.1" rx="0.4" fill="currentColor" class="text-neutral-300" />
            @break

        @case('banner')
            <rect x="0.5" y="0.5" width="35" height="14" rx="2.5" fill="currentColor" class="text-neutral-800" />
            <rect x="4" y="4.5" width="6.2" height="6.2" rx="1.2" fill="currentColor" class="text-white/75" />
            <rect x="12.5" y="4.8" width="15" height="2.4" rx="0.5" fill="currentColor" class="text-white" />
            <rect x="12.5" y="8.4" width="10" height="1.2" rx="0.4" fill="currentColor" class="text-white/60" />
            <rect x="12.5" y="11" width="18" height="0.9" rx="0.4" fill="currentColor" class="text-white/40" />
            <rect x="4" y="18.2" width="9" height="1.4" rx="0.4" fill="currentColor" class="text-neutral-800" />
            <line x1="14.5" y1="18.9" x2="32" y2="18.9" stroke="currentColor" stroke-width="0.6" class="text-neutral-300" />
            <rect x="4" y="21.5" width="28" height="1.1" rx="0.4" fill="currentColor" class="text-neutral-300" />
            <rect x="4" y="24" width="23" height="1.1" rx="0.4" fill="currentColor" class="text-neutral-300" />
            <rect x="4" y="28.2" width="10" height="1.4" rx="0.4" fill="currentColor" class="text-neutral-800" />
            <line x1="15.5" y1="28.9" x2="32" y2="28.9" stroke="currentColor" stroke-width="0.6" class="text-neutral-300" />
            <rect x="4" y="31.5" width="28" height="1.1" rx="0.4" fill="currentColor" class="text-neutral-300" />
            <rect x="4" y="34" width="26" height="1.1" rx="0.4" fill="currentColor" class="text-neutral-300" />
            <rect x="4" y="38.2" width="8.5" height="1.4" rx="0.4" fill="currentColor" class="text-neutral-800" />
            <line x1="14" y1="38.9" x2="32" y2="38.9" stroke="currentColor" stroke-width="0.6" class="text-neutral-300" />
            @break
    @endswitch
</svg>
