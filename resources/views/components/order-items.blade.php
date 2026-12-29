@props(['order'])
<div class="table-wrap">
    <table class="table">
        <thead><tr><th>Produk</th><th class="num">Harga</th><th class="num">Jumlah</th><th class="num">Subtotal</th></tr></thead>
        <tbody>
            @foreach ($order->items as $item)
                <tr><td>{{ $item->full_name }}</td><td class="num">{{ rupiah($item->unit_price) }}</td><td class="num">{{ $item->quantity }}</td><td class="num">{{ rupiah($item->subtotal) }}</td></tr>
            @endforeach
        </tbody>
    </table>
</div>
<dl class="ml-auto mt-3 grid max-w-sm grid-cols-2 gap-y-1 text-sm">
    <dt>Ongkir ({{ $order->shipping_service }})</dt><dd class="num">{{ rupiah($order->shipping_cost) }}</dd>
    @if ($order->store_discount > 0)<dt>Diskon toko</dt><dd class="num">-{{ rupiah($order->store_discount) }}</dd>@endif
    <dt class="font-bold">Total</dt><dd class="num font-bold">{{ rupiah($order->total_amount) }}</dd>
</dl>
