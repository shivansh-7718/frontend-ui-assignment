@props(['type', 'label', 'icon', 'desc'])

<div
    class="field-tile flex items-center gap-2.5 bg-slate-50 border border-slate-100 rounded-xl p-2.5 select-none"
    draggable="true"
    ondragstart="onPaletteDragStart(event, '{{ $type }}')"
    title="{{ $label }}"
>
    <div class="w-8 h-8 rounded-lg bg-white border border-slate-200 flex items-center justify-center flex-shrink-0 text-slate-500 text-xs font-bold shadow-sm">
        {{ $icon }}
    </div>
    <div class="min-w-0 flex-1">
        <p class="text-xs font-semibold text-slate-700 truncate leading-tight">{{ $label }}</p>
        <p class="text-xs text-slate-400 truncate leading-tight">{{ $desc }}</p>
    </div>
</div>