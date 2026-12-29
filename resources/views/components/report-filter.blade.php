@props(['filter', 'fields' => [], 'options' => [], 'presets' => ['today' => 'Hari ini', '7d' => '7 hari', '30d' => '30 hari', 'month' => 'Bulan ini', '3m' => '3 bulan terakhir', 'year' => 'Tahun ini', '12m' => '12 bulan', 'custom' => 'Rentang sendiri'], 'snapshot' => false])
@php
    $choices = [
        'group_by' => ['Kelompokkan', ['day' => 'Harian', 'week' => 'Mingguan', 'month' => 'Bulanan']], 'sort_by' => ['Urutkan', ['qty' => 'Jumlah terjual', 'revenue' => 'Omzet']],
        'stock_status' => ['Status stok', ['aman' => 'Aman', 'menipis' => 'Menipis', 'habis' => 'Habis']], 'segment' => ['Kategori pembeli', ['baru' => 'Baru', 'berulang' => 'Berulang']],
        'rank_by' => ['Peringkat', ['gmv' => 'GMV', 'orders' => 'Pesanan', 'rating' => 'Rating']], 'category' => ['Kategori', $options['category'] ?? []], 'store_id' => ['Toko', $options['store_id'] ?? []], 'city' => ['Kota', $options['city'] ?? []],
        'status' => ['Status', $options['status'] ?? []], 'type' => ['Jenis', $options['type'] ?? []],
    ];
@endphp
<form method="GET" class="mb-5 flex flex-wrap items-end gap-3" x-data="{ preset: '{{ $filter['preset'] }}' }">
    @unless ($snapshot)
        <div><label class="label" for="preset">Periode</label><select id="preset" name="preset" class="input" x-model="preset">@foreach ($presets as $key => $label)<option value="{{ $key }}">{{ $label }}</option>@endforeach</select></div>
        <div x-show="preset === 'custom'" x-cloak><x-field name="from" label="Dari" type="date" :value="$filter['from']->format('Y-m-d')" x-bind:disabled="preset !== 'custom'" /></div>
        <div x-show="preset === 'custom'" x-cloak><x-field name="to" label="Sampai" type="date" :value="$filter['to']->format('Y-m-d')" x-bind:disabled="preset !== 'custom'" /></div>
    @endunless
    @foreach ($fields as $field)
        @if ($field === 'sku')<x-field name="sku" label="Produk atau SKU" :value="$filter['sku'] ?? null" />@else<x-select :name="$field" :label="$choices[$field][0]" :options="$choices[$field][1]" :value="$filter[$field] ?? null" :placeholder="match (true) { $field === 'status' && isset($options['status']['semua']) => null, $field === 'group_by' => 'Otomatis', in_array($field, ['sort_by', 'rank_by'], true) => 'Bawaan', default => 'Semua' }" />@endif
    @endforeach
    <button class="btn btn-primary">Tampilkan</button>
</form>
