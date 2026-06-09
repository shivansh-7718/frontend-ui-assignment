@props(['label'])

<div class="flex flex-col gap-1">
    <label class="text-xs font-medium text-slate-500">{{ $label }}</label>
    {{ $slot }}
</div>