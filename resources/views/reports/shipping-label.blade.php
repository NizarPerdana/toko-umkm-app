{{-- Label pengiriman sekaligus surat jalan, kertas A5 mendatar. --}}
<!DOCTYPE html>
<html lang="id"><head><meta charset="utf-8"><title>Label {{ $order->invoice_no }}</title>
<style>@page{margin:20px}body{font-family:'DejaVu Sans',sans-serif;font-size:10.5px;color:#0f172a}table{width:100%;border-collapse:collapse}td,th{border:1px solid #334155;padding:7px;vertical-align:top;text-align:left}.big{font-size:15px;font-weight:bold}</style></head><body>
<table><tr><td class="big">TokoKita</td><td class="big">SURAT JALAN / LABEL PENGIRIMAN</td></tr>
<tr><td style="width:40%"><strong>Pengirim</strong><br>{{ $order->store_name_snapshot }}<br>{{ $order->store->phone }}<br>{{ $order->store->address }}, {{ $order->store->city }}</td><td><strong>Penerima</strong><br><span class="big">{{ $order->recipient_name }}</span><br>{{ $order->recipient_phone }}<br>{{ $order->shipping_address_snapshot }}</td></tr>
<tr><td><strong>Invoice</strong> {{ $order->invoice_no }}<br><strong>Layanan</strong> {{ $order->shipping_service }}<br><strong>Berat</strong> {{ number_format($order->total_weight_gram / 1000, 2, ',') }} kg</td><td><strong>Kurir</strong> {{ $order->courier_name ?? '-' }}<br><strong>Resi</strong> <span class="big">{{ $order->tracking_number ?? '-' }}</span></td></tr></table>
<table style="margin-top:10px"><tr><th>Isi paket</th><th style="width:60px">Jumlah</th></tr>@foreach ($order->items as $item)<tr><td>{{ $item->full_name }}</td><td>{{ $item->quantity }}</td></tr>@endforeach</table>
<table style="margin-top:10px"><tr><td style="height:46px">Tanda tangan pengirim</td><td>Tanda tangan penerima</td></tr></table>
</body></html>
