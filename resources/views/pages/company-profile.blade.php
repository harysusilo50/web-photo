<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GTS Photoshoot</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">

    <!-- Tabler Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;700&display=swap" rel="stylesheet">

    <!-- Custom CSS -->
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8f9fa;
        }

        .navbar {
            transition: background-color 0.3s ease-in-out;
        }

        .hero-section {
            background: url('https://images.unsplash.com/photo-1516035069371-29a1b244cc32?q=80&w=1964&auto=format&fit=crop') no-repeat center center;
            background-size: cover;
            height: 100vh;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
        }

        .hero-section .overlay {
            background-color: rgba(0, 0, 0, 0.5);
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100vh;
        }

        .hero-section .content {
            position: relative;
            z-index: 1;
        }

        .hero-section h1 {
            font-size: 3.5rem;
            font-weight: 700;
        }

        .hero-section p {
            font-size: 1.25rem;
            font-weight: 300;
        }

        .section-title {
            font-weight: 700;
            margin-bottom: 40px;
            position: relative;
            padding-bottom: 15px;
        }

        .section-title::after {
            content: '';
            position: absolute;
            display: block;
            width: 60px;
            height: 2px;
            background: #212529;
            bottom: 0;
            left: calc(50% - 30px);
        }

        .service-card {
            border: none;
            border-radius: 10px;
            transition: transform 0.3s, box-shadow 0.3s;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }

        .service-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .service-card,
        .portfolio-img,
        .img-fluid.rounded-3 {
            border-radius: 0 !important;
        }
        .portfolio-img {
            border-radius: 10px;
            transition: transform 0.3s;
        }

        .portfolio-img:hover {
            transform: scale(1.05);
        }

        .footer {
            background-color: #212529;
            color: #f8f9fa;
        }

        .btn,
        .form-control {
            border-radius: 0;
        }

        .form-control:focus {
            border-color: #495057;
            box-shadow: 0 0 0 0.25rem rgba(33, 37, 41, 0.25);
        }

        .navbar-nav .nav-link {
            font-weight: 400;
        }

        .service-icon {
            font-size: 3rem;
            color: #212529;
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">GTS Photoshoot</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="#services">Layanan</a></li>
                    <li class="nav-item"><a class="nav-link" href="#portfolio">Portofolio</a></li>
                    <li class="nav-item"><a class="nav-link" href="#about">Tentang Kami</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact">Kontak</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}" title="Admin Login"><i class="ti ti-login"></i></a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="hero-section">
        <div class="overlay"></div>
        <div class="content">
            <h1 class="display-4">Mengabadikan Momen, Menciptakan Kenangan</h1>
            <p class="lead">Fotografi profesional untuk setiap momen berharga dalam hidup Anda.</p>
            <a href="#contact" class="btn btn-outline-light btn-lg mt-3">Pesan Layanan</a>
        </div>
    </header>

    <!-- Services Section -->
    <section id="services" class="py-5">
        <div class="container">
            <h2 class="text-center section-title">Layanan Kami</h2>
            <div class="row text-center g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="card service-card p-4 h-100">
                        <i class="ti ti-heart service-icon mx-auto mb-3"></i>
                        <h4 class="card-title fw-bold">Fotografi Pernikahan</h4>
                        <p class="card-text">Biarkan kami menangkap setiap detail hari istimewa Anda dengan sentuhan artistik dan emosional.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="card service-card p-4 h-100">
                        <i class="ti ti-users service-icon mx-auto mb-3"></i>
                        <h4 class="card-title fw-bold">Potret & Keluarga</h4>
                        <p class="card-text">Abadikan kehangatan dan cinta keluarga Anda dalam potret yang akan dikenang selamanya.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="card service-card p-4 h-100">
                        <i class="ti ti-briefcase service-icon mx-auto mb-3"></i>
                        <h4 class="card-title fw-bold">Acara & Korporat</h4>
                        <p class="card-text">Dokumentasi profesional untuk seminar, ulang tahun, dan berbagai acara penting lainnya.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="card service-card p-4 h-100">
                        <i class="ti ti-package service-icon mx-auto mb-3"></i>
                        <h4 class="card-title fw-bold">Fotografi Produk</h4>
                        <p class="card-text">Tingkatkan citra brand Anda dengan foto produk yang tajam, jernih, dan menarik.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Portfolio Section -->
    <section id="portfolio" class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center section-title">Galeri Karya Kami</h2>
            <div class="row g-4">
                <div class="col-md-4"><img src="https://images.unsplash.com/photo-1761839258513-099c3121d72d?q=80&w=2070" class="img-fluid portfolio-img" alt="Portfolio 1"></div>
                <div class="col-md-4"><img src="https://images.unsplash.com/photo-1515934751635-c81c6bc9a2d8?q=80&w=2070" class="img-fluid portfolio-img" alt="Portfolio 2"></div>
                <div class="col-md-4"><img src="https://images.unsplash.com/photo-1485178575877-1a13bf489dfe?q=80&w=2070" class="img-fluid portfolio-img" alt="Portfolio 3"></div>
                <div class="col-md-4"><img src="https://images.unsplash.com/photo-1764591696226-ea4e8d655bc7?q=80&w=2070" class="img-fluid portfolio-img" alt="Portfolio 4"></div>
                <div class="col-md-4"><img src="https://images.unsplash.com/photo-1551887373-3c5bd224f6e2?q=80&w=2070" class="img-fluid portfolio-img" alt="Portfolio 5"></div>
                <div class="col-md-4"><img src="https://images.unsplash.com/photo-1761839258803-21515f43190c?q=80&w=2070" class="img-fluid portfolio-img" alt="Portfolio 6"></div>
            </div>
        </div>
    </section>

    <!-- About Us Section -->
    <section id="about" class="py-5">
        <div class="container">
            <h2 class="text-center section-title">Tentang Kami</h2>
            <div class="row">
                <div class="col-md-6">
                    <img src="https://images.unsplash.com/photo-1487017159836-4e23ece2e4cf?q=80&w=2070" class="img-fluid" alt="About Us">
                </div>
                <div class="col-md-6">
                    <p class="lead fw-bold">Lebih dari sekadar penyedia jasa, kami adalah pencerita visual.</p>
                    <p>Berawal dari hasrat untuk menangkap keindahan dalam setiap detik, GTS Photoshoot didirikan untuk memberikan hasil fotografi yang tidak hanya indah secara visual, tetapi juga kaya akan makna dan emosi. Tim kami terdiri dari fotografer berpengalaman yang berdedikasi untuk memberikan karya terbaik bagi setiap klien.</p>
                    <p>Visi kami adalah menjadi mitra terpercaya Anda dalam mengabadikan momen-momen paling berharga, mengubahnya menjadi kenangan abadi yang dapat Anda nikmati seumur hidup.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center section-title">Hubungi Kami</h2>
            <p class="text-center mb-5">Punya pertanyaan atau ingin memesan sesi foto? Jangan ragu untuk menghubungi kami.</p>
            <div class="row">
                <div class="col-md-8 mx-auto">
                    <form>
                        <div class="mb-3"><input type="text" class="form-control" placeholder="Nama Anda" name="nama"></div>
                        <div class="mb-3"><input type="email" class="form-control" placeholder="Email Anda" name="email"></div>
                        <div class="mb-3"><input type="text" class="form-control" placeholder="0812345678910" name="no_hp"></div>
                        <div class="mb-3">
                            <select class="form-select" name="service_package">
                                <option selected disabled>Pilih Jenis Layanan/Paket</option>
                                <option value="pernikahan">Fotografi Pernikahan</option>
                                <option value="keluarga">Potret & Keluarga</option>
                                <option value="acara">Acara & Korporat</option>
                                <option value="produk">Fotografi Produk</option>
                            </select>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="start_date" class="form-label">Tanggal Mulai Booking</label>
                                <input type="date" class="form-control" id="start_date" name="start_date">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="end_date" class="form-label">Tanggal Berakhir Booking</label>
                                <input type="date" class="form-control" id="end_date" name="end_date">
                            </div>
                        </div>
                        <div class="mb-3"><textarea class="form-control" rows="5" placeholder="Pesan Anda"></textarea></div>
                        <div class="text-center d-grid gap-2 d-sm-flex justify-content-sm-center">
                            <button type="submit" class="btn btn-dark btn-lg">Booking Sekarang</button>
                            <a href="https://wa.me/6281234567890?text=Halo,%20saya%20tertarik%20dengan%20jasa%20fotografi%20Anda." target="_blank" class="btn btn-success btn-lg">
                                <i class="ti ti-brand-whatsapp"></i> Hubungi via WhatsApp
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer py-4">
        <div class="container text-center">
            <p class="mb-0">&copy; 2025 GTS Photoshoot. All Rights Reserved.</p>
        </div>
    </footer>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-C6RzsynM9kWDrMNeT8SoiGfaeIUA90mB4Dq78iNl6r7eLwAHEADvj_fHIIOTgA" crossorigin="anonymous">
    </script>

    <script>
        const nav = document.querySelector('.navbar');
        window.addEventListener('scroll', function() {
            if (window.scrollY > 50) {
                nav.classList.add('bg-white', 'shadow-sm', 'navbar-light');
                nav.classList.remove('navbar-dark');
            } else {
                nav.classList.remove('bg-white', 'shadow-sm', 'navbar-light');
                nav.classList.add('navbar-dark');
            }
        });
    </script>
</body>

</html>
