<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Admin - Portal Artikel</title>
    <style>
        :root {
            --bg-gradient-1: #e0e7ff; 
            --bg-gradient-2: #e0f2fe; 
            --primary-pastel: #a5b4fc; 
            --primary-hover: #818cf8;
            --text-main: #4f46e5;
            --border-color: #e5e7eb;
            --danger-text: #ef4444;
            --danger-bg: #fee2e2;
        }

        body {
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background: linear-gradient(135deg, var(--bg-gradient-1), var(--bg-gradient-2));
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .register-container {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(10px); 
            -webkit-backdrop-filter: blur(10px);
            padding: 35px;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(165, 180, 252, 0.25);
            width: 100%;
            max-width: 380px;
            border: 1px solid rgba(255, 255, 255, 0.6);
            margin: 20px;
        }

        .register-header {
            text-align: center;
            margin-bottom: 25px;
        }

        .register-header h2 {
            margin: 0;
            color: var(--text-main);
            font-size: 24px;
            font-weight: 700;
        }

        .register-header p {
            margin: 6px 0 0 0;
            color: #6b7280;
            font-size: 13px;
        }

        .alert-error {
            background-color: var(--danger-bg);
            color: var(--danger-text);
            padding: 10px;
            border-radius: 8px;
            font-size: 12px;
            margin-bottom: 20px;
            border: 1px solid rgba(239, 68, 68, 0.1);
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 6px;
            color: #4b5563;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-control {
            width: 100%;
            padding: 11px 14px;
            border: 1px solid var(--border-color);
            background: rgba(255, 255, 255, 0.9);
            border-radius: 8px;
            box-sizing: border-box;
            font-size: 14px;
            color: #1f2937;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary-hover);
            box-shadow: 0 0 0 3px rgba(165, 180, 252, 0.3);
        }

        .btn-register {
            width: 100%;
            background-color: var(--primary-pastel);
            color: #ffffff;
            border: none;
            padding: 12px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
        }

        .btn-register:hover {
            background-color: var(--primary-hover);
        }

        .register-footer {
            margin-top: 20px;
            text-align: center;
            font-size: 13px;
            color: #6b7280;
        }

        .register-footer a {
            color: var(--text-main);
            text-decoration: none;
            font-weight: 600;
        }
    </style>
</head>
<body>

    <div class="register-container">
        <div class="register-header">
            <h2>Sign Up</h2>
            <p>Buat akun administrator baru</p>
        </div>

        <?php if (isset($validation)): ?>
            <div class="alert-error">
                <?= $validation->listErrors(); ?>
            </div>
        <?php endif; ?>

        <form action="" method="post">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" name="username" id="username" class="form-control" placeholder="username_admin" value="<?= old('username'); ?>" required autocomplete="off">
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" name="email" id="email" class="form-control" placeholder="admin@email.com" value="<?= old('email'); ?>" required autocomplete="off">
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" class="form-control" placeholder="Min. 5 karakter" required>
            </div>

            <div class="form-group">
                <label for="confirm_password">Konfirmasi Password</label>
                <input type="password" name="confirm_password" id="confirm_password" class="form-control" placeholder="Ulangi password" required>
            </div>

            <button type="submit" class="btn-register">Daftar Akun Baru</button>
        </form>

        <div class="register-footer">
            Sudah punya akun? <a href="<?= base_url('user/login'); ?>">Login di sini</a>
        </div>
    </div>

</body>
</html>