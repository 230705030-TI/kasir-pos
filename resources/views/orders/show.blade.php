@extends('layouts.app')

@section('title', 'Detail Transaksi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Detail Transaksi: {{ $order->invoice_number }}</h3>
    <a href="{{ route('orders.index') }}" class="btn btn-secondary">Kembali</a>
</div>

<div class="card mb-3">
    <div class="card-body">
        <p class="mb-1"><strong>Pelanggan:</strong> {{ $order->customer?->name ?? 'Umum' }}</p>
        <p class="mb-1"><strong>Status:</strong> {{ strtoupper($order->status) }}</p>
        <p class="mb-0"><strong>Tanggal:</strong> {{ $order->created_at->format('d-m-Y H:i') }}</p>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-bordered mb-0">
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Harga Satuan</th>
                    <th>Qty</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($order->items as $item)
                    <tr>
                        <td>{{ $item->product?->name ?? 'Produk dihapus' }}</td>
                        <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
                <tr>
                    <td colspan="3" class="text-end fw-bold">Total</td>
                    <td class="fw-bold">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection