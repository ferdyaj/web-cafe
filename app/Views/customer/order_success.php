<?= $this->extend('layouts/customer') ?>

<?= $this->section('content') ?>

<div class="success-page">
    <div class="success-card">
        <div class="success-icon">✓</div>
        <h1>Pesanan Berhasil! 🎉</h1>
        <p class="subtitle">Pesanan Anda sedang disiapkan. Silakan tunggu di meja Anda.</p>

        <div class="order-number-badge"><?= esc($order['order_number']) ?></div>

        <div class="order-detail-list">
            <div class="order-detail-row">
                <span class="label">Meja</span>
                <span class="value">Meja <?= esc($table['table_number']) ?></span>
            </div>
            <div class="order-detail-row">
                <span class="label">Pembayaran</span>
                <span class="value"><?php
                    $methods = ['cash' => 'Tunai', 'transfer' => 'Transfer Bank', 'qris' => 'QRIS', 'tunai' => 'Tunai'];
                    echo esc($methods[$order['payment_method'] ?? 'cash'] ?? ucfirst($order['payment_method'] ?? 'Cash'));
                ?></span>
            </div>
            <?php if ($order['customer_name']): ?>
            <div class="order-detail-row">
                <span class="label">Nama</span>
                <span class="value"><?= esc($order['customer_name']) ?></span>
            </div>
            <?php endif; ?>
            <?php foreach ($items as $item): ?>
            <div class="order-detail-row">
                <span class="label"><?= esc($item['product_name']) ?> x<?= $item['quantity'] ?></span>
                <span class="value">Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></span>
            </div>
            <?php endforeach; ?>
            <div class="order-detail-row total">
                <span>Total</span>
                <span>Rp <?= number_format($order['total_amount'], 0, ',', '.') ?></span>
            </div>
        </div>

        <div class="success-footer">
            <?php if (($order['payment_method'] ?? 'cash') === 'cash' || ($order['payment_method'] ?? '') === 'tunai'): ?>
                Pembayaran dilakukan langsung di kasir · Terima kasih! ☕
            <?php elseif (($order['payment_method'] ?? '') === 'transfer'): ?>
                Silakan lakukan transfer ke rekening yang tertera di kasir · Terima kasih! ☕
            <?php elseif (($order['payment_method'] ?? '') === 'qris'): ?>
                Silakan scan QRIS di kasir untuk menyelesaikan pembayaran · Terima kasih! ☕
            <?php else: ?>
                Terima kasih atas pesanan Anda! ☕
            <?php endif; ?>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
