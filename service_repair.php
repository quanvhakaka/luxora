<?php
$pageTitle = 'Bảo hành & Sửa chữa - LUXORA';
?>
<style>
  .svc-shell{width:min(1240px,calc(100% - 40px));margin:26px auto 0;display:grid;gap:18px}
  .svc-hero{border-radius:28px;overflow:hidden;border:1px solid #eadfce;background:
    radial-gradient(1200px 500px at 20% 20%, rgba(138,107,46,.35), transparent 55%),
    radial-gradient(900px 400px at 80% 30%, rgba(139,30,30,.35), transparent 55%),
    linear-gradient(135deg, #121212, #2b2116);color:#fff;box-shadow:0 26px 60px rgba(20,16,12,.18)}
  .svc-hero-inner{padding:34px 28px;display:grid;gap:12px}
  .svc-kicker{display:inline-flex;gap:10px;align-items:center;font-weight:900;letter-spacing:.18em;text-transform:uppercase;font-size:12px;color:rgba(255,255,255,.8)}
  .svc-kicker i{color:#d8b877}
  .svc-hero h1{margin:0;font-size:clamp(26px,3vw,42px);line-height:1.15}
  .svc-hero p{margin:0;max-width:860px;line-height:1.85;color:rgba(255,255,255,.82)}
  .svc-actions{display:flex;gap:12px;flex-wrap:wrap;margin-top:6px}
  .svc-btn{display:inline-flex;align-items:center;justify-content:center;gap:10px;padding:12px 16px;border-radius:14px;font-weight:900;text-decoration:none;border:1px solid transparent}
  .svc-btn.primary{background:#8b1e1e;color:#fff;border-color:#8b1e1e}
  .svc-btn.secondary{background:rgba(255,255,255,.08);color:#fff;border-color:rgba(255,255,255,.18)}
  .svc-btn:hover{transform:translateY(-1px)}

  .svc-tabs{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:12px}
  .svc-tab{background:#fff;border:1px solid #ece1d1;border-radius:18px;padding:14px 14px;box-shadow:0 14px 34px rgba(24,20,14,.06);text-decoration:none;color:#2b2116;display:flex;gap:12px;align-items:center}
  .svc-tab i{width:40px;height:40px;border-radius:14px;display:flex;align-items:center;justify-content:center;background:#faf4ea;border:1px solid #efe1cd;color:#8a6b2e}
  .svc-tab strong{display:block;font-size:13px}
  .svc-tab span{display:block;font-size:12px;color:#6e6658;line-height:1.5}
  .svc-tab:hover{border-color:#d7c5a5}

  .svc-section{background:#fff;border:1px solid #ece1d1;border-radius:24px;padding:18px 18px;box-shadow:0 18px 44px rgba(24,20,14,.06)}
  .svc-section h2{margin:0 0 6px;font-size:18px;text-transform:uppercase;letter-spacing:.08em}
  .svc-section p{margin:0;color:#6e6658;line-height:1.85}

  .svc-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px;margin-top:12px}
  .tier{border:1px solid #ece1d1;border-radius:22px;padding:16px 16px;background:linear-gradient(180deg,#fff,#fffdf9)}
  .tier-head{display:flex;justify-content:space-between;align-items:flex-end;gap:12px}
  .tier-head h3{margin:0;font-size:13px;text-transform:uppercase;letter-spacing:.12em;color:#6b5f4e}
  .tier-price{font-size:20px;font-weight:1000;color:#2b2116}
  .tier-note{margin-top:6px;font-size:12px;color:#7b7264;line-height:1.7}
  .tier-table{margin-top:12px;border-top:1px dashed #eadfce;padding-top:10px;display:grid;gap:9px}
  .tier-row{display:flex;align-items:center;justify-content:space-between;gap:14px;font-size:13px;color:#41372c}
  .tier-row .name{display:flex;align-items:center;gap:10px}
  .tier-row .name i{color:#8b1e1e}
  .tier-row .value{font-weight:900;color:#151515;white-space:nowrap}

  .svc-warranty{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px;margin-top:12px}
  .svc-badge{border-radius:22px;border:1px solid #ece1d1;background:#faf6ef;padding:16px}
  .svc-badge strong{display:block;font-size:26px;color:#8b1e1e;letter-spacing:.02em}
  .svc-badge span{display:block;margin-top:4px;color:#6e6658;line-height:1.7}
  .svc-badge small{display:block;margin-top:10px;color:#7b7264;line-height:1.7}

  .svc-contact{display:grid;grid-template-columns:1.2fr .8fr;gap:14px;align-items:start;margin-top:12px}
  .svc-contact-card{border:1px solid #ece1d1;border-radius:24px;padding:18px;background:#fff}
  .svc-contact-card h3{margin:0 0 10px;font-size:16px}
  .svc-contact-card ul{margin:0;padding-left:18px;color:#6e6658;line-height:1.9}
  .svc-hot{display:grid;gap:10px}
  .svc-hot a{display:flex;align-items:center;justify-content:center;gap:10px;padding:12px 14px;border-radius:14px;text-decoration:none;font-weight:900;border:1px solid #ece1d1;background:#fff;color:#2b2116}
  .svc-hot a.primary{background:#8a6b2e;border-color:#8a6b2e;color:#fff}

  @media (max-width:1100px){.svc-tabs{grid-template-columns:repeat(2,minmax(0,1fr))}.svc-grid{grid-template-columns:1fr}.svc-contact{grid-template-columns:1fr}.svc-warranty{grid-template-columns:1fr}}
  @media (max-width:700px){.svc-shell{width:min(1240px,calc(100% - 24px))}.svc-hero-inner{padding:22px 16px}}
</style>

<section class="svc-shell">
  <header class="svc-hero">
    <div class="svc-hero-inner">
      <div class="svc-kicker"><i class="fa-solid fa-shield-heart"></i> Trung tâm chăm sóc đồng hồ LUXORA</div>
      <h1>Bảo hành & Sửa chữa đồng hồ đeo tay</h1>
      <p>Bảng giá tham khảo cho các dịch vụ phổ biến: thay pin, lau dầu, đánh bóng, thay mặt kính, thay dây. Mỗi đơn sẽ được kiểm tra nhanh trước khi báo giá chính thức để phù hợp tình trạng thực tế.</p>
      <div class="svc-actions">
        <a class="svc-btn primary" href="?ctrl=page&act=contact"><i class="fa-solid fa-headset"></i> Đặt lịch tư vấn</a>
        <a class="svc-btn secondary" href="#price"><i class="fa-solid fa-receipt"></i> Xem bảng giá</a>
      </div>
    </div>
  </header>

  <nav class="svc-tabs" aria-label="Dịch vụ nhanh">
    <a class="svc-tab" href="#pin"><i class="fa-solid fa-battery-full"></i><div><strong>Thay pin</strong><span>Test nhanh, vệ sinh cơ bản</span></div></a>
    <a class="svc-tab" href="#oil"><i class="fa-solid fa-droplet"></i><div><strong>Lau dầu</strong><span>Bảo dưỡng máy, kiểm tra sai số</span></div></a>
    <a class="svc-tab" href="#glass"><i class="fa-regular fa-square"></i><div><strong>Thay mặt kính</strong><span>Mineral / Sapphire tuỳ dòng</span></div></a>
    <a class="svc-tab" href="#polish"><i class="fa-solid fa-wand-magic-sparkles"></i><div><strong>Đánh bóng</strong><span>Làm mới vỏ & dây</span></div></a>
    <a class="svc-tab" href="#strap"><i class="fa-solid fa-link"></i><div><strong>Thay dây</strong><span>Dây da / kim loại / cao su</span></div></a>
  </nav>

  <section id="price" class="svc-section">
    <h2>Bảng giá tham khảo</h2>
    <p>Chia theo level thương hiệu và độ phức tạp. Giá có thể thay đổi theo linh kiện/thời gian xử lý. Bạn có thể mang đồng hồ đến showroom để kiểm tra miễn phí.</p>

    <div class="svc-grid">
      <article class="tier">
        <div class="tier-head"><h3>Level A (Phổ thông)</h3><div class="tier-price">200k – 900k</div></div>
        <div class="tier-note">Áp dụng cho các dòng phổ biến, dễ thay thế linh kiện.</div>
        <div class="tier-table">
          <div id="pin" class="tier-row"><div class="name"><i class="fa-solid fa-battery-full"></i> Thay pin</div><div class="value">200k – 300k</div></div>
          <div id="oil" class="tier-row"><div class="name"><i class="fa-solid fa-droplet"></i> Lau dầu – bảo dưỡng</div><div class="value">400k – 900k</div></div>
          <div id="polish" class="tier-row"><div class="name"><i class="fa-solid fa-wand-magic-sparkles"></i> Đánh bóng</div><div class="value">350k – 650k</div></div>
          <div id="glass" class="tier-row"><div class="name"><i class="fa-regular fa-square"></i> Thay mặt kính</div><div class="value">350k – 700k</div></div>
        </div>
      </article>

      <article class="tier">
        <div class="tier-head"><h3>Level B (Trung cấp)</h3><div class="tier-price">250k – 1.5tr</div></div>
        <div class="tier-note">Dòng có nhiều biến thể, yêu cầu căn chỉnh kỹ hơn.</div>
        <div class="tier-table">
          <div class="tier-row"><div class="name"><i class="fa-solid fa-battery-full"></i> Thay pin</div><div class="value">250k – 500k</div></div>
          <div class="tier-row"><div class="name"><i class="fa-solid fa-droplet"></i> Lau dầu – bảo dưỡng</div><div class="value">600k – 1.5tr</div></div>
          <div class="tier-row"><div class="name"><i class="fa-solid fa-wand-magic-sparkles"></i> Đánh bóng</div><div class="value">450k – 950k</div></div>
          <div class="tier-row"><div class="name"><i class="fa-regular fa-square"></i> Thay mặt kính</div><div class="value">450k – 1.2tr</div></div>
        </div>
      </article>

      <article class="tier">
        <div class="tier-head"><h3>Level C (Cao cấp)</h3><div class="tier-price">300k – 1.7tr</div></div>
        <div class="tier-note">Dòng Swiss/Japan cao cấp, ưu tiên linh kiện chính hãng.</div>
        <div class="tier-table">
          <div class="tier-row"><div class="name"><i class="fa-solid fa-battery-full"></i> Thay pin</div><div class="value">350k – 500k</div></div>
          <div class="tier-row"><div class="name"><i class="fa-solid fa-droplet"></i> Lau dầu – bảo dưỡng</div><div class="value">900k – 1.7tr</div></div>
          <div class="tier-row"><div class="name"><i class="fa-solid fa-wand-magic-sparkles"></i> Đánh bóng</div><div class="value">600k – 1.2tr</div></div>
          <div class="tier-row"><div class="name"><i class="fa-regular fa-square"></i> Thay mặt kính</div><div class="value">600k – 1.4tr</div></div>
        </div>
      </article>

      <article class="tier">
        <div class="tier-head"><h3>Level D (Premium)</h3><div class="tier-price">500k – 5.5tr</div></div>
        <div class="tier-note">Dòng máy phức tạp/đặc biệt, thời gian xử lý lâu hơn.</div>
        <div class="tier-table">
          <div class="tier-row"><div class="name"><i class="fa-solid fa-battery-full"></i> Thay pin</div><div class="value">500k – 1.2tr</div></div>
          <div class="tier-row"><div class="name"><i class="fa-solid fa-droplet"></i> Lau dầu – bảo dưỡng</div><div class="value">1.5tr – 5.5tr</div></div>
          <div class="tier-row"><div class="name"><i class="fa-solid fa-wand-magic-sparkles"></i> Đánh bóng</div><div class="value">900k – 2.5tr</div></div>
          <div class="tier-row"><div class="name"><i class="fa-regular fa-square"></i> Thay mặt kính</div><div class="value">900k – 3.0tr</div></div>
        </div>
      </article>
    </div>

    <div class="svc-warranty">
      <div class="svc-badge">
        <strong>6 tháng</strong>
        <span>Bảo hành dịch vụ</span>
        <small>Áp dụng cho công thay pin/đánh bóng/vệ sinh… tuỳ hạng mục.</small>
      </div>
      <div class="svc-badge">
        <strong>12 tháng</strong>
        <span>Bảo hành linh kiện</span>
        <small>Linh kiện thay thế có thể có thời hạn riêng theo loại & nhà cung cấp.</small>
      </div>
    </div>
  </section>

  <section id="strap" class="svc-section">
    <h2>Thay dây & Phụ kiện</h2>
    <p>Hỗ trợ chọn size lug, tone màu vỏ và nhu cầu sử dụng. Có sẵn dây da, cao su, kim loại và phụ kiện khoá thay thế.</p>
  </section>

  <section class="svc-section">
    <h2>Đặt lịch sửa chữa</h2>
    <p>Nhắn nhu cầu của bạn để LUXORA chuẩn bị dụng cụ/linh kiện trước khi bạn tới.</p>
    <div class="svc-contact">
      <div class="svc-contact-card">
        <h3>Gợi ý khi mang đồng hồ đến</h3>
        <ul>
          <li>Mang theo hộp/phiếu bảo hành (nếu có) để tra cứu nhanh.</li>
          <li>Nêu rõ tình trạng: vào nước, chạy sai giờ, trầy xước, rơi vỡ.</li>
          <li>Với đồng hồ đôi: vui lòng mang cả 2 chiếc để kiểm tra đồng bộ.</li>
        </ul>
      </div>
      <div class="svc-hot">
        <a class="primary" href="?ctrl=page&act=contact"><i class="fa-solid fa-envelope"></i> Mở form liên hệ</a>
        <a href="tel:19006777"><i class="fa-solid fa-phone"></i> Gọi 1900-6777</a>
        <a href="?ctrl=page&act=serviceBattery"><i class="fa-solid fa-battery-full"></i> Xem bảng giá thay pin</a>
      </div>
    </div>
  </section>
</section>

