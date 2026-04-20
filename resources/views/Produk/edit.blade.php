@extends('layouts.app')

@section('content')
    <div class="card">
        <div class="card-header">Edit Produk</div>
        <div class="card-body">
            <form action="{{ route('produk.update', $produk->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label>Nama Baju</label>
                    <input type="text" name="nama_baju" class="form-control" value="{{ old('nama_baju', $produk->nama_baju) }}">
                    @error('nama_baju') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="mb-3">
                    <label>Kategori</label>
                    <input type="text" name="kategori" class="form-control" value="{{ old('kategori', $produk->kategori) }}">
                    @error('kategori') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="mb-3">
                    <label>Ukuran</label>
                    <select name="ukuran" class="form-control">
                        <option value="S" {{ old('ukuran', $produk->ukuran) == 'S' ? 'selected' : '' }}>S</option>
                        <option value="M" {{ old('ukuran', $produk->ukuran) == 'M' ? 'selected' : '' }}>M</option>
                        <option value="L" {{ old('ukuran', $produk->ukuran) == 'L' ? 'selected' : '' }}>L</option>
                        <option value="XL" {{ old('ukuran', $produk->ukuran) == 'XL' ? 'selected' : '' }}>XL</option>
                    </select>
                    @error('ukuran') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="mb-3">
                    <label>Stok</label>
                    <input type="number" name="stok" class="form-control" value="{{ old('stok', $produk->stok) }}">
                    @error('stok') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="mb-3">
                    <label>Harga</label>
                    <input type="number" name="harga" class="form-control" value="{{ old('harga', $produk->harga) }}">
                    @error('harga') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="mb-3">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="4">{{ old('deskripsi', $produk->deskripsi) }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('produk.index') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
@endsection