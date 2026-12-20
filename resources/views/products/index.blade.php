@extends('layouts.app')

@section('title', 'Data Produk')

@section('content')
@php
    $jumlahProduk = $products->count();
    $totalStok = $products->sum('stock');
    $nilaiInventori = $products->sum(fn ($p) => $p->price * $p->stock);
@endphp

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <span class="badge rounded-pill text-dark px-3 py-2 mb-1" style="background-color: #fde047;">Katalog & Stok</span>
        <h3 class="fw-bold mb-0">Daftar Produk</h3>
        <small class="text-muted">Kelola katalog barang, harga jual, dan ketersediaan stok kasir.</small>
    </div>
    <a href="{{ route('products.create') }}" class="btn btn-primary px-4 py-2 rounded-3 shadow-sm">
        + Tambah Produk
    </a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card h-100" style="background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%);">
            <div class="card-body">
                <div class="small text-muted fw-semibold">Total Jenis Produk</div>
                <div class="fs-4 fw-bold mt-1">{{ $jumlahProduk }} <span class="fs-6 fw-normal text-muted">item</span></div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100 bg-white">
            <div class="card-body">
                <div class="small text-muted fw-semibold">Total Stok Tersedia</div>
                <div class="fs-4 fw-bold mt-1">{{ $totalStok }} <span class="fs-6 fw-normal text-muted">pcs</span></div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100 bg-white">
            <div class="card-body">
                <div class="small text-muted fw-semibold">Estimasi Nilai Stok</div>
                <div class="fs-4 fw-bold mt-1">Rp {{ number_format($nilaiInventori, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
</div>

<div class="card bg-white">
    <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
        <span class="fw-bold">Katalog Produk</span>
        <span class="badge bg-warning text-dark">{{ $jumlahProduk }} Produk</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4" width="60">#</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th class="text-end pe-4" width="180">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td class="ps-4 text-muted">{{ $loop->iteration }}</td>
                            <td class="fw-semibold">{{ $product->name }}</td>
                            <td>
                                <span class="badge rounded-pill text-dark px-3 py-1" style="background-color: #fef08a;">
                                    {{ $product->category?->name ?? '-' }}
                                </span>
                            </td>
                            <td class="fw-semibold">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                            <td>
                                @if ($product->stock > 0)
                                    <span class="badge bg-success rounded-pill px-3">{{ $product->stock }} pcs</span>
                                @else
                                    <span class="badge bg-danger rounded-pill px-3">Habis</span>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-warning rounded-2">Edit</a>
                                <form action="{{ route('products.destroy', $product) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus produk ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger rounded-2">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="fw-semibold text-dark mb-1">Belum ada produk terdaftar</div>
                                <div class="small text-muted mb-3">Tambahkan produk pertama agar bisa dipakai di transaksi kasir.</div>
                                <a href="{{ route('products.create') }}" class="btn btn-sm btn-primary px-3">+ Tambah Produk</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection