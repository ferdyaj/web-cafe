<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<style>
/* Override default content area padding for POS layout */
.content-area {
    padding: 24px 32px;
    height: calc(100vh - 80px); /* Adjust based on topbar height */
    display: flex;
    gap: 24px;
    overflow: hidden;
}

.pos-menu-area {
    flex: 1;
    background: #FFFFFF;
    border-radius: 24px;
    padding: 32px;
    overflow-y: auto;
    box-shadow: 0 8px 32px rgba(0,0,0,0.02);
}

.pos-cart-area {
    width: 380px;
    background: #FFFFFF;
    border-radius: 24px;
    display: flex;
    flex-direction: column;
    overflow: hidden;
    box-shadow: 0 8px 32px rgba(0,0,0,0.02);
}

/* Category Nav */
.pos-category-nav {
    display: flex;
    gap: 12px;
    margin-bottom: 24px;
    overflow-x: auto;
    padding-bottom: 4px;
}
.pos-category-nav::-webkit-scrollbar { display: none; }

.pos-cat-btn {
    padding: 10px 24px;
    border-radius: 20px;
    background: #FFFFFF;
    color: #824A3A;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    border: none;
    white-space: nowrap;
    transition: all 0.2s;
    box-shadow: 0 2px 8px rgba(0,0,0,0.02);
}
.pos-cat-btn.active, .pos-cat-btn:hover {
    background: #824A3A;
    color: #fff;
}

/* Section Title */
.pos-section-title {
    font-size: 14px;
    font-weight: 800;
    color: #824A3A;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 16px;
}

/* Product Grid */
.pos-product-inner-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
    margin-bottom: 32px;
}
@media (max-width: 1400px) { .pos-product-inner-grid { grid-template-columns: repeat(3, 1fr); } }
@media (max-width: 1100px) { .pos-product-inner-grid { grid-template-columns: repeat(2, 1fr); } }

.pos-card {
    background: #FFFFFF;
    border-radius: 16px;
    padding: 12px;
    text-align: center;
    cursor: pointer;
    border: 2px solid transparent;
    box-shadow: 0 4px 16px rgba(0,0,0,0.03);
    transition: all 0.2s;
    display: flex;
    flex-direction: column;
}
.pos-card:hover {
    border-color: #824A3A;
    transform: translateY(-4px);
    box-shadow: 0 8px 24px rgba(130, 74, 58, 0.1);
}
.pos-card.selected {
    border-color: #824A3A;
    background: #FFF9F7;
}

.pos-card-img {
    width: 100%;
    aspect-ratio: 1;
    object-fit: cover;
    border-radius: 12px;
    margin-bottom: 12px;
    background: var(--bg);
}

.pos-card-title {
    font-size: 13px;
    font-weight: 800;
    color: #1a1a4b;
    margin-bottom: 6px;
    line-height: 1.3;
}

.pos-card-price {
    font-size: 11px;
    font-weight: 700;
    color: #8C7B6B;
    margin-top: auto;
}

