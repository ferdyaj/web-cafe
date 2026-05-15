<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div style="max-width:700px;">
    <div class="card" style="margin-bottom:16px;">
        <div class="card-header">
            <h3>Info Pesanan</h3>
            <span class="badge badge-<?= $order['status'] ?>"><?= ucfirst($order['status']) ?></span>
        </div>
        <div class="card-body">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;font-size:13px;">
                <div><strong>No. Order</strong><br><?= esc($order['order_number']) ?></div>
                <div><strong>Meja</strong><br>Meja <?= esc($order['table_number']) ?></div>
                <div><strong>Customer</strong><br><?= esc($order['customer_name'] ?: '-') ?></div>
                <div><strong>Waktu</strong><br><?= date('d M Y, H:i', strtotime($order['created_at'])) ?></div>
            </div>
            <?php if ($order['notes']): ?>
                <div style="margin-top:12px;font-size:13px;">
                    <strong>Catatan:</strong><br><?= esc($order['notes']) ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="card" style="margin-bottom:16px;">
        <div class="card-header"><h3>Item Pesanan</h3></div>
        <div class="card-body">
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Harga</th>
                            <th>Qty</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $item): ?>
                        <tr>
                            <td><?= esc($item['product_name']) ?></td>
                            <td>Rp <?= number_format($item['price'], 0, ',', '.') ?></td>
                            <td><?= $item['quantity'] ?></td>
                            <td>Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <tr>
                            <td colspan="3" style="text-align:right;"><strong>Total</strong></td>
                            <td><strong>Rp <?= number_format($order['total_amount'], 0, ',', '.') ?></strong></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <?php if ($order['status'] !== 'completed' && $order['status'] !== 'cancelled'): ?>
    <div class="card">
        <div class="card-header"><h3>Update Status</h3></div>
        <div class="card-body">
            <form action="/admin/orders/update-status/<?= $order['id'] ?>" method="POST" style="display:flex;gap:8px;flex-wrap:wrap;">
                <?= csrf_field() ?>
                <?php if ($order['status'] === 'pending'): ?>
                    <button type="submit" name="status" value="processing" class="btn btn-primary">▶ Proses Pesanan</button>
                    <button type="submit" name="status" value="cancelled" class="btn btn-danger">✕ Batalkan</button>
                <?php elseif ($order['status'] === 'processing'): ?>
                    <button type="submit" name="status" value="completed" class="btn btn-success">✓ Selesai</button>
                    <button type="submit" name="status" value="cancelled" class="btn btn-danger">✕ Batalkan</button>
                <?php endif; ?>
            </form>
        </div>
    </div>
    <?php endif; ?>

    <div style="margin-top:16px;">
        <a href="/admin/orders" class="btn btn-ghost">← Kembali</a>
    </div>
</div>

<?= $this->endSection() ?>
