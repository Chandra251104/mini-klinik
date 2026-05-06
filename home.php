<!DOCTYPE html>
<html>
<head>
    <title>Klinik Wina</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #fff7fb;
            color: #263238;
        }

        .pink {
            color:rgb(139, 75, 104);
        }

        .btn-pink {
            background: #d63384;
            color: white;
            border: none;
        }

        .btn-pink:hover {
            background: #b82b70;
            color: white;
        }

        .navbar {
            backdrop-filter: blur(10px);
        }

        .navbar {
    padding: 15px 0;
    background: white;
}

        .hero {
            min-height: 520px;
            padding-top: 80px;
            padding-bottom: 80px;
            background:
                radial-gradient(circle at top right, rgba(255,255,255,.35), transparent 30%),
                linear-gradient(135deg, #d63384, #f783ac);
            color: white;
            position: relative;
            overflow: hidden;
        }

        .hero::after {
            content: "";
            position: absolute;
            width: 450px;
            height: 450px;
            background: rgba(255,255,255,.12);
            border-radius: 50%;
            right: -120px;
            top: -100px;
        }

        .hero h1 {
            font-size: 44px;
            font-weight: 900;
            line-height: 1.1;
            text-shadow: 0 8px 25px rgba(0,0,0,.22);
        }

        .hero p {
            font-size: 18px;
            opacity: .95;
        }

        .doctor-img {
            max-width: 360px;
            filter: drop-shadow(0 25px 45px rgba(0,0,0,.28));
        }

    
        .service-card {
            border: none;
            border-radius: 24px;
            background: white;
            box-shadow: 0 15px 40px rgba(214,51,132,.13);
            transition: .3s;
        }

        .service-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 25px 55px rgba(214,51,132,.22);
        }

        .icon-box {
            width: 70px;
            height: 70px;
            border-radius: 22px;
            background: #ffe1ef;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 34px;
            margin: 0 auto 18px;
        }

        .stat-card {
            border-radius: 22px;
            background: white;
            box-shadow: 0 12px 35px rgba(0,0,0,.08);
            padding: 25px;
        }

        .section-title {
            font-weight: 900;
            font-size: 38px;
        }

        footer {
            background: #b8185f;
        }

          <style>
        body {
            font-family: Arial, sans-serif;
            background: #fff7fb;
            color: #263238;
        }

        .pink {
            color: #d63384;
        }

        .btn-pink {
            background: #d63384;
            color: white;
            border: none;
        }

        .btn-pink:hover {
            background: #b82b70;
            color: white;
        }

        .navbar {
            backdrop-filter: blur(10px);
        }

        .hero {
            min-height: 620px;
            background:
                radial-gradient(circle at top right, rgba(255,255,255,.35), transparent 30%),
                linear-gradient(135deg, #c2185b, #ec6aa9);
            color: white;
            position: relative;
            overflow: hidden;
        }

        .hero::after {
            content: "";
            position: absolute;
            width: 450px;
            height: 450px;
            background: rgba(255,255,255,.12);
            border-radius: 50%;
            right: -120px;
            top: -100px;
        }

        .hero h1 {
            font-size: 54px;
            font-weight: 900;
            line-height: 1.1;
            text-shadow: 0 8px 25px rgba(0,0,0,.22);
        }

        .hero p {
            font-size: 18px;
            opacity: .95;
        }

        .hero .container {
        padding-top: 40px;
        }

        .doctor-img {
            max-width: 300px;
            filter: drop-shadow(0 25px 45px rgba(0,0,0,.28));
        }

    

        .service-card {
            border: none;
            border-radius: 24px;
            background: white;
            box-shadow: 0 15px 40px rgba(214,51,132,.13);
            transition: .3s;
        }

        .service-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 25px 55px rgba(214,51,132,.22);
        }

        .icon-box {
            width: 70px;
            height: 70px;
            border-radius: 22px;
            background: #ffe1ef;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 34px;
            margin: 0 auto 18px;
        }

        .stat-card {
            border-radius: 22px;
            background: white;
            box-shadow: 0 12px 35px rgba(0,0,0,.08);
            padding: 25px;
        }

        .section-title {
            font-weight: 900;
            font-size: 38px;
        }

        .fade-in {
    animation: fadeIn 0.8s ease;
}

