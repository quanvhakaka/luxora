<?php
$pageTitle = 'Thay pin & Chăm sóc - LUXORA';
?>
<style>
  .care-shell{width:min(1240px,calc(100% - 40px));margin:26px auto 0;display:grid;gap:18px}
  .care-hero{border-radius:28px;overflow:hidden;border:1px solid #d7e5f2;background:
    radial-gradient(1000px 520px at 20% 20%, rgba(20,90,141,.32), transparent 55%),
    radial-gradient(860px 460px at 86% 20%, rgba(15, 170, 156, .26), transparent 55%),
    linear-gradient(135deg, #0c1620, #0d2a3e);color:#fff;box-shadow:0 26px 60px rgba(9,18,28,.22)}
  .care-hero-inner{padding:34px 28px;display:grid;gap:12px}
  .care-kicker{display:inline-flex;gap:10px;align-items:center;font-weight:900;letter-spacing:.18em;text-transform:uppercase;font-size:12px;color:rgba(255,255,255,.8)}
  .care-kicker i{color:#6ddad1}
  .care-hero h1{margin:0;font-size:clamp(26px,3vw,42px);line-height:1.15}
  .care-hero p{margin:0;max-width:900px;line-height:1.85;color:rgba(255,255,255,.82)}
  .care-bullets{display:flex;gap:10px;flex-wrap:wrap;margin-top:6px}
  .care-pill{display:inline-flex;align-items:center;gap:10px;padding:10px 12px;border-radius:999px;background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.18);color:#fff;font-weight:900;font-size:12px}
  .care-pill i{color:#6ddad1}

  .care-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px}
  .care-card{background:#fff;border:1px solid #e6eef7;border-radius:24px;padding:18px;box-shadow:0 18px 44px rgba(9,18,28,.06)}
  .care-card h2{margin:0 0 6px;font-size:18px;text-transform:uppercase;letter-spacing:.08em}
  .care-card p{margin:0;color:#5a6a78;line-height:1.85}
  .tier-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px;margin-top:12px}
  .tier{border:1px solid #e6eef7;border-radius:22px;padding:16px;background:linear-gradient(180deg,#ffffff,#fbfdff)}
  .tier-top{display:flex;justify-content:space-between;align-items:flex-end;gap:12px}
  .tier-top h3{margin:0;font-size:13px;text-transform:uppercase;letter-spacing:.12em;color:#5a6a78}
  .tier-price{font-size:22px;font-weight:1000;color:#0d2a3e}
  .tier-desc{margin-top:8px;font-size:12px;color:#6a7a88;line-height:1.7}

  .addr{background:#fff;border:1px solid #e6eef7;border-radius:24px;padding:18px;box-shadow:0 18px 44px rgba(9,18,28,.06)}
  .addr h2{margin:0 0 12px;font-size:18px;text-transform:uppercase;letter-spacing:.08em}
  .addr-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px}
  .addr-col h3{margin:0 0 8px;color:#0d2a3e;font-size:14px}
  .addr-col ul{margin:0;padding-left:18px;color:#5a6a78;line-height:1.9}
  .addr-note{margin-top:12px;padding:12px 14px;border-radius:18px;background:#eff8ff;border:1px solid #d7e5f2;color:#4f6474;line-height:1.8;font-size:13px}

  .care-services{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:12px}
  .care-service{background:#fff;border:1px solid #e6eef7;border-radius:18px;padding:14px;text-decoration:none;color:#0d2a3e;display:flex;gap:12px;align-items:center}
  .care-service i{width:40px;height:40px;border-radius:14px;display:flex;align-items:center;justify-content:center;background:#eff8ff;border:1px solid #d7e5f2;color:#145a8d}
  .care-service strong{display:block;font-size:13px}
  .care-service span{display:block;font-size:12px;color:#6a7a88;line-height:1.5}

  @media (max-width:1100px){.tier-grid{grid-template-columns:1fr}.addr-grid{grid-template-columns:1fr}.care-services{grid-template-columns:repeat(2,minmax(0,1fr))}}
  @media (max-width:700px){.care-shell{width:min(1240px,calc(100% - 24px))}.care-hero-inner{padding:22px 16px}}
</style>

<section class="care-shell">
  <header class="care-hero">
    <div class="care-hero-inner">
      <div class="care-kicker"><i class="fa-solid fa-bolt"></i> Chăm sóc nhanh tại showroom</div>
      <h1>Thay pin, lau dầu, thay mặt kính</h1>
      <p>Bảng giá tham khảo cho các dịch vụ “làm ngay – nhận nhanh”. Với đồng hồ mua nơi khác, LUXORA vẫn nhận kiểm tra tình trạng trước khi thay thế.</p>
      <div class="care-bullets">
        <div class="care-pill"><i class="fa-solid fa-stopwatch"></i> Kiểm tra nhanh</div>
        <div class="care-pill"><i class="fa-solid fa-shield"></i> Niêm phong & vệ sinh</div>
        <div class="care-pill"><i class="fa-solid fa-droplet"></i> Bảo dưỡng theo tình trạng</div>
      </div>
    </div>
  </header>

  <section class="care-card" id="battery">
    <h2>Bảng giá thay pin</h2>
    <p>Giá phụ thuộc loại máy, độ kín nước và kích thước nắp đáy. Bao gồm kiểm tra hoạt động và vệ sinh cơ bản sau khi thay pin.</p>
    <div class="tier-grid">
      <article class="tier"><div class="tier-top"><h3>Level A</h3><div class="tier-price">200k – 300k</div></div><div class="tier-desc">Dòng phổ thông, thay nhanh.</div></article>
      <article class="tier"><div class="tier-top"><h3>Level B</h3><div class="tier-price">250k – 500k</div></div><div class="tier-desc">Dòng trung cấp, cần căn chỉnh kỹ.</div></article>
      <article class="tier"><div class="tier-top"><h3>Level C</h3><div class="tier-price">350k – 500k</div></div><div class="tier-desc">Dòng Swiss/Japan cao cấp.</div></article>
      <article class="tier"><div class="tier-top"><h3>Level D</h3><div class="tier-price">500k – 1tr</div></div><div class="tier-desc">Dòng premium, yêu cầu thao tác tỉ mỉ.</div></article>
    </div>
  </section>

  <section class="care-card" id="oil">
    <h2>Lau dầu & bảo dưỡng</h2>
    <p>Gợi ý khi đồng hồ chạy sai giờ, kẹt lịch, vào nước hoặc dùng lâu ngày. Thời gian xử lý tuỳ tình trạng (thường 3–10 ngày).</p>
  </section>

  <section class="care-card" id="glass">
    <h2>Thay mặt kính</h2>
    <p>Hỗ trợ Mineral/Hardlex/Sapphire tuỳ dòng. Có kiểm tra ron và tư vấn chống nước sau khi thay (tuỳ gói).</p>
  </section>

  <section class="addr" id="stores">
    <h2>Địa chỉ thay pin gần bạn</h2>
    <div class="addr-grid">
      <div class="addr-col">
        <h3>TP.HCM</h3>
        <ul>
          <li>Showroom LUXORA Quận 1 – Nam Kỳ Khởi Nghĩa, P.Bến Nghé</li>
          <li>Showroom LUXORA Tân Bình – Cộng Hoà, P.4</li>
          <li>Showroom LUXORA Thủ Đức – Võ Văn Ngân, P.Bình Thọ</li>
        </ul>
      </div>
      <div class="addr-col">
        <h3>Hà Nội</h3>
        <ul>
          <li>Showroom LUXORA Nam Từ Liêm – Tố Hữu</li>
          <li>Showroom LUXORA Cầu Giấy – Trần Duy Hưng</li>
          <li>Showroom LUXORA Đống Đa – Xã Đàn</li>
        </ul>
      </div>
      <div class="addr-col">
        <h3>Đà Nẵng</h3>
        <ul>
          <li>Showroom LUXORA Hải Châu – Bạch Đằng</li>
          <li>Showroom LUXORA Thanh Khê – Điện Biên Phủ</li>
        </ul>
      </div>
      <div class="addr-col">
        <h3>Hải Phòng</h3>
        <ul>
          <li>Showroom LUXORA Lê Chân – Tô Hiệu</li>
          <li>Showroom LUXORA Ngô Quyền – Lạch Tray</li>
        </ul>
      </div>
    </div>
    <div class="addr-note">
      Các địa chỉ trên là gợi ý để bạn điền thông tin showroom của LUXORA. Nếu bạn muốn, mình có thể đưa chúng vào database để quản lý động (thêm/sửa từ admin).
    </div>
  </section>

  <nav class="care-services" aria-label="Dịch vụ khác">
    <a class="care-service" href="?ctrl=page&act=serviceRepair"><i class="fa-solid fa-screwdriver-wrench"></i><div><strong>Sửa chữa</strong><span>Báo giá theo tình trạng</span></div></a>
    <a class="care-service" href="?ctrl=page&act=serviceRepair#polish"><i class="fa-solid fa-wand-magic-sparkles"></i><div><strong>Đánh bóng</strong><span>Làm mới vỏ & dây</span></div></a>
    <a class="care-service" href="?ctrl=page&act=serviceRepair#strap"><i class="fa-solid fa-link"></i><div><strong>Thay dây</strong><span>Chọn size & chất liệu</span></div></a>
    <a class="care-service" href="?ctrl=page&act=contact"><i class="fa-solid fa-headset"></i><div><strong>Đặt lịch</strong><span>Nhắn trước để xử lý nhanh</span></div></a>
    <a class="care-service" href="?ctrl=product&act=list&type=accessory"><i class="fa-solid fa-bag-shopping"></i><div><strong>Phụ kiện</strong><span>Dây da, hộp, khoá dây</span></div></a>
  </nav>
</section>

