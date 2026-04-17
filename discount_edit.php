<main class="admin-page">
    <style>
        .admin-page {
            display: grid;
            gap: 24px;
            max-width: 920px;
        }

        .page-copy h1 {
            margin: 0 0 8px;
            font-size: 30px;
            color: #1f2937;
        }

        .page-copy p {
            margin: 0;
            color: #6b7280;
        }

        .form-card {
            background: linear-gradient(180deg, #ffffff, #fcfaf7);
            border: 1px solid rgba(191, 167, 120, 0.24);
            border-radius: 24px;
            padding: 30px;
            box-shadow: 0 22px 44px rgba(15, 23, 42, 0.08);
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .field label {
            display: block;
            margin-bottom: 8px;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #8a6a3b;
        }

        .field input,
        .field select {
            width: 100%;
            padding: 14px 16px;
            border-radius: 14px;
            border: 1px solid #d8dee8;
            background: #fff;
            font: inherit;
            color: #1f2937;
        }

        .field input:focus,
        .field select:focus {
            outline: none;
            border-color: #b89663;
            box-shadow: 0 0 0 4px rgba(184, 150, 99, 0.14);
        }

        .actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 24px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 12px 18px;
            border-radius: 14px;
            border: 1px solid transparent;
            text-decoration: none;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-primary {
            background: linear-gradient(135deg, #1f2937, #b89663);
            color: #fff;
            box-shadow: 0 16px 32px rgba(31, 41, 55, 0.18);
        }

        .btn-secondary {
            background: #fff;
            color: #374151;
            border-color: #d8dee8;
        }

        @media (max-width: 760px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <section class="page-copy">
        <h1>Cap nhat ma giam gia</h1>
        <p>Dieu chinh thoi gian ap dung, gia tri giam va so luong su dung cua coupon.</p>
    </section>

    <section class="form-card">
        <form method="POST" action="?ctrl=admin&act=SubmitUpdateDiscount&id=<?= $discount['id'] ?>">
            <input type="hidden" name="id" value="<?= $discount['id'] ?>">

            <div class="form-grid">
                <div class="field">
                    <label for="ma">Code</label>
                    <input type="text" id="ma" name="ma" value="<?= htmlspecialchars($discount['ma']) ?>" required>
                </div>

                <div class="field">
                    <label for="phan_tram_giam">Phan tram giam</label>
                    <input type="number" id="phan_tram_giam" name="phan_tram_giam" value="<?= $discount['phan_tram_giam'] ?>" required>
                </div>

                <div class="field">
                    <label for="ngay_bat_dau">Ngay bat dau</label>
                    <input type="date" id="ngay_bat_dau" name="ngay_bat_dau" value="<?= $discount['ngay_bat_dau'] ?>" required>
                </div>

                <div class="field">
                    <label for="ngay_ket_thuc">Ngay ket thuc</label>
                    <input type="date" id="ngay_ket_thuc" name="ngay_ket_thuc" value="<?= $discount['ngay_ket_thuc'] ?>" required>
                </div>

                <div class="field">
                    <label for="trang_thai">Trang thai</label>
                    <?php $is_active = strtolower(trim($discount['trang_thai'] ?? '')) == 'hoat_dong'; ?>
                    <select id="trang_thai" name="trang_thai">
                        <option value="active" <?= $is_active ? 'selected' : '' ?>>Hoat dong</option>
                        <option value="inactive" <?= !$is_active ? 'selected' : '' ?>>Ngung hoat dong</option>
                    </select>
                </div>

                <div class="field">
                    <label for="so_luong">So luong</label>
                    <input type="number" id="so_luong" name="so_luong" value="<?= $discount['so_luong'] ?>" required>
                </div>
            </div>

            <div class="actions">
                <a href="?ctrl=admin&act=discounts" class="btn btn-secondary">Quay lai</a>
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-floppy-disk"></i>
                    Cap nhat coupon
                </button>
            </div>
        </form>
    </section>
</main>
