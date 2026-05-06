<!DOCTYPE html>
<html>
<head>
    <title><?= $judul ?? 'Layanan'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#f8f9fa;">

<div class="container py-5">

    <!-- back -->
    <a href="<?= site_url('/'); ?>" class="btn btn-outline-secondary mb-4 shadow-sm">
        ← Kembali
    </a>

    <div class="row align-items-center">

        <!-- kiri -->
        <div class="col-md-6">
            <h1 class="fw-bold mb-3">
                <?= $judul ?? 'Layanan'; ?>
            </h1>

            <p class="text-muted mb-4">
                <?= $deskripsi ?? 'Detail layanan akan ditampilkan di sini.'; ?>
            </p>

            <button class="btn btn-primary">
                Daftar Sekarang
            </button>
        </div>

        <!-- kanan -->
        <div class="col-md-6 text-center">
            <img src="<?= base_url('img/dokter.png'); ?>" width="250">
        </div>

    </div>

    <!-- tambahan info -->
    <div class="mt-5 p-4 bg-white rounded shadow-sm">
        <h5 class="fw-bold mb-3">Informasi Layanan</h5>

        <ul class="text-muted">
            <li>Pelayanan dilakukan oleh tenaga medis profesional</li>
            <li>Proses cepat dan terorganisir</li>
            <li>Data pasien tersimpan dengan aman</li>
        </ul>
    </div>

</div>

</body>
</html>