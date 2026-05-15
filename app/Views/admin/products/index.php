<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="card">
    <div class="card-header">
        <h3>Daftar Produk</h3>
        <a href="/admin/products/create" class="btn btn-sm btn-primary">+ Tambah</a>
    </div>
    <div class="card-body">
        <?php if (empty($products)): ?>
            <div class="empty-state"><p>Belum ada produk.</p></div>
        <?php else: ?>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Gambar</th>
                            <th>Nama</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products as $p): ?>
                        <tr>
                            <td>
                                <?php if ($p['image']): ?>
                                    <img src="/uploads/products/<?= esc($p['image']) ?>" class="product-thumb" alt="">
                                <?php else: ?>
                                    <div class="product-thumb" style="background:var(--bg);display:flex;align-items:center;justify-content:center;color:var(--text-light);font-size:16px;">☕</div>
                                <?php endif; ?>
                            </td>
                            <td><strong><?= esc($p['name']) ?></strong></td>
                            <td><?= esc($p['category_name']) ?></td>
                            <td>Rp <?= number_format($p['price'], 0, ',', '.') ?></td>
                            <td>
                                <span class="badge badge-<?= $p['is_available'] ? 'active' : 'inactive' ?>">
                                    <?= $p['is_available'] ? 'Tersedia' : 'Habis' ?>
                                </span>
                            </td>
                            <td>
                                <div class="action-group">
                                    <a href="/admin/products/edit/<?= $p['id'] ?>" class="btn btn-sm btn-outline">Edit</a>
                                    <a href="/admin/products/delete/<?= $p['id'] ?>" class="btn btn-sm btn-danger btn-delete">Hapus</a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>
