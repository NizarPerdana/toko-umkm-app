{{-- Baris filter GET; kolom filter diisi lewat slot --}}
<form method="GET" class="mb-4 flex flex-wrap items-end gap-3">
    {{ $slot }}
    <button class="btn">Terapkan</button>
    <a href="{{ url()->current() }}" class="link py-2 text-sm">Atur ulang</a>
</form>
