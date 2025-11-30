<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>
<h1 class="title">Kelola Booking</h1>
<div class="actions" style="margin-bottom:10px">
    <button class="btn" data-open="modal-bookings-create">Create</button>
 </div>
<table class="table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Status</th>
            <th>Tanggal</th>
            <th>Layanan</th>
            <th>User</th>
            <th>Jadwal</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($bookings as $b): ?>
            <tr>
                <td><?= esc($b['id']) ?></td>
                <td><span class="badge badge-<?= esc($b['status']) ?>"><?= esc(ucfirst($b['status'])) ?></span></td>
                <td><?= esc($b['tanggal']) ?></td>
                <td><?= esc($b['id_layanan']) ?></td>
                <td><?= esc($b['id_user']) ?></td>
                <td><?= esc($b['id_jadwal']) ?></td>
                <td>
                    <div class="actions">
                        <button class="btn secondary" data-open="modal-bookings-show"
                                data-id="<?= esc($b['id']) ?>"
                                data-status="<?= esc($b['status']) ?>"
                                data-tanggal="<?= esc($b['tanggal']) ?>"
                                data-catatan="<?= esc($b['catatan']) ?>"
                                data-id_user="<?= esc($b['id_user']) ?>"
                                data-id_layanan="<?= esc($b['id_layanan']) ?>"
                                data-id_jadwal="<?= esc($b['id_jadwal']) ?>">Show</button>
                        <button class="btn" data-open="modal-bookings-edit"
                                data-action-update="admin/bookings/update/"
                                data-id="<?= esc($b['id']) ?>"
                                data-status="<?= esc($b['status']) ?>"
                                data-catatan="<?= esc($b['catatan']) ?>">Edit</button>
                        <button class="btn link" data-delete-action="admin/bookings/delete/" data-id="<?= esc($b['id']) ?>">Delete</button>
                    </div>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
 </table>

<div class="modal" id="modal-bookings-create">
  <div class="modal-card">
    <div class="modal-header">
      <div class="modal-title">Tambah Booking</div>
      <button class="btn link" data-close="modal-bookings-create">Tutup</button>
    </div>
    <form method="post" action="<?= base_url('admin/bookings/store') ?>" class="modal-body">
      <?= csrf_field() ?>
      <select name="status" required>
        <option value="pending">Pending</option>
        <option value="diterima">Diterima</option>
        <option value="selesai">Selesai</option>
        <option value="batal">Batal</option>
      </select>
      <input type="datetime-local" name="tanggal" required>
      <input type="text" name="catatan" placeholder="Catatan">
      <input type="number" name="id_user" placeholder="User ID" required>
      <input type="number" name="id_layanan" placeholder="Layanan ID" required>
      <input type="number" name="id_jadwal" placeholder="Jadwal ID" required>
      <div class="modal-footer">
        <button class="btn" type="submit">Simpan</button>
      </div>
    </form>
  </div>
</div>

<div class="modal" id="modal-bookings-edit">
  <div class="modal-card">
    <div class="modal-header">
      <div class="modal-title">Edit Booking</div>
      <button class="btn link" data-close="modal-bookings-edit">Tutup</button>
    </div>
    <form method="post" action="<?= base_url('admin/bookings/update') ?>" class="modal-body">
      <?= csrf_field() ?>
      <select name="status">
        <option value="pending">Pending</option>
        <option value="diterima">Diterima</option>
        <option value="selesai">Selesai</option>
        <option value="batal">Batal</option>
      </select>
      <textarea name="catatan"></textarea>
      <div class="modal-footer">
        <button class="btn" type="submit">Simpan</button>
      </div>
    </form>
  </div>
</div>

<div class="modal" id="modal-bookings-show">
  <div class="modal-card">
    <div class="modal-header">
      <div class="modal-title">Detail Booking</div>
      <button class="btn link" data-close="modal-bookings-show">Tutup</button>
    </div>
    <div class="modal-body">
      <div><strong>Status:</strong> <span data-field="status"></span></div>
      <div><strong>Tanggal:</strong> <span data-field="tanggal"></span></div>
      <div><strong>User:</strong> <span data-field="id_user"></span></div>
      <div><strong>Layanan:</strong> <span data-field="id_layanan"></span></div>
      <div><strong>Jadwal:</strong> <span data-field="id_jadwal"></span></div>
      <div><strong>Catatan:</strong> <span data-field="catatan"></span></div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
