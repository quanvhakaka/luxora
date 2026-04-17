<div class="luxora-blog">
    <style>
        .luxora-blog {
            display: grid;
            gap: 28px;
            padding: 36px 0 56px;
        }

        .blog-hero {
            border-radius: 32px;
            padding: 48px;
            background: linear-gradient(135deg, rgba(17, 24, 39, 0.92), rgba(184, 150, 99, 0.88)), url('public/img/banner_dongho.png') center/cover;
            color: #fff;
            box-shadow: 0 26px 60px rgba(15, 23, 42, 0.18);
        }

        .blog-hero h1 {
            margin: 0 0 12px;
            font-size: clamp(32px, 5vw, 52px);
            letter-spacing: 0.08em;
        }

        .blog-hero p {
            margin: 0;
            max-width: 680px;
            color: rgba(255, 255, 255, 0.82);
            font-size: 16px;
            line-height: 1.7;
        }

        .blog-breadcrumb {
            color: #6b7280;
            font-size: 14px;
        }

        .blog-breadcrumb a {
            color: #8a6a3b;
            text-decoration: none;
        }

        .blog-shell {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 320px;
            gap: 26px;
            align-items: start;
        }

        .blog-list {
            display: grid;
            gap: 24px;
        }

        .blog-card {
            display: grid;
            grid-template-columns: 280px minmax(0, 1fr);
            gap: 0;
            overflow: hidden;
            border-radius: 28px;
            border: 1px solid rgba(191, 167, 120, 0.22);
            background: #fff;
            box-shadow: 0 24px 48px rgba(15, 23, 42, 0.08);
        }

        .blog-card img {
            width: 100%;
            height: 100%;
            min-height: 260px;
            object-fit: cover;
        }

        .blog-card-body {
            display: grid;
            gap: 18px;
            padding: 28px;
        }

        .blog-meta {
            display: flex;
            gap: 16px;
            flex-wrap: wrap;
            align-items: center;
            font-size: 13px;
            color: #6b7280;
        }

        .blog-tag {
            display: inline-flex;
            align-items: center;
            padding: 7px 12px;
            border-radius: 999px;
            background: rgba(184, 150, 99, 0.14);
            color: #8a6a3b;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .blog-card h2 {
            margin: 0;
            font-size: 28px;
            line-height: 1.3;
        }

        .blog-card h2 a {
            color: #1f2937;
            text-decoration: none;
        }

        .blog-card p {
            margin: 0;
            color: #4b5563;
            line-height: 1.8;
        }

        .blog-readmore {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: #8a6a3b;
            text-decoration: none;
            font-weight: 700;
        }

        .blog-sidebar {
            display: grid;
            gap: 20px;
        }

        .blog-widget {
            padding: 24px;
            border-radius: 24px;
            background: #fff;
            border: 1px solid rgba(191, 167, 120, 0.18);
            box-shadow: 0 18px 36px rgba(15, 23, 42, 0.06);
        }

        .blog-widget h3 {
            margin: 0 0 16px;
            font-size: 18px;
            color: #1f2937;
        }

        .blog-widget form {
            display: flex;
            gap: 10px;
        }

        .blog-widget input {
            flex: 1;
            min-width: 0;
            padding: 12px 14px;
            border-radius: 14px;
            border: 1px solid #d8dee8;
            font: inherit;
        }

        .blog-widget button,
        .blog-tags a {
            border: none;
            border-radius: 14px;
            background: #1f2937;
            color: #fff;
            text-decoration: none;
            padding: 12px 14px;
            cursor: pointer;
        }

        .blog-links {
            display: grid;
            gap: 12px;
            padding: 0;
            margin: 0;
            list-style: none;
        }

        .blog-links a {
            color: #4b5563;
            text-decoration: none;
        }

        .blog-tags {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .blog-tags a {
            background: rgba(184, 150, 99, 0.14);
            color: #8a6a3b;
            padding: 10px 12px;
        }

        @media (max-width: 1024px) {
            .blog-shell {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 760px) {
            .blog-hero {
                padding: 32px 24px;
            }

            .blog-card {
                grid-template-columns: 1fr;
            }

            .blog-card img {
                min-height: 220px;
            }

            .blog-card-body {
                padding: 22px;
            }
        }
    </style>

    <?php
    $blogPosts = [
        [
            'id' => 1,
            'title' => '5 mau dong ho nam giup tong the lich lam hon',
            'excerpt' => 'Goi y nhung thiet ke mat so kinh dien, day thep va day da de phoi cung trang phuc cong so hoac su kien.',
            'image' => 'public/img/casio1.jpg',
            'category' => 'Nam',
            'date' => '15/01/2024',
            'views' => 1200
        ],
        [
            'id' => 2,
            'title' => 'Bo suu tap nu thanh lich cho phong cach toi gian',
            'excerpt' => 'Nhung mau size nho, mat xa cu va day kim loai sang nhe dang duoc yeu thich trong mua nay.',
            'image' => 'public/img/tissot_lovely.jpg',
            'category' => 'Nu',
            'date' => '12/01/2024',
            'views' => 980
        ],
        [
            'id' => 3,
            'title' => 'Trang suc vang nhe nhang de phoi cung dong ho',
            'excerpt' => 'Mot vai goi y phoi nhan, hoa tai va dong ho de tong the van sang trong ma khong bi roi.',
            'image' => 'public/img/Hoataivang.jpg',
            'category' => 'Trang suc',
            'date' => '10/01/2024',
            'views' => 870
        ],
        [
            'id' => 4,
            'title' => 'Bi quyet bao quan dong ho de luc nao cung ben dep',
            'excerpt' => 'Ve sinh dung cach, tranh tu truong va bao quan kho se giup dong ho giu duoc do ben lau dai.',
            'image' => 'public/img/citizen1.jpg',
            'category' => 'Huong dan',
            'date' => '08/01/2024',
            'views' => 1100
        ]
    ];
    ?>

    <section class="blog-hero">
        <h1>BLOG LUXORA</h1>
        <p>Cam hung phong cach, xu huong san pham va meo chon dong ho, trang suc phu hop voi nhiep song hien dai.</p>
    </section>

    <div class="blog-breadcrumb">
        <a href="?ctrl=page&act=home">Trang chu</a> / Blog
    </div>

    <section class="blog-shell">
        <main class="blog-list">
            <?php foreach ($blogPosts as $post): ?>
                <article class="blog-card">
                    <img src="<?= $post['image'] ?>" alt="<?= htmlspecialchars($post['title']) ?>">
                    <div class="blog-card-body">
                        <div class="blog-meta">
                            <span class="blog-tag"><?= htmlspecialchars($post['category']) ?></span>
                            <span><i class="fa-regular fa-clock"></i> <?= $post['date'] ?></span>
                            <span><i class="fa-regular fa-eye"></i> <?= number_format($post['views']) ?></span>
                        </div>

                        <h2>
                            <a href="?ctrl=page&act=blogDetail&id=<?= $post['id'] ?>">
                                <?= htmlspecialchars($post['title']) ?>
                            </a>
                        </h2>

                        <p><?= htmlspecialchars($post['excerpt']) ?></p>

                        <div>
                            <a href="?ctrl=page&act=blogDetail&id=<?= $post['id'] ?>" class="blog-readmore">
                                Xem chi tiet <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </main>

        <aside class="blog-sidebar">
            <section class="blog-widget">
                <h3>Tim kiem</h3>
                <form>
                    <input type="text" placeholder="Tim bai viet...">
                    <button type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
                </form>
            </section>

            <section class="blog-widget">
                <h3>Chuyen muc</h3>
                <ul class="blog-links">
                    <li><a href="#">Nam</a></li>
                    <li><a href="#">Nu</a></li>
                    <li><a href="#">Trang suc</a></li>
                    <li><a href="#">Huong dan</a></li>
                </ul>
            </section>

            <section class="blog-widget">
                <h3>Bai moi</h3>
                <ul class="blog-links">
                    <li><a href="#">Goi y dong ho nam cho phong cach cong so</a></li>
                    <li><a href="#">Mau nu thanh lich de di lam moi ngay</a></li>
                    <li><a href="#">Cach phoi trang suc cung dong ho</a></li>
                </ul>
            </section>

            <section class="blog-widget">
                <h3>The</h3>
                <div class="blog-tags">
                    <a href="#">LUXORA</a>
                    <a href="#">Nam</a>
                    <a href="#">Nu</a>
                    <a href="#">Jewelry</a>
                </div>
            </section>
        </aside>
    </section>
</div>
