<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>
<h1 class="title">Dashboard</h1>
<div class="cards">
    <div class="card">
        <div class="card-title">Total Booking</div>
        <div class="card-value"><?= esc($counts['total']) ?></div>
    </div>
    <div class="card">
        <div class="card-title">Booking Baru</div>
        <div class="card-value"><?= esc($counts['pending']) ?></div>
    </div>
    <div class="card">
        <div class="card-title">Booking Dibatalkan</div>
        <div class="card-value"><?= esc($counts['batal']) ?></div>
    </div>
    <div class="card">
        <div class="card-title">Notifikasi Belum Dibaca</div>
        <div class="card-value"><?= esc($counts['notif_unread']) ?></div>
    </div>
</div>
<div class="card" style="margin-top:16px">
    <div style="font-size:12px;color:#475569">Aksi Cepat</div>
    <div style="display:flex;gap:8px;margin-top:8px">
        <a class="menu-item" href="<?= base_url('admin/bookings') ?>" style="background:#fb923c;color:#1f2937">Kelola Booking</a>
        <a class="menu-item" href="<?= base_url('admin/jadwal') ?>" style="background:#fb923c;color:#1f2937">Kelola Jadwal</a>
        <a class="menu-item" href="<?= base_url('admin/layanan') ?>" style="background:#fb923c;color:#1f2937">Kelola Layanan</a>
        <a class="menu-item" href="<?= base_url('admin/notifikasi') ?>" style="background:#fb923c;color:#1f2937">Notifikasi</a>
        <a class="menu-item" href="<?= base_url('admin/laporan') ?>" style="background:#fb923c;color:#1f2937">Laporan</a>
        <a class="menu-item" href="<?= base_url('admin/users') ?>" style="background:#fb923c;color:#1f2937">Pengguna</a>
    </div>
</div>
<?= $this->endSection() ?>