@keyframes fadeIn {
    from {opacity: 0; transform: translateY(20px);}
    to {opacity: 1; transform: translateY(0);}
}

.navbar a {
    transition: 0.3s;
}

.navbar a:hover {
    color: #ff4d8d !important;
}

section {
    padding-top: 80px;
    padding-bottom: 80px;
}

.container {
    max-width: 1140px;
}


        footer {
            background: #b8185f;
        }
    </style>


    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg bg-white shadow-sm py-3 sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold pink fs-4" href="<?= site_url('/'); ?>">
            🏥 Klinik Wina
        </a>

           <!-- Menu desktop -->

        <div class="d-none d-lg-flex">
            <a href="<?= site_url('/'); ?>" class="btn btn-link text-dark text-decoration-none">Home</a>
            <a href="#layanan" class="btn btn-link text-dark text-decoration-none">Layanan</a>
            <a href="#tentang" class="btn btn-link text-dark text-decoration-none">Tentang</a>
        </div>

        <!-- Burger mobile -->

        <button class="navbar-toggler d-lg-none" type="button"
                data-bs-toggle="offcanvas"
                data-bs-target="#sidebarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

    </div>

</nav>

<div class="offcanvas offcanvas-end" tabindex="-1" id="sidebarMenu">

    <div class="offcanvas-header">
        <h5 class="offcanvas-title pink fw-bold">Klinik Wina</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>

    <div class="offcanvas-body">
        <a href="<?= site_url('/'); ?>" class="d-block mb-3 text-dark text-decoration-none fw-bold">Home</a>
        <a href="#layanan" class="d-block mb-3 text-dark text-decoration-none fw-bold">Layanan</a>
        <a href="#tentang" class="d-block mb-3 text-dark text-decoration-none fw-bold">Tentang</a>
    </div>

</div>


    </div>
</nav>

<section class="hero d-flex align-items-center fade-in">
    <div class="container position-relative" style="z-index:2;">
        <div class="row align-items-center">

            <div class="col-md-6">
                <span class="badge bg-white text-danger px-3 py-2 mb-3">
                    Klinik Digital Modern
                </span>

                <h1 class="mb-4">
                    Layanan Kesehatan Lebih Cepat, Nyaman, dan Terpercaya
                </h1>

                <p class="mb-4">
                    Klinik Wina menghadirkan sistem informasi klinik modern untuk mendukung pelayanan pasien secara rapi, aman, dan efisien.
                </p>

                
            </div>

            <div class="col-md-6 text-center mt-5 mt-md-0">
                <img src="https://cdn-icons-png.flaticon.com/512/9439/9439276.png"
                     class="img-fluid doctor-img"
                     alt="Dokter Klinik">
            </div>

        </div>
    </div>
</section>


<section id="layanan" class="py-5 fade-in">
    <div class="container">

        <div class="text-center mb-5">
            <h2 class="section-title">Layanan Klinik</h2>
            <p class="text-muted">Pelayanan utama yang mendukung kebutuhan pasien dan operasional klinik</p>
        </div>

