<!DOCTYPE html>
<html>
<head>
    <title>Admin Klinik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="d-flex">

    <!-- Sidebar -->
    <div class="bg-primary text-white p-3" style="width: 250px; min-height: 100vh;">
        <h4 class="mb-4">Klinik Wina</h4>

        <p class="small mb-1">ADMIN</p>
        <hr>

        <a href="<?= site_url('pasien'); ?>" class="btn btn-light w-100 mb-2 text-start">
            Data Pasien
        </a>

        <a href="<?= site_url('pasien/tambah'); ?>" class="btn btn-success w-100 mb-2 text-start">
            Tambah Pasien
        </a>

        <a href="<?= site_url('logout'); ?>" class="btn btn-danger w-100 text-start">
            Logout
        </a>
    </div>

    <!-- Content -->
    <div class="flex-grow-1">

        <!-- Topbar -->
        <div class="bg-white border-bottom p-3 text-end">
            Halo, <?= session('username'); ?>
        </div>

        <div class="container mt-4">
            <?= $this->renderSection('content'); ?>
        </div>

    </div>

</div>

</body>
</html>