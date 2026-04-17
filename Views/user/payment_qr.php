<?php $qrInfo = $_SESSION['qr_payment_info'] ?? []; ?>
<style>
    .qr-wrap { max-width: 720px; margin: 0 auto; padding: 40px 0 60px; display: grid; gap: 20px; }
    .qr-card { background: #fff; border: 1px solid rgba(191, 167, 120, 0.2); border-radius: 28px; box-shadow: 0 24px 48px rgba(15, 23, 42, 0.08); padding: 28px; text-align: center; }
    .qr-card h1 { margin: 0 0 10px; color: #1f2937; font-size: 34px; }
    .qr-card p { margin: 0 0 18px; color: #6b7280; }
    .qr-image { width: 280px; max-width: 100%; border-radius: 14px; border: 1px solid #ebe4d8; padding: 8px; background: #fff; }
    .qr-info { display: grid; gap: 10px; margin: 18px 0; text-align: left; max-width: 420px; margin-left: auto; margin-right: auto; }
    .qr-info div { display: flex; justify-content: space-between; gap: 8px; color: #374151; }
    .actions { display: flex; justify-content: center; gap: 12px; flex-wrap: wrap; margin-top: 20px; }
    .btn { display: inline-flex; align-items: center; justify-content: center; padding: 12px 16px; border-radius: 14px; text-decoration: none; border: 1px solid transparent; font-weight: 700; }
    .btn-primary { background: linear-gradient(135deg, #1f2937, #b89663); color: #fff; }
    .btn-light { background: #fff; color: #374151; border-color: #d8dee8; }
</style>

<div class="qr-wrap">
    <section class="qr-card">
        <h1>Thanh toán đơn hàng bằng QR</h1>
        <p>Vui lòng mở ứng dụng ngân hàng để quét mã QR và chuyển khoản đúng số tiền.</p>

        <img class="qr-image" src="<?= htmlspecialchars($qrInfo['qr_url'] ?? '') ?>" alt="Mã QR thanh toán" onerror="this.onerror=null; this.src='https://placehold.co/280x280?text=Loi+tai+ma+QR'; alert('Không thể tải mã QR. Vui lòng kiểm tra kết nối mạng hoặc thử lại sau.');">

        <div class="qr-info">
            <div><span>Mã đơn hàng</span><strong>#<?= htmlspecialchars((string) ($qrInfo['order_id'] ?? '---')) ?></strong></div>
            <div><span>Số tiền</span><strong><?= number_format((int) ($qrInfo['amount'] ?? 0), 0, ',', '.') ?> đ</strong></div>
            <div><span>Nội dung CK</span><strong>LUXORA DH<?= str_pad((string) ($qrInfo['order_id'] ?? 0), 6, '0', STR_PAD_LEFT) ?></strong></div>
        </div>

        <div class="actions">
            <span id="qr-status" style="display:inline-flex;align-items:center;padding:12px 16px;border-radius:14px;background:#f8fafc;color:#374151;font-weight:600;">
                Hệ thống đang chờ xác nhận thanh toán QR...
            </span>
            <a class="btn btn-light" href="?ctrl=cart&act=viewCart">Quay lại giỏ hàng</a>
        </div>
    </section>
</div>

<script>
    (function () {
        const statusEl = document.getElementById('qr-status');
        if (!statusEl) return;

        async function checkStatus() {
            try {
                const response = await fetch('?ctrl=payment&act=checkQrPaymentStatus', {
                    method: 'GET',
                    headers: { 'Accept': 'application/json' },
                    cache: 'no-store'
                });
                const data = await response.json();

                if (data.paid) {
                    statusEl.textContent = 'Thanh toán thành công, đang chuyển trang...';
                    window.location.href = data.redirect_url || '?ctrl=payment&act=paymentSuccess';
                    return;
                }

                if (data.status) {
                    statusEl.textContent = 'Trạng thái: ' + data.status;
                }
            } catch (err) {
                statusEl.textContent = 'Đang kiểm tra trạng thái thanh toán...';
            }
        }

        checkStatus();
        setInterval(checkStatus, 5000);
    })();
</script>
