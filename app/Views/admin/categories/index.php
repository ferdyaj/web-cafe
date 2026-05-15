<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="card">
    <div class="card-header">
        <h3>Daftar Kategori</h3>
        <a href="/admin/categories/create" class="btn btn-sm btn-primary">+ Tambah</a>
    </div>
    <div class="card-body">
        <?php if (empty($categories)): ?>
            <div class="empty-state"><p>Belum ada kategori. Tambahkan kategori pertama.</p></div>
        <?php else: ?>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($categories as $cat): ?>
                        <tr>
                            <td><strong><?= esc($cat['name']) ?></strong></td>
                            <td><?= $cat['sort_order'] ?></td>
                            <td>
                                <span class="badge badge-<?= $cat['is_active'] ? 'active' : 'inactive' ?>">
                                    <?= $cat['is_active'] ? 'Aktif' : 'Nonaktif' ?>
                                </span>
                            </td>
                            <td>
                                <div class="action-group">
                                    <a href="/admin/categories/edit/<?= $cat['id'] ?>" class="btn btn-sm btn-outline">Edit</a>
                                    <a href="/admin/categories/delete/<?= $cat['id'] ?>" class="btn btn-sm btn-danger btn-delete">Hapus</a>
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
