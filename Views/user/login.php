<div class="auth-shell">
    <style>
        .auth-shell {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 520px;
            gap: 28px;
            align-items: stretch;
            padding: 40px 0 60px;
        }

        .auth-panel,
        .auth-visual {
            border-radius: 30px;
            overflow: hidden;
            background: #fff;
            border: 1px solid rgba(191, 167, 120, 0.2);
            box-shadow: 0 24px 48px rgba(15, 23, 42, 0.08);
        }

        .auth-panel {
            padding: 38px;
            background: linear-gradient(180deg, #ffffff, #fcfaf7);
        }

        .auth-kicker {
            display: inline-flex;
            padding: 8px 14px;
            border-radius: 999px;
            background: rgba(184, 150, 99, 0.12);
            color: #8a6a3b;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            margin-bottom: 18px;
        }

        .auth-panel h1 {
            margin: 0 0 10px;
            font-size: clamp(30px, 4vw, 42px);
            color: #1f2937;
        }

        .auth-panel p {
            margin: 0 0 28px;
            color: #4b5563;
            line-height: 1.8;
        }

        .auth-form {
            display: grid;
            gap: 18px;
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

        .field input {
            width: 100%;
            padding: 14px 16px;
            border-radius: 16px;
            border: 1px solid #d8dee8;
            background: #fff;
            font: inherit;
            color: #1f2937;
        }

        .field input:focus {
            outline: none;
            border-color: #b89663;
            box-shadow: 0 0 0 4px rgba(184, 150, 99, 0.14);
        }

        .auth-actions {
            display: grid;
            gap: 12px;
            margin-top: 6px;
        }

        .auth-btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            width: 100%;
            border: 1px solid transparent;
            border-radius: 16px;
            padding: 14px 18px;
            text-decoration: none;
            cursor: pointer;
            font-weight: 700;
            font-size: 14px;
        }

        .auth-btn.primary {
            background: linear-gradient(135deg, #1f2937, #b89663);
            color: #fff;
            box-shadow: 0 18px 36px rgba(31, 41, 55, 0.16);
        }

        .auth-btn.secondary {
            background: #fff;
            color: #374151;
            border-color: #d8dee8;
        }

        .auth-link {
            color: #8a6a3b;
            text-decoration: none;
            font-weight: 600;
        }

        .auth-error {
            padding: 14px 16px;
            border-radius: 16px;
            background: rgba(220, 38, 38, 0.08);
            color: #b91c1c;
            border: 1px solid rgba(220, 38, 38, 0.12);
        }

        .auth-visual {
            position: relative;
            min-height: 620px;
            background: linear-gradient(135deg, rgba(17, 24, 39, 0.68), rgba(184, 150, 99, 0.4)), url('public/img/dangki.png') center/cover;
            color: #fff;
            display: flex;
            align-items: flex-end;
        }

        .auth-visual-copy {
            padding: 34px;
            max-width: 420px;
        }

        .auth-visual-copy h2 {
            margin: 0 0 12px;
            font-size: 34px;
            line-height: 1.2;
        }

        .auth-visual-copy p {
            margin: 0;
            color: rgba(255, 255, 255, 0.82);
            line-height: 1.7;
        }

        @media (max-width: 980px) {
            .auth-shell {
                grid-template-columns: 1fr;
            }

            .auth-visual {
                min-height: 360px;
            }
        }
    </style>

    <section class="auth-panel">
        <span class="auth-kicker">LUXORA Account</span>
        <h1>Đăng nhập</h1>
        <p>Đăng nhập để theo dõi đơn hàng, quản lý sản phẩm yêu thích và nhận ưu đãi dành riêng cho thành viên.</p>

        <?php if (isset($_SESSION['info'])): ?>
            <div class="auth-error"><?= $_SESSION['info']; unset($_SESSION['info']); ?></div>
        <?php endif; ?>

        <form action="?ctrl=user&act=submitLogin" method="POST" class="auth-form">
            <div class="field">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="email@example.com" required>
            </div>

            <div class="field">
                <label for="mat_khau">Mật khẩu</label>
                <input type="password" id="mat_khau" name="mat_khau" placeholder="Nhập mật khẩu" required>
            </div>

            <a href="index.php?ctrl=user&act=forgotPassword" class="auth-link">Quên mật khẩu?</a>

            <div class="auth-actions">
                <button class="auth-btn primary" type="submit">Đăng nhập</button>
            </div>

            <p style="margin:0; text-align:center; font-size:14px; color:#4b5563;">
                Chưa có tài khoản? <a href="index.php?ctrl=user&act=register" class="auth-link">Tạo tài khoản</a>
            </p>
        </form>
    </section>

    <aside class="auth-visual">
        <div class="auth-visual-copy">
            <h2>Phụ kiện tinh tế cho những khoảnh khắc quan trọng.</h2>
            <p>Khám phá đồng hồ và trang sức LUXORA với trình bày sang trọng, dễ chọn và dễ tin dùng mỗi ngày.</p>
        </div>
    </aside>
</div>

<script>
// Auto detect current location when login is successful
function detectCurrentLocation() {
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(
            function(position) {
                const lat = position.coords.latitude;
                const lng = position.coords.longitude;
                
                // Use reverse geocoding to get address
                fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&accept-language=vi`)
                    .then(response => response.json())
                    .then(data => {
                        if (data && data.display_name) {
                            // Store address in session via AJAX
                            const formData = new FormData();
                            formData.append('dia_chi', data.display_name);
                            formData.append('update_location', '1');
                            
                            fetch('index.php?ctrl=user&act=updateLocation', {
                                method: 'POST',
                                body: formData
                            })
                            .then(response => response.json())
                            .then(result => {
                                if (result.success) {
                                    console.log('Address updated successfully:', data.display_name);
                                    // Refresh profile page if needed
                                    if (window.location.href.includes('profile')) {
                                        location.reload();
                                    }
                                }
                            })
                            .catch(error => console.error('Error updating address:', error));
                        }
                    })
                    .catch(error => console.error('Error getting address:', error));
            },
            function(error) {
                console.error('Error getting location:', error);
                // Fallback: try IP-based location
                detectLocationByIP();
            }
        );
    } else {
        // Fallback: try IP-based location
        detectLocationByIP();
    }
}

// Fallback: Get location by IP
function detectLocationByIP() {
    fetch('https://ipapi.co/json/')
        .then(response => response.json())
        .then(data => {
            if (data && data.city && data.country_name) {
                const address = `${data.city}, ${data.region}, ${data.country_name}`;
                
                const formData = new FormData();
                formData.append('dia_chi', address);
                formData.append('update_location', '1');
                
                fetch('index.php?ctrl=user&act=updateLocation', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(result => {
                    if (result.success) {
                        console.log('IP-based address updated:', address);
                    }
                });
            }
        })
        .catch(error => console.error('Error getting IP location:', error));
}

// Auto detect location on page load if user is logged in
document.addEventListener('DOMContentLoaded', function() {
    // Check if user is logged in (you can modify this logic based on your session)
    if (document.body.textContent.includes('Logout') || 
        document.querySelector('a[href*="logout"]')) {
        detectCurrentLocation();
    }
});
</script>
