<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="card" style="max-width:500px;margin:0 auto;">
    <div class="card-header">
        <h3>QR Code — Meja <?= esc($table['table_number']) ?></h3>
    </div>
    <div class="card-body qr-container">
        <div id="qrcode" style="display:inline-block;"></div>
        <p class="qr-url"><?= esc($menuUrl) ?></p>

        <div style="margin-top:20px;display:flex;gap:8px;justify-content:center;" class="no-print">
            <button onclick="window.print()" class="btn btn-primary">🖨 Print QR</button>
            <a href="/admin/tables/regenerate-token/<?= $table['id'] ?>" class="btn btn-outline">🔄 Regenerate Token</a>
        </div>
        <div style="margin-top:12px;" class="no-print">
            <a href="/admin/tables" class="btn btn-ghost">← Kembali ke Daftar Meja</a>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
<script>
new QRCode(document.getElementById("qrcode"), {
    text: "<?= $menuUrl ?>",
    width: 256,
    height: 256,
    colorDark: "#1a1714",
    colorLight: "#ffffff",
    correctLevel: QRCode.CorrectLevel.H
});
</script>
<?= $this->endSection() ?>
