@extends('layouts.app')

@section('content')
    {{-- Hero Section --}}
    <div class="text-white" style="background: linear-gradient(90deg, #475569 0%, #1e293b 100%);">
        <div class="container col-xxl-8 px-4 py-5">

            <div class="row flex-lg-row-reverse align-items-center g-5 py-5">

                {{-- Kolom gambar diubah menjadi col-lg-7 (lebih besar) --}}
                <div class="col-lg-7">
                    <img src="{{ asset('images/bankbri.jpg') }}" class="d-block mx-lg-auto img-fluid rounded-3 shadow" alt="Gambar Hero" loading="lazy">
                </div>

                {{-- Kolom teks diubah menjadi col-lg-5 (lebih kecil) --}}
                <div class="col-lg-5">
                    <h2 class="fw-bold text-white mb-3">Selamat Datang di Website Perusahaan ABC</h2>

                    <h1 class="fw-bold lh-1 mb-3">Solusi Inovatif untuk Bisnis Anda</h1>

                    <p>
                        Kami adalah partner terpercaya dalam menyediakan solusi teknologi terdepan yang mendorong pertumbuhan dan efisiensi bisnis Anda.
                    </p>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-start">
                        <a href="{{ route('services.index') }}" type="button" class="btn btn-light btn-lg px-4 me-md-2 fw-bold">Jelajahi Layanan</a>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
