<style>
.admin-page{display:grid;gap:20px}.page-header h1{font-size:32px;margin-bottom:8px}.page-header p{color:#6c675c}.data-card{background:rgba(255,255,255,.95);border:1px solid #eadfce;border-radius:22px;overflow:hidden;box-shadow:0 16px 36px rgba(24,20,14,.06)}.data-table{width:100%;border-collapse:collapse}.data-table th,.data-table td{padding:16px 18px;text-align:left;border-bottom:1px solid #f0e8db;vertical-align:top}.data-table th{font-size:12px;text-transform:uppercase;letter-spacing:1px;color:#776f62;background:#faf7f2}.data-table tbody tr:hover{background:#fcfaf7}.chip{display:inline-flex;padding:7px 12px;border-radius:999px;background:#f7f1e7;color:#8a6b2e;font-size:12px;font-weight:700}.comment-text{line-height:1.7;color:#5e5649;max-width:420px}.actions{display:flex;gap:8px}.action-btn{width:36px;height:36px;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;text-decoration:none;background:#f7f1e7;color:#141414}.action-btn:hover{background:#eadcbd}.empty-row{text-align:center;color:#7a7367;padding:28px}
</style>

<div class="admin-page">
    <div class="page-header">
        <h1>Binh luan</h1>
        <p>Quan ly toan bo binh luan va noi dung tu khach hang.</p>
    </div>

    <div class="data-card">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>San pham</th>
                    <th>Nguoi dung</th>
                    <th>Noi dung</th>
                    <th>Ngay tao</th>
                    <th>Hanh dong</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($comments) && is_array($comments)): ?>
                    <?php foreach ($comments as $comment): ?>
                        <tr>
                            <td>#<?= (int)($comment['id'] ?? 0) ?></td>
                            <td><span class="chip"><?= htmlspecialchars($comment['ten_san_pham'] ?? ('#'.$comment['san_pham_id'])) ?></span></td>
                            <td><?= htmlspecialchars($comment['ten_nguoi_dung'] ?? ('#'.$comment['nguoi_dung_id'])) ?></td>
                            <td><div class="comment-text"><?= nl2br(htmlspecialchars($comment['noi_dung'] ?? '')) ?></div></td>
                            <td><?= htmlspecialchars($comment['ngay_tao'] ?? '') ?></td>
                            <td>
                                <div class="actions">
                                    <a class="action-btn" href="?ctrl=admin&act=deleteComment&id=<?= $comment['id'] ?? 0 ?>" onclick="return confirm('Ban co chac chan muon xoa binh luan nay?')" title="Xoa"><i class="fa-solid fa-trash"></i></a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="6" class="empty-row">Chua co binh luan nao.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
