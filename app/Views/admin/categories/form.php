<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="card" style="max-width:600px;">
    <div class="card-header">
        <h3><?= isset($category) ? 'Edit Kategori' : 'Tambah Kategori' ?></h3>
    </div>
    <div class="card-body">
        <form action="<?= isset($category) ? '/admin/categories/update/' . $category['id'] : '/admin/categories/store' ?>" method="POST">
            <?= csrf_field() ?>
            <div class="form-group">
                <label for="name">Nama Kategori</label>
                <input type="text" id="name" name="name" class="form-control" value="<?= esc($category['name'] ?? old('name')) ?>" required>
            </div>
            <div class="form-group">
                <label for="sort_order">Urutan</label>
                <input type="number" id="sort_order" name="sort_order" class="form-control" value="<?= esc($category['sort_order'] ?? old('sort_order') ?? 0) ?>">
            </div>
            <div class="form-group">
                <label class="form-check">
                    <input type="checkbox" name="is_active" value="1" <?= (isset($category) ? $category['is_active'] : true) ? 'checked' : '' ?>>
                    <span>Aktif</span>
                </label>
            </div>
            <div style="display:flex;gap:8px;">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="/admin/categories" class="btn btn-outline">Batal</a>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
