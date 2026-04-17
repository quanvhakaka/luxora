<style>
    .admin-page {
        display: grid;
        gap: 20px;
    }
    
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 16px;
        flex-wrap: wrap;
    }
    
    .page-title h1 {
        font-size: 32px;
        margin-bottom: 8px;
    }
    
    .page-title p {
        color: #6c675c;
    }
    
    .add-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 12px 18px;
        border-radius: 14px;
        background: #141414;
        color: #fff;
        text-decoration: none;
        font-weight: 700;
    }
    
    .data-card {
        background: rgba(255, 255, 255, 0.95);
        border: 1px solid #eadfce;
        border-radius: 22px;
        overflow: hidden;
        box-shadow: 0 16px 36px rgba(24, 20, 14, 0.06);
    }
    
    .data-table {
        width: 100%;
        border-collapse: collapse;
    }
    
    .data-table th, .data-table td {
        padding: 16px 18px;
        text-align: left;
        border-bottom: 1px solid #f0e8db;
        vertical-align: middle;
    }
    
    .data-table th {
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: #776f62;
        background: #faf7f2;
    }
    
    .data-table tbody tr:hover {
        background: #fcfaf7;
    }
    
    .avatar {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        object-fit: cover;
        background: #eee;
        border: 1px solid #e6dccd;
    }
    
    .role-badge {
        display: inline-flex;
        padding: 7px 12px;
        border-radius: 14px;
        background: #f7f1e7;
        color: #8a6b2e;
        font-size: 12px;
        font-weight: 700;
    }
    
    .actions {
        display: flex;
        gap: 8px;
    }
    
    .action-btn {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        background: #f7f1e7;
        color: #141414;
    }
    
    .action-btn:hover {
        background: #eadcbd;
    }
    
    .muted {
        color: #827a6d;
    }
    
    .empty-row {
        text-align: center;
        color: #7a7367;
        padding: 28px;
    }
</style>

<div class="admin-page">
    <div class="page-header">
        <div class="page-title">
            <h1>Khach hang</h1>
            <p>Danh sach tai khoan va thong tin co ban trong he thong LUXORA.</p>
        </div>
        <a href="?ctrl=admin&act=addUser" class="add-btn">+ Them nguoi dung</a>
    </div>

    <div class="data-card">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Anh</th>
                    <th>Ho ten</th>
                    <th>Email</th>
                    <th>Dia chi</th>
                    <th>Dien thoai</th>
                    <th>Vai tro</th>
                    <th>Thao tac</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($users)): ?>
                    <?php foreach ($users as $u): ?>
                        <tr>
                            <td>
                                <?php if (!empty($u['hinh_anh'])): ?>
                                    <img class="avatar" src="public/img/<?= htmlspecialchars($u['hinh_anh']) ?>" alt="<?= htmlspecialchars($u['ho_ten']) ?>">
                                <?php else: ?>
                                    <div class="avatar" style="background: linear-gradient(135deg, #1f2937, #b89663); color: white; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 14px;">
                                        <?= strtoupper(substr($u['ho_ten'], 0, 1)) ?>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($u['ho_ten']) ?></td>
                            <td><?= htmlspecialchars($u['email']) ?></td>
                            <td class="muted"><?= !empty($u['dia_chi']) ? htmlspecialchars($u['dia_chi']) : 'Chua cap nhat' ?></td>
                            <td><?= htmlspecialchars($u['so_dien_thoai']) ?></td>
                            <td><span class="role-badge"><?= htmlspecialchars($u['vai_tro']) ?></span></td>
                            <td>
                                <div class="actions">
                                    <a href="?ctrl=admin&act=updateUser&id=<?= $u['id'] ?>" class="action-btn" title="Sua"><i class="fa-solid fa-pen"></i></a>
                                    <a href="?ctrl=admin&act=deleteUser&id=<?= $u['id'] ?>" class="action-btn" title="Xoa" onclick="return confirm('Xoa nguoi dung?')"><i class="fa-solid fa-trash"></i></a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="7" class="empty-row">Chua co nguoi dung nao.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
