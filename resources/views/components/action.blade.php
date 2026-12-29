@props(['url', 'label', 'method' => 'POST', 'confirm' => null])
{{-- Tombol satu aksi dalam form; bila confirm diisi, dialog konfirmasi muncul lebih dulu --}}
<form method="POST" action="{{ $url }}" class="inline" @if ($confirm) data-confirm="{{ $confirm }}" @endif>
    @csrf
    @method($method)
    {{ $slot }}
    <button {{ $attributes->merge(['class' => 'btn btn-sm']) }}>{{ $label }}</button>
</form>
