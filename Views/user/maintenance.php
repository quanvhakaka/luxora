<style>
/* =============================================
   MAINTENANCE PAGE SPECIFIC STYLES
   ============================================= */
.mt-page {
    background-color: var(--lux-surface-soft);
    padding-bottom: 60px;
    font-family: inherit;
}

/* ---------- HERO ---------- */
.mt-hero {
    position: relative;
    min-height: 440px;
    background: linear-gradient(135deg, #161210 0%, #0c0a08 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    overflow: hidden;
}
.mt-hero::after {
    content: '';
    position: absolute;
    inset: 0;
    background:
        radial-gradient(ellipse at top left,   rgba(181,141,65,.20) 0%, transparent 55%),
        radial-gradient(ellipse at bottom right, rgba(120,80,30,.18) 0%, transparent 55%);
    pointer-events: none;
}
.mt-hero::before {
    content: '';
    position: absolute;
    right: -120px; top: -120px;
    width: 440px; height: 440px;
    background: radial-gradient(circle, rgba(181,141,65,.07) 0%, transparent 70%);
    border-radius: 50%;
}
/* gear spin decoration */
.mt-hero-gear {
    position: absolute;
    right: 8%;
    bottom: -32px;
    font-size: 180px;
    color: rgba(255,255,255,.03);
    animation: mt-gear-spin 24s linear infinite;
    line-height: 1;
    pointer-events: none;
}
.mt-hero-gear2 {
    position: absolute;
    left: 5%;
    top: -20px;
    font-size: 110px;
    color: rgba(181,141,65,.06);
    animation: mt-gear-spin 16s linear infinite reverse;
    line-height: 1;
    pointer-events: none;
}
@keyframes mt-gear-spin {
    from { transform: rotate(0deg); }
    to   { transform: rotate(360deg); }
}
.mt-hero-content {
    position: relative;
    z-index: 2;
    color: #fff;
    max-width: 780px;
    padding: 20px;
    animation: mt-fadeIn .9s ease-out;
}
@keyframes mt-fadeIn {
    from { opacity: 0; transform: translateY(28px); }
    to   { opacity: 1; transform: translateY(0); }
}
.mt-hero-kicker {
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
.mt-hero-kicker::before,
.mt-hero-kicker::after {
    content: '';
    display: inline-block;
    width: 28px; height: 1px;
    background: var(--lux-gold-soft);
    opacity: .6;
}
.mt-hero-title {
    font-size: 48px;
    font-weight: 400;
    line-height: 1.22;
    margin-bottom: 22px;
    font-family: "Georgia", serif;
}
.mt-hero-title em {
    font-style: italic;
    color: var(--lux-gold-soft);
}
.mt-hero-desc {
    font-size: 16px;
    color: rgba(255,255,255,.82);
    line-height: 1.85;
    max-width: 660px;
    margin: 0 auto;
}

/* ---------- CONTAINER ---------- */
.mt-container {
    max-width: 1240px;
    margin: 0 auto;
    padding: 0 24px;
}

/* ---------- FEATURE CARDS ---------- */
.mt-features {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(270px, 1fr));
    gap: 28px;
    margin-top: -64px;
    position: relative;
    z-index: 10;
}
.mt-feature-card {
    background: #fff;
    border-radius: 22px;
    padding: 40px 30px;
    text-align: center;
    box-shadow: 0 20px 56px rgba(20,14,8,.10);
    border: 1px solid rgba(231,221,207,.5);
    transition: transform .35s ease, box-shadow .35s ease;
    position: relative;
    overflow: hidden;
}
.mt-feature-card::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 3px;
    background: linear-gradient(90deg, #8B6914, var(--lux-gold), #e8c97a, var(--lux-gold), #8B6914);
    background-size: 200%;
    animation: mt-gold 3.5s linear infinite;
}
@keyframes mt-gold {
    0%   { background-position: -200% 0; }
    100% { background-position:  200% 0; }
}
.mt-feature-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 30px 70px rgba(20,14,8,.14);
}
.mt-feature-icon {
    width: 72px; height: 72px;
    background: linear-gradient(135deg, #fbf5ea, #ede0c8);
    color: var(--lux-gold);
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
    margin-bottom: 22px;
    box-shadow: inset 0 2px 5px rgba(255,255,255,.8), 0 6px 18px rgba(181,141,65,.15);
    transition: transform .3s ease;
}
.mt-feature-card:hover .mt-feature-icon { transform: rotate(15deg) scale(1.08); }
.mt-feature-card h3 {
    font-size: 19px;
    color: var(--lux-text);
    margin-bottom: 12px;
    font-weight: 600;
}
.mt-feature-card p {
    color: var(--lux-muted);
    font-size: 14.5px;
    line-height: 1.7;
}

/* ---------- SECTION ---------- */
.mt-section { padding: 90px 0; }
.mt-section-title {
    text-align: center;
    font-size: 36px;
    font-weight: 500;
    margin-bottom: 16px;
    font-family: "Georgia", serif;
    color: var(--lux-dark);
}
.mt-section-subtitle {
    text-align: center;
    color: var(--lux-muted);
    font-size: 15.5px;
    margin-bottom: 60px;
    max-width: 620px;
    margin-left: auto;
    margin-right: auto;
    line-height: 1.7;
}

/* ---------- SERVICE PACKAGES ---------- */
.mt-packages {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 26px;
}
.mt-pkg {
    background: #fff;
    border-radius: 22px;
    overflow: hidden;
    border: 1.5px solid rgba(231,221,207,.6);
    box-shadow: 0 10px 30px rgba(20,14,8,.07);
    transition: transform .3s ease, box-shadow .3s ease;
    position: relative;
}
.mt-pkg.featured {
    border-color: var(--lux-gold);
    box-shadow: 0 16px 48px rgba(181,141,65,.18);
}
.mt-pkg.featured::before {
    content: 'Phổ biến nhất';
    position: absolute;
    top: 18px; right: -30px;
    background: var(--lux-gold);
    color: #fff;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 1px;
    text-transform: uppercase;
    padding: 5px 42px;
    transform: rotate(45deg);
    z-index: 1;
}
.mt-pkg:hover {
    transform: translateY(-6px);
    box-shadow: 0 22px 52px rgba(20,14,8,.12);
}
.mt-pkg-header {
    background: linear-gradient(135deg, #1c1610 0%, #130f0a 100%);
    padding: 36px 32px 28px;
    color: #fff;
    position: relative;
    overflow: hidden;
}
.mt-pkg-header::after {
    content: '';
    position: absolute;
    bottom: -40px; right: -40px;
    width: 130px; height: 130px;
    border-radius: 50%;
    background: rgba(255,255,255,.03);
}
.mt-pkg-badge {
    display: inline-block;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 2px;
    color: var(--lux-gold-soft);
    border: 1px solid rgba(181,141,65,.4);
    padding: 4px 12px;
    border-radius: 20px;
    margin-bottom: 16px;
}
.mt-pkg-header h3 {
    font-size: 22px;
    font-family: "Georgia", serif;
    font-weight: 400;
    margin-bottom: 8px;
}
.mt-pkg-header p {
    font-size: 13.5px;
    color: rgba(255,255,255,.55);
    line-height: 1.55;
}
.mt-pkg-price {
    margin-top: 18px;
    font-size: 28px;
    font-weight: 700;
    color: var(--lux-gold-soft);
}
.mt-pkg-price span {
    font-size: 14px;
    font-weight: 400;
    color: rgba(255,255,255,.45);
}
.mt-pkg-body {
    padding: 30px 32px 36px;
}
.mt-pkg-list {
    list-style: none;
    padding: 0; margin: 0 0 24px;
}
.mt-pkg-list li {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    font-size: 14px;
    color: var(--lux-text);
    margin-bottom: 12px;
    line-height: 1.5;
}
.mt-pkg-list li i { color: var(--lux-gold); font-size: 14px; margin-top: 2px; flex-shrink: 0; }
.mt-pkg-list li.cross i { color: #d0c8be; }
.mt-pkg-list li.cross span { color: var(--lux-muted); text-decoration: line-through; text-decoration-color: #d0c8be; }
.mt-pkg-duration {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    color: var(--lux-muted);
    border-top: 1px solid rgba(231,221,207,.6);
    padding-top: 18px;
    margin-bottom: 20px;
}
.mt-pkg-duration i { color: var(--lux-gold); }
.mt-pkg-btn {
    display: block;
    width: 100%;
    padding: 15px 20px;
    border-radius: 12px;
    border: 1.5px solid var(--lux-gold);
    background: transparent;
    color: var(--lux-gold);
    font-size: 15px;
    font-weight: 700;
    cursor: pointer;
    transition: all .3s ease;
    text-align: center;
    letter-spacing: .5px;
}
.mt-pkg-btn:hover,
.mt-pkg.featured .mt-pkg-btn {
    background: var(--lux-gold);
    color: #fff;
}
.mt-pkg.featured .mt-pkg-btn:hover {
    background: #a37c35;
    border-color: #a37c35;
}

/* ---------- PROCESS ---------- */
.mt-process {
    display: flex;
    justify-content: space-between;
    gap: 16px;
    position: relative;
}
.mt-process::before {
    content: '';
    position: absolute;
    top: 38px;
    left: 8%; right: 8%;
    height: 2px;
    background: linear-gradient(90deg, transparent, var(--lux-gold-soft), transparent);
    z-index: 1;
}
.mt-step { flex: 1; text-align: center; position: relative; z-index: 2; }
.mt-step-num {
    width: 56px; height: 56px;
    background: linear-gradient(135deg, var(--lux-gold), #c9a84c);
    color: #fff;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
    font-weight: 700;
    margin-bottom: 22px;
    border: 5px solid var(--lux-surface-soft);
    box-shadow: 0 8px 20px rgba(181,141,65,.30);
}
.mt-step h4 {
    font-size: 17px;
    margin-bottom: 10px;
    color: var(--lux-text);
    font-weight: 600;
}
.mt-step p {
    font-size: 13.5px;
    color: var(--lux-muted);
    line-height: 1.75;
    padding: 0 8px;
}

/* ---------- WHY SECTION (2 col) ---------- */
.mt-why-wrap {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 50px;
    align-items: center;
}
.mt-why-visual {
    background: linear-gradient(135deg, #1c1610 0%, #130f0a 100%);
    border-radius: 24px;
    padding: 56px 48px;
    color: #fff;
    position: relative;
    overflow: hidden;
}
.mt-why-visual::before {
    content: '';
    position: absolute;
    inset: 0;
    background: radial-gradient(ellipse at top right, rgba(181,141,65,.18) 0%, transparent 60%);
    pointer-events: none;
}
.mt-why-visual h2 {
    font-size: 30px;
    font-family: "Georgia", serif;
    margin-bottom: 18px;
    font-weight: 400;
    position: relative;
    z-index: 1;
}
.mt-why-visual p {
    font-size: 15px;
    color: rgba(255,255,255,.70);
    line-height: 1.8;
    margin-bottom: 28px;
    position: relative;
    z-index: 1;
}
.mt-interval-list {
    list-style: none;
    padding: 0; margin: 0;
    position: relative;
    z-index: 1;
}
.mt-interval-list li {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    padding: 14px 0;
    border-bottom: 1px solid rgba(255,255,255,.08);
    font-size: 14px;
}
.mt-interval-list li:last-child { border-bottom: none; }
.mt-interval-list .il-label { color: rgba(255,255,255,.75); }
.mt-interval-list .il-val {
    background: rgba(181,141,65,.18);
    color: var(--lux-gold-soft);
    padding: 3px 12px;
    border-radius: 20px;
    font-size: 12.5px;
    font-weight: 700;
    white-space: nowrap;
}

.mt-why-points { display: flex; flex-direction: column; gap: 22px; }
.mt-why-point {
    display: flex;
    align-items: flex-start;
    gap: 20px;
    background: #fff;
    border-radius: 16px;
    padding: 26px 28px;
    border: 1px solid rgba(231,221,207,.5);
    box-shadow: 0 6px 20px rgba(20,14,8,.06);
    transition: transform .3s ease, box-shadow .3s ease;
}
.mt-why-point:hover {
    transform: translateX(6px);
    box-shadow: 0 10px 28px rgba(20,14,8,.10);
}
.mt-why-point-icon {
    width: 52px; height: 52px;
    background: linear-gradient(135deg, #fbf5ea, #ede0c8);
    color: var(--lux-gold);
    border-radius: 14px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
    flex-shrink: 0;
}
.mt-why-point-body h4 {
    font-size: 17px;
    color: var(--lux-text);
    margin-bottom: 6px;
    font-weight: 600;
}
.mt-why-point-body p {
    font-size: 14px;
    color: var(--lux-muted);
    line-height: 1.65;
}

/* ---------- BOOKING ---------- */
.mt-booking-wrap {
    background: #fff;
    border-radius: 24px;
    box-shadow: 0 24px 64px rgba(20,14,8,.08);
    display: grid;
    grid-template-columns: 1.1fr 1fr;
    overflow: hidden;
    border: 1px solid rgba(231,221,207,.4);
}
.mt-booking-info {
    background:
        linear-gradient(135deg, rgba(24,18,10,.90), rgba(14,10,6,.96)),
        url('./public/img/banner_dongho.png') center/cover;
    padding: 70px 50px;
    color: #fff;
    display: flex;
    flex-direction: column;
    justify-content: center;
}
.mt-booking-info h3 {
    font-size: 32px;
    font-family: "Georgia", serif;
    margin-bottom: 16px;
    font-weight: 400;
}
.mt-booking-info > p {
    font-size: 15.5px;
    color: rgba(255,255,255,.80);
    line-height: 1.75;
    margin-bottom: 32px;
}
.mt-booking-checklist { list-style: none; padding: 0; margin: 0; }
.mt-booking-checklist li {
    display: flex;
    align-items: flex-start;
    gap: 14px;
    margin-bottom: 18px;
    font-size: 14.5px;
    line-height: 1.5;
    color: rgba(255,255,255,.88);
}
.mt-booking-checklist li i { color: var(--lux-gold-soft); font-size: 17px; margin-top: 2px; }
.mt-form { padding: 60px 50px; }
.mt-form-header { margin-bottom: 28px; }
.mt-form-header h4 { font-size: 23px; color: var(--lux-text); margin-bottom: 8px; font-weight: 600; }
.mt-form-header p { color: var(--lux-muted); font-size: 14px; }
.mt-form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
.mt-form-group { margin-bottom: 20px; }
.mt-form-group label {
    display: block;
    font-size: 13.5px;
    font-weight: 600;
    margin-bottom: 9px;
    color: var(--lux-text);
}
.mt-form-control {
    width: 100%;
    padding: 14px 18px;
    border: 1.5px solid var(--lux-line);
    border-radius: 12px;
    font-size: 14.5px;
    outline: none;
    transition: all .3s ease;
    font-family: inherit;
    background: #fcfaf7;
    color: var(--lux-text);
    box-sizing: border-box;
}
.mt-form-control:focus {
    border-color: var(--lux-gold);
    background: #fff;
    box-shadow: 0 0 0 4px rgba(181,141,65,.10);
}
.mt-submit-btn {
    width: 100%;
    padding: 18px;
    background: linear-gradient(135deg, var(--lux-gold), #c9a84c);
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
.mt-submit-btn:hover {
    background: linear-gradient(135deg, #a37c35, #9a6e28);
    transform: translateY(-2px);
    box-shadow: 0 12px 28px rgba(181,141,65,.30);
}

/* ---------- RESPONSIVE ---------- */
@media (max-width: 1024px) {
    .mt-packages { grid-template-columns: 1fr; max-width: 520px; margin: 0 auto; }
    .mt-why-wrap { grid-template-columns: 1fr; }
    .mt-booking-wrap { grid-template-columns: 1fr; }
    .mt-booking-info { padding: 50px 36px; }
    .mt-form { padding: 44px 36px; }
}
@media (max-width: 768px) {
    .mt-hero-title { font-size: 34px; }
    .mt-process { flex-direction: column; gap: 36px; }
    .mt-process::before { display: none; }
    .mt-form-row { grid-template-columns: 1fr; }
    .mt-hero-gear { font-size: 110px; }
}
</style>

<div class="mt-page">

    <!-- ===== HERO ===== -->
    <div class="mt-hero">
        <span class="mt-hero-gear"><i class="fa-solid fa-gear"></i></span>
        <span class="mt-hero-gear2"><i class="fa-solid fa-gear"></i></span>
        <div class="mt-hero-content">
            <span class="mt-hero-kicker">Dịch vụ cao cấp LUXORA</span>
            <h1 class="mt-hero-title">Lau Dầu &amp; Bảo Dưỡng<br><em>Bộ Máy Đồng Hồ</em></h1>
            <p class="mt-hero-desc">Một bộ máy thiếu dầu bôi trơn sẽ bị mài mòn từng ngày mà không ai nhận ra, cho đến khi quá muộn. Dịch vụ bảo dưỡng định kỳ tại LUXORA giúp đồng hồ của bạn hoạt động trơn tru và bền bỉ qua nhiều thập kỷ.</p>
        </div>
    </div>

    <div class="mt-container">

        <!-- ===== FEATURE CARDS ===== -->
        <div class="mt-features">
            <div class="mt-feature-card">
                <div class="mt-feature-icon"><i class="fa-solid fa-oil-can"></i></div>
                <h3>Dầu Bôi Trơn Chuyên Dụng</h3>
                <p>Sử dụng dầu đồng hồ Moebius, Lubeta chính hãng Thụy Sỹ — đúng chủng loại cho từng bộ phận, không gây ăn mòn hay thoái hóa cao su.</p>
            </div>
            <div class="mt-feature-card">
                <div class="mt-feature-icon"><i class="fa-solid fa-microscope"></i></div>
                <h3>Kiểm Tra Dưới Kính Lúp 10X</h3>
                <p>Từng bánh răng, lò xo và chốt định vị được kiểm tra kỹ dưới kính lúp chuyên dụng — phát hiện hao mòn trước khi hỏng hóc xảy ra.</p>
            </div>
            <div class="mt-feature-card">
                <div class="mt-feature-icon"><i class="fa-solid fa-wave-square"></i></div>
                <h3>Hiệu Chỉnh Độ Chính Xác</h3>
                <p>Kiểm tra sai số tốc độ máy bằng máy Timegrapher chuyên nghiệp, hiệu chỉnh về tiêu chuẩn COSC (±4 giây/ngày) khi cần thiết.</p>
            </div>
            <div class="mt-feature-card">
                <div class="mt-feature-icon"><i class="fa-solid fa-shield-halved"></i></div>
                <h3>Bảo Hành Bảo Dưỡng 12 Tháng</h3>
                <p>Toàn bộ dịch vụ bảo dưỡng được bảo hành 12 tháng. Nếu phát sinh lỗi liên quan trong thời gian bảo hành, chúng tôi xử lý hoàn toàn miễn phí.</p>
            </div>
        </div>

        <!-- ===== GÓI BẢO DƯỠNG ===== -->
        <div class="mt-section">
            <h2 class="mt-section-title">Các Gói Bảo Dưỡng</h2>
            <p class="mt-section-subtitle">Chọn gói phù hợp với loại đồng hồ và nhu cầu bảo dưỡng của bạn. Giá mang tính tham khảo — báo giá chính xác sau khi kiểm tra thực tế.</p>

            <div class="mt-packages">
                <!-- GÓI CƠ BẢN -->
                <div class="mt-pkg">
                    <div class="mt-pkg-header">
                        <div class="mt-pkg-badge">Cơ bản</div>
                        <h3>Bảo Dưỡng Nhẹ</h3>
                        <p>Phù hợp đồng hồ thạch anh, quartz còn khá mới hoặc bảo dưỡng định kỳ lần đầu</p>
                        <div class="mt-pkg-price">450.000₫ <span>/ lần</span></div>
                    </div>
                    <div class="mt-pkg-body">
                        <ul class="mt-pkg-list">
                            <li><i class="fa-solid fa-check"></i><span>Vệ sinh vỏ &amp; dây siêu âm</span></li>
                            <li><i class="fa-solid fa-check"></i><span>Kiểm tra bộ máy tổng quát</span></li>
                            <li><i class="fa-solid fa-check"></i><span>Tra dầu các điểm ma sát chính</span></li>
                            <li><i class="fa-solid fa-check"></i><span>Kiểm tra chống nước</span></li>
                            <li class="cross"><i class="fa-solid fa-xmark"></i><span>Tháo máy hoàn toàn</span></li>
                            <li class="cross"><i class="fa-solid fa-xmark"></i><span>Vệ sinh siêu âm bộ máy</span></li>
                            <li class="cross"><i class="fa-solid fa-xmark"></i><span>Hiệu chỉnh Timegrapher</span></li>
                        </ul>
                        <div class="mt-pkg-duration">
                            <i class="fa-regular fa-clock"></i>
                            Thời gian hoàn thành: <strong>1 – 2 ngày</strong>
                        </div>
                        <button class="mt-pkg-btn" onclick="document.getElementById('mt-booking-form').scrollIntoView({behavior:'smooth'})">Đặt Lịch Ngay</button>
                    </div>
                </div>

                <!-- GÓI TOÀN PHẦN (FEATURED) -->
                <div class="mt-pkg featured">
                    <div class="mt-pkg-header">
                        <div class="mt-pkg-badge">Khuyên dùng</div>
                        <h3>Bảo Dưỡng Toàn Phần</h3>
                        <p>Phù hợp đồng hồ cơ (automatic/manual) hoặc đồng hồ đã qua sử dụng từ 3–5 năm chưa bảo dưỡng</p>
                        <div class="mt-pkg-price">980.000₫ <span>/ lần</span></div>
                    </div>
                    <div class="mt-pkg-body">
                        <ul class="mt-pkg-list">
                            <li><i class="fa-solid fa-check"></i><span>Vệ sinh vỏ &amp; dây siêu âm</span></li>
                            <li><i class="fa-solid fa-check"></i><span>Tháo máy hoàn toàn, kiểm tra chi tiết</span></li>
                            <li><i class="fa-solid fa-check"></i><span>Vệ sinh siêu âm toàn bộ bộ máy</span></li>
                            <li><i class="fa-solid fa-check"></i><span>Tra dầu đầy đủ theo tiêu chuẩn</span></li>
                            <li><i class="fa-solid fa-check"></i><span>Thay mới gioăng cao su</span></li>
                            <li><i class="fa-solid fa-check"></i><span>Kiểm tra &amp; hiệu chỉnh Timegrapher</span></li>
                            <li><i class="fa-solid fa-check"></i><span>Kiểm tra chống nước sau bảo dưỡng</span></li>
                        </ul>
                        <div class="mt-pkg-duration">
                            <i class="fa-regular fa-clock"></i>
                            Thời gian hoàn thành: <strong>3 – 5 ngày</strong>
                        </div>
                        <button class="mt-pkg-btn" onclick="document.getElementById('mt-booking-form').scrollIntoView({behavior:'smooth'})">Đặt Lịch Ngay</button>
                    </div>
                </div>

                <!-- GÓI CAO CẤP -->
                <div class="mt-pkg">
                    <div class="mt-pkg-header">
                        <div class="mt-pkg-badge">Cao cấp</div>
                        <h3>Đại Tu &amp; Phục Hồi</h3>
                        <p>Dành cho đồng hồ Swiss Made cao cấp, vintage, đồng hồ hỏng hoặc cần phục hồi toàn diện sau nhiều năm không sử dụng</p>
                        <div class="mt-pkg-price">2.200.000₫ <span>/ lần</span></div>
                    </div>
                    <div class="mt-pkg-body">
                        <ul class="mt-pkg-list">
                            <li><i class="fa-solid fa-check"></i><span>Tất cả trong gói Toàn Phần</span></li>
                            <li><i class="fa-solid fa-check"></i><span>Thay mới linh kiện hao mòn</span></li>
                            <li><i class="fa-solid fa-check"></i><span>Thay dây &amp; khớp nối cũ</span></li>
                            <li><i class="fa-solid fa-check"></i><span>Đánh bóng phục hồi vỏ &amp; dây</span></li>
                            <li><i class="fa-solid fa-check"></i><span>Hiệu chỉnh chuẩn COSC</span></li>
                            <li><i class="fa-solid fa-check"></i><span>Kiểm tra toàn diện sau đại tu</span></li>
                            <li><i class="fa-solid fa-check"></i><span>Bảo hành ưu tiên 24 tháng</span></li>
                        </ul>
                        <div class="mt-pkg-duration">
                            <i class="fa-regular fa-clock"></i>
                            Thời gian hoàn thành: <strong>7 – 14 ngày</strong>
                        </div>
                        <button class="mt-pkg-btn" onclick="document.getElementById('mt-booking-form').scrollIntoView({behavior:'smooth'})">Đặt Lịch Ngay</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- ===== TẠI SAO BẢO DƯỠNG ĐỊNH KỲ ===== -->
        <div class="mt-section" style="padding-top: 0;">
            <h2 class="mt-section-title">Tại Sao Cần Bảo Dưỡng Định Kỳ?</h2>
            <p class="mt-section-subtitle">Dầu bôi trơn trong bộ máy đồng hồ không tồn tại mãi mãi. Theo thời gian, dầu khô đặc, biến chất sẽ làm mài mòn các chi tiết kim loại tinh vi.</p>

            <div class="mt-why-wrap">
                <div class="mt-why-visual">
                    <h2>Chu Kỳ Bảo Dưỡng Khuyến Nghị</h2>
                    <p>Tùy theo loại máy, môi trường sử dụng và độ phức tạp của bộ máy, mỗi loại đồng hồ có chu kỳ bảo dưỡng khác nhau.</p>
                    <ul class="mt-interval-list">
                        <li>
                            <span class="il-label">Đồng hồ cơ tự động (Automatic)</span>
                            <span class="il-val">3 – 5 năm</span>
                        </li>
                        <li>
                            <span class="il-label">Đồng hồ cơ lên dây tay (Manual)</span>
                            <span class="il-val">3 – 5 năm</span>
                        </li>
                        <li>
                            <span class="il-label">Đồng hồ quartz (pin)</span>
                            <span class="il-val">5 – 7 năm</span>
                        </li>
                        <li>
                            <span class="il-label">Đồng hồ chronograph phức tạp</span>
                            <span class="il-val">3 năm</span>
                        </li>
                        <li>
                            <span class="il-label">Đồng hồ vintage / đồ cổ</span>
                            <span class="il-val">Mỗi 2 năm</span>
                        </li>
                    </ul>
                </div>

                <div class="mt-why-points">
                    <div class="mt-why-point">
                        <div class="mt-why-point-icon"><i class="fa-solid fa-triangle-exclamation"></i></div>
                        <div class="mt-why-point-body">
                            <h4>Dầu Khô Gây Mài Mòn Nhanh</h4>
                            <p>Sau 5 năm dầu bôi trơn bắt đầu đặc lại, kéo theo ma sát tăng cao giữa các bánh răng — làm giảm tuổi thọ bộ máy đáng kể.</p>
                        </div>
                    </div>
                    <div class="mt-why-point">
                        <div class="mt-why-point-icon"><i class="fa-solid fa-sliders"></i></div>
                        <div class="mt-why-point-body">
                            <h4>Sai Số Tăng Dần Theo Thời Gian</h4>
                            <p>Bộ máy thiếu dầu sẽ chạy sai số ngày càng lớn. Bảo dưỡng đúng lúc giúp khôi phục độ chính xác như lúc mới xuất xưởng.</p>
                        </div>
                    </div>
                    <div class="mt-why-point">
                        <div class="mt-why-point-icon"><i class="fa-solid fa-droplet"></i></div>
                        <div class="mt-why-point-body">
                            <h4>Gioăng Lão Hóa, Mất Chống Nước</h4>
                            <p>Gioăng cao su theo thời gian bị cứng, nứt và mất khả năng chống nước — nguy cơ nước thấm vào bộ máy rất cao nếu không thay mới định kỳ.</p>
                        </div>
                    </div>
                    <div class="mt-why-point">
                        <div class="mt-why-point-icon"><i class="fa-solid fa-coins"></i></div>
                        <div class="mt-why-point-body">
                            <h4>Tiết Kiệm Hơn So Với Sửa Chữa</h4>
                            <p>Chi phí bảo dưỡng định kỳ chỉ bằng 10–20% chi phí thay thế bánh răng hoặc lò xo bị vỡ do môi trường khô dầu gây ra.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ===== QUY TRÌNH ===== -->
        <div class="mt-section" style="padding-top: 0;">
            <h2 class="mt-section-title">Quy Trình Bảo Dưỡng Chuyên Nghiệp</h2>
            <p class="mt-section-subtitle">Mỗi bước thực hiện theo chuẩn kỹ thuật đồng hồ Thụy Sỹ — đảm bảo bộ máy của bạn được phục hồi hoàn toàn.</p>

            <div class="mt-process">
                <div class="mt-step">
                    <div class="mt-step-num">1</div>
                    <h4>Kiểm Tra Tổng Quát</h4>
                    <p>Đánh giá tình trạng bên ngoài, đo sai số Timegrapher và lập phiếu kiểm tra trước khi tiến hành bảo dưỡng.</p>
                </div>
                <div class="mt-step">
                    <div class="mt-step-num">2</div>
                    <h4>Tháo Máy Hoàn Toàn</h4>
                    <p>Tháo từng bộ phận theo thứ tự chuẩn, chụp ảnh ghi nhận để đảm bảo lắp lại đúng vị trí ban đầu.</p>
                </div>
                <div class="mt-step">
                    <div class="mt-step-num">3</div>
                    <h4>Vệ Sinh Siêu Âm</h4>
                    <p>Toàn bộ linh kiện được làm sạch bằng máy sóng siêu âm nhiều tần số, loại bỏ dầu cũ và bụi bẩn triệt để.</p>
                </div>
                <div class="mt-step">
                    <div class="mt-step-num">4</div>
                    <h4>Tra Dầu &amp; Lắp Ráp</h4>
                    <p>Tra đúng chủng loại dầu Moebius vào từng điểm bôi trơn, lắp lại bộ máy theo trình tự chính xác.</p>
                </div>
                <div class="mt-step">
                    <div class="mt-step-num">5</div>
                    <h4>Hiệu Chỉnh &amp; Kiểm Tra</h4>
                    <p>Đo lại sai số Timegrapher sau bảo dưỡng, kiểm tra chống nước và bàn giao kèm phiếu bảo hành chi tiết.</p>
                </div>
            </div>
        </div>

        <!-- ===== BOOKING FORM ===== -->
        <div class="mt-section" style="padding-top: 0;">
            <div class="mt-booking-wrap" id="mt-booking-form">
                <div class="mt-booking-info">
                    <h3>Đặt Lịch Bảo Dưỡng</h3>
                    <p>Để lại thông tin, chuyên viên LUXORA sẽ liên hệ tư vấn gói bảo dưỡng phù hợp và báo giá chính xác cho chiếc đồng hồ của bạn.</p>
                    <ul class="mt-booking-checklist">
                        <li><i class="fa-solid fa-check"></i> Hỗ trợ nhận và trả đồng hồ tận nơi</li>
                        <li><i class="fa-solid fa-check"></i> Chụp ảnh kiểm tra trước &amp; sau bảo dưỡng</li>
                        <li><i class="fa-solid fa-check"></i> Thông báo tiến độ xuyên suốt quá trình</li>
                        <li><i class="fa-solid fa-check"></i> Bảo hành dịch vụ 12 – 24 tháng</li>
                    </ul>
                </div>
                <div class="mt-form">
                    <div class="mt-form-header">
                        <h4>Gửi yêu cầu dịch vụ</h4>
                        <p>Chúng tôi sẽ phản hồi trong vòng 30 phút (giờ hành chính)</p>
                    </div>
                    <form action="#" method="POST" onsubmit="alert('Cảm ơn bạn đã đặt lịch! Đội ngũ LUXORA sẽ liên hệ xác nhận ngay.'); return false;">
                        <div class="mt-form-row">
                            <div class="mt-form-group">
                                <label>Họ và tên *</label>
                                <input type="text" class="mt-form-control" placeholder="Nhập họ và tên..." required>
                            </div>
                            <div class="mt-form-group">
                                <label>Số điện thoại *</label>
                                <input type="tel" class="mt-form-control" placeholder="Nhập số điện thoại..." required>
                            </div>
                        </div>
                        <div class="mt-form-row">
                            <div class="mt-form-group">
                                <label>Thương hiệu / Mẫu đồng hồ</label>
                                <input type="text" class="mt-form-control" placeholder="Vd: Seiko Presage, Longines...">
                            </div>
                            <div class="mt-form-group">
                                <label>Loại máy</label>
                                <select class="mt-form-control">
                                    <option value="">-- Chọn loại máy --</option>
                                    <option>Đồng hồ cơ tự động (Automatic)</option>
                                    <option>Đồng hồ cơ lên tay (Manual wind)</option>
                                    <option>Đồng hồ quartz (pin)</option>
                                    <option>Đồng hồ Chronograph</option>
                                    <option>Đồng hồ vintage / đồ cổ</option>
                                    <option>Không chắc, cần tư vấn</option>
                                </select>
                            </div>
                        </div>
                        <div class="mt-form-group">
                            <label>Gói bảo dưỡng mong muốn</label>
                            <select class="mt-form-control">
                                <option value="">-- Chọn gói --</option>
                                <option>Bảo dưỡng nhẹ (450.000₫)</option>
                                <option>Bảo dưỡng toàn phần (980.000₫)</option>
                                <option>Đại tu &amp; phục hồi (2.200.000₫)</option>
                                <option>Tư vấn thêm trước khi chọn</option>
                            </select>
                        </div>
                        <div class="mt-form-group">
                            <label>Mô tả triệu chứng / tình trạng</label>
                            <textarea class="mt-form-control" rows="3" placeholder="Vd: chạy chậm, dừng không rõ nguyên nhân, lên dây khó, kim giờ bị lệch..."></textarea>
                        </div>
                        <button type="submit" class="mt-submit-btn">
                            <i class="fa-solid fa-oil-can"></i>
                            ĐĂNG KÝ BẢO DƯỠNG NGAY
                        </button>
                    </form>
                </div>
            </div>
        </div>

    </div><!-- /.mt-container -->
</div><!-- /.mt-page -->