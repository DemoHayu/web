<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>
<h1 class="title">Kelola Jadwal</h1>
<div class="actions" style="margin-bottom:10px">
    <button class="btn" data-open="modal-jadwal-create">Create</button>
 </div>
<table class="table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Tanggal</th>
            <th>Mulai</th>
            <th>Selesai</th>
            <th>Status</th>
            <th>Keterangan</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($jadwal as $j): ?>
            <tr>
                <td><?= esc($j['id']) ?></td>
                <td><?= esc($j['tanggal']) ?></td>
                <td><?= esc($j['waktu_mulai']) ?></td>
                <td><?= esc($j['waktu_selesai']) ?></td>
                <td><span class="badge badge-<?= esc($j['status']) ?>"><?= esc(ucfirst($j['status'])) ?></span></td>
                <td><?= esc($j['keterangan']) ?></td>
                <td>
                    <div class="actions">
                        <button class="btn secondary" data-open="modal-jadwal-show"
                                data-id="<?= esc($j['id']) ?>"
                                data-tanggal="<?= esc($j['tanggal']) ?>"
                                data-waktu_mulai="<?= esc($j['waktu_mulai']) ?>"
                                data-waktu_selesai="<?= esc($j['waktu_selesai']) ?>"
                                data-status="<?= esc($j['status']) ?>"
                                data-keterangan="<?= esc($j['keterangan']) ?>">Show</button>
                        <button class="btn" data-open="modal-jadwal-edit"
                                data-action-update="admin/jadwal/update/"
                                data-id="<?= esc($j['id']) ?>"
                                data-tanggal="<?= esc($j['tanggal']) ?>"
                                data-waktu_mulai="<?= esc($j['waktu_mulai']) ?>"
                                data-waktu_selesai="<?= esc($j['waktu_selesai']) ?>"
                                data-status="<?= esc($j['status']) ?>"
                                data-keterangan="<?= esc($j['keterangan']) ?>">Edit</button>
                        <button class="btn link" data-delete-action="admin/jadwal/delete/" data-id="<?= esc($j['id']) ?>">Delete</button>
                    </div>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<div class="modal" id="modal-jadwal-create">
  <div class="modal-card">
    <div class="modal-header">
      <div class="modal-title">Tambah Jadwal</div>
      <button class="btn link" data-close="modal-jadwal-create">Tutup</button>
    </div>
    <form method="post" action="<?= base_url('admin/jadwal/store') ?>" class="modal-body">
      <?= csrf_field() ?>
      <input type="date" name="tanggal" required>
      <input type="time" name="waktu_mulai" required>
      <input type="time" name="waktu_selesai" required>
      <select name="status" required>
        <option value="tersedia">Tersedia</option>
        <option value="penuh">Penuh</option>
      </select>
      <input type="text" name="keterangan" placeholder="Keterangan">
      <div class="modal-footer">
        <button class="btn" type="submit">Simpan</button>
      </div>
    </form>
  </div>
</div>

<div class="modal" id="modal-jadwal-edit">
  <div class="modal-card">
    <div class="modal-header">
      <div class="modal-title">Edit Jadwal</div>
      <button class="btn link" data-close="modal-jadwal-edit">Tutup</button>
    </div>
    <form method="post" action="<?= base_url('admin/jadwal/update') ?>" class="modal-body">
      <?= csrf_field() ?>
      <input type="date" name="tanggal">
      <input type="time" name="waktu_mulai">
      <input type="time" name="waktu_selesai">
      <select name="status">
        <option value="tersedia">Tersedia</option>
        <option value="penuh">Penuh</option>
      </select>
      <input type="text" name="keterangan">
      <div class="modal-footer">
        <button class="btn" type="submit">Simpan</button>
      </div>
    </form>
  </div>
</div>

<div class="modal" id="modal-jadwal-show">
  <div class="modal-card">
    <div class="modal-header">
      <div class="modal-title">Detail Jadwal</div>
      <button class="btn link" data-close="modal-jadwal-show">Tutup</button>
    </div>
    <div class="modal-body">
      <div><strong>Tanggal:</strong> <span data-field="tanggal"></span></div>
      <div><strong>Mulai:</strong> <span data-field="waktu_mulai"></span></div>
      <div><strong>Selesai:</strong> <span data-field="waktu_selesai"></span></div>
      <div><strong>Status:</strong> <span data-field="status"></span></div>
      <div><strong>Keterangan:</strong> <span data-field="keterangan"></span></div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
