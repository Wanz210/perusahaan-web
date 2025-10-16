@extends('layouts.app')

@section('content')
    <div class="bg-white">
        <div class="container py-5">
            <div class="row align-items-center">
                {{-- Kolom untuk Gambar --}}
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <img src="{{ asset('images/kantor.jpg') }}" class="img-fluid rounded shadow" alt="Tentang Perusahaan ABC">
                </div>

                {{-- Kolom untuk Teks --}}
                <div class="col-lg-6">
                    <h1 class="display-5 fw-bold">Tentang Perusahaan ABC</h1>
                    <p class="lead text-muted mb-4">
                        Didirikan pada tahun 2020 dengan tujuan untuk memberikan inovasi dan kualitas terbaik di industri.
                        Kami didukung oleh tim profesional yang berdedikasi untuk memastikan kesuksesan dan kepuasan klien
                        kami.
                    </p>

                    <div class="mb-4">
                        <h3 class="fw-bold fs-4 d-flex align-items-center">
                            <i class="bi bi-bullseye text-primary me-3 fs-2"></i>
                            Misi Kami
                        </h3>
                        <p>
                            Menjadi pemimpin pasar dengan mengedepankan solusi berbasis teknologi dan pelayanan yang unggul.
                            Kami percaya bahwa dengan integritas dan kerja keras, kami dapat memberikan dampak positif bagi
                            masyarakat.
                        </p>
                    </div>

                    <div>
                        <h3 class="fw-bold fs-4 d-flex align-items-center">
                            <i class="bi bi-eye-fill text-primary me-3 fs-2"></i>
                            Visi Kami
                        </h3>
                        <p>
                            Menciptakan ekosistem bisnis yang efisien dan berkelanjutan melalui inovasi teknologi, serta
                            menjadi partner strategis yang andal bagi setiap klien yang kami layani.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
