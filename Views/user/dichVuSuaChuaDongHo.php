<?php include_once './Views/user/layout/header.php'; ?>

<section class="service-page">
    <div class="service-hero">
        <div class="hero-content">
            <h1>Dịch Vụ Sửa Chữa Đồng Hồ</h1>
            <p>Chuyên nghiệp, uy tín, bảo hành dài hạn cho mọi loại đồng hồ</p>
        </div>
    </div>

    <div class="service-container">
        <div class="service-content">
            <div class="service-intro">
                <h2>Dịch Vụ Sửa Chữa Chuyên Nghiệp</h2>
                <p>Tại LUXORA, chúng tôi cung cấp dịch vụ sửa chữa đồng hồ chuyên nghiệp với đội ngũ kỹ thuật viên lành nghề, có nhiều năm kinh nghiệm trong ngành. Chúng tôi cam kết mang lại sự hài lòng tuyệt đối cho khách hàng.</p>
            </div>

            <div class="service-features">
                <div class="feature-grid">
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fa-solid fa-wrench"></i>
                        </div>
                        <h3>Sửa Chữa Đa Dạng</h3>
                        <p>Sửa chữa mọi loại đồng hồ: cơ, quartz, automatic, chronograph</p>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fa-solid fa-shield-halved"></i>
                        </div>
                        <h3>Bảo Hành Dài Hạn</h3>
                        <p>Bảo hành từ 6-24 tháng cho mọi dịch vụ sửa chữa</p>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fa-solid fa-clock"></i>
                        </div>
                        <h3>Nhanh Chóng</h3>
                        <p>Thời gian sửa chữa nhanh, không để khách hàng chờ đợi lâu</p>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fa-solid fa-gem"></i>
                        </div>
                        <h3>Linh Kiện Chính Hãng</h3>
                        <p>Sử dụng 100% linh kiện chính hãng, đảm bảo chất lượng</p>
                    </div>
                </div>
            </div>

            <div class="service-process">
                <h2>Quy Trình Sửa Chữa</h2>
                <div class="process-steps">
                    <div class="step">
                        <div class="step-number">1</div>
                        <h3>Tiếp Nhận</h3>
                        <p>Nhận đồng hồ và kiểm tra sơ bộ</p>
                    </div>
                    <div class="step">
                        <div class="step-number">2</div>
                        <h3>Chẩn Đoán</h3>
                        <p>Kiểm tra chi tiết và báo giá cho khách hàng</p>
                    </div>
                    <div class="step">
                        <div class="step-number">3</div>
                        <h3>Sửa Chữa</h3>
                        <p>Tiến hành sửa chữa với kỹ thuật cao</p>
                    </div>
                    <div class="step">
                        <div class="step-number">4</div>
                        <h3>Kiểm Tra</h3>
                        <p>Kiểm tra lại chất lượng trước khi trả cho khách</p>
                    </div>
                    <div class="step">
                        <div class="step-number">5</div>
                        <h3>Bàn Giao</h3>
                        <p>Trả đồng hồ và giấy bảo hành cho khách hàng</p>
                    </div>
                </div>
            </div>

            <div class="service-contact">
                <h2>Liên Hệ Tư Vấn</h2>
                <p>Nếu bạn có nhu cầu sửa chữa đồng hồ, hãy liên hệ ngay với chúng tôi để được tư vấn miễn phí!</p>
                <div class="contact-info">
                    <div class="contact-item">
                        <i class="fa-solid fa-phone"></i>
                        <span>Hotline: 1900 1234</span>
                    </div>
                    <div class="contact-item">
                        <i class="fa-solid fa-envelope"></i>
                        <span>Email: suachua@luxora.vn</span>
                    </div>
                    <div class="contact-item">
                        <i class="fa-solid fa-location-dot"></i>
                        <span>Địa chỉ: 123 Nguyễn Huệ, Q.1, TP.HCM</span>
                    </div>
                </div>
                <a href="?ctrl=page&act=contact" class="cta-button">Liên hệ ngay</a>
            </div>
        </div>
    </div>
</section>

<style>
.service-page {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

.service-hero {
    background: linear-gradient(135deg, #1a1a1a, #333);
    color: white;
    padding: 80px 0;
    text-align: center;
    border-radius: 20px;
    margin: 40px 0;
}

.service-hero h1 {
    font-size: 48px;
    margin-bottom: 20px;
    font-weight: 700;
}

.service-hero p {
    font-size: 20px;
    opacity: 0.9;
    max-width: 600px;
    margin: 0 auto;
}

.service-container {
    background: white;
    border-radius: 20px;
    padding: 60px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    margin-bottom: 40px;
}

.service-intro {
    text-align: center;
    margin-bottom: 60px;
}

.service-intro h2 {
    font-size: 36px;
    margin-bottom: 20px;
    color: #1a1a1a;
}

.service-intro p {
    font-size: 18px;
    line-height: 1.6;
    color: #666;
    max-width: 800px;
    margin: 0 auto;
}

.feature-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 40px;
    margin-bottom: 60px;
}

.feature-item {
    text-align: center;
    padding: 30px;
    border-radius: 15px;
    background: #f8f9fa;
    transition: transform 0.3s ease;
}

.feature-item:hover {
    transform: translateY(-5px);
}

.feature-icon {
    width: 80px;
    height: 80px;
    background: #b13f25;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
}

.feature-icon i {
    font-size: 32px;
    color: white;
}

.feature-item h3 {
    font-size: 20px;
    margin-bottom: 15px;
    color: #1a1a1a;
}

.feature-item p {
    color: #666;
    line-height: 1.5;
}

.process-steps {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 30px;
    margin-bottom: 60px;
}

.step {
    text-align: center;
    position: relative;
}

.step-number {
    width: 60px;
    height: 60px;
    background: #b13f25;
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    font-weight: bold;
    margin: 0 auto 20px;
}

.step h3 {
    font-size: 18px;
    margin-bottom: 10px;
    color: #1a1a1a;
}

.step p {
    color: #666;
    line-height: 1.5;
}

.service-contact {
    text-align: center;
    background: #f8f9fa;
    padding: 40px;
    border-radius: 15px;
}

.service-contact h2 {
    font-size: 32px;
    margin-bottom: 20px;
    color: #1a1a1a;
}

.service-contact p {
    font-size: 18px;
    margin-bottom: 30px;
    color: #666;
}

.contact-info {
    display: flex;
    justify-content: center;
    gap: 40px;
    margin-bottom: 30px;
    flex-wrap: wrap;
}

.contact-item {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 16px;
    color: #1a1a1a;
}

.contact-item i {
    color: #b13f25;
    font-size: 20px;
}

.cta-button {
    display: inline-block;
    background: #b13f25;
    color: white;
    padding: 15px 40px;
    text-decoration: none;
    border-radius: 30px;
    font-weight: 600;
    font-size: 16px;
    transition: background 0.3s ease;
}

.cta-button:hover {
    background: #8b2f1c;
}

@media (max-width: 768px) {
    .service-hero h1 {
        font-size: 32px;
    }
    
    .service-container {
        padding: 30px 20px;
    }
    
    .contact-info {
        flex-direction: column;
        gap: 20px;
    }
}
</style>

<?php include_once './Views/user/layout/footer.php'; ?>
