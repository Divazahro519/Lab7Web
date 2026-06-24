<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? $title : 'Portal Berita'; ?></title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7fc;
            margin: 0;
            padding: 0;
            color: #374151;
        }

        header {
            background-color: #ffffff;
            padding: 20px 40px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }

        header h1 {
            margin: 0;
            color: #4f46e5;
            font-size: 24px;
        }

        nav {
            background-color: #1e3a8a;
            padding: 10px 40px;
        }

        nav a {
            color: #ffffff;
            text-decoration: none;
            margin-right: 20px;
            font-weight: 600;
            font-size: 14px;
        }

        .main-wrapper {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 30px;
        }

        .content-area {
            background: #ffffff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.02);
        }

        .article-card {
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 25px;
            margin-bottom: 25px;
        }

        .article-card:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }

        .article-card h2 {
            margin: 0 0 5px 0;
            color: #1f2937;
            font-size: 22px;
        }

        .category-badge {
            display: inline-block;
            background-color: #e0e7ff;
            color: #4338ca;
            padding: 3px 10px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 15px;
        }

        .article-img {
            max-width: 100%;
            width: 100%;
            max-height: 380px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 15px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            display: block;
        }

        .article-card p {
            line-height: 1.6;
            color: #4b5563;
            font-size: 15px;
            margin: 0;
        }

        .sidebar {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .widget {
            background: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0,0,0,0.02);
            border: 1px solid #e5e7eb;
        }

        .widget-title {
            background-color: #3b82f6;
            color: #ffffff;
            padding: 12px 15px;
            margin: 0;
            font-size: 15px;
            font-weight: 600;
        }

        .widget-content {
            padding: 15px;
            font-size: 14px;
            line-height: 1.5;
            color: #4b5563;
        }

        .widget-content ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .widget-content ul li {
            margin-bottom: 10px;
        }

        .widget-content ul li a {
            color: #3b82f6;
            text-decoration: none;
        }

        footer {
            background-color: #1f2937;
            color: #9ca3af;
            text-align: center;
            padding: 15px;
            font-size: 12px;
            margin-top: 50px;
        }
    </style>
</head>
<body>

    <header>
        <h1>Admin Portal Berita</h1>
    </header>

    <nav>
        <a href="<?= base_url('/artikel'); ?>">Home</a>
        <a href="<?= base_url('/admin/artikel'); ?>">Dashboard Admin</a>
    </nav>

    <div class="main-wrapper">
        <div class="content-area">
            <?php if(isset($artikel) && !empty($artikel)): foreach($artikel as $row): ?>
                <div class="article-card">
                    <h2><?= $row['judul']; ?></h2>
                    
                    <span class="category-badge">
                        <?= !empty($row['nama_kategori']) ? $row['nama_kategori'] : 'Umum'; ?>
                    </span>
                    
                    <?php if (!empty($row['gambar']) && file_exists(ROOTPATH . 'public/gambar/' . $row['gambar'])): ?>
                        <img src="<?= base_url('gambar/' . $row['gambar']); ?>" class="article-img" alt="Gambar">
                    <?php endif; ?>

                    <p><?= $row['isi']; ?></p>
                </div>
            <?php endforeach; else: ?>
                <p style="text-align: center; color: #9ca3af; padding: 40px 0;">Belum ada artikel yang diterbitkan.</p>
            <?php endif; ?>
        </div>

        <div class="sidebar">
            <div class="widget">
                <h3 class="widget-title">Widget Header</h3>
                <div class="widget-content">
                    <ul>
                        <li><a href="#">Panduan Kuliah</a></li>
                        <li><a href="#">Informatika UPB</a></li>
                    </ul>
                </div>
            </div>

            <div class="widget">
                <h3 class="widget-title">Widget Text</h3>
                <div class="widget-content">
                    Selamat datang di Portal Berita Praktikum. Modul ini mendemonstrasikan integrasi penuh sistem basis data relasional menggunakan framework CodeIgniter 4.
                </div>
            </div>
        </div>
    </div>

    <footer>
        &copy; Universitas Pelita Bangsa
    </footer>

</body>
</html>