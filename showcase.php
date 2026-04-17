<?php
$showcasePage = $showcasePage ?? ($_GET['showcase'] ?? '');
$showcasePage = strtolower(trim((string)$showcasePage));

switch ($showcasePage) {
    case 'watch':
        include __DIR__ . '/watchCatalogFull.php';
        break;
    case 'jewelry':
        include __DIR__ . '/jewelryCatalogFull.php';
        break;
    case 'policy_shipping':
?>
        <style>
            .policy-wrap{
                width:min(980px, calc(100% - 40px));
                margin: 24px auto 0;
                background:#fff;
                border:1px solid #ece1d1;
                border-radius: 22px;
                box-shadow: 0 18px 44px rgba(24,20,14,.07);
                padding: 22px 22px;
            }
            .policy-head{
                display:flex;
                justify-content:space-between;
                gap: 12px;
                flex-wrap:wrap;
                align-items:flex-end;
                margin-bottom: 12px;
            }
            .policy-head h1{
                margin:0;
                font-size: 22px;
                letter-spacing: .6px;
                color:#1f1a14;
                text-transform: uppercase;
            }
            .policy-head a{
                text-decoration:none;
                font-weight:900;
                color:#9b2c2c;
            }
            .policy-wrap p{margin:10px 0;color:#4b5563;line-height:1.8}
            .policy-wrap h2{
                margin: 16px 0 10px;
                font-size: 16px;
                color:#1f1a14;
                letter-spacing: .8px;
                text-transform: uppercase;
            }
            .policy-wrap ul{margin:0;padding-left:18px;color:#4b5563;line-height:1.9}
            .policy-note{
                margin-top: 14px;
                padding: 12px 14px;
                border-radius: 16px;
                background:#faf6ef;
                border:1px solid #ece1d1;
                color:#6a655d;
                font-size: 13px;
                line-height: 1.8;
            }
        </style>

        <section class="policy-wrap">
            <div class="policy-head">
                <h1>ChÃ­nh sÃ¡ch váº­n chuyá»ƒn</h1>
                <a href="?ctrl=page&act=home"><i class="fa-solid fa-house"></i> Vá» trang chá»§</a>
            </div>

            <p>LUXORA há»— trá»£ giao hÃ ng toÃ n quá»‘c vá»›i tiÃªu chÃ­ <strong>nhanh â€“ an toÃ n â€“ Ä‘Ã³ng gÃ³i chá»‰n chu</strong>. Thá»i gian vÃ  chi phÃ­ cÃ³ thá»ƒ thay Ä‘á»•i theo khu vá»±c, phÆ°Æ¡ng thá»©c váº­n chuyá»ƒn vÃ  chÆ°Æ¡ng trÃ¬nh khuyáº¿n mÃ£i.</p>

            <h2>1) Thá»i gian giao hÃ ng</h2>
            <ul>
                <li>Ná»™i thÃ nh: dá»± kiáº¿n 1â€“2 ngÃ y lÃ m viá»‡c (tÃ¹y khu vá»±c).</li>
                <li>Tá»‰nh/thÃ nh khÃ¡c: dá»± kiáº¿n 2â€“5 ngÃ y lÃ m viá»‡c.</li>
                <li>ÄÆ¡n Ä‘áº·t trÆ°á»›c/thiáº¿u hÃ ng: sáº½ Ä‘Æ°á»£c nhÃ¢n viÃªn liÃªn há»‡ xÃ¡c nháº­n thá»i gian.</li>
            </ul>

            <h2>2) Kiá»ƒm tra hÃ ng & nháº­n hÃ ng</h2>
            <ul>
                <li>Khuyáº¿n khÃ­ch khÃ¡ch hÃ ng kiá»ƒm tra tÃ¬nh tráº¡ng ngoáº¡i quan (há»™p, tem, phá»¥ kiá»‡n) trÆ°á»›c khi nháº­n.</li>
                <li>TrÆ°á»ng há»£p phÃ¡t hiá»‡n mÃ³p mÃ©o, bá»ƒ vá»¡ do váº­n chuyá»ƒn: vui lÃ²ng liÃªn há»‡ LUXORA trong ngÃ y nháº­n hÃ ng.</li>
            </ul>

            <h2>3) PhÃ­ váº­n chuyá»ƒn</h2>
            <ul>
                <li>PhÃ­ váº­n chuyá»ƒn hiá»ƒn thá»‹ trong quÃ¡ trÃ¬nh Ä‘áº·t hÃ ng (tÃ¹y Ä‘á»‹a chá»‰ & phÆ°Æ¡ng thá»©c).</li>
                <li>CÃ³ thá»ƒ miá»…n phÃ­ váº­n chuyá»ƒn theo tá»«ng chÆ°Æ¡ng trÃ¬nh.</li>
            </ul>

            <div class="policy-note">
                Náº¿u báº¡n cáº§n há»— trá»£ nhanh, vui lÃ²ng gá»i tá»•ng Ä‘Ã i <strong>1900-6777</strong> hoáº·c Ä‘á»ƒ láº¡i thÃ´ng tin á»Ÿ trang liÃªn há»‡.
            </div>
        </section>
