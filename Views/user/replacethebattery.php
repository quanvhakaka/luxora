<style>
/* Service Page Specific Styles */
.replace-battery-page {
    background-color: var(--lux-surface-soft);
    padding-bottom: 60px;
    font-family: inherit;
}
.rb-hero {
    position: relative;
    min-height: 440px;
    background: linear-gradient(135deg, #2a2219 0%, #15110d 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    overflow: hidden;
}
.rb-hero::after {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0; bottom: 0;
    background: radial-gradient(circle at top right, rgba(181, 141, 65, 0.25) 0%, transparent 65%);
    pointer-events: none;
}
.rb-hero::before {
    content: '';
    position: absolute;
    left: -100px;
    bottom: -100px;
    width: 400px;
    height: 400px;
    background: radial-gradient(circle, rgba(255,255,255,0.03) 10%, transparent 60%);
    border-radius: 50%;
}
.rb-hero-content {
    position: relative;
    z-index: 2;
    color: #fff;
    max-width: 760px;
    padding: 20px;
    animation: fadeIn 1s ease-out;
}
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}
.rb-hero-kicker {
    color: var(--lux-gold-soft);
    font-size: 13px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 2.5px;
    margin-bottom: 18px;
    display: block;
}
.rb-hero-title {
    font-size: 46px;
    font-weight: 400;
    line-height: 1.25;
    margin-bottom: 24px;
    font-family: "Georgia", serif;
}
.rb-hero-desc {
    font-size: 16px;
    color: rgba(255,255,255,0.85);
    line-height: 1.8;
}

.rb-container {
    max-width: 1240px;
    margin: 0 auto;
    padding: 0 24px;
}

