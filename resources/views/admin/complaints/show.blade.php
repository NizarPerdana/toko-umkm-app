@extends('layouts.app')
@section('title', 'Komplain '.$complaint->order->invoice_no)
@section('content')
<x-title :title="'Komplain '.$complaint->order->invoice_no"><x-badge :status="$complaint->status" class="self-center" /></x-title>
<div class="grid gap-6 lg:grid-cols-2">
    <section class="card space-y-3 text-sm"><h2>Keterangan pembeli</h2><p><strong>{{ $complaint->reason }}.</strong> {{ $complaint->description }}</p>@if ($complaint->evidence_path)<a target="_blank" href="{{ route('files.show', ['complaint', $complaint->id]) }}"><img src="{{ route('files.show', ['complaint', $complaint->id]) }}" alt="Foto bukti dari pembeli" class="max-h-64 rounded border"></a>@endif</section>
    <section class="card space-y-3 text-sm"><h2>Tanggapan penjual</h2><p>{{ $complaint->seller_response ?? 'Belum ada tanggapan.' }}</p>@if ($complaint->seller_evidence_path)<img src="{{ route('files.show', ['complaint-reply', $complaint->id]) }}" alt="Foto bukti dari penjual" class="max-h-64 rounded border">@endif</section>
</div>
<div class="my-6"><x-order-items :order="$complaint->order" /></div>
@if ($complaint->admin_decision)<section class="card text-sm"><h2>Keputusan admin</h2><p class="mt-2">{{ $complaint->admin_decision }}</p></section>@endif
@if (in_array($complaint->status, [App\Enums\ComplaintStatus::OPEN, App\Enums\ComplaintStatus::WAITING_ADMIN], true))
    <form method="POST" action="{{ route('admin.complaints.decide', $complaint) }}" class="card max-w-2xl space-y-4">@csrf<x-textarea name="admin_decision" label="Dasar keputusan" required /><div class="flex flex-wrap gap-2"><button name="decision" value="refund" class="btn btn-danger">Refund ke pembeli</button><button name="decision" value="release" class="btn btn-primary">Teruskan dana ke penjual</button></div></form>
@endif
@endsection
