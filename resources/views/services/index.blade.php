@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-12 text-center mb-5">
            <h1 class="display-5 fw-bold">Layanan Unggulan Kami</h1>
            <p class="lead text-muted">Kami menyediakan berbagai layanan untuk memenuhi kebutuhan bisnis Anda.</p>
        </div>
    </div>

    <div class="d-flex justify-content-end mb-4">
        <a href="{{ route('services.create') }}" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Tambah Layanan Baru</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
        @forelse ($services as $service)
            <div class="col">
                <div class="card h-100 shadow-sm border-0" style="transition: all 0.2s ease-in-out;">
                    @if ($service->gambar)
                        <img src="{{ asset('storage/' . $service->gambar) }}" class="card-img-top" alt="{{ $service->nama_layanan }}" style="height: 200px; object-fit: cover;">
                    @else
                        {{-- Gambar placeholder jika tidak ada gambar --}}
                        <div class="d-flex align-items-center justify-content-center" style="height: 200px; background-color: #e2e8f0;">
                            <i class="bi bi-image-alt fs-1 text-muted"></i>
                        </div>
                    @endif
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold">{{ $service->nama_layanan }}</h5>
                        <p class="card-text text-muted flex-grow-1">{{ Str::limit($service->deskripsi, 100) }}</p>
                        <h4 class="card-text text-end fw-bold text-primary mb-4">Rp {{ number_format($service->harga, 0, ',', '.') }}</h4>

                        {{-- Tombol Aksi --}}
                        <form class="mt-auto" action="{{ route('services.destroy', $service->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus layanan ini?');">
                            <div class="d-grid gap-2 d-md-flex justify-content-end">
                                <a href="{{ route('services.edit', $service->id) }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-pencil-square"></i> Edit</a>
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i> Hapus</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-warning text-center">
                    Belum ada data layanan yang tersedia. Silakan tambahkan layanan baru.
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection
