<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Login Administrator'; ?></title>
    <style>
        /* Base Glassmorphism & Soft Pastel Theme Style */
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #e0c3fc 0%, #8ec5fc 100%);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .login-container {
            background: rgba(255, 255, 255, 0.75);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.4);
            width: 100%;
            max-width: 400px;
            box-sizing: border-box;
        }
        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }
        .login-header h2 {
            margin: 0;
            color: #4a5568;
            font-size: 28px;
            font-weight: 700;
        }
        .login-header p {
            margin: 5px 0 0 0;
            color: #718096;
            font-size: 14px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #4a5568;
            font-size: 13px;
            font-weight: 600;
        }
        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid rgba(142, 197, 252, 0.5);
            border-radius: 10px;
            box-sizing: border-box;
            background: rgba(255, 255, 255, 0.9);
            font-size: 14px;
            color: #2d3748;
            transition: all 0.3s ease;
        }
        .form-control:focus {
            outline: none;
            border-color: #a0c4ff;
            box-shadow: 0 0 8px rgba(142, 197, 252, 0.5);
        }
        .btn-login {
            width: 100%;
            padding: 12px;
            background: #9fa8da;
            border: none;
            border-radius: 10px;
            color: white;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s ease;
            box-shadow: 0 4px 15px rgba(159, 168, 218, 0.4);
            margin-top: 10px;
        }
        .btn-login:hover {
            background: #8c98d8;
        }
        /* Alert Notification Soft Pastel */
        .alert {
            padding: 12px 15px;
            border-radius: 10px;
            font-size: 13px;
            margin-bottom: 20px;
            text-align: center;
        }
        .alert-danger {
            background-color: #ffebee;
            color: #c62828;
            border: 1px solid #ffcdd2;
        }
        .alert-success {
            background-color: #e8f5e9;
            color: #2e7d32;
            border: 1px solid #c8e6c9;
        }
        .login-footer {
            text-align: center;
            margin-top: 25px;
            font-size: 13px;
            color: #718096;
        }
        .login-footer a {
            color: #5c6bc0;
            text-decoration: none;
            font-weight: 600;
        }
        .login-footer a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="login-container">
    <div class="login-header">
        <h2>Sign In</h2>
        <p>Masuk ke Dashboard Admin</p>
    </div>

    <?php if (session()->getFlashdata('error')) : ?>
        <div class="alert alert-danger">
            <?= session()->getFlashdata('error'); ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('success')) : ?>
        <div class="alert alert-success">
            <?= session()->getFlashdata('success'); ?>
        </div>
    <?php endif; ?>

    <form action="" method="post">
        <?= csrf_field(); ?> <div class="form-group">
            <label for="email">EMAIL ADDRESS</label>
            <input type="email" name="email" id="email" class="form-control" placeholder="admin@email.com" required autocomplete="off" value="<?= old('email'); ?>">
        </div>

        <div class="form-group">
            <label for="password">PASSWORD</label>
            <input type="password" name="password" id="password" class="form-control" placeholder="Masukkan password" required>
        </div>

        <button type="submit" class="btn-login">Masuk ke Dashboard</button>
    </form>

    <div class="login-footer">
        Belum punya akun? <a href="<?= base_url('user/register'); ?>">Daftar di sini</a>
    </div>
</div>

</body>
</html>