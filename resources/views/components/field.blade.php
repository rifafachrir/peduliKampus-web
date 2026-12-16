@props(['id', 'label', 'icon', 'placeholder', 'type' => 'text'])

<div>
    <div class="mb-1.5 flex flex-wrap items-center justify-between gap-x-2 gap-y-1 text-sm font-semibold">
        <label for="{{ $id }}">{{ $label }}</label>
        {{ $slot }}
    </div>
    <div class="flex items-center gap-2 rounded border border-[#d9e1d8] bg-[#f2f5ef] px-3 text-[#565e57] focus-within:border-[#014529] focus-within:ring-1 focus-within:ring-[#014529]">
        <x-icon :name="$icon" />
      <input id="{{ $id }}" type="{{ $type }}" placeholder="{{ $placeholder }}"
       {{ $attributes->class('min-h-11 min-w-0 flex-1 py-2 text-base md:min-h-10 md:text-sm text-[#151715] outline-none placeholder:text-[#565e57]') }}>

{{ $trailing ?? '' }}
    </div>
</div>
