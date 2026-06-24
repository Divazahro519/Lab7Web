<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Dashboard Admin'; ?></title>
    <style>
        :root {
            --bg-color: #f4f7fc;
            --card-bg: #ffffff;
            --primary-pastel: #a5b4fc; /* Biru pastel cerah */
            --primary-hover: #818cf8;
            --text-main: #4f46e5; /* Indigo */
            --text-muted: #6b7280;
            --table-header: #e0e7ff;
            --border-color: #e5e7eb;
            --danger-pastel: #fca5a5;
            --danger-hover: #ef4444;
        }

        body {
            background-color: var(--bg-color);
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            color: #374151;
            margin: 0;
            padding: 0;
        }

        /* Navbar Layout */
        nav {
            background-color: var(--card-bg);
            padding: 15px 40px;
            box-shadow: 0 2px 4px rgba(165, 180, 252, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        nav .brand {
            font-size: 20px;
            font-weight: 700;
            color: var(--text-main);
            text-decoration: none;
        }

        nav .nav-links a {
            color: var(--text-muted);
            text-decoration: none;
            margin-left: 20px;
            font-weight: 500;
            transition: color 0.3s;
        }

        nav .nav-links a:hover {
            color: var(--text-main);
        }

        /* Container Content */
        .container {
            max-width: 1100px;
            margin: 40px auto;
            background: var(--card-bg);
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(165, 180, 252, 0.15);
        }

        h2 {
            color: var(--text-main);
            margin-top: 0;
            margin-bottom: 20px;
            font-size: 24px;
        }

        /* UI Buttons */
        .btn {
            display: inline-block;
            background-color: var(--primary-pastel);
            color: #ffffff;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 14px;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn:hover {
            background-color: var(--primary-hover);
            transform: translateY(-1px);
        }

        .btn-danger {
            background-color: var(--danger-pastel);
        }

        .btn-danger:hover {
            background-color: var(--danger-hover);
        }

        /* Form Styling */
        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            color: #4b5563;
        }

        .form-control {
            width: 100%;
            padding: 12px;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            box-sizing: border-box;
            font-size: 14px;
            transition: border-color 0.3s;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary-hover);
            box-shadow: 0 0 0 3px rgba(165, 180, 252, 0.3);
        }
    </style>
</head>
<body>

    <nav>
        <a href="<?= base_url('/admin/artikel'); ?>" class="brand">Admin Dashboard</a>
        <div class="nav-links">
            <a href="<?= base_url('/artikel'); ?>" target="_blank">Lihat Web</a>
            <a href="<?= base_url('/user/logout'); ?>" style="color: #ef4444;">Logout</a>
        </div>
    </nav>

    <div class="container">
        <?= $this->renderSection('content') ?>
    </div>

</body>
</html>