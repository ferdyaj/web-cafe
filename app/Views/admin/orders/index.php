<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="content-area">
    <div class="card" style="width: 100%; border-radius: 24px; box-shadow: 0 8px 32px rgba(0,0,0,0.02); overflow: hidden; background: #FDF6F0; border: none;">
        <div class="card-header" style="background: transparent; border-bottom: none; padding: 24px 32px 12px; display:flex; justify-content:space-between; align-items:center;">
            <h3 style="font-size: 16px; font-weight: 700; color: #824A3A; margin:0;">Semua Pesanan</h3>
            <div style="display:flex;gap:8px;">
                <a href="/admin/orders" class="btn btn-sm <?= !$current_status ? 'btn-primary' : 'btn-outline' ?>" style="<?= !$current_status ? 'background:#824A3A;' : '' ?>">Semua</a>
                <a href="/admin/orders?status=pending" class="btn btn-sm <?= $current_status === 'pending' ? 'btn-primary' : 'btn-outline' ?>" style="<?= $current_status === 'pending' ? 'background:#824A3A;' : '' ?>">Baru</a>
                <a href="/admin/orders?status=processing" class="btn btn-sm <?= $current_status === 'processing' ? 'btn-primary' : 'btn-outline' ?>" style="<?= $current_status === 'processing' ? 'background:#824A3A;' : '' ?>">Diproses</a>
            </div>
        </div>
        
        <div class="card-body" style="padding: 0 32px 32px;">
            <div class="transaction-list">
                <?php if (empty($orders)): ?>
                    <div class="empty-state"><p>Tidak ada pesanan.</p></div>
                <?php else: ?>
                    <?php foreach ($orders as $order): ?>
                        <?php 
                            // Determine item summary
                            $itemSummary = '';
                            if (!empty($order['items'])) {
                                $firstItem = $order['items'][0];
                                $itemSummary = $firstItem['product_name'] . ' x' . $firstItem['quantity'];
                                if (count($order['items']) > 1) {
                                    $itemSummary .= ' ...';
                                }
                            } else {
                                $itemSummary = '-';
                            }
                        ?>
                        <div class="transaction-card order-active-card">
                            <div class="trx-left">
                                <div class="order-table-box">
                                    <?= $order['table_number'] ? 'Meja ' . esc($order['table_number']) : 'Kasir' ?>
                                </div>
                                <div class="trx-info">
                                    <div class="trx-name">
                                        <?= esc($order['customer_name'] ?: 'Guest') ?>
                                    </div>
                                    <div class="trx-items">
                                        <?= esc($itemSummary) ?>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="trx-right" style="position:relative; min-width: 140px;">
                                <div class="order-status-top">
                                    <?php if ($order['status'] == 'pending'): ?>
                                        <span class="order-badge order-badge-baru">Baru</span>
                                    <?php elseif ($order['status'] == 'processing'): ?>
                                        <span class="order-badge order-badge-diproses">Diproses</span>
                                    <?php elseif ($order['status'] == 'completed'): ?>
                                        <span class="order-badge order-badge-selesai">Selesai</span>
                                    <?php else: ?>
                                        <span class="order-badge order-badge-batal">Batal</span>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="trx-total" style="margin-top: 12px; margin-bottom: 8px;">RP.<?= number_format($order['total_amount'], 0, ',', '.') ?></div>
                                
                                <div class="order-actions">
                                    <?php if ($order['status'] == 'pending'): ?>
                                        <form action="/admin/orders/update-status/<?= $order['id'] ?>" method="post" style="display:inline;">
                                            <input type="hidden" name="status" value="processing">
                                            <button type="submit" class="btn-action btn-action-proses">Proses</button>
                                        </form>
                                        <form action="/admin/orders/update-status/<?= $order['id'] ?>" method="post" style="display:inline;">
                                            <input type="hidden" name="status" value="cancelled">
                                            <button type="submit" class="btn-action btn-action-tolak">Tolak</button>
                                        </form>
                                    <?php elseif ($order['status'] == 'processing'): ?>
                                        <form action="/admin/orders/update-status/<?= $order['id'] ?>" method="post" style="display:inline;">
                                            <input type="hidden" name="status" value="completed">
                                            <button type="submit" class="btn-action btn-action-selesai">✓ Selesai</button>
                                        </form>
                                    <?php elseif ($order['status'] == 'completed'): ?>
                                        <div class="order-action-text" style="color: #20B915; font-size:12px; font-weight:800;">✓ <?= ucfirst($order['payment_method'] ?? 'Tunai') ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
