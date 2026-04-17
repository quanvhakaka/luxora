<style>
.admin-page{display:grid;gap:20px}.page-header{display:flex;justify-content:space-between;align-items:flex-start;gap:16px;flex-wrap:wrap}.page-title h1{font-size:32px;margin-bottom:8px}.page-title p{color:#6c675c}.add-btn{display:inline-flex;align-items:center;gap:8px;padding:12px 18px;border-radius:999px;background:#141414;color:#fff;text-decoration:none;font-weight:700}.data-card{background:rgba(255,255,255,.95);border:1px solid #eadfce;border-radius:22px;overflow:hidden;box-shadow:0 16px 36px rgba(24,20,14,.06)}.data-table{width:100%;border-collapse:collapse}.data-table th,.data-table td{padding:16px 18px;text-align:left;border-bottom:1px solid #f0e8db;vertical-align:middle}.data-table th{font-size:12px;text-transform:uppercase;letter-spacing:1px;color:#776f62;background:#faf7f2}.data-table tbody tr:hover{background:#fcfaf7}.product-cell{display:flex;align-items:center;gap:14px}.product-image{width:64px;height:64px;border-radius:14px;object-fit:cover;background:#f3efe8;border:1px solid #e7ddcf}.product-name{font-weight:700;margin-bottom:4px}.product-code{font-size:12px;color:#857d71}.category-badge,.status-badge{display:inline-flex;padding:7px 12px;border-radius:999px;font-size:12px;font-weight:700}.category-badge{background:#f7f1e7;color:#8a6b2e}.status-badge.active{background:#e8f4ea;color:#1f7a3e}.status-badge.inactive{background:#fdeceb;color:#b33d2e}.variants-colors-info,.variants-list{display:grid;gap:8px}.variant-item{display:flex;justify-content:space-between;gap:12px;padding:8px 10px;background:#faf7f2;border-radius:12px;font-size:12px}.variant-size{color:#6f675b;font-weight:700}.price-old{color:#9b9286;text-decoration:line-through;font-size:11px}.price-new{color:#b13f25;font-weight:800}.price-current{color:#141414;font-weight:800}.color-info{display:flex;align-items:center;flex-wrap:wrap;gap:6px;color:#6f675b;font-size:12px}.color-dot{width:18px;height:18px;border-radius:50%;display:inline-block;border:2px solid #fff;box-shadow:0 1px 4px rgba(0,0,0,.15)}.color-more{font-size:11px;color:#8d8578}.actions{display:flex;gap:8px}.action-btn{width:36px;height:36px;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;text-decoration:none;background:#f7f1e7;color:#141414}.action-btn:hover{background:#eadcbd}.empty-row{text-align:center;color:#7a7367;padding:28px}
</style>

<div class="admin-page">
    <div class="page-header">
        <div class="page-title">
            <h1>San pham</h1>
            <p>Quan ly danh sach san pham, bien the va mau sac trong cua hang LUXORA.</p>
        </div>
        <a href="?ctrl=admin&act=addProduct" class="add-btn">+ Them san pham</a>
    </div>

    <div class="data-card">
        <table class="data-table">
            <thead>
                <tr>
                    <th>San pham</th>
                    <th>Danh muc</th>
                    <th>Bien the / Mau sac</th>
                    <th>Trang thai</th>
                    <th>Gia</th>
                    <th>Thao tac</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($products)): ?>
                    <?php foreach ($products as $p): ?>
                        <tr>
                            <td>
                                <div class="product-cell">
                                    <img src="public/img/<?= htmlspecialchars($p['hinh_anh']) ?>" alt="<?= htmlspecialchars($p['ten_san_pham']) ?>" class="product-image">
                                    <div>
                                        <div class="product-name"><?= htmlspecialchars($p['ten_san_pham']) ?></div>
                                        <div class="product-code">ID: <?= (int)$p['id'] ?></div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="category-badge"><?= htmlspecialchars($p['ten_danh_muc']) ?></span></td>
                            <td>
                                <div class="variants-colors-info">
                                    <div><?= isset($p['so_bien_the']) ? (int)$p['so_bien_the'] : 0 ?> bien the</div>
                                    <div class="color-info">
                                        <span><?= isset($p['so_mau_sac']) ? (int)$p['so_mau_sac'] : 0 ?> mau</span>
                                        <?php if (!empty($p['mau_sac_list']) && is_array($p['mau_sac_list'])): ?>
                                            <?php foreach (array_slice($p['mau_sac_list'], 0, 5) as $color): ?>
                                                <span class="color-dot" style="background-color: <?= htmlspecialchars(!empty($color['ma_mau']) ? $color['ma_mau'] : '#ccc') ?>"></span>
                                            <?php endforeach; ?>
                                            <?php if (count($p['mau_sac_list']) > 5): ?><span class="color-more">+<?= count($p['mau_sac_list']) - 5 ?></span><?php endif; ?>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </td>
                            <td><span class="status-badge <?= strtolower($p['trang_thai']) === 'con hang' ? 'active' : 'inactive' ?>"><?= htmlspecialchars($p['trang_thai']) ?></span></td>
                            <td>
                                <?php if (!empty($p['bien_the_list']) && is_array($p['bien_the_list'])): ?>
                                    <div class="variants-list">
                                        <?php foreach ($p['bien_the_list'] as $variant): ?>
                                            <div class="variant-item">
                                                <span class="variant-size"><?= htmlspecialchars($variant['kich_co'] ?? 'Mac dinh') ?></span>
                                                <span>
                                                    <?php if (!empty($variant['gia_giam']) && $variant['gia_giam'] > 0): ?>
                                                        <span class="price-old"><?= number_format($variant['gia'], 0, ',', '.') ?> đ</span>
                                                        <span class="price-new"><?= number_format($variant['gia_giam'], 0, ',', '.') ?> đ</span>
                                                    <?php else: ?>
                                                        <span class="price-current"><?= number_format($variant['gia'], 0, ',', '.') ?> đ</span>
                                                    <?php endif; ?>
                                                </span>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php else: ?>
                                    <?php if (isset($p['gia_chinh']) && $p['gia_chinh'] > 0): ?>
                                        <span class="price-current"><?= number_format($p['gia_chinh'], 0, ',', '.') ?> đ</span>
                                    <?php elseif (isset($p['gia_min']) && $p['gia_min'] > 0): ?>
                                        <span class="price-current"><?= number_format($p['gia_min'], 0, ',', '.') ?> đ</span>
                                    <?php else: ?>
                                        <span class="price-current">-</span>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="actions">
                                    <a href="?ctrl=admin&act=updateProduct&id=<?= $p['id'] ?>" class="action-btn" title="Sua"><i class="fa-solid fa-pen"></i></a>
                                    <a href="?ctrl=admin&act=deleteProduct&id=<?= $p['id'] ?>" class="action-btn" title="Xoa" onclick="return confirm('Ban co chac chan muon xoa san pham nay?')"><i class="fa-solid fa-trash"></i></a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="6" class="empty-row">Chua co san pham nao.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
