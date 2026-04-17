<style>
.admin-page{display:grid;gap:20px}.page-header{display:flex;justify-content:space-between;align-items:flex-start;gap:16px;flex-wrap:wrap}.page-title h1{font-size:32px;margin-bottom:8px}.page-title p{color:#6c675c}.data-card{background:rgba(255,255,255,.95);border:1px solid #eadfce;border-radius:22px;overflow:hidden;box-shadow:0 16px 36px rgba(24,20,14,.06)}.data-table{width:100%;border-collapse:collapse}.data-table th,.data-table td{padding:16px 18px;text-align:left;border-bottom:1px solid #f0e8db;vertical-align:middle}.data-table th{font-size:12px;text-transform:uppercase;letter-spacing:1px;color:#776f62;background:#faf7f2}.data-table tbody tr:hover{background:#fcfaf7}.rating-cell{display:flex;align-items:center;gap:12px}.rating-stars{display:flex;gap:2px}.rating-star{color:#fbbf24;font-size:16px}.rating-star.empty{color:#e5e7eb}.rating-content{flex:1}.rating-text{font-weight:700;margin-bottom:4px;color:#1f2937}.rating-meta{font-size:12px;color:#6b7280}.product-info{display:flex;align-items:center;gap:10px}.product-image{width:48px;height:48px;border-radius:10px;object-fit:cover;background:#f3efe8;border:1px solid #e7ddcf}.product-name{font-weight:700;color:#1f2937}.user-info{display:flex;align-items:center;gap:10px}.user-avatar{width:32px;height:32px;border-radius:50%;object-fit:cover;background:#f3efe8;border:1px solid #e7ddcf}.user-name{font-weight:700;color:#1f2937}.rating-score{display:inline-flex;align-items:center;gap:4px;padding:4px 8px;background:#fef3c7;border-radius:12px;font-weight:700;color:#92400e;font-size:14px}.action-btn{display:inline-flex;align-items:center;justify-content:center;width:36px;height:36px;border-radius:10px;background:#f3efe8;border:1px solid #e7ddcf;color:#6b7280;text-decoration:none;font-size:14px;transition:all .2s}.action-btn:hover{background:#e7ddcf;color:#1f2937}.empty-row{text-align:center;padding:40px;color:#9b9286}
</style>

<div class="admin-page">
    <div class="page-header">
        <div class="page-title">
            <h1>Quan ly danh gia</h1>
            <p>Xem va quan ly tat ca danh gia san pham cua khach hang.</p>
        </div>
    </div>

    <div class="data-card">
        <table class="data-table">
            <thead>
                <tr>
                    <th>San pham</th>
                    <th>Khach hang</th>
                    <th>Danh gia</th>
                    <th>Noi dung</th>
                    <th>Ngay danh gia</th>
                    <th>Thao tac</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($ratings)): ?>
                    <?php foreach ($ratings as $rating): ?>
                        <tr>
                            <td>
                                <div class="product-info">
                                    <img src="public/img/<?= htmlspecialchars($rating['hinh_anh_san_pham'] ?? 'default.jpg') ?>" alt="<?= htmlspecialchars($rating['ten_san_pham'] ?? '') ?>" class="product-image">
                                    <div class="product-name"><?= htmlspecialchars($rating['ten_san_pham'] ?? 'Unknown') ?></div>
                                </div>
                            </td>
                            <td>
                                <div class="user-info">
                                    <?php if (!empty($rating['hinh_anh_user']) && file_exists('public/img/' . $rating['hinh_anh_user'])): ?>
                                        <img src="public/img/<?= htmlspecialchars($rating['hinh_anh_user']) ?>" alt="<?= htmlspecialchars($rating['ten_nguoi_dung'] ?? '') ?>" class="user-avatar">
                                    <?php else: ?>
                                        <div class="user-avatar" style="background: linear-gradient(135deg, #1f2937, #b89663); color: white; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 14px;">
                                            <?= strtoupper(substr($rating['ten_nguoi_dung'] ?? 'U', 0, 1)) ?>
                                        </div>
                                    <?php endif; ?>
                                    <div class="user-name"><?= htmlspecialchars($rating['ten_nguoi_dung'] ?? 'Unknown') ?></div>
                                </div>
                            </td>
                            <td>
                                <div class="rating-score">
                                    <?php for($i = 1; $i <= 5; $i++): ?>
                                        <?php if($i <= $rating['diem_danh_gia']): ?>
                                            <i class="fa-solid fa-star rating-star"></i>
                                        <?php else: ?>
                                            <i class="fa-regular fa-star rating-star empty"></i>
                                        <?php endif; ?>
                                    <?php endfor; ?>
                                    <span><?= (int)$rating['diem_danh_gia'] ?>/5</span>
                                </div>
                            </td>
                            <td>
                                <div class="rating-content">
                                    <div class="rating-text">
                                        <?= !empty($rating['noi_dung_danh_gia']) ? htmlspecialchars($rating['noi_dung_danh_gia']) : '<em style="color: #9b9286;">Khong co noi dung</em>' ?>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="rating-meta">
                                    <?= date('d/m/Y H:i', strtotime($rating['ngay_tao'])) ?>
                                </div>
                            </td>
                            <td>
                                <div class="actions">
                                    <a href="?ctrl=admin&act=deleteRating&id=<?= $rating['id'] ?>" class="action-btn" title="Xoa" onclick="return confirm('Ban co chac chan muon xoa danh gia nay?')">
                                        <i class="fa-solid fa-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="6" class="empty-row">Chua co danh gia nao.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
