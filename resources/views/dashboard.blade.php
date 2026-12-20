@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="mb-0 fw-bold">Dashboard Kasir POS</h3>
            <small class="text-muted">Ringkasan stok, pelanggan, dan transaksi terbaru</small>
        </div>
        <a href="{{ route('orders.create') }}" class="btn btn-warning fw-semibold">
            + Transaksi Baru
        </a>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-warning-subtle shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Produk</div>
                    <div class="fs-4 fw-bold">{{ $stats['products'] ?? 0 }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-warning-subtle shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Kategori</div>
                    <div class="fs-4 fw-bold">{{ $stats['categories'] ?? 0 }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-warning-subtle shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Pelanggan</div>
                    <div class="fs-4 fw-bold">{{ $stats['customers'] ?? 0 }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-warning-subtle shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Total Omzet</div>
                    <div class="fs-4 fw-bold">
                        Rp {{ number_format($stats['revenue'] ?? 0, 0, ',', '.') }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-warning-subtle shadow-sm">
                <div class="card-header bg-warning-subtle fw-semibold">
                    Transaksi Terbaru
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-warning">
                            <tr>
                                <th>No. Invoice</th>
                                <th>Pelanggan</th>
                                <th>Total</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentOrders ?? [] as $order)
                                @php
                                    $status = strtolower($order->status ?? '');
                                    $badgeClass = match ($status) {
                                        'paid', 'completed', 'lunas' => 'bg-success',
                                        'pending', 'unpaid' => 'bg-warning text-dark',
                                        'cancelled', 'failed' => 'bg-danger',
                                        default => 'bg-secondary',
                                    };
                                @endphp
                                <tr>
                                    <td>
                                        <a href="{{ route('orders.show', $order) }}">
                                            {{ $order->invoice_number }}
                                        </a>
                                    </td>
                                    <td>{{ $order->customer->name ?? 'Umum' }}</td>
                                    <td>Rp {{ number_format($order->total_amount ?? 0, 0, ',', '.') }}</td>
                                    <td><span class="badge {{ $badgeClass }}">{{ strtoupper($order->status) }}</span></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">
                                        Belum ada transaksi kasir.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-warning-subtle shadow-sm">
                <div class="card-header bg-warning-subtle fw-semibold d-flex justify-content-between align-items-center">
                    <span>Produk per Kategori</span>
                    <a href="{{ route('categories.index') }}" class="small text-decoration-none">Lihat semua</a>
                </div>
                <ul class="list-group list-group-flush">
                    @forelse($categories ?? [] as $category)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span>{{ $category->name }}</span>
                            <span class="badge bg-warning text-dark">{{ $category->products_count ?? 0 }} produk</span>
                        </li>
                    @empty
                        <li class="list-group-item text-muted text-center py-4">
                            Belum ada kategori.
                        </li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection