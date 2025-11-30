<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>
<h1 class="title">Notifikasi</h1>
<div class="actions" style="margin-bottom:10px">
    <button class="btn" data-open="modal-notif-create">Create</button>
 </div>
<table class="table">
    <thead>
        <tr>
            <th>ID</th>
            <th>User</th>
            <th>Tanggal</th>
            <th>Status</th>
            <th>Pesan</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($notifikasi as $n): ?>
            <tr>
                <td><?= esc($n['id']) ?></td>
                <td><?= esc($n['id_user']) ?></td>
                <td><?= esc($n['tanggal']) ?></td>
                <td><span class="badge badge-<?= $n['status'] === 'belum' ? 'pending' : 'dibaca' ?>"><?= esc(ucfirst($n['status'])) ?></span></td>
                <td><?= esc($n['pesan']) ?></td>
                <td>
                    <div class="actions">
                        <button class="btn secondary" data-open="modal-notif-show"
                                data-id="<?= esc($n['id']) ?>"
                                data-id_user="<?= esc($n['id_user']) ?>"
                                data-tanggal="<?= esc($n['tanggal']) ?>"
                                data-status="<?= esc($n['status']) ?>"
                                data-pesan="<?= esc($n['pesan']) ?>">Show</button>
                        <button class="btn" data-open="modal-notif-edit"
                                data-action-update="admin/notifikasi/update/"
                                data-id="<?= esc($n['id']) ?>"
                                data-id_user="<?= esc($n['id_user']) ?>"
                                data-tanggal="<?= esc($n['tanggal']) ?>"
                                data-status="<?= esc($n['status']) ?>"
                                data-pesan="<?= esc($n['pesan']) ?>">Edit</button>
                        <button class="btn link" data-delete-action="admin/notifikasi/delete/" data-id="<?= esc($n['id']) ?>">Delete</button>
                    </div>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<div class="modal" id="modal-notif-create">
  <div class="modal-card">
    <div class="modal-header">
      <div class="modal-title">Tambah Notifikasi</div>
      <button class="btn link" data-close="modal-notif-create">Tutup</button>
    </div>
    <form method="post" action="<?= base_url('admin/notifikasi/store') ?>" class="modal-body">
      <?= csrf_field() ?>
      <input type="number" name="id_user" placeholder="User ID" required>
      <input type="date" name="tanggal" required>
      <select name="status" required>
        <option value="belum">Belum</option>
        <option value="dibaca">Dibaca</option>
      </select>
      <textarea name="pesan" placeholder="Pesan" required></textarea>
      <div class="modal-footer">
        <button class="btn" type="submit">Simpan</button>
      </div>
    </form>
  </div>
</div>

<div class="modal" id="modal-notif-edit">
  <div class="modal-card">
    <div class="modal-header">
      <div class="modal-title">Edit Notifikasi</div>
      <button class="btn link" data-close="modal-notif-edit">Tutup</button>
    </div>
    <form method="post" action="<?= base_url('admin/notifikasi/update') ?>" class="modal-body">
      <?= csrf_field() ?>
      <input type="number" name="id_user">
      <input type="date" name="tanggal">
      <select name="status">
        <option value="belum">Belum</option>
        <option value="dibaca">Dibaca</option>
      </select>
      <textarea name="pesan"></textarea>
      <div class="modal-footer">
        <button class="btn" type="submit">Simpan</button>
      </div>
    </form>
  </div>
</div>

<div class="modal" id="modal-notif-show">
  <div class="modal-card">
    <div class="modal-header">
      <div class="modal-title">Detail Notifikasi</div>
      <button class="btn link" data-close="modal-notif-show">Tutup</button>
    </div>
    <div class="modal-body">
      <div><strong>User:</strong> <span data-field="id_user"></span></div>
      <div><strong>Tanggal:</strong> <span data-field="tanggal"></span></div>
      <div><strong>Status:</strong> <span data-field="status"></span></div>
      <div><strong>Pesan:</strong> <span data-field="pesan"></span></div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
