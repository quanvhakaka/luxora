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

        .field.full {
            grid-column: 1 / -1;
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
        <h1>Cap nhat nguoi dung</h1>
        <p>Dieu chinh thong tin tai khoan va vai tro trong he thong quan tri.</p>
    </section>

    <section class="form-card">
        <form action="?ctrl=admin&act=SubmitUpdateUser&id=<?= $user['id'] ?>" method="post">
            <input type="hidden" name="id" value="<?= $user['id'] ?>">

            <div class="form-grid">
                <div class="field full">
                    <label for="ho_ten">Ho ten</label>
                    <input id="ho_ten" name="ho_ten" value="<?= htmlspecialchars($user['ho_ten']) ?>">
                </div>

                <div class="field">
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email" value="<?= htmlspecialchars($user['email']) ?>">
                </div>

                <div class="field">
                    <label for="so_dien_thoai">So dien thoai</label>
                    <input id="so_dien_thoai" name="so_dien_thoai" value="<?= htmlspecialchars($user['so_dien_thoai']) ?>">
                </div>

                <div class="field full">
                    <label for="dia_chi">Dia chi</label>
                    <input id="dia_chi" name="dia_chi" value="<?= htmlspecialchars($user['dia_chi']) ?>">
                </div>

                <div class="field">
                    <label for="vai_tro">Vai tro</label>
                    <select id="vai_tro" name="vai_tro">
                        <option <?= $user['vai_tro'] == 'khach_hang' ? 'selected' : '' ?> value="khach_hang">Khach hang</option>
                        <option <?= $user['vai_tro'] == 'admin' ? 'selected' : '' ?> value="admin">Admin</option>
                    </select>
                </div>
            </div>

            <div class="actions">
                <a href="?ctrl=admin&act=users" class="btn btn-secondary">Quay lai</a>
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-floppy-disk"></i>
                    Cap nhat tai khoan
                </button>
            </div>
        </form>
    </section>
</main>
