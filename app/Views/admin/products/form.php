<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="card" style="max-width:700px;">
    <div class="card-header">
        <h3><?= isset($product) ? 'Edit Produk' : 'Tambah Produk' ?></h3>
    </div>
    <div class="card-body">
        <form action="<?= isset($product) ? '/admin/products/update/' . $product['id'] : '/admin/products/store' ?>" method="POST" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="form-row">
                <div class="form-group">
                    <label for="name">Nama Produk</label>
                    <input type="text" id="name" name="name" class="form-control" value="<?= esc($product['name'] ?? old('name')) ?>" required>
                </div>
                <div class="form-group">
                    <label for="category_id">Kategori</label>
                    <select id="category_id" name="category_id" class="form-control" required>
                        <option value="">Pilih Kategori</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>" <?= (isset($product) && $product['category_id'] == $cat['id']) ? 'selected' : '' ?>>
                                <?= esc($cat['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label for="description">Deskripsi</label>
                <textarea id="description" name="description" class="form-control"><?= esc($product['description'] ?? old('description')) ?></textarea>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="price">Harga (Rp)</label>
                    <input type="number" id="price" name="price" class="form-control" value="<?= esc($product['price'] ?? old('price') ?? 0) ?>" required min="0">
                </div>
                <div class="form-group">
                    <label for="sort_order">Urutan</label>
                    <input type="number" id="sort_order" name="sort_order" class="form-control" value="<?= esc($product['sort_order'] ?? old('sort_order') ?? 0) ?>">
                </div>
            </div>
            <div class="form-group">
                <label for="image">Gambar Produk</label>
                <input type="file" id="image" name="image" class="form-control" accept="image/*">
                <?php if (isset($product) && $product['image']): ?>
                    <div style="margin-top:8px;">
                        <img src="/uploads/products/<?= esc($product['image']) ?>" style="width:80px;height:80px;object-fit:cover;border-radius:8px;" alt="">
                    </div>
                <?php endif; ?>
            </div>
            <div class="form-group">
                <label class="form-check">
                    <input type="checkbox" name="is_available" value="1" <?= (isset($product) ? $product['is_available'] : true) ? 'checked' : '' ?>>
                    <span>Tersedia</span>
                </label>
            </div>
            <div style="display:flex;gap:8px;">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="/admin/products" class="btn btn-outline">Batal</a>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
