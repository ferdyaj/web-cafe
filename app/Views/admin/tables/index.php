<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="card">
    <div class="card-header">
        <h3>Daftar Meja</h3>
        <a href="/admin/tables/create" class="btn btn-sm btn-primary">+ Tambah</a>
    </div>
    <div class="card-body">
        <?php if (empty($tables)): ?>
            <div class="empty-state"><p>Belum ada meja.</p></div>
        <?php else: ?>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>No. Meja</th>
                            <th>Kapasitas</th>
                            <th>Status</th>
                            <th>QR Code</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($tables as $t): ?>
                        <tr>
                            <td><strong>Meja <?= esc($t['table_number']) ?></strong></td>
                            <td><?= $t['capacity'] ?> orang</td>
                            <td>
                                <span class="badge badge-<?= $t['is_active'] ? 'active' : 'inactive' ?>">
                                    <?= $t['is_active'] ? 'Aktif' : 'Nonaktif' ?>
                                </span>
                            </td>
                            <td>
                                <a href="/admin/tables/qrcode/<?= $t['id'] ?>" class="btn btn-sm btn-outline">Lihat QR</a>
                            </td>
                            <td>
                                <div class="action-group">
                                    <a href="/admin/tables/edit/<?= $t['id'] ?>" class="btn btn-sm btn-outline">Edit</a>
                                    <a href="/admin/tables/delete/<?= $t['id'] ?>" class="btn btn-sm btn-danger btn-delete">Hapus</a>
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