<?php
        break;
    case 'policy_warranty':
?>
        <style>
            .policy-wrap{
                width:min(980px, calc(100% - 40px));
                margin: 24px auto 0;
                background:#fff;
                border:1px solid #ece1d1;
                border-radius: 22px;
                box-shadow: 0 18px 44px rgba(24,20,14,.07);
                padding: 22px 22px;
            }
            .policy-head{
                display:flex;
                justify-content:space-between;
                gap: 12px;
                flex-wrap:wrap;
                align-items:flex-end;
                margin-bottom: 12px;
            }
            .policy-head h1{
                margin:0;
                font-size: 22px;
                letter-spacing: .6px;
                color:#1f1a14;
                text-transform: uppercase;
            }
            .policy-head a{
                text-decoration:none;
                font-weight:900;
                color:#9b2c2c;
            }
            .policy-wrap p{margin:10px 0;color:#4b5563;line-height:1.8}
            .policy-wrap h2{
                margin: 16px 0 10px;
                font-size: 16px;
                color:#1f1a14;
                letter-spacing: .8px;
                text-transform: uppercase;
            }
            .policy-wrap ul{margin:0;padding-left:18px;color:#4b5563;line-height:1.9}
            .policy-note{
                margin-top: 14px;
                padding: 12px 14px;
                border-radius: 16px;
                background:#faf6ef;
                border:1px solid #ece1d1;
                color:#6a655d;
                font-size: 13px;
                line-height: 1.8;
            }
        </style>

        <section class="policy-wrap">
            <div class="policy-head">
                <h1>ChÃ­nh sÃ¡ch báº£o hÃ nh</h1>
                <a href="?ctrl=page&act=home"><i class="fa-solid fa-house"></i> Vá» trang chá»§</a>
            </div>

            <p>LUXORA há»— trá»£ báº£o hÃ nh theo quy Ä‘á»‹nh cá»§a hÃ£ng vÃ  chÃ­nh sÃ¡ch chÄƒm sÃ³c khÃ¡ch hÃ ng. Thá»i háº¡n báº£o hÃ nh cÃ³ thá»ƒ khÃ¡c nhau tÃ¹y sáº£n pháº©m vÃ  chÆ°Æ¡ng trÃ¬nh.</p>

            <h2>1) Äiá»u kiá»‡n báº£o hÃ nh</h2>
            <ul>
                <li>Sáº£n pháº©m cÃ²n trong thá»i háº¡n báº£o hÃ nh vÃ  cÃ³ thÃ´ng tin mua hÃ ng há»£p lá»‡.</li>
                <li>Lá»—i phÃ¡t sinh do ká»¹ thuáº­t tá»« nhÃ  sáº£n xuáº¥t.</li>
                <li>Tem/phiáº¿u/báº±ng chá»©ng mua hÃ ng cÃ²n Ä‘áº§y Ä‘á»§ (náº¿u cÃ³).</li>
            </ul>

            <h2>2) TrÆ°á»ng há»£p khÃ´ng báº£o hÃ nh</h2>
            <ul>
                <li>RÆ¡i vá»¡, va Ä‘áº­p máº¡nh, vÃ o nÆ°á»›c sai tiÃªu chuáº©n chá»‘ng nÆ°á»›c.</li>
                <li>Tráº§y xÆ°á»›c ngoáº¡i quan trong quÃ¡ trÃ¬nh sá»­ dá»¥ng.</li>
                <li>Tá»± Ã½ thÃ¡o má»Ÿ/Ä‘á»•i linh kiá»‡n táº¡i nÆ¡i khÃ´ng thuá»™c há»‡ thá»‘ng há»— trá»£.</li>
            </ul>

            <h2>3) Há»— trá»£ táº¡i cá»­a hÃ ng</h2>
            <ul>
                <li>Thay pin, thay dÃ¢y, vá»‡ sinh â€“ Ä‘Ã¡nh bÃ³ng theo tÃ¬nh tráº¡ng sáº£n pháº©m.</li>
                <li>Kiá»ƒm tra nhanh vÃ  tÆ° váº¥n hÆ°á»›ng xá»­ lÃ½.</li>
            </ul>

            <div class="policy-note">
                Má»i tháº¯c máº¯c vui lÃ²ng gá»i tá»•ng Ä‘Ã i <strong>1900-6777</strong> Ä‘á»ƒ Ä‘Æ°á»£c hÆ°á»›ng dáº«n báº£o hÃ nh nhanh nháº¥t.
            </div>
        </section>
