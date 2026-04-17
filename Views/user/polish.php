<style>
/* =============================================
   POLISH PAGE SPECIFIC STYLES
   ============================================= */
.polish-page {
    background-color: var(--lux-surface-soft);
    padding-bottom: 60px;
    font-family: inherit;
}

/* ---------- HERO ---------- */
.pl-hero {
    position: relative;
    min-height: 440px;
    background: linear-gradient(135deg, #1a1f2e 0%, #0d1117 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    overflow: hidden;
}
.pl-hero::after {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0; bottom: 0;
    background:
        radial-gradient(ellipse at top left,  rgba(181,141,65,.22) 0%, transparent 60%),
        radial-gradient(ellipse at bottom right, rgba(100,160,220,.12) 0%, transparent 55%);
    pointer-events: none;
}
.pl-hero::before {
    content: '';
    position: absolute;
    right: -80px; top: -80px;
    width: 380px; height: 380px;
    background: radial-gradient(circle, rgba(181,141,65,.08) 0%, transparent 70%);
    border-radius: 50%;
}
.pl-hero-shimmer {
    position: absolute;
    inset: 0;
    background: linear-gradient(105deg, transparent 40%, rgba(255,255,255,.04) 50%, transparent 60%);
    background-size: 200% 100%;
    animation: pl-shimmer 4s ease-in-out infinite;
    pointer-events: none;
}
@keyframes pl-shimmer {
    0%   { background-position: -200% 0; }
    100% { background-position:  200% 0; }
}
.pl-hero-content {
    position: relative;
    z-index: 2;
    color: #fff;
    max-width: 780px;
    padding: 20px;
    animation: pl-fadeIn 0.9s ease-out;
}
@keyframes pl-fadeIn {
    from { opacity: 0; transform: translateY(28px); }
    to   { opacity: 1; transform: translateY(0); }
}
.pl-hero-kicker {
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
.pl-hero-kicker::before,
.pl-hero-kicker::after {
    content: '';
    display: inline-block;
    width: 28px; height: 1px;
    background: var(--lux-gold-soft);
    opacity: .6;
}
.pl-hero-title {
    font-size: 48px;
    font-weight: 400;
    line-height: 1.22;
    margin-bottom: 22px;
    font-family: "Georgia", serif;
}
.pl-hero-title em {
    font-style: italic;
    color: var(--lux-gold-soft);
}
.pl-hero-desc {
    font-size: 16px;
    color: rgba(255,255,255,.82);
    line-height: 1.85;
    max-width: 640px;
    margin: 0 auto;
}

/* ---------- CONTAINER ---------- */
.pl-container {
    max-width: 1240px;
    margin: 0 auto;
    padding: 0 24px;
}

/* ---------- FEATURE CARDS ---------- */
.pl-features {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(270px, 1fr));
    gap: 28px;
    margin-top: -64px;
    position: relative;
    z-index: 10;
}
.pl-feature-card {
    background: #fff;
    border-radius: 22px;
    padding: 40px 30px;
    text-align: center;
    box-shadow: 0 20px 56px rgba(20,22,40,.10);
    border: 1px solid rgba(231,221,207,.5);
    transition: transform .35s ease, box-shadow .35s ease;
    position: relative;
    overflow: hidden;
}
.pl-feature-card::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 3px;
    background: linear-gradient(90deg, var(--lux-gold), #e8c97a, var(--lux-gold));
    background-size: 200%;
    animation: pl-goldShine 3s linear infinite;
}
@keyframes pl-goldShine {
    0%   { background-position: -200% 0; }
    100% { background-position:  200% 0; }
}
.pl-feature-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 30px 70px rgba(20,22,40,.14);
}
.pl-feature-icon {
    width: 72px; height: 72px;
    background: linear-gradient(135deg, #fbf7f1, #ede4d3);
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
.pl-feature-card:hover .pl-feature-icon {
    transform: rotate(10deg) scale(1.08);
}
.pl-feature-card h3 {
    font-size: 19px;
    color: var(--lux-text);
    margin-bottom: 12px;
    font-weight: 600;
}
.pl-feature-card p {
    color: var(--lux-muted);
    font-size: 14.5px;
    line-height: 1.7;
}

/* ---------- SECTION WRAPPER ---------- */
.pl-section {
    padding: 90px 0;
}
.pl-section-title {
    text-align: center;
    font-size: 36px;
    font-weight: 500;
    margin-bottom: 16px;
    font-family: "Georgia", serif;
    color: var(--lux-dark);
}
.pl-section-subtitle {
    text-align: center;
    color: var(--lux-muted);
    font-size: 15.5px;
    margin-bottom: 60px;
    max-width: 620px;
    margin-left: auto;
    margin-right: auto;
    line-height: 1.7;
}

/* ---------- PROCESS ---------- */
.pl-process {
    display: flex;
    justify-content: space-between;
    gap: 16px;
    position: relative;
}
.pl-process::before {
    content: '';
    position: absolute;
    top: 38px;
    left: 8%; right: 8%;
    height: 2px;
    background: linear-gradient(90deg, transparent, var(--lux-gold-soft), transparent);
    z-index: 1;
}
.pl-step {
    flex: 1;
    text-align: center;
    position: relative;
    z-index: 2;
}
.pl-step-num {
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
.pl-step h4 {
    font-size: 17px;
    margin-bottom: 10px;
    color: var(--lux-text);
    font-weight: 600;
}
.pl-step p {
    font-size: 13.5px;
    color: var(--lux-muted);
    line-height: 1.75;
    padding: 0 8px;
}

/* ---------- BEFORE / AFTER ---------- */
.pl-showcase {
    background: linear-gradient(135deg, #1a1f2e 0%, #0f131a 100%);
    border-radius: 28px;
    padding: 72px 60px;
    text-align: center;
    position: relative;
    overflow: hidden;
}
.pl-showcase::before {
    content: '';
    position: absolute;
    inset: 0;
    background: radial-gradient(ellipse at center, rgba(181,141,65,.12) 0%, transparent 60%);
    pointer-events: none;
}
.pl-showcase h2 {
    font-size: 34px;
    font-family: "Georgia", serif;
    color: #fff;
    margin-bottom: 14px;
    position: relative;
    z-index: 1;
}
.pl-showcase > p {
    font-size: 15.5px;
    color: rgba(255,255,255,.70);
    margin-bottom: 48px;
    max-width: 560px;
    margin-left: auto;
    margin-right: auto;
    line-height: 1.7;
    position: relative;
    z-index: 1;
}
.pl-ba-grid {
    display: grid;
    grid-template-columns: 1fr auto 1fr;
    gap: 24px;
    align-items: center;
    max-width: 820px;
    margin: 0 auto;
    position: relative;
    z-index: 1;
}
.pl-ba-card {
    background: rgba(255,255,255,.04);
    border: 1px solid rgba(255,255,255,.10);
    border-radius: 18px;
    padding: 36px 28px;
    text-align: center;
    backdrop-filter: blur(8px);
}
.pl-ba-icon {
    font-size: 52px;
    margin-bottom: 18px;
    display: block;
}
.pl-ba-label {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 2.5px;
    color: rgba(255,255,255,.45);
    margin-bottom: 8px;
}
.pl-ba-card h4 {
    font-size: 18px;
    color: #fff;
    margin-bottom: 8px;
    font-weight: 600;
}
.pl-ba-card p {
    font-size: 13.5px;
    color: rgba(255,255,255,.55);
    margin-bottom: 0;
    line-height: 1.6;
}
.pl-ba-arrow {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 52px; height: 52px;
    background: var(--lux-gold);
    border-radius: 50%;
    color: #fff;
    font-size: 22px;
    box-shadow: 0 8px 24px rgba(181,141,65,.40);
    flex-shrink: 0;
    animation: pl-pulse 2.4s ease-in-out infinite;
}
@keyframes pl-pulse {
    0%,100% { transform: scale(1);    box-shadow: 0  8px 24px rgba(181,141,65,.40); }
    50%      { transform: scale(1.08); box-shadow: 0 12px 32px rgba(181,141,65,.55); }
}

/* ---------- SERVICE TIERS ---------- */
.pl-tiers {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
}
.pl-tier-card {
    background: #fff;
    border-radius: 20px;
    padding: 40px 32px;
    border: 1.5px solid rgba(231,221,207,.6);
    box-shadow: 0 10px 30px rgba(30,24,18,.07);
    transition: transform .3s ease, box-shadow .3s ease;
    position: relative;
    overflow: hidden;
}
.pl-tier-card.featured {
    border-color: var(--lux-gold);
    box-shadow: 0 16px 48px rgba(181,141,65,.18);
}
.pl-tier-card.featured::before {
    content: 'Phổ biến nhất';
    position: absolute;
    top: 18px; right: -28px;
    background: var(--lux-gold);
    color: #fff;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 1px;
    text-transform: uppercase;
    padding: 5px 40px;
    transform: rotate(45deg);
}
.pl-tier-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 20px 50px rgba(30,24,18,.12);
}
.pl-tier-badge {
    display: inline-block;
    font-size: 11.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    color: var(--lux-gold);
    background: linear-gradient(135deg, #fbf7f1, #ede4d3);
    padding: 5px 14px;
    border-radius: 20px;
    margin-bottom: 18px;
}
.pl-tier-card h3 {
    font-size: 22px;
    font-family: "Georgia", serif;
    color: var(--lux-dark);
    margin-bottom: 6px;
    font-weight: 500;
}
.pl-tier-price {
    font-size: 30px;
    font-weight: 700;
    color: var(--lux-gold);
    margin-bottom: 6px;
}
.pl-tier-price span {
    font-size: 14px;
    color: var(--lux-muted);
    font-weight: 400;
}
.pl-tier-desc {
    font-size: 14px;
    color: var(--lux-muted);
    margin-bottom: 26px;
    line-height: 1.6;
}
.pl-tier-divider {
    height: 1px;
    background: rgba(231,221,207,.6);
    margin-bottom: 22px;
}
.pl-tier-features {
    list-style: none;
    padding: 0; margin: 0;
}
.pl-tier-features li {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    font-size: 14px;
    color: var(--lux-text);
    margin-bottom: 13px;
}
.pl-tier-features li i {
    color: var(--lux-gold);
    font-size: 15px;
    margin-top: 1px;
    flex-shrink: 0;
}
.pl-tier-features li.cross i   { color: #ccc; }
.pl-tier-features li.cross span {
    color: var(--lux-muted);
    text-decoration: line-through;
    text-decoration-color: #ccc;
}
.pl-tier-btn {
    display: block;
    width: 100%;
    margin-top: 26px;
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
.pl-tier-btn:hover,
.pl-tier-card.featured .pl-tier-btn {
    background: var(--lux-gold);
    color: #fff;
}
.pl-tier-card.featured .pl-tier-btn:hover {
    background: #a37c35;
    border-color: #a37c35;
}

/* ---------- BOOKING FORM ---------- */
.pl-booking-wrap {
    background: #fff;
    border-radius: 24px;
    box-shadow: 0 24px 64px rgba(32,24,16,.08);
    display: grid;
    grid-template-columns: 1.1fr 1fr;
    overflow: hidden;
    border: 1px solid rgba(231,221,207,.4);
}
.pl-booking-info {
    background:
        linear-gradient(135deg, rgba(26,20,14,.88), rgba(14,11,8,.96)),
        url('./public/img/banner_dongho.png') center/cover;
    padding: 70px 50px;
    color: #fff;
    display: flex;
    flex-direction: column;
    justify-content: center;
}
.pl-booking-info h3 {
    font-size: 32px;
    font-family: "Georgia", serif;
    margin-bottom: 16px;
    font-weight: 400;
}
.pl-booking-info > p {
    font-size: 15.5px;
    color: rgba(255,255,255,.82);
    line-height: 1.75;
    margin-bottom: 32px;
}
.pl-booking-checklist {
    list-style: none;
    padding: 0; margin: 0;
}
.pl-booking-checklist li {
    display: flex;
    align-items: flex-start;
    gap: 14px;
    margin-bottom: 18px;
    font-size: 14.5px;
    line-height: 1.5;
    color: rgba(255,255,255,.88);
}
.pl-booking-checklist li i {
    color: var(--lux-gold-soft);
    font-size: 17px;
    margin-top: 2px;
}
.pl-form {
    padding: 60px 50px;
}
.pl-form-header {
    margin-bottom: 28px;
}
.pl-form-header h4 {
    font-size: 23px;
    color: var(--lux-text);
    margin-bottom: 8px;
    font-weight: 600;
}
.pl-form-header p {
    color: var(--lux-muted);
    font-size: 14px;
}
.pl-form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
}
.pl-form-group {
    margin-bottom: 20px;
}
.pl-form-group label {
    display: block;
    font-size: 13.5px;
    font-weight: 600;
    margin-bottom: 9px;
    color: var(--lux-text);
}
.pl-form-control {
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
.pl-form-control:focus {
    border-color: var(--lux-gold);
    background: #fff;
    box-shadow: 0 0 0 4px rgba(181,141,65,.10);
}
.pl-submit-btn {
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
.pl-submit-btn:hover {
    background: linear-gradient(135deg, #a37c35, #9a6e28);
    transform: translateY(-2px);
    box-shadow: 0 12px 28px rgba(181,141,65,.30);
}

/* ---------- RESPONSIVE ---------- */
@media (max-width: 1024px) {
    .pl-tiers { grid-template-columns: 1fr; max-width: 520px; margin: 0 auto; }
    .pl-booking-wrap { grid-template-columns: 1fr; }
    .pl-booking-info { padding: 50px 36px; }
    .pl-form { padding: 44px 36px; }
}
@media (max-width: 768px) {
    .pl-hero-title { font-size: 34px; }
    .pl-process { flex-direction: column; gap: 36px; }
    .pl-process::before { display: none; }
    .pl-showcase { padding: 52px 28px; }
    .pl-ba-grid { grid-template-columns: 1fr; gap: 16px; }
    .pl-ba-arrow { width: 40px; height: 40px; font-size: 18px; transform: rotate(90deg); }
    .pl-form-row { grid-template-columns: 1fr; }
    .pl-showcase h2 { font-size: 26px; }
}
</style>

<div class="polish-page">

    <!-- ===== HERO ===== -->
    <div class="pl-hero">
        <div class="pl-hero-shimmer"></div>
        <div class="pl-hero-content">
            <span class="pl-hero-kicker">Dịch vụ cao cấp LUXORA</span>
            <h1 class="pl-hero-title">Đánh Bóng &amp; Phục Hồi<br><em>Vẻ Đẹp Nguyên Bản</em></h1>
            <p class="pl-hero-desc">Phục hồi ánh kim hoàn hảo cho vỏ và dây đồng hồ của bạn. Từ trầy xước nhỏ đến xỉn màu theo thời gian, dịch vụ đánh bóng chuyên nghiệp của LUXORA mang lại vẻ đẹp như mới xuất xưởng.</p>
        </div>
    </div>

    <div class="pl-container">

        <!-- ===== FEATURE CARDS ===== -->
        <div class="pl-features">
            <div class="pl-feature-card">
                <div class="pl-feature-icon"><i class="fa-solid fa-wand-magic-sparkles"></i></div>
                <h3>Công Nghệ Đánh Bóng Micro</h3>
                <p>Sử dụng bột đánh bóng nano và thiết bị chuyên dụng giúp loại bỏ vết xước cực nhỏ mà không làm mất đi các cạnh hoàn thiện của vỏ đồng hồ.</p>
            </div>
            <div class="pl-feature-card">
                <div class="pl-feature-icon"><i class="fa-solid fa-gem"></i></div>
                <h3>Phục Hồi Bề Mặt Nguyên Bản</h3>
                <p>Kỹ thuật viên xác định chính xác loại hoàn thiện — bóng gương, xước matte hay brushed — và phục hồi từng vùng đúng tiêu chuẩn gốc của nhà sản xuất.</p>
            </div>
            <div class="pl-feature-card">
                <div class="pl-feature-icon"><i class="fa-solid fa-shield-halved"></i></div>
                <h3>Bảo Vệ Chống Xước Lâu Dài</h3>
                <p>Lớp phủ nano bảo vệ được áp dụng sau đánh bóng giúp bề mặt đồng hồ kháng xước, kháng bụi và duy trì ánh sáng lâu hơn đáng kể.</p>
            </div>
            <div class="pl-feature-card">
                <div class="pl-feature-icon"><i class="fa-solid fa-droplet"></i></div>
                <h3>Kiểm Tra Chống Nước Sau Dịch Vụ</h3>
                <p>Mọi đồng hồ sau khi đánh bóng đều được kiểm tra lại độ chống nước bằng máy đo áp suất chuyên dụng trước khi bàn giao cho khách hàng.</p>
            </div>
        </div>

        <!-- ===== QUY TRÌNH ===== -->
        <div class="pl-section">
            <h2 class="pl-section-title">Quy Trình Đánh Bóng Chuyên Nghiệp</h2>
            <p class="pl-section-subtitle">Mỗi chiếc đồng hồ được xử lý cẩn thận theo từng bước — từ kiểm tra ban đầu đến khâu bàn giao cuối cùng.</p>

            <div class="pl-process">
                <div class="pl-step">
                    <div class="pl-step-num">1</div>
                    <h4>Kiểm Tra &amp; Tháo Dây</h4>
                    <p>Đánh giá mức độ xước, loại hoàn thiện bề mặt (bóng/matte/brushed) và tháo dây ra khỏi vỏ để xử lý từng phần riêng biệt.</p>
                </div>
                <div class="pl-step">
                    <div class="pl-step-num">2</div>
                    <h4>Vệ Sinh Siêu Âm</h4>
                    <p>Làm sạch toàn bộ vỏ và dây bằng máy sóng siêu âm để loại bỏ bụi bẩn, dầu mỡ tích tụ trong các kẽ hở tinh vi nhất.</p>
                </div>
                <div class="pl-step">
                    <div class="pl-step-num">3</div>
                    <h4>Đánh Bóng Máy</h4>
                    <p>Sử dụng máy đánh bóng với tốc độ và áp lực kiểm soát, kết hợp đĩa mài chuyên dụng để phục hồi bề mặt từng vùng chính xác.</p>
                </div>
                <div class="pl-step">
                    <div class="pl-step-num">4</div>
                    <h4>Hoàn Thiện Thủ Công</h4>
                    <p>Kỹ thuật viên hoàn thiện bằng tay các chi tiết nhỏ, góc cạnh — nơi máy móc không thể tiếp cận đủ chính xác để phục hồi.</p>
                </div>
                <div class="pl-step">
                    <div class="pl-step-num">5</div>
                    <h4>Kiểm Tra &amp; Bàn Giao</h4>
                    <p>Kiểm tra chống nước, lắp dây lại, chụp ảnh trước/sau và bàn giao cùng tem bảo hành dịch vụ 6 tháng từ LUXORA.</p>
                </div>
            </div>
        </div>

        <!-- ===== BEFORE / AFTER ===== -->
        <div class="pl-showcase">
            <h2>Trước &amp; Sau Đánh Bóng</h2>
            <p>Sự khác biệt rõ rệt ngay từ lần đầu tiên nhìn vào — bề mặt đồng hồ được phục hồi hoàn toàn như thuở ban đầu.</p>
            <div class="pl-ba-grid">
                <div class="pl-ba-card">
                    <span class="pl-ba-icon">🪨</span>
                    <div class="pl-ba-label">Trước khi đánh bóng</div>
                    <h4>Bề mặt xỉn, nhiều vết xước</h4>
                    <p>Vỏ và dây bị trầy xước theo thời gian, mất đi ánh kim ban đầu, bề mặt xuất hiện các vết mờ rõ ràng khắp nơi.</p>
                </div>
                <div class="pl-ba-arrow">
                    <i class="fa-solid fa-arrow-right"></i>
                </div>
                <div class="pl-ba-card" style="border-color: rgba(181,141,65,0.35);">
                    <span class="pl-ba-icon">✨</span>
                    <div class="pl-ba-label" style="color: var(--lux-gold-soft);">Sau khi đánh bóng</div>
                    <h4>Ánh kim hoàn hảo như mới</h4>
                    <p>Bề mặt được phục hồi hoàn toàn, loại bỏ mọi vết xước, ánh sáng phản chiếu rực rỡ đúng chuẩn xuất xưởng.</p>
                </div>
            </div>
        </div>

        <!-- ===== BẢNG GIÁ DỊCH VỤ ===== -->
        <div class="pl-section">
            <h2 class="pl-section-title">Các Gói Dịch Vụ</h2>
            <p class="pl-section-subtitle">Lựa chọn gói phù hợp với nhu cầu và mức độ hao mòn của đồng hồ. Giá chỉ mang tính tham khảo — báo giá chính xác sau khi kiểm tra thực tế.</p>

            <div class="pl-tiers">
                <!-- GÓI CƠ BẢN -->
                <div class="pl-tier-card">
                    <div class="pl-tier-badge">Cơ bản</div>
                    <h3>Đánh Bóng Nhanh</h3>
                    <div class="pl-tier-price">150.000₫ <span>/ lần</span></div>
                    <p class="pl-tier-desc">Phù hợp với đồng hồ ít xước, chỉ cần làm mới bề mặt nhanh chóng trong ngày.</p>
                    <div class="pl-tier-divider"></div>
                    <ul class="pl-tier-features">
                        <li><i class="fa-solid fa-check"></i><span>Vệ sinh bên ngoài</span></li>
                        <li><i class="fa-solid fa-check"></i><span>Đánh bóng vỏ máy</span></li>
                        <li><i class="fa-solid fa-check"></i><span>Làm sạch dây (không đánh bóng)</span></li>
                        <li class="cross"><i class="fa-solid fa-xmark"></i><span>Đánh bóng dây đồng hồ</span></li>
                        <li class="cross"><i class="fa-solid fa-xmark"></i><span>Phủ nano chống xước</span></li>
                        <li class="cross"><i class="fa-solid fa-xmark"></i><span>Kiểm tra áp suất chống nước</span></li>
                    </ul>
                    <button class="pl-tier-btn" onclick="document.getElementById('pl-booking-form').scrollIntoView({behavior:'smooth'})">Đặt Lịch Ngay</button>
                </div>

                <!-- GÓI TOÀN PHẦN (FEATURED) -->
                <div class="pl-tier-card featured">
                    <div class="pl-tier-badge">Khuyên dùng</div>
                    <h3>Đánh Bóng Toàn Phần</h3>
                    <div class="pl-tier-price">380.000₫ <span>/ lần</span></div>
                    <p class="pl-tier-desc">Phục hồi hoàn chỉnh cả vỏ và dây — phù hợp với đa số nhu cầu khách hàng.</p>
                    <div class="pl-tier-divider"></div>
                    <ul class="pl-tier-features">
                        <li><i class="fa-solid fa-check"></i><span>Vệ sinh siêu âm toàn bộ</span></li>
                        <li><i class="fa-solid fa-check"></i><span>Đánh bóng vỏ chuyên sâu</span></li>
                        <li><i class="fa-solid fa-check"></i><span>Đánh bóng dây đồng hồ</span></li>
                        <li><i class="fa-solid fa-check"></i><span>Phủ nano chống xước</span></li>
                        <li><i class="fa-solid fa-check"></i><span>Kiểm tra áp suất chống nước</span></li>
                        <li class="cross"><i class="fa-solid fa-xmark"></i><span>Tra dầu &amp; bảo dưỡng bộ máy</span></li>
                    </ul>
                    <button class="pl-tier-btn" onclick="document.getElementById('pl-booking-form').scrollIntoView({behavior:'smooth'})">Đặt Lịch Ngay</button>
                </div>

                <!-- GÓI CAO CẤP -->
                <div class="pl-tier-card">
                    <div class="pl-tier-badge">Cao cấp</div>
                    <h3>Phục Hồi Toàn Diện</h3>
                    <div class="pl-tier-price">690.000₫ <span>/ lần</span></div>
                    <p class="pl-tier-desc">Dành cho đồng hồ cao cấp, trầy xước nặng hoặc cần phục hồi hoàn toàn như xuất xưởng.</p>
                    <div class="pl-tier-divider"></div>
                    <ul class="pl-tier-features">
                        <li><i class="fa-solid fa-check"></i><span>Vệ sinh siêu âm chuyên sâu</span></li>
                        <li><i class="fa-solid fa-check"></i><span>Đánh bóng vỏ &amp; dây cao cấp</span></li>
                        <li><i class="fa-solid fa-check"></i><span>Phục hồi bề mặt brushed/matte</span></li>
                        <li><i class="fa-solid fa-check"></i><span>Phủ nano chống xước lâu dài</span></li>
                        <li><i class="fa-solid fa-check"></i><span>Kiểm tra áp suất chống nước</span></li>
                        <li><i class="fa-solid fa-check"></i><span>Tra dầu &amp; bảo dưỡng bộ máy</span></li>
                    </ul>
                    <button class="pl-tier-btn" onclick="document.getElementById('pl-booking-form').scrollIntoView({behavior:'smooth'})">Đặt Lịch Ngay</button>
                </div>
            </div>
        </div>

        <!-- ===== BOOKING FORM ===== -->
        <div class="pl-section" style="padding-top: 0;">
            <div class="pl-booking-wrap" id="pl-booking-form">
                <div class="pl-booking-info">
                    <h3>Đặt Lịch Đánh Bóng</h3>
                    <p>Điền thông tin để đội ngũ LUXORA tư vấn và báo giá chính xác theo tình trạng thực tế của đồng hồ bạn.</p>
                    <ul class="pl-booking-checklist">
                        <li><i class="fa-solid fa-check"></i> Hỗ trợ nhận và trả đồng hồ tận nơi</li>
                        <li><i class="fa-solid fa-check"></i> Chụp ảnh trước - sau và gửi cho khách</li>
                        <li><i class="fa-solid fa-check"></i> Thời gian hoàn thành từ 1 - 3 ngày làm việc</li>
                        <li><i class="fa-solid fa-check"></i> Bảo hành dịch vụ 6 tháng</li>
                    </ul>
                </div>
                <div class="pl-form">
                    <div class="pl-form-header">
                        <h4>Gửi yêu cầu dịch vụ</h4>
                        <p>Chúng tôi sẽ phản hồi trong vòng 30 phút (giờ hành chính)</p>
                    </div>
                    <form action="#" method="POST" onsubmit="alert('Cảm ơn bạn đã đặt lịch! Đội ngũ LUXORA sẽ liên hệ xác nhận ngay.'); return false;">
                        <div class="pl-form-row">
                            <div class="pl-form-group">
                                <label>Họ và tên *</label>
                                <input type="text" class="pl-form-control" placeholder="Nhập họ và tên..." required>
                            </div>
                            <div class="pl-form-group">
                                <label>Số điện thoại *</label>
                                <input type="tel" class="pl-form-control" placeholder="Nhập số điện thoại..." required>
                            </div>
                        </div>
                        <div class="pl-form-row">
                            <div class="pl-form-group">
                                <label>Thương hiệu đồng hồ</label>
                                <input type="text" class="pl-form-control" placeholder="Vd: Seiko, Casio, Tissot...">
                            </div>
                            <div class="pl-form-group">
                                <label>Gói dịch vụ</label>
                                <select class="pl-form-control">
                                    <option value="">-- Chọn gói --</option>
                                    <option>Đánh bóng nhanh (150.000₫)</option>
                                    <option>Đánh bóng toàn phần (380.000₫)</option>
                                    <option>Phục hồi toàn diện (690.000₫)</option>
                                    <option>Tư vấn thêm</option>
                                </select>
                            </div>
                        </div>
                        <div class="pl-form-group">
                            <label>Mô tả tình trạng đồng hồ</label>
                            <textarea class="pl-form-control" rows="3" placeholder="Mô tả các vết xước, vùng bị hỏng hoặc yêu cầu đặc biệt..."></textarea>
                        </div>
                        <button type="submit" class="pl-submit-btn">
                            <i class="fa-solid fa-sparkles"></i>
                            ĐĂNG KÝ ĐÁNH BÓNG NGAY
                        </button>
                    </form>
                </div>
            </div>
        </div>

    </div><!-- /.pl-container -->
</div><!-- /.polish-page -->
