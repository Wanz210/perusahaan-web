@extends('layouts.app')

@section('content')
    <h1>Edit Layanan</h1>
    <hr>
    {{-- 1. Tambahkan enctype untuk handle file upload --}}
    <form action="{{ route('services.update', $service->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="nama_layanan" class="form-label">Nama Layanan</label>
            <input type="text" class="form-control @error('nama_layanan') is-invalid @enderror" id="nama_layanan" name="nama_layanan" value="{{ old('nama_layanan', $service->nama_layanan) }}">
            @error('nama_layanan')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="deskripsi" class="form-label">Deskripsi</label>
            <textarea class="form-control @error('deskripsi') is-invalid @enderror" id="deskripsi" name="deskripsi" rows="3">{{ old('deskripsi', $service->deskripsi) }}</textarea>
            @error('deskripsi')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="harga" class="form-label">Harga</label>
            <input type="number" class="form-control @error('harga') is-invalid @enderror" id="harga" name="harga" value="{{ old('harga', $service->harga) }}">
            @error('harga')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- 2. Tambahkan bagian untuk upload gambar --}}
        <div class="mb-3">
            <label for="gambar" class="form-label">Ganti Gambar (Opsional)</label>
            {{-- Menampilkan gambar saat ini jika ada --}}
            @if($service->gambar)
                <div class="mb-2">
                    <img src="{{ asset('storage/' . $service->gambar) }}" alt="Gambar saat ini" style="max-width: 200px; height: auto;">
                </div>
            @endif
            <input type="file" class="form-control @error('gambar') is-invalid @enderror" id="gambar" name="gambar">
            <small class="form-text text-muted">Kosongkan jika tidak ingin mengganti gambar.</small>
            @error('gambar')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('services.index') }}" class="btn btn-secondary">Batal</a>
    </form>
@endsection
