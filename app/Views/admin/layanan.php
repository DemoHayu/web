<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>
<h1 class="title">Kelola Layanan</h1>
<div class="actions" style="margin-bottom:10px">
    <button class="btn" data-open="modal-layanan-create">Create</button>
 </div>
<table class="table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nama Layanan</th>
            <th>Harga</th>
            <th>Deskripsi</th>
            <th>Gambar</th>
            <th>Kategori</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($layanan as $l): ?>
            <tr>
                <td><?= esc($l['id']) ?></td>
                <td><?= esc($l['nama_layanan']) ?></td>
                <td>Rp <?= number_format((float)$l['harga'], 0, ',', '.') ?></td>
                <td><?= esc($l['deskripsi']) ?></td>
                <td>
                    <?php $src = $l['picture'] ?? null; if ($src && !preg_match('#^https?://#', (string)$src)) { $src = base_url($src); } ?>
                    <?php if (!empty($src)): ?>
                        <img src="<?= esc($src) ?>" alt="picture" style="max-width:70px; max-height:70px; object-fit:cover">
                    <?php else: ?>
                        -
                    <?php endif; ?>
                </td>
                <td><?= esc($l['category'] ?? '-') ?></td>
                <td>
                    <div class="actions">
                        <button class="btn secondary" data-open="modal-layanan-show"
                                data-id="<?= esc($l['id']) ?>"
                                data-nama_layanan="<?= esc($l['nama_layanan']) ?>"
                                data-harga="<?= esc($l['harga']) ?>"
                                data-deskripsi="<?= esc($l['deskripsi']) ?>"
                                data-picture="<?= esc($l['picture'] ?? '') ?>"
                                data-category="<?= esc($l['category'] ?? '') ?>">Show</button>
                        <button class="btn" data-open="modal-layanan-edit"
                                data-action-update="admin/layanan/update/"
                                data-id="<?= esc($l['id']) ?>"
                                data-nama_layanan="<?= esc($l['nama_layanan']) ?>"
                                data-harga="<?= esc($l['harga']) ?>"
                                data-deskripsi="<?= esc($l['deskripsi']) ?>"
                                data-picture="<?= esc($l['picture'] ?? '') ?>"
                                data-category="<?= esc($l['category'] ?? '') ?>">Edit</button>
                        <button class="btn link" data-delete-action="admin/layanan/delete/" data-id="<?= esc($l['id']) ?>">Delete</button>
                    </div>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<div class="modal" id="modal-layanan-create">
  <div class="modal-card">
    <div class="modal-header">
      <div class="modal-title">Tambah Layanan</div>
      <button class="btn link" data-close="modal-layanan-create">Tutup</button>
    </div>
    <form method="post" action="<?= base_url('admin/layanan/store') ?>" class="modal-body" enctype="multipart/form-data">
      <?= csrf_field() ?>
      <input type="text" name="nama_layanan" placeholder="Nama layanan" required>
      <input type="number" name="harga" step="0.01" placeholder="Harga" required>
      <textarea name="deskripsi" placeholder="Deskripsi"></textarea>
      <select name="category">
        <option value="">Pilih kategori</option>
        <option value="kucing">Kucing</option>
        <option value="anjing">Anjing</option>
      </select>
      <input type="file" name="picture" accept="image/*">
      <div class="modal-footer">
        <button class="btn" type="submit">Simpan</button>
      </div>
    </form>
  </div>
</div>

<div class="modal" id="modal-layanan-edit">
  <div class="modal-card">
    <div class="modal-header">
      <div class="modal-title">Edit Layanan</div>
      <button class="btn link" data-close="modal-layanan-edit">Tutup</button>
    </div>
    <form method="post" action="<?= base_url('admin/layanan/update') ?>" class="modal-body" enctype="multipart/form-data">
      <?= csrf_field() ?>
      <input type="text" name="nama_layanan" required>
      <input type="number" name="harga" step="0.01" required>
      <textarea name="deskripsi"></textarea>
      <select name="category">
        <option value="">Pilih kategori</option>
        <option value="kucing">Kucing</option>
        <option value="anjing">Anjing</option>
      </select>
      <div style="margin:6px 0">
        <img data-field="picture" alt="preview" style="max-width:120px; max-height:120px; object-fit:cover">
      </div>
      <input type="file" name="picture" accept="image/*">
      <div class="modal-footer">
        <button class="btn" type="submit">Simpan</button>
      </div>
    </form>
  </div>
</div>

<div class="modal" id="modal-layanan-show">
  <div class="modal-card">
    <div class="modal-header">
      <div class="modal-title">Detail Layanan</div>
      <button class="btn link" data-close="modal-layanan-show">Tutup</button>
    </div>
    <div class="modal-body">
      <div><strong>Nama:</strong> <span data-field="nama_layanan"></span></div>
      <div><strong>Harga:</strong> <span data-field="harga"></span></div>
      <div><strong>Deskripsi:</strong> <span data-field="deskripsi"></span></div>
      <div><strong>Kategori:</strong> <span data-field="category"></span></div>
      <div style="margin-top:6px"><img data-field="picture" alt="picture" style="max-width:200px; max-height:200px; object-fit:cover"></div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
