<style>
.detail{display:grid;gap:18px;max-width:1200px}.head{display:flex;justify-content:space-between;align-items:flex-end;gap:12px;flex-wrap:wrap}.head h1{margin:0;font-size:30px}.meta{color:#6b7280;font-size:13px}.card{background:#fff;border:1px solid #eadfce;border-radius:22px;padding:22px;box-shadow:0 16px 36px rgba(24,20,14,.06)}.grid{display:grid;grid-template-columns:1fr 1fr;gap:16px}.product{display:flex;gap:18px;align-items:flex-start}.product img{width:140px;height:140px;border-radius:22px;object-fit:cover;border:1px solid #eadfce;background:#f7f1e7}.pill{display:inline-flex;padding:8px 12px;border-radius:999px;background:#f7f1e7;color:#6a583a;font-weight:800;font-size:12px}.btns{display:flex;gap:10px;flex-wrap:wrap}.btn{padding:12px 16px;border-radius:14px;border:none;text-decoration:none;font-weight:800;cursor:pointer}.btn-primary{background:#111;color:#fff}.btn-light{background:#f3eee7;color:#111}.table{width:100%;border-collapse:collapse}.table th,.table td{padding:14px 12px;border-bottom:1px solid #eee;text-align:left;vertical-align:middle}.table th{font-size:12px;text-transform:uppercase;color:#666}.color-dot{width:18px;height:18px;border-radius:50%;display:inline-block;border:2px solid #fff;box-shadow:0 1px 4px rgba(0,0,0,.15);vertical-align:middle;margin-right:8px}
</style>

<?php
$img = trim((string)($product['hinh_anh'] ?? ''));
?>

<div class="detail">
  <div class="head">
    <div>
      <h1>Chi tiet san pham</h1>
      <div class="meta">ID: <?= (int)($product['id'] ?? 0) ?></div>
    </div>
    <div class="btns">
      <a class="btn btn-light" href="?ctrl=admin&act=products">Quay lai</a>
      <a class="btn btn-primary" href="?ctrl=admin&act=updateProduct&id=<?= (int)($product['id'] ?? 0) ?>">Sua san pham</a>
    </div>
  </div>

  <div class="card product">
    <img src="<?= $img !== '' ? ('public/img/' . htmlspecialchars($img)) : 'public/img/noimage.svg' ?>" alt="">
    <div>
      <h2 style="margin:0 0 10px;"><?= htmlspecialchars($product['ten_san_pham'] ?? '') ?></h2>
      <div style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:10px;">
        <span class="pill">Trang thai: <?= htmlspecialchars($product['trang_thai'] ?? '') ?></span>
        <span class="pill">Danh muc ID: <?= (int)($product['danh_muc_id'] ?? 0) ?></span>
        <span class="pill">Tao: <?= !empty($product['created_at']) ? date('d/m/Y', strtotime($product['created_at'])) : '' ?></span>
      </div>
      <div style="color:#374151;line-height:1.85;white-space:pre-wrap;"><?= htmlspecialchars($product['mo_ta'] ?? '') ?></div>
    </div>
  </div>

  <div class="grid">
    <div class="card">
      <h2 style="margin:0 0 12px;">Bien the (gia / ton kho)</h2>
      <table class="table">
        <thead>
          <tr>
            <th>Kich co</th>
            <th>Gia</th>
            <th>Gia giam</th>
            <th>Ton</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($variants)): ?>
            <tr><td colspan="4" style="padding:18px;color:#6b7280;">Chua co bien the.</td></tr>
          <?php else: ?>
            <?php foreach ($variants as $v): ?>
              <tr>
                <td><?= htmlspecialchars($v['kich_co'] ?? '') ?></td>
                <td><?= number_format((float)($v['gia'] ?? 0), 0, ',', '.') ?> đ</td>
                <td><?= number_format((float)($v['gia_giam'] ?? 0), 0, ',', '.') ?> đ</td>
                <td><?= (int)($v['so_luong_ton'] ?? 0) ?></td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <div class="card">
      <h2 style="margin:0 0 12px;">Mau sac</h2>
      <table class="table">
        <thead>
          <tr>
            <th>Mau</th>
            <th>Ma mau</th>
            <th>Anh mau</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($colors)): ?>
            <tr><td colspan="3" style="padding:18px;color:#6b7280;">Chua co mau sac.</td></tr>
          <?php else: ?>
            <?php foreach ($colors as $c): ?>
              <?php $cm = trim((string)($c['ma_mau'] ?? '')); $ci = trim((string)($c['hinh_anh_mau'] ?? '')); ?>
              <tr>
                <td>
                  <?php if ($cm !== ''): ?><span class="color-dot" style="background:<?= htmlspecialchars($cm) ?>"></span><?php endif; ?>
                  <?= htmlspecialchars($c['ten_mau'] ?? '') ?>
                </td>
                <td><?= htmlspecialchars($cm) ?></td>
                <td><?= $ci !== '' ? htmlspecialchars($ci) : '-' ?></td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

