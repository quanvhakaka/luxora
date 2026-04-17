<style>
/* =============================================
   REPLACE GLASSES PAGE SPECIFIC STYLES
   ============================================= */
.rg-page {
    background-color: var(--lux-surface-soft);
    padding-bottom: 60px;
    font-family: inherit;
}

/* ---------- HERO ---------- */
.rg-hero {
    position: relative;
    min-height: 440px;
    background: linear-gradient(135deg, #111820 0%, #0a0e15 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    overflow: hidden;
}
.rg-hero::after {
    content: '';
    position: absolute;
    inset: 0;
    background:
        radial-gradient(ellipse at bottom left, rgba(100,180,255,.15) 0%, transparent 55%),
        radial-gradient(ellipse at top right,   rgba(181,141,65,.20)  0%, transparent 60%);
    pointer-events: none;
}
.rg-hero::before {
    content: '';
    position: absolute;
    left: -100px; bottom: -100px;
    width: 420px; height: 420px;
    background: radial-gradient(circle, rgba(100,180,255,.06) 0%, transparent 70%);
    border-radius: 50%;
}
/* glass-reflection sweep */
.rg-hero-sweep {
    position: absolute;
    inset: 0;
    background: linear-gradient(
        115deg,
        transparent 30%,
        rgba(255,255,255,.06) 48%,
        rgba(255,255,255,.02) 52%,
        transparent 70%
    );
    background-size: 200% 100%;
    animation: rg-sweep 5s ease-in-out infinite;
    pointer-events: none;
}
@keyframes rg-sweep {
    0%   { background-position: -200% 0; }
    100% { background-position:  200% 0; }
}
.rg-hero-content {
    position: relative;
    z-index: 2;
    color: #fff;
    max-width: 780px;
    padding: 20px;
    animation: rg-fadeIn .9s ease-out;
}
@keyframes rg-fadeIn {
    from { opacity: 0; transform: translateY(28px); }
    to   { opacity: 1; transform: translateY(0); }
}
.rg-hero-kicker {
    color: var(--lux-gold-soft);
    font-size: 12.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 3px;
    margin-bottom: 18px;
    display: inline-flex;
    align-items: center;
    gap: 10px;
}
.rg-hero-kicker::before,
.rg-hero-kicker::after {
    content: '';
    display: inline-block;
    width: 28px; height: 1px;
    background: var(--lux-gold-soft);
    opacity: .6;
}
.rg-hero-title {
    font-size: 48px;
    font-weight: 400;
    line-height: 1.22;
    margin-bottom: 22px;
    font-family: "Georgia", serif;
}
.rg-hero-title em {
    font-style: italic;
    color: var(--lux-gold-soft);
}
.rg-hero-desc {
    font-size: 16px;
    color: rgba(255,255,255,.82);
    line-height: 1.85;
    max-width: 640px;
    margin: 0 auto;
}

/* ---------- CONTAINER ---------- */
.rg-container {
    max-width: 1240px;
    margin: 0 auto;
    padding: 0 24px;
}

/* ---------- FEATURE CARDS ---------- */
.rg-features {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(270px, 1fr));
    gap: 28px;
    margin-top: -64px;
    position: relative;
    z-index: 10;
}
.rg-feature-card {
    background: #fff;
    border-radius: 22px;
    padding: 40px 30px;
    text-align: center;
    box-shadow: 0 20px 56px rgba(10,20,40,.10);
    border: 1px solid rgba(220,232,245,.55);
    transition: transform .35s ease, box-shadow .35s ease;
    position: relative;
    overflow: hidden;
}
.rg-feature-card::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 3px;
    background: linear-gradient(90deg, #4fa3d8, var(--lux-gold), #4fa3d8);
    background-size: 200%;
    animation: rg-stripe 3.5s linear infinite;
}
@keyframes rg-stripe {
    0%   { background-position: -200% 0; }
    100% { background-position:  200% 0; }
}
.rg-feature-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 30px 70px rgba(10,20,40,.14);
}
.rg-feature-icon {
    width: 72px; height: 72px;
    background: linear-gradient(135deg, #eef6fc, #d6ecf8);
    color: #4fa3d8;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
    margin-bottom: 22px;
    box-shadow: inset 0 2px 5px rgba(255,255,255,.8), 0 6px 18px rgba(79,163,216,.18);
    transition: transform .3s ease;
}
.rg-feature-card:hover .rg-feature-icon {
    transform: rotate(-10deg) scale(1.08);
}
.rg-feature-card h3 {
    font-size: 19px;
    color: var(--lux-text);
    margin-bottom: 12px;
    font-weight: 600;
}
.rg-feature-card p {
    color: var(--lux-muted);
    font-size: 14.5px;
    line-height: 1.7;
}

/* ---------- SECTION ---------- */
.rg-section {
    padding: 90px 0;
}
.rg-section-title {
    text-align: center;
    font-size: 36px;
    font-weight: 500;
    margin-bottom: 16px;
    font-family: "Georgia", serif;
    color: var(--lux-dark);
}
.rg-section-subtitle {
    text-align: center;
    color: var(--lux-muted);
    font-size: 15.5px;
    margin-bottom: 60px;
    max-width: 620px;
    margin-left: auto;
    margin-right: auto;
    line-height: 1.7;
}

/* ---------- GLASS TYPES ---------- */
.rg-glass-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 24px;
}
.rg-glass-card {
    background: #fff;
    border-radius: 20px;
    overflow: hidden;
    border: 1.5px solid rgba(220,232,245,.6);
    box-shadow: 0 10px 30px rgba(10,20,40,.07);
    transition: transform .3s ease, box-shadow .3s ease;
}
.rg-glass-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 20px 50px rgba(10,20,40,.11);
}
.rg-glass-header {
    padding: 32px 30px 24px;
    background: linear-gradient(135deg, #0f1824 0%, #162233 100%);
    color: #fff;
    position: relative;
    overflow: hidden;
}
.rg-glass-header::after {
    content: '';
    position: absolute;
    top: -30px; right: -30px;
    width: 120px; height: 120px;
    border-radius: 50%;
    background: rgba(255,255,255,.04);
}
.rg-glass-icon-wrap {
    width: 56px; height: 56px;
    border-radius: 16px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 26px;
    margin-bottom: 16px;
}
.rg-glass-card:nth-child(1) .rg-glass-icon-wrap { background: rgba(79,163,216,.18); color: #7dc5eb; }
.rg-glass-card:nth-child(2) .rg-glass-icon-wrap { background: rgba(181,141,65,.18); color: var(--lux-gold-soft); }
.rg-glass-card:nth-child(3) .rg-glass-icon-wrap { background: rgba(120,200,150,.18); color: #80d4a0; }
.rg-glass-card:nth-child(4) .rg-glass-icon-wrap { background: rgba(220,120,120,.18); color: #e89898; }
.rg-glass-header h3 {
    font-size: 20px;
    font-family: "Georgia", serif;
    font-weight: 400;
    margin-bottom: 6px;
}
.rg-glass-header p {
    font-size: 13.5px;
    color: rgba(255,255,255,.60);
    line-height: 1.55;
}
.rg-glass-body {
    padding: 26px 30px;
}
.rg-glass-body ul {
    list-style: none;
    padding: 0; margin: 0;
}
.rg-glass-body li {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    font-size: 14px;
    color: var(--lux-text);
    margin-bottom: 12px;
    line-height: 1.5;
}
.rg-glass-body li i {
    font-size: 14px;
    margin-top: 2px;
    flex-shrink: 0;
}
.rg-glass-card:nth-child(1) .rg-glass-body li i { color: #4fa3d8; }
.rg-glass-card:nth-child(2) .rg-glass-body li i { color: var(--lux-gold); }
.rg-glass-card:nth-child(3) .rg-glass-body li i { color: #4caf80; }
.rg-glass-card:nth-child(4) .rg-glass-body li i { color: #d4666a; }
.rg-glass-price {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    margin-top: 18px;
    font-size: 13px;
    font-weight: 600;
    color: var(--lux-muted);
    border-top: 1px solid rgba(220,232,245,.8);
    padding-top: 16px;
    width: 100%;
}
.rg-glass-price strong {
    color: var(--lux-gold);
    font-size: 16px;
}

/* ---------- PROCESS ---------- */
.rg-process {
    display: flex;
    justify-content: space-between;
    gap: 16px;
    position: relative;
}
.rg-process::before {
    content: '';
    position: absolute;
    top: 38px;
    left: 8%; right: 8%;
    height: 2px;
    background: linear-gradient(90deg, transparent, #4fa3d8, var(--lux-gold-soft), #4fa3d8, transparent);
    z-index: 1;
}
.rg-step {
    flex: 1;
    text-align: center;
    position: relative;
    z-index: 2;
}
.rg-step-num {
    width: 56px; height: 56px;
    background: linear-gradient(135deg, #4fa3d8, #2e7fb5);
    color: #fff;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
    font-weight: 700;
    margin-bottom: 22px;
    border: 5px solid var(--lux-surface-soft);
    box-shadow: 0 8px 20px rgba(79,163,216,.32);
}
.rg-step h4 {
    font-size: 17px;
    margin-bottom: 10px;
    color: var(--lux-text);
    font-weight: 600;
}
.rg-step p {
    font-size: 13.5px;
    color: var(--lux-muted);
    line-height: 1.75;
    padding: 0 8px;
}

/* ---------- WARNING / NOTICE BAND ---------- */
.rg-notice-band {
    background: linear-gradient(135deg, #0f1824 0%, #162233 100%);
    border-radius: 22px;
    padding: 48px 56px;
    display: grid;
    grid-template-columns: auto 1fr;
    gap: 32px;
    align-items: center;
    position: relative;
    overflow: hidden;
}
.rg-notice-band::before {
    content: '';
    position: absolute;
    inset: 0;
    background: radial-gradient(ellipse at right, rgba(79,163,216,.12) 0%, transparent 55%);
    pointer-events: none;
}
.rg-notice-icon {
    width: 80px; height: 80px;
    background: rgba(79,163,216,.15);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 34px;
    color: #7dc5eb;
    flex-shrink: 0;
    position: relative;
    z-index: 1;
    animation: rg-glow 3s ease-in-out infinite;
}
@keyframes rg-glow {
    0%,100% { box-shadow: 0 0 0 0   rgba(79,163,216,.3); }
    50%      { box-shadow: 0 0 0 16px rgba(79,163,216,.0); }
}
.rg-notice-body {
    position: relative;
    z-index: 1;
}
.rg-notice-body h3 {
    font-size: 26px;
    font-family: "Georgia", serif;
    color: #fff;
    margin-bottom: 12px;
    font-weight: 400;
}
.rg-notice-body p {
    font-size: 15px;
    color: rgba(255,255,255,.72);
    line-height: 1.75;
    margin-bottom: 24px;
}
.rg-notice-list {
    list-style: none;
    padding: 0; margin: 0;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 10px 24px;
}
.rg-notice-list li {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 14px;
    color: rgba(255,255,255,.80);
}
.rg-notice-list li i { color: #7dc5eb; font-size: 14px; flex-shrink: 0; }

/* ---------- BOOKING FORM ---------- */
.rg-booking-wrap {
    background: #fff;
    border-radius: 24px;
    box-shadow: 0 24px 64px rgba(10,20,40,.08);
    display: grid;
    grid-template-columns: 1.1fr 1fr;
    overflow: hidden;
    border: 1px solid rgba(220,232,245,.5);
}
.rg-booking-info {
    background:
        linear-gradient(135deg, rgba(10,16,26,.90), rgba(8,12,20,.96)),
        url('./public/img/banner_dongho.png') center/cover;
    padding: 70px 50px;
    color: #fff;
    display: flex;
    flex-direction: column;
    justify-content: center;
}
.rg-booking-info h3 {
    font-size: 32px;
    font-family: "Georgia", serif;
    margin-bottom: 16px;
    font-weight: 400;
}
.rg-booking-info > p {
    font-size: 15.5px;
    color: rgba(255,255,255,.80);
    line-height: 1.75;
    margin-bottom: 32px;
}
.rg-booking-checklist {
    list-style: none;
    padding: 0; margin: 0;
}
.rg-booking-checklist li {
    display: flex;
    align-items: flex-start;
    gap: 14px;
    margin-bottom: 18px;
    font-size: 14.5px;
    line-height: 1.5;
    color: rgba(255,255,255,.88);
}
.rg-booking-checklist li i { color: #7dc5eb; font-size: 17px; margin-top: 2px; }
.rg-form {
    padding: 60px 50px;
}
.rg-form-header { margin-bottom: 28px; }
.rg-form-header h4 {
    font-size: 23px;
    color: var(--lux-text);
    margin-bottom: 8px;
    font-weight: 600;
}
.rg-form-header p { color: var(--lux-muted); font-size: 14px; }
.rg-form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
}
.rg-form-group { margin-bottom: 20px; }
.rg-form-group label {
    display: block;
    font-size: 13.5px;
    font-weight: 600;
    margin-bottom: 9px;
    color: var(--lux-text);
}
.rg-form-control {
    width: 100%;
    padding: 14px 18px;
    border: 1.5px solid var(--lux-line);
    border-radius: 12px;
    font-size: 14.5px;
    outline: none;
    transition: all .3s ease;
    font-family: inherit;
    background: #f6fafd;
    color: var(--lux-text);
    box-sizing: border-box;
}
.rg-form-control:focus {
    border-color: #4fa3d8;
    background: #fff;
    box-shadow: 0 0 0 4px rgba(79,163,216,.12);
}
.rg-submit-btn {
    width: 100%;
    padding: 18px;
    background: linear-gradient(135deg, #4fa3d8, #2e7fb5);
    color: #fff;
    border: none;
    border-radius: 12px;
    font-size: 15.5px;
    font-weight: 700;
    cursor: pointer;
    transition: all .3s ease;
    margin-top: 8px;
    letter-spacing: .6px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
}
.rg-submit-btn:hover {
    background: linear-gradient(135deg, #2e7fb5, #256da0);
    transform: translateY(-2px);
    box-shadow: 0 12px 28px rgba(79,163,216,.32);
}

/* ---------- RESPONSIVE ---------- */
@media (max-width: 1024px) {
    .rg-booking-wrap { grid-template-columns: 1fr; }
    .rg-booking-info { padding: 50px 36px; }
    .rg-form { padding: 44px 36px; }
    .rg-notice-band { grid-template-columns: 1fr; text-align: center; padding: 40px 32px; }
    .rg-notice-icon { margin: 0 auto; }
    .rg-notice-list { grid-template-columns: 1fr; }
}
@media (max-width: 768px) {
    .rg-hero-title { font-size: 34px; }
    .rg-process { flex-direction: column; gap: 36px; }
    .rg-process::before { display: none; }
    .rg-form-row { grid-template-columns: 1fr; }
}
</style>

<div class="rg-page">

    <!-- ===== HERO ===== -->
    <div class="rg-hero">
        <div class="rg-hero-sweep"></div>
        <div class="rg-hero-content">
            <span class="rg-hero-kicker">Dịch vụ cao cấp LUXORA</span>
            <h1 class="rg-hero-title">Thay Mặt Kính Đồng Hồ<br><em>Trong Sáng Như Ngày Đầu</em></h1>
            <p class="rg-hero-desc">Mặt kính trầy xước, vỡ hay mờ đục làm giảm đi vẻ đẹp của cả chiếc đồng hồ. Dịch vụ thay mặt kính chuyên nghiệp tại LUXORA phục hồi hoàn toàn tầm nhìn và vẻ sang trọng nguyên bản.</p>
        </div>
    </div>

    <div class="rg-container">

        <!-- ===== FEATURE CARDS ===== -->
        <div class="rg-features">
            <div class="rg-feature-card">
                <div class="rg-feature-icon"><i class="fa-solid fa-magnifying-glass"></i></div>
                <h3>Chẩn Đoán Chính Xác</h3>
                <p>Kiểm tra kỹ mức độ hư hại, loại kính phù hợp và các rủi ro tiềm ẩn trước khi thực hiện thay thế — tránh làm hỏng bộ máy bên trong.</p>
            </div>
            <div class="rg-feature-card">
                <div class="rg-feature-icon"><i class="fa-solid fa-circle-dot"></i></div>
                <h3>Đủ Loại Kính Chính Hãng</h3>
                <p>Kho cung ứng kính sapphire, kính khoáng AR và kính acrylic tương thích hàng trăm mẫu đồng hồ từ bình dân đến cao cấp Swiss Made.</p>
            </div>
            <div class="rg-feature-card">
                <div class="rg-feature-icon"><i class="fa-solid fa-droplet"></i></div>
                <h3>Đảm Bảo Chống Nước Sau Thay</h3>
                <p>Toàn bộ gioăng cao su được kiểm tra và thay mới kèm theo, đảm bảo khả năng chống nước theo thông số gốc của nhà sản xuất.</p>
            </div>
            <div class="rg-feature-card">
                <div class="rg-feature-icon"><i class="fa-solid fa-shield-halved"></i></div>
                <h3>Bảo Hành Dài Hạn</h3>
                <p>Mặt kính thay mới được bảo hành 12 tháng cho lỗi kỹ thuật. Cam kết hoàn tiền hoặc đổi kính nếu xảy ra sự cố trong thời gian bảo hành.</p>
            </div>
        </div>

        <!-- ===== LOẠI KÍNH ===== -->
        <div class="rg-section">
            <h2 class="rg-section-title">Các Loại Mặt Kính Chúng Tôi Cung Cấp</h2>
            <p class="rg-section-subtitle">Mỗi loại kính có đặc tính riêng — chúng tôi tư vấn lựa chọn phù hợp nhất với nhu cầu sử dụng và ngân sách của bạn.</p>

            <div class="rg-glass-grid">
                <!-- Kính Sapphire -->
                <div class="rg-glass-card">
                    <div class="rg-glass-header">
                        <div class="rg-glass-icon-wrap"><i class="fa-solid fa-gem"></i></div>
                        <h3>Kính Sapphire</h3>
                        <p>Vật liệu cao cấp nhất, độ cứng gần kim cương — tiêu chuẩn của các hãng đồng hồ Thụy Sỹ</p>
                    </div>
                    <div class="rg-glass-body">
                        <ul>
                            <li><i class="fa-solid fa-check"></i><span>Độ cứng 9/10 Mohs, gần như không thể xước</span></li>
                            <li><i class="fa-solid fa-check"></i><span>Phủ lớp chống phản quang AR cả 2 mặt</span></li>
                            <li><i class="fa-solid fa-check"></i><span>Độ trong suốt vượt trội, không biến dạng màu</span></li>
                            <li><i class="fa-solid fa-check"></i><span>Phù hợp đồng hồ Swiss Made, Seiko Presage...</span></li>
                        </ul>
                        <div class="rg-glass-price">
                            <i class="fa-solid fa-tag"></i>
                            Từ <strong>650.000₫</strong> / chiếc
                        </div>
                    </div>
                </div>

                <!-- Kính Khoáng AR -->
                <div class="rg-glass-card">
                    <div class="rg-glass-header">
                        <div class="rg-glass-icon-wrap"><i class="fa-solid fa-sun"></i></div>
                        <h3>Kính Khoáng Phủ AR</h3>
                        <p>Cân bằng hoàn hảo giữa độ bền, độ trong và chi phí — phổ biến nhất trong phân khúc tầm trung</p>
                    </div>
                    <div class="rg-glass-body">
                        <ul>
                            <li><i class="fa-solid fa-check"></i><span>Hardness 5–6 Mohs, khá kháng xước tốt</span></li>
                            <li><i class="fa-solid fa-check"></i><span>Phủ chống phản quang một mặt</span></li>
                            <li><i class="fa-solid fa-check"></i><span>Nhẹ, dễ gia công theo hình dạng đặc biệt</span></li>
                            <li><i class="fa-solid fa-check"></i><span>Phù hợp Citizen, Orient, Seiko 5, Casio...</span></li>
                        </ul>
                        <div class="rg-glass-price">
                            <i class="fa-solid fa-tag"></i>
                            Từ <strong>280.000₫</strong> / chiếc
                        </div>
                    </div>
                </div>

                <!-- Kính Acrylic -->
                <div class="rg-glass-card">
                    <div class="rg-glass-header">
                        <div class="rg-glass-icon-wrap"><i class="fa-solid fa-circle"></i></div>
                        <h3>Kính Acrylic</h3>
                        <p>Kính nhựa tổng hợp, dễ đánh bóng phục hồi — thường gặp ở đồng hồ vintage và thể thao</p>
                    </div>
                    <div class="rg-glass-body">
                        <ul>
                            <li><i class="fa-solid fa-check"></i><span>Khả năng chịu va đập cao hơn kính khoáng</span></li>
                            <li><i class="fa-solid fa-check"></i><span>Có thể đánh bóng xước nhỏ mà không cần thay</span></li>
                            <li><i class="fa-solid fa-check"></i><span>Chi phí thay thế thấp nhất</span></li>
                            <li><i class="fa-solid fa-check"></i><span>Phù hợp đồng hồ vintage, G-Shock, sport...</span></li>
                        </ul>
                        <div class="rg-glass-price">
                            <i class="fa-solid fa-tag"></i>
                            Từ <strong>120.000₫</strong> / chiếc
                        </div>
                    </div>
                </div>

                <!-- Kính đặc biệt -->
                <div class="rg-glass-card">
                    <div class="rg-glass-header">
                        <div class="rg-glass-icon-wrap"><i class="fa-solid fa-star"></i></div>
                        <h3>Kính Đặc Biệt &amp; Định Hình</h3>
                        <p>Kính cong, kính dome, kính có bevel — dành cho những mẫu đồng hồ thiết kế phi tiêu chuẩn</p>
                    </div>
                    <div class="rg-glass-body">
                        <ul>
                            <li><i class="fa-solid fa-check"></i><span>Gia công theo hình dạng yêu cầu</span></li>
                            <li><i class="fa-solid fa-check"></i><span>Kính dome, cambered, tonneau, cushion...</span></li>
                            <li><i class="fa-solid fa-check"></i><span>Nhập khẩu theo đơn cho mẫu hiếm</span></li>
                            <li><i class="fa-solid fa-check"></i><span>Tư vấn miễn phí trước khi xác nhận đơn</span></li>
                        </ul>
                        <div class="rg-glass-price">
                            <i class="fa-solid fa-tag"></i>
                            Từ <strong>850.000₫</strong> / chiếc (liên hệ báo giá)
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ===== QUY TRÌNH ===== -->
        <div class="rg-section" style="padding-top: 0;">
            <h2 class="rg-section-title">Quy Trình Thay Mặt Kính Chuyên Nghiệp</h2>
            <p class="rg-section-subtitle">Từng bước được kiểm soát chặt chẽ để đảm bảo kính được lắp đặt hoàn hảo và không ảnh hưởng đến bộ máy bên trong.</p>

            <div class="rg-process">
                <div class="rg-step">
                    <div class="rg-step-num">1</div>
                    <h4>Kiểm Tra &amp; Tư Vấn</h4>
                    <p>Đánh giá mức độ hư hỏng, xác định loại kính phù hợp và báo giá chính xác trước khi thực hiện.</p>
                </div>
                <div class="rg-step">
                    <div class="rg-step-num">2</div>
                    <h4>Tháo Kính Cũ</h4>
                    <p>Sử dụng dụng cụ chuyên biệt tháo kính cũ hoặc kính vỡ ra khỏi vỏ mà không làm hỏng bezel và lõi đồng hồ.</p>
                </div>
                <div class="rg-step">
                    <div class="rg-step-num">3</div>
                    <h4>Thay Gioăng &amp; Vệ Sinh</h4>
                    <p>Làm sạch rãnh kính, thay mới gioăng cao su để đảm bảo độ kín và chống nước sau khi lắp kính mới.</p>
                </div>
                <div class="rg-step">
                    <div class="rg-step-num">4</div>
                    <h4>Lắp Kính Mới</h4>
                    <p>Lắp đặt kính mới bằng máy ép chuyên dụng với áp lực phù hợp — đảm bảo kính khớp hoàn toàn với bezel.</p>
                </div>
                <div class="rg-step">
                    <div class="rg-step-num">5</div>
                    <h4>Kiểm Tra &amp; Bàn Giao</h4>
                    <p>Kiểm tra áp suất chống nước và độ khít, vệ sinh tổng thể và bàn giao kèm phiếu bảo hành 12 tháng.</p>
                </div>
            </div>
        </div>

        <!-- ===== NOTICE BAND ===== -->
        <div class="rg-notice-band">
            <div class="rg-notice-icon">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
            <div class="rg-notice-body">
                <h3>Lưu Ý Quan Trọng Khi Thay Mặt Kính</h3>
                <p>Thay mặt kính là thao tác đòi hỏi kiến thức kỹ thuật chuyên sâu. Không nên tự thay tại nhà vì có thể gây bụi lọt vào máy, hỏng mặt đồng hồ hoặc mất khả năng chống nước.</p>
                <ul class="rg-notice-list">
                    <li><i class="fa-solid fa-circle-check"></i> Không tự tháo kính tại nhà</li>
                    <li><i class="fa-solid fa-circle-check"></i> Không dùng kính sai quy cách</li>
                    <li><i class="fa-solid fa-circle-check"></i> Luôn thay gioăng khi thay kính</li>
                    <li><i class="fa-solid fa-circle-check"></i> Kiểm tra chống nước sau khi thay</li>
                    <li><i class="fa-solid fa-circle-check"></i> Chỉ dùng kính đúng độ cong gốc</li>
                    <li><i class="fa-solid fa-circle-check"></i> Lưu biên lai bảo hành cẩn thận</li>
                </ul>
            </div>
        </div>

        <!-- ===== BOOKING FORM ===== -->
        <div class="rg-section" style="padding-top: 0; margin-top: 60px;">
            <div class="rg-booking-wrap" id="rg-booking-form">
                <div class="rg-booking-info">
                    <h3>Đặt Lịch Thay Mặt Kính</h3>
                    <p>Điền thông tin để đội ngũ LUXORA tư vấn dòng kính phù hợp và báo giá chính xác cho chiếc đồng hồ của bạn.</p>
                    <ul class="rg-booking-checklist">
                        <li><i class="fa-solid fa-check"></i> Hỗ trợ nhận và trả đồng hồ tận nơi</li>
                        <li><i class="fa-solid fa-check"></i> Tư vấn miễn phí trước khi thực hiện</li>
                        <li><i class="fa-solid fa-check"></i> Thời gian hoàn thành từ 1 - 2 ngày làm việc</li>
                        <li><i class="fa-solid fa-check"></i> Bảo hành mặt kính 12 tháng</li>
                    </ul>
                </div>
                <div class="rg-form">
                    <div class="rg-form-header">
                        <h4>Gửi yêu cầu dịch vụ</h4>
                        <p>Chúng tôi sẽ phản hồi trong vòng 30 phút (giờ hành chính)</p>
                    </div>
                    <form action="#" method="POST" onsubmit="alert('Cảm ơn bạn đã đặt lịch! Đội ngũ LUXORA sẽ liên hệ xác nhận ngay.'); return false;">
                        <div class="rg-form-row">
                            <div class="rg-form-group">
                                <label>Họ và tên *</label>
                                <input type="text" class="rg-form-control" placeholder="Nhập họ và tên..." required>
                            </div>
                            <div class="rg-form-group">
                                <label>Số điện thoại *</label>
                                <input type="tel" class="rg-form-control" placeholder="Nhập số điện thoại..." required>
                            </div>
                        </div>
                        <div class="rg-form-row">
                            <div class="rg-form-group">
                                <label>Thương hiệu / Mẫu đồng hồ</label>
                                <input type="text" class="rg-form-control" placeholder="Vd: Seiko Presage, Casio MTP...">
                            </div>
                            <div class="rg-form-group">
                                <label>Loại kính mong muốn</label>
                                <select class="rg-form-control">
                                    <option value="">-- Chọn loại kính --</option>
                                    <option>Kính Sapphire cao cấp</option>
                                    <option>Kính khoáng phủ AR</option>
                                    <option>Kính Acrylic</option>
                                    <option>Kính đặc biệt / định hình</option>
                                    <option>Tư vấn thêm trước khi chọn</option>
                                </select>
                            </div>
                        </div>
                        <div class="rg-form-group">
                            <label>Mô tả tình trạng mặt kính</label>
                            <textarea class="rg-form-control" rows="3" placeholder="Mô tả mức độ vỡ, xước, hoặc yêu cầu đặc biệt (kính cong, dome, kính vintage...)"></textarea>
                        </div>
                        <button type="submit" class="rg-submit-btn">
                            <i class="fa-solid fa-circle-dot"></i>
                            ĐĂNG KÝ THAY MẶT KÍNH NGAY
                        </button>
                    </form>
                </div>
            </div>
        </div>

    </div><!-- /.rg-container -->
</div><!-- /.rg-page -->
