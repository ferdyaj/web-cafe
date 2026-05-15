<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="content-area">
    <div class="card" style="width: 100%; border-radius: 24px; box-shadow: 0 8px 32px rgba(0,0,0,0.02); overflow: hidden; background: #FDF6F0; border: none;">
        <div class="card-header" style="background: transparent; border-bottom: none; padding: 24px 32px 12px;">
            <h3 style="font-size: 16px; font-weight: 700; color: #824A3A; margin:0;">Riwayat Pemesanan</h3>
        </div>
        <div class="card-body" style="padding: 0 32px 32px;">
            
            <!-- STATS GRID -->
            <div class="history-stats-grid">
                <div class="history-stat-card">
                    <div class="stat-val"><?= $stats['total_orders'] ?></div>
                    <div class="stat-lbl">TRANSAKSI</div>
                </div>
                <div class="history-stat-card">
                    <div class="stat-val">RP.<?= number_format($stats['total_revenue'], 0, ',', '.') ?></div>
                    <div class="stat-lbl">Total Lunas</div>
                </div>
                <div class="history-stat-card">
                    <div class="stat-val"><?= $stats['pending_orders'] ?></div>
                    <div class="stat-lbl">Pending</div>
                </div>
            </div>

            <!-- TRANSACTION LIST -->
            <div class="transaction-list">
                <?php if (empty($orders)): ?>
                    <div class="empty-state"><p>Belum ada riwayat pesanan.</p></div>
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
                            
                            // Determine method icon & color
                            $method = strtolower($order['payment_method'] ?? 'tunai');
                            $methodBadgeColor = '#E8F5EB';
                            $methodTextColor = '#20B915';
                            $methodIcon = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="20" height="20"><rect x="2" y="6" width="20" height="12" rx="2" ry="2"/><path d="M12 12h.01"/><path d="M17 12h.01"/><path d="M7 12h.01"/></svg>'; // Default Cash
                            $methodName = 'Cash';

                            if ($method == 'transfer') {
                                $methodBadgeColor = '#FDF0EF';
                                $methodTextColor = '#C05850';
                                $methodIcon = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="20" height="20"><rect x="4" y="4" width="16" height="16" rx="2" ry="2"/><path d="M4 10h16M10 4v16"/></svg>';
                                $methodName = 'Transfer';
                            } elseif ($method == 'qris') {
                                $methodBadgeColor = '#EAF2F6';
                                $methodTextColor = '#4A7B9D';
                                $methodIcon = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="20" height="20"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>';
                                $methodName = 'Qris';
                            }
                        ?>
                        <div class="transaction-card">
                            <div class="trx-left">
                                <div class="trx-icon" style="background: <?= $methodBadgeColor ?>; color: <?= $methodTextColor ?>;">
                                    <?= $methodIcon ?>
                                </div>
                                <div class="trx-info">
                                    <div class="trx-name">
                                        <?= esc($order['customer_name'] ?: 'Guest') ?>. 
                                        <span class="trx-id">#<?= esc(explode('-', $order['order_number'])[2] ?? $order['order_number']) ?></span>
                                    </div>
                                    <div class="trx-items">
                                        <?= esc($itemSummary) ?> 
                                        <span class="trx-method-badge" style="background: <?= $methodBadgeColor ?>; color: <?= $methodTextColor ?>;"><?= $methodName ?></span>
                                    </div>
                                </div>
                            </div>
                            <div class="trx-right">
                                <div class="trx-total">RP.<?= number_format($order['total_amount'], 0, ',', '.') ?></div>
                                <div class="trx-time"><?= date('H:i', strtotime($order['created_at'])) ?></div>
                                <div class="trx-status">
                                    <?php if ($order['status'] == 'completed'): ?>
                                        <span style="color: #20B915;">✓ Lunas</span>
                                    <?php else: ?>
                                        <span style="color: #C05850;">✕ Batal</span>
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
