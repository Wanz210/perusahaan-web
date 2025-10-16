<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Perusahaan Modern</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&family=Roboto:wght@400;500&display=swap" rel="stylesheet">

    <style>
        :root {
            --bs-primary-rgb: 71, 85, 105; /* Warna utama (Slate) */
            --bs-secondary-rgb: 100, 116, 139; /* Warna sekunder */
            --bs-light-rgb: 241, 245, 249; /* Warna latar belakang terang */
            --bs-dark-rgb: 15, 23, 42; /* Warna gelap */
        }

        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f1f5f9; /* --bs-light */
            color: #334155;
        }

        h1, h2, h3, h4, h5, h6, .navbar-brand, .fw-bold {
            font-family: 'Poppins', sans-serif;
        }

        .navbar {
            box-shadow: 0 2px 4px rgba(0,0,0,.05);
        }

        .btn-primary {
            background-color: #475569; /* --bs-primary */
            border: none;
            font-weight: 600;
            transition: all 0.2s ease-in-out;
        }

        .btn-primary:hover {
            background-color: #334155;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,.1);
        }

        .footer {
            background-color: #0f172a; /* --bs-dark */
            color: #e2e8f0;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top">
        <div class="container py-2">
            <a class="navbar-brand fw-bold" href="{{ route('home') }}"><i class="bi bi-building"></i> Perusahaan ABC</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto fw-semibold">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('tentang') }}">Tentang Kami</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('services.index') }}">Layanan</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer class="footer mt-auto py-4">
        <div class="container text-center">
            <p class="mb-0">&copy; 2025 Perusahaan ABC.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