<div class="row">

    <!-- 1 -->
    <div class="col-md-4 mb-4">
        <a href="<?= site_url('layanan/pemeriksaan'); ?>" class="text-decoration-none text-dark">
            <div class="card service-card h-100">
                <div class="card-body text-center p-4">
                    <div class="icon-box">🩺</div>
                    <h5 class="fw-bold">Pemeriksaan Pasien</h5>
                    <p class="text-muted">
                        Mendukung pencatatan dan pengelolaan data pasien secara cepat, rapi, dan akurat.
                    </p>
                </div>
            </div>
        </a>
    </div>

    <!-- 2 -->
    <div class="col-md-4 mb-4">
        <a href="<?= site_url('layanan/ibu-anak'); ?>" class="text-decoration-none text-dark">
            <div class="card service-card h-100">
                <div class="card-body text-center p-4">
                    <div class="icon-box">👶</div>
                    <h5 class="fw-bold">Layanan Ibu & Anak</h5>
                    <p class="text-muted">
                        Pelayanan kesehatan khusus ibu dan anak dengan pendekatan yang nyaman dan profesional.
                    </p>
                </div>
            </div>
        </a>
    </div>

    <!-- 3 -->
    <div class="col-md-4 mb-4">
        <a href="<?= site_url('layanan/konsultasi'); ?>" class="text-decoration-none text-dark">
            <div class="card service-card h-100">
                <div class="card-body text-center p-4">
                    <div class="icon-box">💬</div>
                    <h5 class="fw-bold">Konsultasi Medis</h5>
                    <p class="text-muted">
                        Konsultasi dengan tenaga medis untuk mendapatkan penanganan yang tepat.
                    </p>
                </div>
            </div>
        </a>
    </div>

    <!-- 4 -->
    <div class="col-md-4 mb-4">
        <a href="<?= site_url('layanan/dasar'); ?>" class="text-decoration-none text-dark">
            <div class="card service-card h-100">
                <div class="card-body text-center p-4">
                    <div class="icon-box">🌡️</div>
                    <h5 class="fw-bold">Pemeriksaan Kesehatan Dasar</h5>
                    <p class="text-muted">
                        Pemeriksaan kondisi kesehatan umum seperti tekanan darah, suhu tubuh, dan keluhan ringan.
                    </p>
                </div>
            </div>
        </a>
    </div>

    <!-- 5 -->
    <div class="col-md-4 mb-4">
        <a href="<?= site_url('layanan/imunisasi'); ?>" class="text-decoration-none text-dark">
            <div class="card service-card h-100">
                <div class="card-body text-center p-4">
                    <div class="icon-box">💉</div>
                    <h5 class="fw-bold">Imunisasi</h5>
                    <p class="text-muted">
                        Pelayanan imunisasi untuk membantu menjaga daya tahan tubuh anak maupun dewasa.
                    </p>
                </div>
            </div>
        </a>
    </div>

    <!-- 6 -->
    <div class="col-md-4 mb-4">
        <a href="<?= site_url('layanan/hamil'); ?>" class="text-decoration-none text-dark">
            <div class="card service-card h-100">
                <div class="card-body text-center p-4">
                    <div class="icon-box">🤰</div>
                    <h5 class="fw-bold">Pemeriksaan Ibu Hamil</h5>
                    <p class="text-muted">
                        Pemantauan kesehatan ibu dan janin secara berkala untuk mendukung kondisi kehamilan yang optimal.
                    </p>
                </div>
            </div>
        </a>
    </div>

</div>
    
</section>


<section class="py-5 bg-light" id="tentang">
    <div class="container">

        <div class="row align-items-center">

            <div class="col-md-6">
               <h2 class="fw-bold mb-3">Tentang Klinik Wina</h2>

                <p class="text-muted">
                    Klinik Wina merupakan contoh sistem informasi klinik berbasis web yang dirancang untuk membantu pengelolaan data pasien secara lebih terstruktur dan efisien.
                </p>

                <p class="text-muted">
                    Sistem ini dibuat sebagai simulasi alur kerja klinik, mulai dari pencatatan data pasien hingga pengelolaan informasi secara terintegrasi dalam satu platform.
                </p>

                <p class="text-muted">
                    Dengan tampilan yang modern dan mudah digunakan, sistem ini menunjukkan bagaimana teknologi dapat mendukung operasional layanan kesehatan secara digital.
                </p>
            </div>

            <div class="col-md-6">
                <div class="p-4 bg-white rounded shadow">
                    <h5 class="fw-bold mb-3 text-pink">Keunggulan Sistem</h5>

                    <ul class="list-unstyled text-muted">
                        <li>✔ Pengelolaan data pasien yang terstruktur</li>
                        <li>✔ Sistem administrasi yang efisien</li>
                        <li>✔ Tampilan modern dan responsif</li>
                        <li>✔ Mendukung pengembangan sistem berbasis web</li>
                    </ul>
                </div>
            </div>

        </div>

    </div>
</section>



<footer class="py-4 text-white text-center">
    <div class="container">
        <p class="mb-0">© 2026 Chandra Reswara  </p>
    </div>
</footer>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>