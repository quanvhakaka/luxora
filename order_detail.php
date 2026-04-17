<style>
.detail{display:grid;gap:18px;max-width:1200px}.head{display:flex;justify-content:space-between;align-items:flex-end;gap:12px;flex-wrap:wrap}.head h1{margin:0;font-size:30px}.meta{color:#6b7280;font-size:13px}.card{background:#fff;border:1px solid #eadfce;border-radius:22px;padding:22px;box-shadow:0 16px 36px rgba(24,20,14,.06)}.grid{display:grid;grid-template-columns:1fr 1fr;gap:16px}.row{display:flex;justify-content:space-between;gap:12px;padding:10px 0;border-bottom:1px dashed #eee}.row:last-child{border-bottom:none}.label{color:#6b7280}.value{font-weight:800;color:#111}.table{width:100%;border-collapse:collapse}.table th,.table td{padding:14px 12px;border-bottom:1px solid #eee;text-align:left;vertical-align:middle}.table th{font-size:12px;text-transform:uppercase;color:#666}.item{display:flex;align-items:center;gap:12px}.item img{width:54px;height:54px;border-radius:14px;object-fit:cover;border:1px solid #eadfce;background:#f7f1e7}.actions{display:flex;gap:10px;flex-wrap:wrap}.btn{padding:12px 16px;border-radius:14px;border:none;text-decoration:none;font-weight:800;cursor:pointer}.btn-primary{background:#111;color:#fff}.btn-light{background:#f3eee7;color:#111}.status-pill{display:inline-flex;padding:8px 12px;border-radius:999px;background:#f7f1e7;color:#6a583a;font-weight:800;font-size:12px}
</style>

<?php
$orderId = (int)($order['don_hang_id'] ?? $order['id'] ?? 0);
$status = (string)($order['trang_thai_thanh_toan'] ?? '');
?>

<div class="detail">
  <div class="head">
    <div>
      <h1>Chi tiet don hang #<?= $orderId ?></h1>
      <div class="meta">Ngay tao: <?= !empty($order['ngay_tao']) ? date('d/m/Y H:i', strtotime($order['ngay_tao'])) : '' ?> · Trang thai: <span class="status-pill"><?= htmlspecialchars($status) ?></span></div>
    </div>
    <div class="actions">
      <a class="btn btn-light" href="?ctrl=admin&act=orders">Quay lai</a>
    </div>
  </div>

  <div class="grid">
    <div class="card">
      <h2 style="margin:0 0 10px;">Thong tin khach hang</h2>
      <div class="row"><span class="label">Ho ten</span><span class="value"><?= htmlspecialchars($order['ho_ten'] ?? '') ?></span></div>
      <div class="row"><span class="label">Email</span><span class="value"><?= htmlspecialchars($order['email'] ?? '') ?></span></div>
      <div class="row"><span class="label">So dien thoai</span><span class="value"><?= htmlspecialchars($order['so_dien_thoai'] ?? '') ?></span></div>
      <div class="row"><span class="label">Dia chi</span><span class="value"><?= htmlspecialchars($order['dia_chi'] ?? '') ?></span></div>
    </div>

    <div class="card">
      <h2 style="margin:0 0 10px;">Thanh toan & van chuyen</h2>
      <div class="row"><span class="label">Phuong thuc van chuyen</span><span class="value"><?= htmlspecialchars($order['ten_van_chuyen'] ?? '') ?></span></div>
      <div class="row"><span class="label">Phi van chuyen</span><span class="value"><?= number_format((float)($order['phi_van_chuyen'] ?? 0), 0, ',', '.') ?> đ</span></div>
      <div class="row"><span class="label">Phuong thuc thanh toan</span><span class="value"><?= htmlspecialchars($order['ten_thanh_toan'] ?? '') ?></span></div>
      <div class="row"><span class="label">Ma giam</span><span class="value"><?= htmlspecialchars($order['ma_giam'] ?? '') ?></span></div>
      <div class="row"><span class="label">Tong tien</span><span class="value"><?= number_format((float)($order['tong_tien'] ?? 0), 0, ',', '.') ?> đ</span></div>
    </div>
  </div>

  <div class="card">
    <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;">
      <h2 style="margin:0;">San pham trong don</h2>
      <form method="post" action="?ctrl=admin&act=SubmitUpdateOrderStatus" style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;">
        <input type="hidden" name="id" value="<?= $orderId ?>">
        <select name="trang_thai_thanh_toan" style="padding:10px 12px;border-radius:14px;border:1px solid #ddd;">
          <?php
          $opts = ['Chờ xử lý', 'Đang giao', 'Hoàn thành', 'Đã hủy'];
          foreach ($opts as $opt):
            $selected = $status === $opt ? 'selected' : '';
          ?>
            <option value="<?= htmlspecialchars($opt) ?>" <?= $selected ?>><?= htmlspecialchars($opt) ?></option>
          <?php endforeach; ?>
        </select>
        <button class="btn btn-primary" type="submit">Cap nhat trang thai</button>
      </form>
    </div>
    <div style="margin-top:14px;">
      <table class="table">
        <thead>
          <tr>
            <th>San pham</th>
            <th>So luong</th>
            <th>Gia</th>
            <th>Thanh tien</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($items)): ?>
            <tr><td colspan="4" style="padding:22px;color:#6b7280;">Chua co chi tiet don hang.</td></tr>
          <?php else: ?>
            <?php foreach ($items as $it): ?>
              <?php
                $qty = (int)($it['so_luong'] ?? 0);
                $price = (float)($it['gia'] ?? 0);
                $sub = $qty * $price;
              ?>
              <tr>
                <td>
                  <div class="item">
                    <img src="<?= !empty($it['hinh_anh']) ? ('public/img/' . htmlspecialchars($it['hinh_anh'])) : 'public/img/noimage.svg' ?>" alt="">
                    <div>
                      <strong><?= htmlspecialchars($it['ten_san_pham'] ?? '') ?></strong>
                      <div class="meta">San pham ID: <?= (int)($it['san_pham_id'] ?? 0) ?></div>
                    </div>
                  </div>
                </td>
                <td><?= $qty ?></td>
                <td><?= number_format($price, 0, ',', '.') ?> đ</td>
                <td><strong><?= number_format($sub, 0, ',', '.') ?> đ</strong></td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