/* Features */
.rb-features {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 30px;
    margin-top: -60px;
    position: relative;
    z-index: 10;
}
.rb-feature-card {
    background: #fff;
    border-radius: 20px;
    padding: 38px 30px;
    text-align: center;
    box-shadow: 0 16px 48px rgba(30, 24, 18, 0.08);
    border: 1px solid rgba(231, 221, 207, 0.5);
    transition: transform 0.35s ease, box-shadow 0.35s ease;
}
.rb-feature-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 24px 60px rgba(30, 24, 18, 0.12);
}
.rb-feature-icon {
    width: 68px;
    height: 68px;
    background: linear-gradient(135deg, #fbf7f1, #ede4d3);
    color: var(--lux-gold);
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 26px;
    margin-bottom: 24px;
    box-shadow: inset 0 2px 4px rgba(255,255,255,0.8);
}
.rb-feature-card h3 {
    font-size: 19px;
    color: var(--lux-text);
    margin-bottom: 14px;
    font-weight: 600;
}
.rb-feature-card p {
    color: var(--lux-muted);
    font-size: 15px;
    line-height: 1.65;
}

/* Process Section */
.rb-section {
    padding: 90px 0;
}
.rb-section-title {
    text-align: center;
    font-size: 36px;
    font-weight: 500;
    margin-bottom: 18px;
    font-family: "Georgia", serif;
    color: var(--lux-dark);
}
.rb-section-subtitle {
    text-align: center;
    color: var(--lux-muted);
    font-size: 16px;
    margin-bottom: 60px;
    max-width: 640px;
    margin-left: auto;
    margin-right: auto;
    line-height: 1.6;
}

.rb-process {
    display: flex;
    justify-content: space-between;
    gap: 20px;
    position: relative;
}
.rb-process::before {
    content: '';
    position: absolute;
    top: 40px;
    left: 8%;
    right: 8%;
    height: 2px;
    background: linear-gradient(90deg, transparent, var(--lux-gold-soft), transparent);
    z-index: 1;
}
.rb-step {
    flex: 1;
    text-align: center;
    position: relative;
    z-index: 2;
}
.rb-step-num {
    width: 54px;
    height: 54px;
    background: var(--lux-gold);
    color: #fff;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
    font-weight: 600;
    margin-bottom: 24px;
    border: 5px solid var(--lux-surface-soft);
    box-shadow: 0 6px 16px rgba(181, 141, 65, 0.25);
}
.rb-step h4 {
    font-size: 18px;
    margin-bottom: 12px;
    color: var(--lux-text);
    font-weight: 600;
}
.rb-step p {
    font-size: 14px;
    color: var(--lux-muted);
    line-height: 1.7;
    padding: 0 10px;
}

/* Booking Form */
.rb-booking-wrap {
    background: #fff;
    border-radius: 24px;
    box-shadow: 0 24px 64px rgba(32, 24, 16, 0.08);
    display: grid;
    grid-template-columns: 1.1fr 1fr;
    overflow: hidden;
    margin-top: 20px;
    border: 1px solid rgba(231, 221, 207, 0.4);
}
.rb-booking-img {
    background: linear-gradient(135deg, rgba(30,24,18,0.85), rgba(18,14,10,0.95)), url('./public/img/banner_dongho.png') center/cover;
    padding: 70px 50px;
    color: #fff;
    display: flex;
    flex-direction: column;
    justify-content: center;
}
.rb-booking-img h3 {
    font-size: 32px;
    font-family: "Georgia", serif;
    margin-bottom: 20px;
    font-weight: 400;
}
.rb-booking-img p {
    font-size: 16px;
    color: rgba(255,255,255,0.85);
    line-height: 1.7;
    margin-bottom: 36px;
}
.rb-booking-features li {
    display: flex;
    align-items: flex-start;
    gap: 14px;
    margin-bottom: 20px;
    font-size: 15px;
    line-height: 1.5;
}
.rb-booking-features i {
    color: var(--lux-gold-soft);
    font-size: 18px;
    margin-top: 2px;
}
.rb-form {
    padding: 60px 50px;
}
.rb-form-header {
    margin-bottom: 30px;
}
.rb-form-header h4 {
    font-size: 22px;
    color: var(--lux-text);
    margin-bottom: 8px;
}
.rb-form-header p {
    color: var(--lux-muted);
    font-size: 14px;
}
.rb-form-group {
    margin-bottom: 22px;
}
.rb-form-group label {
    display: block;
    font-size: 14px;
    font-weight: 600;
    margin-bottom: 10px;
    color: var(--lux-text);
}
.rb-form-control {
    width: 100%;
    padding: 15px 18px;
    border: 1px solid var(--lux-line);
    border-radius: 12px;
    font-size: 15px;
    outline: none;
    transition: all 0.3s ease;
    font-family: inherit;
    background: #fcfaf7;
}
.rb-form-control:focus {
    border-color: var(--lux-gold);
    background: #fff;
    box-shadow: 0 0 0 4px rgba(181, 141, 65, 0.1);
}
.rb-submit-btn {
    width: 100%;
    padding: 18px;
    background: var(--lux-gold);
    color: #fff;
    border: none;
    border-radius: 12px;
    font-size: 16px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.3s ease;
    margin-top: 10px;
    letter-spacing: 0.5px;
}
.rb-submit-btn:hover {
    background: #a37c35;
    transform: translateY(-2px);
    box-shadow: 0 10px 24px rgba(181, 141, 65, 0.28);
}

@media (max-width: 900px) {
    .rb-booking-wrap {
        grid-template-columns: 1fr;
    }
    .rb-booking-img {
        padding: 50px 30px;
    }
    .rb-form {
        padding: 40px 30px;
    }
}
@media (max-width: 768px) {
    .rb-hero-title { font-size: 34px; }
    .rb-process {
        flex-direction: column;
        gap: 40px;
    }
    .rb-process::before { display: none; }
}
</style>

<div class="replace-battery-page">
    <div class="rb-hero">
        <div class="rb-hero-content">
            <span class="rb-hero-kicker">Dịch vụ chuẩn Thụy Sỹ</span>
            <h1 class="rb-hero-title">Thay Pin Đồng Hồ Chính Hãng</h1>
            <p class="rb-hero-desc">Bảo đảm bộ máy hoạt động bền bỉ, mượt mà với pin chuẩn chính hãng. Quy trình thay thế được thực hiện bởi kỹ thuật viên giàu kinh nghiệm, đạt tiêu chuẩn quốc tế.</p>
        </div>
    </div>

    <div class="rb-container">
        <div class="rb-features">
            <div class="rb-feature-card">
                <div class="rb-feature-icon"><i class="fa-solid fa-battery-full"></i></div>
                <h3>Pin Chính Hãng 100%</h3>
                <p>Pin Renata Thụy Sỹ, Sony Nhật Bản,... tuổi thọ từ 2-4 năm, an toàn tuyệt đối cho bộ máy điện tử.</p>
            </div>
            <div class="rb-feature-card">
                <div class="rb-feature-icon"><i class="fa-solid fa-droplet"></i></div>
                <h3>Bảo Đảm Chống Nước</h3>
                <p>Kiểm tra độ chống nước bằng máy đo áp suất chuyên dụng sau khi tiến hành đóng nắp đáy.</p>
            </div>
            <div class="rb-feature-card">
                <div class="rb-feature-icon"><i class="fa-solid fa-shield-halved"></i></div>
                <h3>Bảo Hành 12 Tháng</h3>
                <p>Chế độ bảo hành 1 đổi 1 trong thời gian 1 năm nếu pin xảy ra lỗi kỹ thuật hoặc hao hụt nhanh.</p>
            </div>
        </div>

        <div class="rb-section">
            <h2 class="rb-section-title">Quy Trình Thay Pin Chuyên Nghiệp</h2>
            <p class="rb-section-subtitle">Chỉn chu từng chi tiết nhỏ nhất để mang lại sự hoàn hảo và an tâm tuyệt đối cho chiếc đồng hồ của bạn.</p>
            
            <div class="rb-process">
                <div class="rb-step">
                    <div class="rb-step-num">1</div>
                    <h4>Kiểm Tra & Vệ Sinh</h4>
                    <p>Đánh giá tình trạng vỏ, ron cao su và vệ sinh bụi bẩn quanh nắp đáy trước khi mở khóa để tránh bụi rơi vào máy.</p>
                </div>
                <div class="rb-step">
                    <div class="rb-step-num">2</div>
                    <h4>Thay Pin Mới</h4>
                    <p>Tiến hành thay thế pin chính hãng tương thích mã máy, kiểm tra xung IC và tụ điện bên trong.</p>
                </div>
                <div class="rb-step">
                    <div class="rb-step-num">3</div>
                    <h4>Bảo Dưỡng Ron</h4>
                    <p>Làm sạch và tra mỡ silicon chuyên dụng vào mút ron cao su nắp đáy, núm vặn để tăng độ bám và chống nước.</p>
                </div>
                <div class="rb-step">
                    <div class="rb-step-num">4</div>
                    <h4>Kiểm Tra Chống Nước</h4>
                    <p>Sử dụng máy nén khí kiểm tra lại khả năng chịu nước theo thông số nhà sản xuất trước khi bàn giao.</p>
                </div>
            </div>
        </div>

        <div class="rb-section">
            <div class="rb-booking-wrap">
                <div class="rb-booking-img">
                    <h3>Đặt Lịch Thay Pin</h3>
                    <p>Để lại thông tin, chuyên viên LUXORA sẽ liên hệ tư vấn báo giá chính xác theo mẫu đồng hồ của bạn.</p>
                    <ul class="rb-booking-features" style="list-style:none; padding:0;">
                        <li><i class="fa-solid fa-check"></i> Hỗ trợ nhận và giao đồng hồ tận nhà</li>
                        <li><i class="fa-solid fa-check"></i> Miễn phí vệ sinh vỏ và dây đeo</li>
                        <li><i class="fa-solid fa-check"></i> Thời gian xử lý nhanh chóng chỉ 15-30 phút</li>
                    </ul>
                </div>
                <div class="rb-form">
                    <div class="rb-form-header">
                        <h4>Gửi yêu cầu dịch vụ</h4>
                        <p>Chúng tôi sẽ phản hồi trong vòng 30 phút (giờ hành chính)</p>
                    </div>
                    <form action="#" method="POST" onsubmit="alert('Cảm ơn bạn đã đặt lịch. Đội ngũ LUXORA sẽ liên hệ ngay!'); return false;">
                        <div class="rb-form-group">
                            <label>Họ và tên *</label>
                            <input type="text" class="rb-form-control" placeholder="Nhập họ và tên..." required>
                        </div>
                        <div class="rb-form-group">
                            <label>Số điện thoại *</label>
                            <input type="tel" class="rb-form-control" placeholder="Nhập số điện thoại..." required>
                        </div>
                        <div class="rb-form-group">
                            <label>Thương hiệu/Mẫu đồng hồ</label>
                            <input type="text" class="rb-form-control" placeholder="Vd: Tissot, Seiko, Casio, Doxa...">
                        </div>
                        <div class="rb-form-group">
                            <label>Ghi chú thêm</label>
                            <textarea class="rb-form-control" rows="3" placeholder="Tình trạng đồng hồ hoặc yêu cầu khác..."></textarea>
                        </div>
                        <button type="submit" class="rb-submit-btn">ĐĂNG KÝ THAY PIN</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
