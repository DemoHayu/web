<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Groomin Admin</title>
    <link rel="stylesheet" href="<?= base_url('css/admin.css') ?>">
    <script>window.BASE_URL='<?= base_url() ?>';</script>
</head>
<body>
    <div class="app">
        <aside class="sidebar">
            <div class="brand">Groomin Admin</div>
            <nav class="menu">
                <a href="<?= base_url('admin') ?>" class="menu-item">Dashboard</a>
                <a href="<?= base_url('admin/layanan') ?>" class="menu-item">Layanan</a>
                <a href="<?= base_url('admin/keranjang') ?>" class="menu-item">Keranjang</a>
                <a href="<?= base_url('admin/bookings') ?>" class="menu-item">Booking</a>
                <a href="<?= base_url('admin/jadwal') ?>" class="menu-item">Jadwal</a>
                <a href="<?= base_url('admin/notifikasi') ?>" class="menu-item">Notifikasi</a>
                <a href="<?= base_url('admin/laporan') ?>" class="menu-item">Laporan</a>
                <a href="<?= base_url('admin/users') ?>" class="menu-item">Pengguna</a>
            </nav>
        </aside>
        <main class="content">
            <div class="logout-bar">
                <a href="<?= base_url('logout') ?>" class="btn">Logout</a>
            </div>
            <?= $this->renderSection('content') ?>
        </main>
    </div>
    <form id="global-delete-form" method="post" style="display:none;">
        <?= csrf_field() ?>
    </form>
    <script src="<?= base_url('js/admin.js') ?>"></script>
</body>
</html>

