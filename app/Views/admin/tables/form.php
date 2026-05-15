<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="card" style="max-width:500px;">
    <div class="card-header">
        <h3><?= isset($table) ? 'Edit Meja' : 'Tambah Meja' ?></h3>
    </div>
    <div class="card-body">
        <form action="<?= isset($table) ? '/admin/tables/update/' . $table['id'] : '/admin/tables/store' ?>" method="POST">
            <?= csrf_field() ?>
            <div class="form-group">
                <label for="table_number">Nomor Meja</label>
                <input type="number" id="table_number" name="table_number" class="form-control" value="<?= esc($table['table_number'] ?? old('table_number')) ?>" required min="1">
            </div>
            <div class="form-group">
                <label for="capacity">Kapasitas (orang)</label>
                <input type="number" id="capacity" name="capacity" class="form-control" value="<?= esc($table['capacity'] ?? old('capacity') ?? 4) ?>" required min="1">
            </div>
            <div class="form-group">
                <label class="form-check">
                    <input type="checkbox" name="is_active" value="1" <?= (isset($table) ? $table['is_active'] : true) ? 'checked' : '' ?>>
                    <span>Aktif</span>
                </label>
            </div>
            <div style="display:flex;gap:8px;">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="/admin/tables" class="btn btn-outline">Batal</a>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
