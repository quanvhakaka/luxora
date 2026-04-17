<style>
.admin-page{display:grid;gap:20px}.page-header{display:flex;justify-content:space-between;align-items:flex-start;gap:16px;flex-wrap:wrap}.page-title h1{font-size:32px;margin-bottom:8px}.page-title p{color:#6c675c}.add-btn{display:inline-flex;align-items:center;gap:8px;padding:12px 18px;border-radius:999px;background:#141414;color:#fff;text-decoration:none;font-weight:700}.data-card{background:rgba(255,255,255,.95);border:1px solid #eadfce;border-radius:22px;overflow:hidden;box-shadow:0 16px 36px rgba(24,20,14,.06)}.data-table{width:100%;border-collapse:collapse}.data-table th,.data-table td{padding:16px 18px;text-align:left;border-bottom:1px solid #f0e8db;vertical-align:middle}.data-table th{font-size:12px;text-transform:uppercase;letter-spacing:1px;color:#776f62;background:#faf7f2}.data-table tbody tr:hover{background:#fcfaf7}.discount-code{font-weight:800;color:#8a6b2e}.discount-percent{font-weight:800;color:#b13f25}.status-badge{display:inline-flex;align-items:center;gap:8px;padding:7px 12px;border-radius:999px;font-size:12px;font-weight:700}.status-badge.active{background:#e8f4ea;color:#1f7a3e}.status-badge.inactive{background:#fdeceb;color:#b33d2e}.actions{display:flex;gap:8px}.action-btn{width:36px;height:36px;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;text-decoration:none;background:#f7f1e7;color:#141414}.action-btn:hover{background:#eadcbd}.empty-row{text-align:center;color:#7a7367;padding:28px}
</style>

<div class="admin-page">
    <div class="page-header">
        <div class="page-title">
            <h1>Ma giam gia</h1>
            <p>Quan ly ma giam gia va cac chuong trinh uu dai cua LUXORA.</p>
        </div>
        <a href="?ctrl=admin&act=addDiscount" class="add-btn">+ Them ma giam gia</a>
    </div>

    <div class="data-card">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Ma</th>
                    <th>Giam</th>
                    <th>Bat dau</th>
                    <th>Ket thuc</th>
                    <th>Trang thai</th>
                    <th>So luong</th>
                    <th>Thao tac</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($discounts)): ?>
                    <?php foreach ($discounts as $d): ?>
                        <?php $status = strtolower(trim($d['trang_thai'] ?? '')); $isActive = ($status === 'hoat_dong'); ?>
                        <tr>
                            <td>#<?= (int)$d['id'] ?></td>
                            <td><span class="discount-code"><?= htmlspecialchars($d['ma']) ?></span></td>
                            <td><span class="discount-percent"><?= (int)$d['phan_tram_giam'] ?>%</span></td>
                            <td><?= htmlspecialchars($d['ngay_bat_dau']) ?></td>
                            <td><?= htmlspecialchars($d['ngay_ket_thuc']) ?></td>
                            <td><span class="status-badge <?= $isActive ? 'active' : 'inactive' ?>"><?= $isActive ? 'Hoat dong' : 'Ngung hoat dong' ?></span></td>
                            <td><?= (int)$d['so_luong'] ?></td>
                            <td>
                                <div class="actions">
                                    <a href="?ctrl=admin&act=updateDiscount&id=<?= $d['id'] ?>" class="action-btn" title="Sua"><i class="fa-solid fa-pen"></i></a>
                                    <a href="?ctrl=admin&act=deleteDiscount&id=<?= $d['id'] ?>" class="action-btn" title="Xoa" onclick="return confirm('Ban co chac chan muon xoa ma giam gia nay?')"><i class="fa-solid fa-trash"></i></a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="8" class="empty-row">Chua co ma giam gia nao.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
