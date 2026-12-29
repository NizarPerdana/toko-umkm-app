@props(['name', 'label', 'type' => 'text', 'value' => null, 'help' => null])
@php($id = str_replace(['[', ']'], ['-', ''], $name))
<div>
    <label class="label" for="{{ $id }}">{{ $label }}</label>
    <input id="{{ $id }}" name="{{ $name }}" type="{{ $type }}"
        @unless (in_array($type, ['file', 'password'])) value="{{ old($name, $value) }}" @endunless
        @error($name) aria-invalid="true" aria-describedby="{{ $id }}-error" @enderror
        {{ $attributes->merge(['class' => $type === 'file' ? 'block w-full text-sm file:mr-3 file:rounded-md file:border-0 file:bg-slate-200 file:px-3 file:py-2 file:text-sm file:font-semibold' : 'input']) }}>
    @if ($help)<p class="mt-1 text-xs text-slate-500">{{ $help }}</p>@endif
    @error($name)<p id="{{ $id }}-error" class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
    {{ $slot }}
</div>
