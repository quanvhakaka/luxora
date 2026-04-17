<?php
$sections = [
  'best_seller' => [],
  'special_line' => [],
  'swiss_made' => [],
  'collection' => [],
  'chip' => [],
];

try {
  require_once __DIR__ . '/../../Models/BrandHub.php';
  $hub = new BrandHub();
  $sections = array_merge($sections, $hub->getActiveSections(array_keys($sections)));
} catch (Throwable $e) {
  // keep fallback
}

$allBrands = [];
try {
  require_once __DIR__ . '/../../Models/Brand.php';
  $brandModel = new Brand();
  $allBrands = $brandModel->getActiveBrands('all');
} catch (Throwable $e) {
  $allBrands = [];
}

$activeCoupons = [];
try {
  require_once __DIR__ . '/../../Models/Database.php';
  $db = new Database();
  $activeCoupons = $db->query(
    "SELECT ma, phan_tram_giam, ngay_bat_dau, ngay_ket_thuc, so_luong
     FROM ma_giam_gia
     WHERE trang_thai = 1
     ORDER BY ngay_ket_thuc DESC, id DESC
     LIMIT 8"
  );
} catch (Throwable $e) {
  $activeCoupons = [];
}

$activeGifts = [];
try {
  require_once __DIR__ . '/../../Models/Database.php';
  $db = $db ?? new Database();
  $activeGifts = $db->query(
    "SELECT ten_qua_tang, mo_ta, hinh_anh, gia_tri, so_luong
     FROM qua_tang
     WHERE trang_thai = 'dang_ap_dung'
     ORDER BY so_luong DESC, id DESC
     LIMIT 8"
  );
} catch (Throwable $e) {
  $activeGifts = [];
}

$best = $sections['best_seller'] ?? [];
$bestCount = count($best);
$bestMid = (int)ceil($bestCount / 2);
$bestLeft = array_slice($best, 0, $bestMid);
$bestRight = array_slice($best, $bestMid);

function luxora_hub_link($item, $withThumb = true)
{
  $label = trim((string)($item['label'] ?? ''));
  $link = (string)($item['link'] ?? '#');
  $image = trim((string)($item['image'] ?? ''));

  if ($label === '') {
    return;
  }

  $href = htmlspecialchars($link);
  $title = htmlspecialchars($label);

  if ($withThumb && $image !== '') {
    $src = htmlspecialchars("public/img/" . $image);
    echo "<a class=\"brand-hub-link\" href=\"{$href}\"><img src=\"{$src}\" alt=\"{$title}\"><span>{$title}</span></a>";
    return;
  }

  echo "<a class=\"brand-hub-text\" href=\"{$href}\">{$title}</a>";
}

function luxora_brand_link($brandRow)
{
  $name = trim((string)($brandRow['ten'] ?? ''));
  if ($name === '') {
    return '#';
  }

  $type = (string)($brandRow['phan_loai'] ?? 'all');
  $targetType = 'watch';
  if ($type === 'jewelry') {
    $targetType = 'jewelry';
  } elseif ($type === 'accessory') {
    $targetType = 'accessory';
  }

  return '?ctrl=product&act=list&type=' . rawurlencode($targetType) . '&brand=' . rawurlencode($name);
}
?>

