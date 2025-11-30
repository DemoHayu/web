<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>
<h1 class="title">Laporan</h1>
<div class="actions" style="margin-bottom:10px">
    <button class="btn" data-open="modal-laporan-create">Create</button>
 </div>
<div class="cards">
    <div class="card">
        <div class="card-title">Total Booking</div>
        <div class="card-value"><?= esc($summary['total_booking']) ?></div>
    </div>
    <div class="card">
        <div class="card-title">Pendapatan Total</div>
        <div class="card-value">Rp <?= number_format((float)$summary['total_pendapatan'], 0, ',', '.') ?></div>
    </div>
</div>
<table class="table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Periode</th>
            <th>Total Booking</th>
            <th>Total Pendapatan</th>
            <th>Dibuat Pada</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($laporan as $r): ?>
            <tr>
                <td><?= esc($r['id']) ?></td>
                <td><?= esc($r['periode']) ?></td>
                <td><?= esc($r['total_booking']) ?></td>
                <td>Rp <?= number_format((float)$r['total_pendapatan'], 0, ',', '.') ?></td>
                <td><?= esc($r['dibuat_pada']) ?></td>
                <td>
                    <div class="actions">
                        <button class="btn secondary" data-open="modal-laporan-show"
                                data-id="<?= esc($r['id']) ?>"
                                data-periode="<?= esc($r['periode']) ?>"
                                data-total_booking="<?= esc($r['total_booking']) ?>"
                                data-total_pendapatan="<?= esc($r['total_pendapatan']) ?>"
                                data-dibuat_pada="<?= esc($r['dibuat_pada']) ?>">Show</button>
                        <button class="btn" data-open="modal-laporan-edit"
                                data-action-update="admin/laporan/update/"
                                data-id="<?= esc($r['id']) ?>"
                                data-periode="<?= esc($r['periode']) ?>"
                                data-total_booking="<?= esc($r['total_booking']) ?>"
                                data-total_pendapatan="<?= esc($r['total_pendapatan']) ?>"
                                data-dibuat_pada="<?= esc(str_replace(' ', 'T', $r['dibuat_pada'])) ?>">Edit</button>
                        <button class="btn link" data-delete-action="admin/laporan/delete/" data-id="<?= esc($r['id']) ?>">Delete</button>
                    </div>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<div class="modal" id="modal-laporan-create">
  <div class="modal-card">
    <div class="modal-header">
      <div class="modal-title">Tambah Laporan</div>
      <button class="btn link" data-close="modal-laporan-create">Tutup</button>
    </div>
    <form method="post" action="<?= base_url('admin/laporan/store') ?>" class="modal-body">
      <?= csrf_field() ?>
      <input type="text" name="periode" placeholder="Periode" required>
      <input type="number" name="total_booking" placeholder="Total Booking" required>
      <input type="number" step="0.01" name="total_pendapatan" placeholder="Total Pendapatan" required>
      <input type="datetime-local" name="dibuat_pada" required>
      <div class="modal-footer">
        <button class="btn" type="submit">Simpan</button>
      </div>
    </form>
  </div>
</div>

<div class="modal" id="modal-laporan-edit">
  <div class="modal-card">
    <div class="modal-header">
      <div class="modal-title">Edit Laporan</div>
      <button class="btn link" data-close="modal-laporan-edit">Tutup</button>
    </div>
    <form method="post" action="<?= base_url('admin/laporan/update') ?>" class="modal-body">
      <?= csrf_field() ?>
      <input type="text" name="periode">
      <input type="number" name="total_booking">
      <input type="number" step="0.01" name="total_pendapatan">
      <input type="datetime-local" name="dibuat_pada">
      <div class="modal-footer">
        <button class="btn" type="submit">Simpan</button>
      </div>
    </form>
  </div>
</div>

<div class="modal" id="modal-laporan-show">
  <div class="modal-card">
    <div class="modal-header">
      <div class="modal-title">Detail Laporan</div>
      <button class="btn link" data-close="modal-laporan-show">Tutup</button>
    </div>
    <div class="modal-body">
      <div><strong>Periode:</strong> <span data-field="periode"></span></div>
      <div><strong>Total Booking:</strong> <span data-field="total_booking"></span></div>
      <div><strong>Total Pendapatan:</strong> <span data-field="total_pendapatan"></span></div>
      <div><strong>Dibuat Pada:</strong> <span data-field="dibuat_pada"></span></div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
