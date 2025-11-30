<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>
<h1 class="title">Pengguna</h1>
<div class="actions" style="margin-bottom:10px">
    <button class="btn" data-open="modal-users-create">Create</button>
 </div>
<table class="table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Email</th>
            <th>Role</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($users as $u): ?>
            <tr>
                <td><?= esc($u['id']) ?></td>
                <td><?= esc($u['username']) ?></td>
                <td><?= esc($u['email']) ?></td>
                <td><span class="badge badge-<?= esc($u['role']) ?>"><?= esc(ucfirst($u['role'])) ?></span></td>
                <td>
                    <div class="actions">
                        <button class="btn secondary" data-open="modal-users-show"
                                data-id="<?= esc($u['id']) ?>"
                                data-username="<?= esc($u['username']) ?>"
                                data-email="<?= esc($u['email']) ?>"
                                data-role="<?= esc($u['role']) ?>">Show</button>
                        <button class="btn" data-open="modal-users-edit"
                                data-action-update="admin/users/update/"
                                data-id="<?= esc($u['id']) ?>"
                                data-username="<?= esc($u['username']) ?>"
                                data-email="<?= esc($u['email']) ?>"
                                data-role="<?= esc($u['role']) ?>">Edit</button>
                        <button class="btn link" data-delete-action="admin/users/delete/" data-id="<?= esc($u['id']) ?>">Delete</button>
                    </div>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<div class="modal" id="modal-users-create">
  <div class="modal-card">
    <div class="modal-header">
      <div class="modal-title">Tambah Pengguna</div>
      <button class="btn link" data-close="modal-users-create">Tutup</button>
    </div>
    <form method="post" action="<?= base_url('admin/users/store') ?>" class="modal-body">
      <?= csrf_field() ?>
      <input type="text" name="username" placeholder="Username" required>
      <input type="email" name="email" placeholder="Email" required>
      <input type="password" name="password" placeholder="Password" required>
      <select name="role" required>
        <option value="pelanggan">Pelanggan</option>
        <option value="admin">Admin</option>
      </select>
      <div class="modal-footer">
        <button class="btn" type="submit">Simpan</button>
      </div>
    </form>
  </div>
</div>

<div class="modal" id="modal-users-edit">
  <div class="modal-card">
    <div class="modal-header">
      <div class="modal-title">Edit Pengguna</div>
      <button class="btn link" data-close="modal-users-edit">Tutup</button>
    </div>
    <form method="post" action="<?= base_url('admin/users/update') ?>" class="modal-body">
      <?= csrf_field() ?>
      <input type="text" name="username">
      <input type="email" name="email">
      <input type="password" name="password" placeholder="(opsional)">
      <select name="role">
        <option value="pelanggan">Pelanggan</option>
        <option value="admin">Admin</option>
      </select>
      <div class="modal-footer">
        <button class="btn" type="submit">Simpan</button>
      </div>
    </form>
  </div>
</div>

<div class="modal" id="modal-users-show">
  <div class="modal-card">
    <div class="modal-header">
      <div class="modal-title">Detail Pengguna</div>
      <button class="btn link" data-close="modal-users-show">Tutup</button>
    </div>
    <div class="modal-body">
      <div><strong>Username:</strong> <span data-field="username"></span></div>
      <div><strong>Email:</strong> <span data-field="email"></span></div>
      <div><strong>Role:</strong> <span data-field="role"></span></div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