/* Cart Sidebar */
.cart-header {
    padding: 24px;
    background: #FDF6F0; /* Light beige header */
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid #F4ECE8;
}
.cart-header-title { display: flex; flex-direction: column; }
.cart-header-title h2 { 
    font-size: 16px; font-weight: 800; color: #2D3A5F; 
    display: flex; align-items: center; gap: 8px;
}
.cart-header-title h2 svg { color: #FF7A00; } /* Orange icon */
.cart-header-title span { font-size: 11px; color: #8C7B6B; font-weight: 600; margin-top: 4px; }

.cart-clear { color: #C05850; font-size: 13px; cursor: pointer; font-weight: 700; background: #FDF0EF; padding: 6px 12px; border-radius: 8px;}

.cart-items {
    flex: 1;
    overflow-y: auto;
    padding: 24px;
}
.cart-empty { text-align: center; color: var(--text-light); margin-top: 40px; }

.cart-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 16px;
    border: 1px solid #F4ECE8;
    border-radius: 16px;
    margin-bottom: 16px;
}
.cart-item-img {
    width: 48px; height: 48px;
    border-radius: 10px; object-fit: cover;
    background: var(--bg);
}
.cart-item-info { flex: 1; min-width: 0; }
.cart-item-title { font-weight: 800; font-size: 13px; color: #2D3A5F; margin-bottom: 4px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.cart-item-price { font-size: 12px; color: #8C7B6B; font-weight: 600; }

.cart-item-qty {
    display: flex; align-items: center; gap: 8px;
}
.cart-qty-btn {
    width: 24px; height: 24px; border: none; background: #FDF6F0; color: #9A5B4A;
    border-radius: 6px; font-weight: bold; cursor: pointer;
}
.cart-qty-val { font-size: 13px; font-weight: 800; width: 16px; text-align: center; }
.cart-item-del { color: #C05850; background: none; border: none; cursor: pointer; margin-left: 8px; }

.cart-footer {
    padding: 20px;
    background: #FFFFFF;
}
.cart-bottom-box {
    background: linear-gradient(135deg, #9A5B4A, #824A3A); /* Brown block */
    border-radius: 16px;
    padding: 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.cart-total-info { display: flex; flex-direction: column; color: #fff; }
.cart-total-info .items-count { font-size: 12px; opacity: 0.8; font-weight: 600; margin-bottom: 4px; }
.cart-total-info .total-price { font-size: 18px; font-weight: 800; }

.btn-order {
    padding: 12px 24px; font-size: 14px; font-weight: 800;
    background: #FFFFFF; color: #FF7A00; border: none; border-radius: 12px;
    cursor: pointer; transition: all 0.2s;
    display: flex; align-items: center; gap: 8px;
}
.btn-order:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
.btn-order:disabled { opacity: 0.5; cursor: not-allowed; }

/* Modals */
.pos-modal {
    position: fixed; inset: 0; background: rgba(0,0,0,0.4);
    z-index: 1000; display: none; align-items: center; justify-content: center;
}
.pos-modal.show { display: flex; }
.pos-modal-content {
    background: #fff; border-radius: 24px; width: 400px; padding: 32px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.1); text-align: center;
    position: relative;
}
.pos-modal-close {
    position: absolute; top: 16px; right: 16px;
    width: 32px; height: 32px; border-radius: 50%;
    background: var(--danger-bg); color: var(--danger);
    border: none; font-weight: bold; cursor: pointer;
}
.pos-modal h3 { font-size: 18px; font-weight: 800; margin-bottom: 24px; color: var(--text); }
.payment-btn {
    width: 100%; padding: 16px; margin-bottom: 12px;
    background: #9A5B4A; color: #fff; border: none; border-radius: 12px;
    font-size: 15px; font-weight: 700; cursor: pointer;
}
.payment-btn:hover { background: #824A3A; }

.success-icon {
    width: 64px; height: 64px; background: var(--success); color: #fff;
    border-radius: 50%; display: flex; align-items: center; justify-content: center;
    font-size: 32px; margin: 0 auto 24px;
}
</style>

<div class="pos-menu-area">
    <div class="pos-category-nav">
        <div class="pos-cat-btn active" data-cat="all">Semua</div>
        <?php foreach ($categories as $cat): ?>
            <div class="pos-cat-btn" data-cat="<?= md5($cat['name']) ?>"><?= esc($cat['name']) ?></div>
        <?php endforeach; ?>
    </div>

    <div class="pos-product-grid" id="productGrid">
        <?php foreach ($productsByCategory as $catName => $products): ?>
            <div class="pos-category-section" data-cat="<?= md5($catName) ?>">
                <h3 class="pos-section-title"><?= strtoupper(esc($catName)) ?></h3>
                <div class="pos-product-inner-grid">
                    <?php foreach ($products as $p): ?>
                        <div class="pos-card product-item" 
                             data-id="<?= $p['id'] ?>" 
                             data-name="<?= esc($p['name']) ?>" 
                             data-price="<?= $p['price'] ?>"
                             data-cat="<?= md5($catName) ?>"
                             data-image="<?= $p['image'] ? '/uploads/products/' . esc($p['image']) : '' ?>">
                            <?php if ($p['image']): ?>
                                <img src="/uploads/products/<?= esc($p['image']) ?>" class="pos-card-img" alt="">
                            <?php else: ?>
                                <div class="pos-card-img" style="display:flex;align-items:center;justify-content:center;font-size:32px;">☕</div>
                            <?php endif; ?>
                            <div class="pos-card-title"><?= esc($p['name']) ?></div>
                            <div class="pos-card-price">Rp <?= number_format($p['price'], 0, ',', '.') ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="/js/pos.js"></script>
<?= $this->endSection() ?>
