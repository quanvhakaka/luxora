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
        <h1>Them danh muc</h1>
        <p>Tao nhanh mot nhom san pham moi cho bo suu tap dong ho va trang suc.</p>
    </section>

    <section class="form-card">
        <form action="?ctrl=admin&act=saveCategory" method="POST" enctype="multipart/form-data" class="form-grid">
            <div class="field">
                <label for="ten_danh_muc">Ten danh muc</label>
                <input type="text" id="ten_danh_muc" name="ten_danh_muc" placeholder="Vi du: Nam, Nu, Trang suc" required>
            </div>

            <div class="field">
                <label for="hinh_anh">Hinh anh</label>
                <input type="file" id="hinh_anh" name="hinh_anh" accept="image/*">
                <div class="hint">Ho tro JPG, PNG, WEBP. Nen su dung anh ngang ro net de hien thi dep hon.</div>
            </div>

            <div class="field">
                <label for="mo_ta">Mo ta</label>
                <textarea id="mo_ta" name="mo_ta" placeholder="Mo ta ngan gon ve phong cach, doi tuong va bo suu tap."></textarea>
            </div>

            <div class="actions">
                <a href="?ctrl=admin&act=categories" class="btn btn-secondary">Quay lai</a>
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-plus"></i>
                    Luu danh muc
                </button>
            </div>
        </form>
    </section>
</main>