<?php
        break;
    case 'blog':
    default:
?>
        <style>
            .mag-shell{width:min(1280px,calc(100% - 40px));margin:28px auto 0;display:grid;gap:24px}.mag-hero{padding:42px;border-radius:32px;background:linear-gradient(135deg,rgba(17,24,39,.95),rgba(181,141,65,.88));color:#fff;display:grid;gap:14px;box-shadow:0 24px 48px rgba(15,23,42,.14)}.mag-hero h1{margin:0;font-size:clamp(34px,4vw,54px)}.mag-hero p{margin:0;max-width:760px;line-height:1.8;color:rgba(255,255,255,.84)}.mag-layout{display:grid;grid-template-columns:minmax(0,1fr) 320px;gap:22px}.mag-list{display:grid;gap:20px}.mag-card{display:grid;grid-template-columns:280px minmax(0,1fr);background:#fff;border:1px solid #eadfce;border-radius:28px;overflow:hidden;box-shadow:0 16px 36px rgba(24,20,14,.06)}.mag-card img{width:100%;height:100%;min-height:240px;object-fit:cover}.mag-card-body{display:grid;gap:14px;padding:24px}.mag-meta{display:flex;gap:12px;flex-wrap:wrap;color:#6b7280;font-size:13px}.mag-tag{display:inline-flex;padding:8px 12px;border-radius:999px;background:#f6efe1;color:#8a6b2e;font-weight:700}.mag-card h2{margin:0;font-size:28px;line-height:1.3}.mag-card p{margin:0;color:#4b5563;line-height:1.8}.mag-card a{text-decoration:none;color:inherit}.mag-link{display:inline-flex;width:max-content;padding:11px 16px;border-radius:999px;background:#1d1812;color:#fff !important}.mag-side{display:grid;gap:18px}.mag-side-card{background:#fff;border:1px solid #eadfce;border-radius:24px;padding:22px;box-shadow:0 16px 36px rgba(24,20,14,.05)}.mag-side-card h3{margin:0 0 12px;font-size:20px}.mag-side-card ul{list-style:none;display:grid;gap:10px;padding:0;margin:0}.mag-side-card li{color:#665a4a;line-height:1.7}.mag-tags{display:flex;gap:10px;flex-wrap:wrap}.mag-tags a{display:inline-flex;padding:9px 12px;border-radius:999px;background:#faf2e6;color:#8a6b2e;text-decoration:none;font-weight:700}@media (max-width:1024px){.mag-layout{grid-template-columns:1fr}}@media (max-width:760px){.mag-shell{width:min(1280px,calc(100% - 24px))}.mag-hero,.mag-side-card{padding:22px}.mag-card{grid-template-columns:1fr}.mag-card img{min-height:220px}}
        </style>
        <?php $blogPosts=[['title'=>'Goi y dong ho nam lich lam cho tuan moi','excerpt'=>'Chon nhanh nhung mau mat tron, tong mau de phoi vest, so mi va trang phuc cong so ma van giu duoc chat rieng.','image'=>'public/img/casio(1).jpg','category'=>'Nam','date'=>'10/04/2026','link'=>'?ctrl=product&act=list&type=men'],['title'=>'Dong ho nu nho gon cho phong cach thanh lich','excerpt'=>'Nhung bo suu tap nu voi tong vang hong, bac trang va kich thuoc gon dang la lua chon de deo di lam va tang qua.','image'=>'public/img/saganu(2).jpg','category'=>'Nu','date'=>'09/04/2026','link'=>'?ctrl=product&act=list&type=women'],['title'=>'Phoi trang suc va dong ho sao cho tinh te','excerpt'=>'Mot vai quy tac nho de deo nhan, vong tay va dong ho cung tong mau ma khong bi roi, van giu duoc do sang trong.','image'=>'public/img/DWvong(1).jpg','category'=>'Trang suc','date'=>'08/04/2026','link'=>'?ctrl=product&act=list&type=jewelry'],['title'=>'Khi nao nen thay day da dong ho','excerpt'=>'Neu day da bong troc, co vet gap sau, mui am hoac om tay kem hon truoc, day la luc nen thay de deo thoai mai va dep hon.','image'=>'public/img/hirsch(2).jpg','category'=>'Phu kien','date'=>'07/04/2026','link'=>'?ctrl=product&act=list&type=accessory']]; ?>
        <section class="mag-shell"><div class="mag-hero"><h1>Tin tuc va cam hung LUXORA</h1><p>Cap nhat xu huong dong ho, trang suc, goi y mua qua tang va meo cham soc san pham. Noi dung duoc bo tri de ket noi truc tiep voi cac danh muc mua sam trong website.</p></div><div class="mag-layout"><main class="mag-list"><?php foreach ($blogPosts as $post): ?><article class="mag-card"><img src="<?= $post['image'] ?>" alt="<?= htmlspecialchars($post['title']) ?>"><div class="mag-card-body"><div class="mag-meta"><span class="mag-tag"><?= htmlspecialchars($post['category']) ?></span><span><?= $post['date'] ?></span></div><h2><a href="<?= $post['link'] ?>"><?= htmlspecialchars($post['title']) ?></a></h2><p><?= htmlspecialchars($post['excerpt']) ?></p><a class="mag-link" href="<?= $post['link'] ?>">Xem bo suu tap lien quan</a></div></article><?php endforeach; ?></main><aside class="mag-side"><section class="mag-side-card"><h3>Chuyen muc nhanh</h3><ul><li><a href="?ctrl=product&act=list&type=men">Dong ho nam</a></li><li><a href="?ctrl=product&act=list&type=women">Dong ho nu</a></li><li><a href="?ctrl=product&act=list&type=jewelry">Trang suc</a></li><li><a href="?ctrl=product&act=list&type=accessory">Phu kien da</a></li></ul></section><section class="mag-side-card"><h3>Chu de duoc quan tam</h3><div class="mag-tags"><a href="?ctrl=product&act=search&keyword=Seiko">Seiko</a><a href="?ctrl=product&act=search&keyword=Citizen">Citizen</a><a href="?ctrl=product&act=search&keyword=Saga">Saga</a><a href="?ctrl=product&act=search&keyword=Masamu">Masamu</a></div></section><section class="mag-side-card"><h3>Can tu van them?</h3><ul><li>Lien he showroom de duoc goi y theo phong cach va ngan sach.</li><li>Ho tro goi qua tang, dat qua doanh nghiep va thay day da.</li><li><a href="?ctrl=page&act=contact">Mo trang lien he</a></li></ul></section></aside></div></section>
<?php
        break;
}