<main class="brand-hub">
  <section class="brand-hub-hero">
    <div class="brand-hub-hero-inner">
      <div class="brand-hub-hero-copy">
        <span class="brand-hub-kicker">Thư viện thương hiệu</span>
        <h1>Thương hiệu &amp; Bộ sưu tập</h1>
        <p>Chọn nhanh theo hãng bán chạy, dòng đặc biệt, Swiss Made và bộ sưu tập nổi tiếng. Tất cả dữ liệu lấy trực tiếp từ database để dễ cập nhật.</p>
      </div>
      <a class="brand-hub-hero-cta" href="?ctrl=product&act=list&type=watch">
        <span class="brand-hub-cta-kicker">Khám phá</span>
        <strong>Xem tất cả đồng hồ</strong>
        <span class="brand-hub-cta-sub">Giá và tồn kho hiển thị theo biến thể trong database</span>
      </a>
    </div>
  </section>

  <section class="brand-hub-mega">
    <div class="brand-hub-mega-grid">
      <div class="brand-hub-col">
        <h2>Các hãng bán chạy</h2>
        <?php foreach ($bestLeft as $item) {
          luxora_hub_link($item, true);
        } ?>
      </div>

      <div class="brand-hub-col">
        <h2>Các hãng bán chạy</h2>
        <?php foreach ($bestRight as $item) {
          luxora_hub_link($item, true);
        } ?>
      </div>

      <div class="brand-hub-col">
        <h2>Các dòng đặc biệt</h2>
        <?php foreach (($sections['special_line'] ?? []) as $item) {
          luxora_hub_link($item, true);
        } ?>
      </div>

      <div class="brand-hub-col">
        <h2>Swiss Made (Thụy Sỹ)</h2>
        <?php foreach (($sections['swiss_made'] ?? []) as $item) {
          luxora_hub_link($item, true);
        } ?>
      </div>

      <div class="brand-hub-col">
        <h2>Bộ sưu tập nổi tiếng</h2>
        <?php foreach (($sections['collection'] ?? []) as $item) {
          luxora_hub_link($item, true);
        } ?>
      </div>
    </div>
  </section>

  <section class="brand-hub-chips">
    <div class="brand-hub-section-title">
      <h2>Danh mục gợi ý</h2>
      <p>Chọn nhanh theo chủ đề: phiên bản giới hạn, skeleton, trang sức nổi bật, phụ kiện cao cấp…</p>
    </div>
    <div class="brand-hub-chip-grid">
      <?php foreach (($sections['chip'] ?? []) as $item):
        $label = trim((string)($item['label'] ?? ''));
        $link = (string)($item['link'] ?? '#');
        $icon = trim((string)($item['icon_class'] ?? 'fa-solid fa-tag'));
        if ($label === '') {
          continue;
        }
      ?>
        <a class="brand-hub-chip" href="<?= htmlspecialchars($link) ?>">
          <span class="brand-hub-chip-icon"><i class="<?= htmlspecialchars($icon) ?>"></i></span>
          <span class="brand-hub-chip-text"><?= htmlspecialchars($label) ?></span>
        </a>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="brand-hub-all">
    <div class="brand-hub-section-title">
      <h2>Tất cả thương hiệu</h2>
      <p>Danh sách thương hiệu lấy trực tiếp từ bảng <strong>thuong_hieu</strong> trong database.</p>
    </div>
    <div class="brand-hub-brand-grid">
      <?php if (empty($allBrands)): ?>
        <div class="brand-hub-empty">Chưa có thương hiệu. Hãy import `sql/luxora.sql` hoặc thêm trong admin.</div>
      <?php else: ?>
        <?php foreach ($allBrands as $b):
          $name = trim((string)($b['ten'] ?? ''));
          $country = trim((string)($b['quoc_gia'] ?? ''));
          $logo = trim((string)($b['logo'] ?? ''));
          $href = luxora_brand_link($b);
        ?>
          <a class="brand-hub-brand" href="<?= htmlspecialchars($href) ?>">
            <span class="brand-hub-brand-logo">
              <?php if ($logo !== ''): ?>
                <img src="<?= htmlspecialchars('public/img/' . $logo) ?>" alt="<?= htmlspecialchars($name) ?>">
              <?php else: ?>
                <span class="brand-hub-brand-letter"><?= htmlspecialchars(mb_substr($name, 0, 1)) ?></span>
              <?php endif; ?>
            </span>
            <span class="brand-hub-brand-name"><?= htmlspecialchars($name) ?></span>
            <span class="brand-hub-brand-country"><?= htmlspecialchars($country !== '' ? $country : 'Đang cập nhật') ?></span>
          </a>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </section>

  <section class="brand-hub-promos">
    <div class="brand-hub-section-title">
      <h2>Ưu đãi &amp; Quà tặng</h2>
      <p>Mã giảm giá và quà tặng được lấy từ database để hiển thị đồng bộ cho toàn site.</p>
    </div>

    <div class="brand-hub-promo-grid">
      <div class="brand-hub-promo-card">
        <div class="brand-hub-promo-head">
          <h3>Mã giảm giá</h3>
          <a class="brand-hub-promo-link" href="?ctrl=page&act=home">Xem thêm</a>
        </div>
        <?php if (empty($activeCoupons)): ?>
          <div class="brand-hub-empty">Chưa có mã giảm giá (bảng <strong>ma_giam_gia</strong>).</div>
        <?php else: ?>
          <div class="brand-hub-coupon-list">
            <?php foreach ($activeCoupons as $c):
              $code = (string)($c['ma'] ?? '');
              $pct = (float)($c['phan_tram_giam'] ?? 0);
              $end = (string)($c['ngay_ket_thuc'] ?? '');
              $qty = (int)($c['so_luong'] ?? 0);
            ?>
              <div class="brand-hub-coupon" data-coupon="<?= htmlspecialchars($code) ?>">
                <div>
                  <div class="brand-hub-coupon-code"><?= htmlspecialchars($code) ?></div>
                  <div class="brand-hub-coupon-meta">Giảm <?= (int)$pct ?>% · Còn <?= $qty ?> · HSD: <?= $end ? htmlspecialchars(date('d/m/Y', strtotime($end))) : '—' ?></div>
                </div>
                <button class="brand-hub-copy" type="button" data-copy="<?= htmlspecialchars($code) ?>">Copy</button>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>

      <div class="brand-hub-promo-card">
        <div class="brand-hub-promo-head">
          <h3>Quà tặng</h3>
          <a class="brand-hub-promo-link" href="?ctrl=page&act=home">Xem thêm</a>
        </div>
        <?php if (empty($activeGifts)): ?>
          <div class="brand-hub-empty">Chưa có quà tặng (bảng <strong>qua_tang</strong>).</div>
        <?php else: ?>
          <div class="brand-hub-gift-list">
            <?php foreach ($activeGifts as $g):
              $giftName = (string)($g['ten_qua_tang'] ?? '');
              $giftDesc = (string)($g['mo_ta'] ?? '');
              $giftImg = trim((string)($g['hinh_anh'] ?? ''));
              $giftValue = (float)($g['gia_tri'] ?? 0);
              $giftQty = (int)($g['so_luong'] ?? 0);
            ?>
              <div class="brand-hub-gift">
                <div class="brand-hub-gift-thumb">
                  <img src="<?= $giftImg !== '' ? htmlspecialchars('public/img/' . $giftImg) : 'public/img/noimage.svg' ?>" alt="">
                </div>
                <div class="brand-hub-gift-body">
                  <div class="brand-hub-gift-name"><?= htmlspecialchars($giftName) ?></div>
                  <div class="brand-hub-gift-meta">Giá trị <?= number_format($giftValue, 0, ',', '.') ?> đ · Còn <?= $giftQty ?></div>
                  <?php if (trim($giftDesc) !== ''): ?>
                    <div class="brand-hub-gift-desc"><?= htmlspecialchars($giftDesc) ?></div>
                  <?php endif; ?>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </section>
</main>

<script>
  document.addEventListener('click', function (e) {
    var btn = e.target.closest('[data-copy]');
    if (!btn) return;
    var code = btn.getAttribute('data-copy') || '';
    if (!code) return;
    if (navigator.clipboard && navigator.clipboard.writeText) {
      navigator.clipboard.writeText(code).then(function () {
        btn.textContent = 'Đã copy';
        setTimeout(function () { btn.textContent = 'Copy'; }, 1200);
      });
    }
  });
</script>
