<?php $info = $_SESSION['order_info'] ?? []; ?>
<style>
    .success-wrap { max-width: 860px; margin: 0 auto; padding: 40px 0 60px; display:grid; gap:24px; }
    .success-card, .info-card { background:#fff; border:1px solid rgba(191,167,120,.2); border-radius:30px; box-shadow:0 24px 48px rgba(15,23,42,.08); }
    .success-card { padding:40px 32px; text-align:center; display:grid; gap:16px; background:linear-gradient(180deg,#ffffff,#fcfaf7); }
    .success-icon { width:88px; height:88px; margin:0 auto; border-radius:50%; display:grid; place-items:center; background:rgba(21,128,61,.12); color:#15803d; font-size:38px; }
    .success-card h1 { margin:0; font-size:40px; color:#1f2937; }
    .success-card p { margin:0; color:#6b7280; line-height:1.8; }
    .info-card { padding:28px; display:grid; gap:16px; }
    .info-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:16px; }
    .info-item { padding:18px; border-radius:22px; background:#fcfaf7; border:1px solid #ebe4d8; display:grid; gap:6px; }
    .info-item span { font-size:12px; text-transform:uppercase; letter-spacing:.08em; color:#8a6a3b; font-weight:700; }
    .info-item strong { font-size:18px; color:#1f2937; word-break:break-word; }
    .success-actions { display:flex; justify-content:center; gap:12px; flex-wrap:wrap; }
    .success-btn { display:inline-flex; align-items:center; justify-content:center; gap:10px; padding:12px 18px; border-radius:16px; text-decoration:none; font-weight:700; border:1px solid transparent; }
    .success-btn.primary { background:linear-gradient(135deg,#1f2937,#b89663); color:#fff; }
    .success-btn.secondary { background:#fff; color:#374151; border-color:#d8dee8; }
    @media (max-width: 760px) { .info-grid { grid-template-columns:1fr; } }
</style>
<div class="success-wrap">
    <section class="success-card">
        <div class="success-icon"><i class="fa-solid fa-check"></i></div>
        <h1>Dat hang thanh cong</h1>
        <p>Cam on ban da chon LUXORA. Don hang cua ban da duoc ghi nhan va dang cho xu ly.</p>
        <div class="success-actions">
            <a href="?ctrl=order&act=orderhistory" class="success-btn primary">Xem don hang</a>
            <a href="?ctrl=page&act=home" class="success-btn secondary">Tiep tuc mua sam</a>
        </div>
    </section>
    <section class="info-card">
        <div class="info-grid">
            <div class="info-item"><span>Ma don hang</span><strong>#<?= htmlspecialchars($info['ma_don_hang'] ?? '---') ?></strong></div>
            <div class="info-item"><span>Tong tien</span><strong><?= isset($info['tong_tien']) ? number_format($info['tong_tien'], 0, ',', '.') . ' d' : 'Dang cap nhat' ?></strong></div>
            <div class="info-item"><span>Khach hang</span><strong><?= htmlspecialchars($info['ho_ten'] ?? 'Dang cap nhat') ?></strong></div>
            <div class="info-item"><span>Thanh toan</span><strong><?= htmlspecialchars($info['phuong_thuc_thanh_toan'] ?? 'Dang cap nhat') ?></strong></div>
            <div class="info-item"><span>Email</span><strong><?= htmlspecialchars($info['email'] ?? 'Dang cap nhat') ?></strong></div>
            <div class="info-item"><span>So dien thoai</span><strong><?= htmlspecialchars($info['so_dien_thoai'] ?? 'Dang cap nhat') ?></strong></div>
            <div class="info-item" style="grid-column:1 / -1;"><span>Dia chi giao hang</span><strong><?= htmlspecialchars($info['dia_chi'] ?? 'Dang cap nhat') ?></strong></div>
        </div>
    </section>
</div>
