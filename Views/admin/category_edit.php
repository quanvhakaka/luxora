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
            gap: 22px;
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
        .field textarea {
            width: 100%;
            padding: 14px 16px;
            border-radius: 14px;
            border: 1px solid #d8dee8;
            background: #fff;
            font: inherit;
            color: #1f2937;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .field input:focus,
        .field textarea:focus {
            outline: none;
            border-color: #b89663;
            box-shadow: 0 0 0 4px rgba(184, 150, 99, 0.14);
        }

        .field textarea {
            min-height: 140px;
            resize: vertical;
        }

        .current-image {
            padding: 16px;
            border-radius: 18px;
            border: 1px solid #e5e7eb;
            background: #fff;
        }

        .current-image span {
            display: block;
            color: #6b7280;
            font-size: 13px;
            margin-bottom: 12px;
        }

        .current-image img {
            display: block;
            width: 180px;
            max-width: 100%;
            border-radius: 16px;
            object-fit: cover;
            box-shadow: 0 12px 24px rgba(15, 23, 42, 0.12);
        }

        .hint {
            margin-top: 8px;
            color: #6b7280;
            font-size: 13px;
        }

        .actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 8px;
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
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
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

        .btn:hover {
            transform: translateY(-1px);
        }
    </style>

    <section class="page-copy">
        <h1>Cap nhat danh muc</h1>
        <p>Dieu chinh ten goi, mo ta va hinh anh de danh muc hien thi dong bo voi thuong hieu LUXORA.</p>
    </section>

    <section class="form-card">
        <form action="?ctrl=admin&act=SubmitUpdateCategory" method="POST" enctype="multipart/form-data" class="form-grid">
            <input type="hidden" name="id" value="<?= htmlspecialchars($category['id']) ?>">

            <div class="field">
                <label for="ten_danh_muc">Ten danh muc</label>
                <input type="text" id="ten_danh_muc" name="ten_danh_muc" value="<?= htmlspecialchars($category['ten_danh_muc']) ?>" required>
            </div>

            <?php if (!empty($category['hinh_anh'])): ?>
                <div class="current-image">
                    <span>Hinh anh hien tai</span>
                    <img src="public/img/<?= htmlspecialchars($category['hinh_anh']) ?>" alt="<?= htmlspecialchars($category['ten_danh_muc']) ?>">
                </div>
            <?php endif; ?>

            <div class="field">
                <label for="hinh_anh">Thay hinh anh moi</label>
                <input type="file" id="hinh_anh" name="hinh_anh" accept="image/*">
                <div class="hint">Bo trong neu ban muon giu nguyen anh hien tai.</div>
            </div>

            <div class="field">
                <label for="mo_ta">Mo ta</label>
                <textarea id="mo_ta" name="mo_ta"><?= htmlspecialchars($category['mo_ta'] ?? '') ?></textarea>
            </div>

            <div class="actions">
                <a href="?ctrl=admin&act=categories" class="btn btn-secondary">Quay lai</a>
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-floppy-disk"></i>
                    Cap nhat danh muc
                </button>
            </div>
        </form>
    </section>
</main>
