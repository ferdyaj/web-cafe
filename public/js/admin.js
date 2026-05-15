// Admin panel JS
document.addEventListener('DOMContentLoaded', () => {
    // Confirm delete
    document.querySelectorAll('.btn-delete').forEach(btn => {
        btn.addEventListener('click', (e) => {
            if (!confirm('Yakin ingin menghapus data ini?')) {
                e.preventDefault();
            }
        });
    });

    // Sidebar toggle mobile
    const toggle = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');

    if (toggle) {
        toggle.addEventListener('click', () => {
            sidebar.classList.toggle('open');
            overlay.classList.toggle('show');
        });
    }
    if (overlay) {
        overlay.addEventListener('click', () => {
            sidebar.classList.remove('open');
            overlay.classList.remove('show');
        });
    }

    // Auto-hide alerts after 4 seconds
    document.querySelectorAll('.alert').forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity .3s';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 300);
        }, 4000);
    });

    // ========== NOTIFICATION SYSTEM ==========
    const notifBtn = document.getElementById('btnNotifToggle');
    const notifOverlay = document.getElementById('notifOverlay');
    const notifBadge = document.getElementById('notifBadge');
    const notifContent = document.getElementById('notifContent');

    let lastKnownCount = -1; // Track for new order detection

    // Toggle notification overlay
    if (notifBtn && notifOverlay) {
        notifBtn.addEventListener('click', () => {
            const isVisible = notifOverlay.style.display !== 'none';
            notifOverlay.style.display = isVisible ? 'none' : 'block';
            if (!isVisible) {
                loadNotifications();
            }
        });
    }

    // Format number as Indonesian currency
    function formatRupiah(num) {
        return Number(num).toLocaleString('id-ID');
    }

    // Format timestamp to relative time
    function timeAgo(dateStr) {
        const now = new Date();
        const date = new Date(dateStr);
        const diffMs = now - date;
        const diffMin = Math.floor(diffMs / 60000);
        if (diffMin < 1) return 'Baru saja';
        if (diffMin < 60) return diffMin + ' menit lalu';
        const diffHr = Math.floor(diffMin / 60);
        if (diffHr < 24) return diffHr + ' jam lalu';
        return Math.floor(diffHr / 24) + ' hari lalu';
    }

    // Build notification card HTML
    function buildNotifCard(n) {
        let statusTitle, iconBg, borderColor, iconSvg;

        if (n.status === 'pending') {
            statusTitle = '🔔 Pesanan baru masuk!';
            iconBg = '#D28F3D';
            borderColor = '#D28F3D';
            iconSvg = '<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 006 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 01-3.46 0"/></svg>';
        } else if (n.status === 'processing') {
            statusTitle = '⏳ Pesanan sedang diproses';
            iconBg = '#4A7B9D';
            borderColor = '#4A7B9D';
            iconSvg = '<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>';
        } else if (n.status === 'completed') {
            statusTitle = '✅ Pembayaran diterima';
            iconBg = '#22C55E';
            borderColor = '#22C55E';
            iconSvg = '<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>';
        } else {
            statusTitle = '❌ Pesanan dibatalkan';
            iconBg = '#C05850';
            borderColor = '#C05850';
            iconSvg = '<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>';
        }

        const tableInfo = n.table_number ? 'Meja ' + n.table_number : 'Kasir';
        const payMethod = (n.payment_method || 'cash').replace('_', ' ').toUpperCase();

        return `
            <a href="/admin/orders" style="text-decoration: none; display: block; margin-bottom: 16px;">
                <div style="background: #FFFFFF; border: 1.5px solid ${borderColor}; border-radius: 16px; padding: 16px 20px; display: flex; align-items: flex-start; gap: 16px; transition: all 0.2s; cursor: pointer;" onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 6px 20px rgba(0,0,0,0.08)'" onmouseout="this.style.transform='';this.style.boxShadow=''">
                    <div style="width: 48px; height: 48px; background: ${iconBg}; color: #fff; border-radius: 12px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                        ${iconSvg}
                    </div>
                    <div style="flex:1; min-width:0;">
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 4px;">
                            <h4 style="margin: 0; font-size: 14px; font-weight: 800; color: #3D2B1F;">${statusTitle}</h4>
                            <span style="font-size: 11px; color: #8C7B6B; white-space: nowrap; margin-left: 8px;">${timeAgo(n.created_at)}</span>
                        </div>
                        <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 4px;">
                            <span style="background: #F0E6E1; color: #824A3A; padding: 2px 10px; border-radius: 12px; font-size: 11px; font-weight: 800;">${tableInfo}</span>
                            <span style="font-size: 12px; color: #3D2B1F; font-weight: 600;">${n.customer_name}</span>
                        </div>
                        <p style="margin: 0; font-size: 12px; color: #8C7B6B; font-weight: 500;">${n.items_summary}</p>
                        <p style="margin: 4px 0 0; font-size: 13px; color: #3D2B1F; font-weight: 700;">Rp ${formatRupiah(n.total_amount)} · ${payMethod}</p>
                    </div>
                </div>
            </a>
        `;
    }

    // Load notifications from API
    function loadNotifications() {
        fetch('/admin/notifications/check')
            .then(res => res.json())
            .then(data => {
                // Update badge
                if (notifBadge) {
                    notifBadge.style.display = data.pending_count > 0 ? 'block' : 'none';
                }

                // Render notifications
                if (notifContent) {
                    if (data.notifications.length === 0) {
                        notifContent.innerHTML = '<div style="text-align:center; color:#8C7B6B; margin-top: 40px;">Belum ada notifikasi</div>';
                    } else {
                        let html = '';
                        data.notifications.forEach(n => {
                            html += buildNotifCard(n);
                        });
                        notifContent.innerHTML = html;
                    }
                }

                // Detect new orders (play sound / alert)
                if (lastKnownCount >= 0 && data.pending_count > lastKnownCount) {
                    // New order arrived - flash the badge
                    if (notifBadge) {
                        notifBadge.style.display = 'block';
                    }
                }
                lastKnownCount = data.pending_count;
            })
            .catch(() => {});
    }

    // Initial check + poll every 10 seconds
    loadNotifications();
    setInterval(loadNotifications, 10000);
});
