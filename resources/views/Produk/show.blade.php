@extends('layouts.app')

@section('content')
    <div class="card">
        <div class="card-header">Detail Produk</div>
        <div class="card-body">
            <p><strong>Nama Baju:</strong> {{ $produk->nama_baju }}</p>
            <p><strong>Kategori:</strong> {{ $produk->kategori }}</p>
            <p><strong>Ukuran:</strong> {{ $produk->ukuran }}</p>
            <p><strong>Stok:</strong> {{ $produk->stok }}</p>
            <p><strong>Harga:</strong> Rp {{ number_format($produk->harga, 0, ',', '.') }}</p>
            <p><strong>Deskripsi:</strong> {{ $produk->deskripsi }}</p>

            <a href="{{ route('produk.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
@endsection