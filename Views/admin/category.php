<main class="admin-page">
    <style>
        .admin-page {
            display: grid;
            gap: 28px;
        }

        .page-hero {
            display: flex;
            justify-content: space-between;
            align-items: end;
            gap: 18px;
            flex-wrap: wrap;
        }

        .page-hero h1 {
            margin: 0 0 8px;
            font-size: 30px;
            color: #1f2937;
        }

        .page-hero p {
            margin: 0;
            color: #6b7280;
        }

        .hero-action {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 12px 18px;
            border-radius: 14px;
            background: linear-gradient(135deg, #1f2937, #b89663);
            color: #fff;
            text-decoration: none;
            font-weight: 600;
            box-shadow: 0 18px 30px rgba(31, 41, 55, 0.18);
        }

        .category-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }

        .category-card {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            padding: 24px;
            border-radius: 22px;
            border: 1px solid rgba(191, 167, 120, 0.26);
            background: linear-gradient(180deg, #ffffff, #f9f4ec);
            box-shadow: 0 18px 38px rgba(15, 23, 42, 0.08);
            color: #1f2937;
            text-decoration: none;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .category-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 22px 42px rgba(15, 23, 42, 0.12);
        }

        .category-card strong {
            display: block;
            font-size: 18px;
            margin-bottom: 6px;
        }

        .category-card span {
            color: #6b7280;
            font-size: 13px;
        }

        .category-icon {
            width: 48px;
            height: 48px;
            border-radius: 16px;
            display: grid;
            place-items: center;
            background: rgba(184, 150, 99, 0.14);
            color: #b89663;
            font-size: 18px;
            flex: 0 0 auto;
        }

        .category-card.add-card {
            border-style: dashed;
            justify-content: center;
            text-align: center;
            min-height: 160px;
        }

        .empty-state {
            padding: 30px;
            border-radius: 20px;
            background: #fff;
            color: #6b7280;
            border: 1px dashed #d6c2a0;
            text-align: center;
        }
    </style>

    <section class="page-hero">
        <div>
            <h1>Danh muc san pham</h1>
            <p>Quan ly nhom san pham LUXORA theo bo suu tap va phong cach mua sam.</p>
        </div>
        <a href="?ctrl=admin&act=addCategory" class="hero-action">
            <i class="fa-solid fa-plus"></i>
            Them danh muc
        </a>
    </section>

    <section class="category-grid">
        <a href="?ctrl=admin&act=addCategory" class="category-card add-card">
            <div>
                <strong>Tao danh muc moi</strong>
                <span>Them nhanh bo suu tap hoac nhom san pham moi.</span>
            </div>
            <div class="category-icon">
                <i class="fa-solid fa-layer-group"></i>
            </div>
        </a>

        <?php if (!empty($categories)): ?>
            <?php foreach ($categories as $category): ?>
                <a href="?ctrl=admin&act=editCategory&id=<?= $category['id'] ?>" class="category-card">
                    <div>
                        <strong><?= htmlspecialchars($category['ten_danh_muc']) ?></strong>
                        <span>Cap nhat ten, mo ta va hinh anh danh muc.</span>
                    </div>
                    <div class="category-icon">
                        <i class="fa-solid fa-pen-to-square"></i>
                    </div>
                </a>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="empty-state">
                Chua co danh muc nao. Hay tao danh muc dau tien cho cua hang.
            </div>
        <?php endif; ?>
    </section>
</main>
