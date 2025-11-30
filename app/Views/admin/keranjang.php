<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>
<h1 class="title">Keranjang</h1>
<table class="table">
    <thead>
        <tr>
            <th>ID</th>
            <th>User</th>
            <th>Layanan</th>
            <th>Qty</th>
            <th>Harga</th>
            <th>Status</th>
            <th>Dibuat</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($keranjang as $c): ?>
            <tr>
                <td><?= esc($c['id']) ?></td>
                <td><?= esc($c['id_user']) ?></td>
                <td><?= esc($c['id_layanan']) ?></td>
                <td><?= esc($c['qty']) ?></td>
                <td>Rp <?= number_format((float)$c['harga'], 0, ',', '.') ?></td>
                <td><span class="badge badge-<?= esc($c['status']) ?>"><?= esc(ucfirst($c['status'])) ?></span></td>
                <td><?= esc($c['created_at']) ?></td>
                <td>
                    <div class="actions">
                        <button class="btn secondary" data-open="modal-keranjang-show"
                                data-id="<?= esc($c['id']) ?>"
                                data-id_user="<?= esc($c['id_user']) ?>"
                                data-id_layanan="<?= esc($c['id_layanan']) ?>"
                                data-qty="<?= esc($c['qty']) ?>"
                                data-harga="<?= esc($c['harga']) ?>"
                                data-status="<?= esc($c['status']) ?>"
                                data-catatan="<?= esc($c['catatan'] ?? '') ?>"
                                data-created_at="<?= esc($c['created_at'] ?? '') ?>">Show</button>
                    </div>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<div class="modal" id="modal-keranjang-show">
  <div class="modal-card">
    <div class="modal-header">
      <div class="modal-title">Detail Keranjang</div>
      <button class="btn link" data-close="modal-keranjang-show">Tutup</button>
    </div>
    <div class="modal-body">
      <div><strong>User:</strong> <span data-field="id_user"></span></div>
      <div><strong>Layanan:</strong> <span data-field="id_layanan"></span></div>
      <div><strong>Qty:</strong> <span data-field="qty"></span></div>
      <div><strong>Harga:</strong> <span data-field="harga"></span></div>
      <div><strong>Status:</strong> <span data-field="status"></span></div>
      <div><strong>Catatan:</strong> <span data-field="catatan"></span></div>
      <div><strong>Dibuat:</strong> <span data-field="created_at"></span></div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>

