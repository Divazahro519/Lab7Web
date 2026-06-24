<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<style>
    .header-action {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
    }

    .search-container {
        display: flex;
        gap: 10px;
    }

    .search-input {
        padding: 10px 15px;
        border: 1px solid var(--border-color);
        border-radius: 8px;
        width: 250px;
        font-size: 14px;
    }

    /* Style tambahan untuk dropdown kategori agar serasi */
    .category-select {
        padding: 10px 15px;
        border: 1px solid var(--border-color);
        border-radius: 8px;
        background-color: #fff;
        color: #4b5563;
        font-size: 14px;
        cursor: pointer;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        border-radius: 12px;
        overflow: hidden;
        margin-top: 10px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.02);
    }

    th {
        background-color: var(--table-header);
        color: var(--text-main);
        padding: 14px 18px;
        font-weight: 600;
        text-align: left;
        font-size: 14px;
    }

    td {
        padding: 14px 18px;
        border-bottom: 1px solid var(--border-color);
        color: #4b5563;
        font-size: 14px;
        vertical-align: middle;
    }

    tr:last-child td {
        border-bottom: none;
    }

    tr:hover td {
        background-color: #f9fafb;
    }

    .badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }
    .badge-success { background-color: #d1fae5; color: #065f46; }
    .badge-secondary { background-color: #f3f4f6; color: #374151; }

    .action-links a {
        text-decoration: none;
        font-weight: 600;
        font-size: 14px;
        margin-right: 10px;
    }
    .link-edit { color: #6366f1; }
    .link-edit:hover { color: #4338ca; }
    .link-delete { color: #ef4444; }

    .pagination-container ul {
        display: flex;
        list-style: none;
        padding-left: 0;
        gap: 5px;
        justify-content: center;
        margin-top: 25px;
    }
    .pagination-container li a {
        display: block;
        padding: 8px 14px;
        border: 1px solid var(--border-color);
        border-radius: 6px;
        color: var(--text-muted);
        text-decoration: none;
        font-size: 14px;
    }
    .pagination-container li.active a, .pagination-container li a:hover {
        background-color: var(--text-main);
        color: #fff;
        border-color: var(--text-main);
    }

    .img-thumb {
        width: 60px;
        height: 45px;
        object-fit: cover;
        border-radius: 6px;
        border: 1px solid var(--border-color);
        background-color: #f3f4f6;
        display: block;
    }
    .no-img {
        font-size: 11px;
        color: var(--text-muted);
        font-style: italic;
    }

    /* INDIKATOR LOADING PASTEL (TUGAS 3) */
    #loading-indicator {
        display: none;
        text-align: center;
        padding: 15px;
        font-size: 14px;
        color: #6366f1;
        font-weight: 600;
    }
    .spinner {
        display: inline-block;
        width: 16px;
        height: 16px;
        border: 2px solid #e0e7ff;
        border-radius: 50%;
        border-top-color: #6366f1;
        animation: spin 0.8s linear infinite;
        margin-right: 8px;
        vertical-align: middle;
    }
    @keyframes spin {
        to { transform: rotate(360deg); }
    }
</style>

<div class="header-action">
    <h2><?= $title; ?></h2>
    <a href="<?= base_url('/admin/artikel/add'); ?>" class="btn">+ Tambah Artikel</a>
</div>

<form id="search-form">
    <div class="search-container">
        <input type="text" id="search-box" class="search-input" value="<?= $q ?? ''; ?>" placeholder="Cari judul artikel...">
        
        <select id="category-filter" class="category-select">
            <option value="">Semua Kategori</option>
            <?php if(isset($kategori)): foreach($kategori as $k): ?>
                <option value="<?= $k['id_kategori']; ?>"><?= $k['nama_kategori']; ?></option>
            <?php endforeach; endif; ?>
        </select>

        <button type="submit" class="btn">Cari</button>
    </div>
</form>

<div id="loading-indicator">
    <span class="spinner"></span> Memuat data artikel...
</div>

<table>
    <thead>
        <tr>
            <th style="width: 50px;">ID</th>
            <th style="width: 80px;">Gambar</th> 
            <th>Judul Artikel</th>
            <th style="width: 100px;">Status</th>
            <th style="width: 150px; text-align: center;">Aksi</th>
        </tr>
    </thead>
    <tbody id="article-list"></tbody>
</table>

<div class="pagination-container" id="pagination-list"></div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function() {
    const articleList = $('#article-list');
    const paginationList = $('#pagination-list');
    const searchForm = $('#search-form');
    const searchBox = $('#search-box');
    const categoryFilter = $('#category-filter');
    const loadingIndicator = $('#loading-indicator');
    const baseUrl = '<?= base_url(); ?>';

    // Fungsi Utama AJAX Fetch Data
    const fetchData = (url) => {
        loadingIndicator.show(); // Tampilkan loading (Tugas 3)
        articleList.css('opacity', '0.5');

        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            success: function(data) {
                loadingIndicator.hide(); // Sembunyikan loading setelah sukses
                articleList.css('opacity', '1');
                
                renderArticles(data.artikel);
                renderPagination(data.pager, data.q, data.kategori_id);
            },
            error: function() {
                loadingIndicator.hide();
                articleList.css('opacity', '1');
                alert('Gagal memuat data dari server.');
            }
        });
    };

    // Fungsi Render Baris Tabel Artikel
    const renderArticles = (articles) => {
        let html = '';
        
        if (articles.length > 0) {
            articles.forEach(row => {
                // Penentuan Tampilan Gambar Thumbnail
                let imageHtml = row.gambar 
                    ? `<img src="${baseUrl}/gambar/${row.gambar}" class="img-thumb" alt="Thumb">` 
                    : `<span class="no-img">No Image</span>`;
                
                // Penentuan Badge Status
                let badgeClass = row.status == 1 ? 'badge-success' : 'badge-secondary';
                let badgeText = row.status == 1 ? 'Aktif' : 'Draft';

                html += `<tr>
                    <td>${row.id}</td>
                    <td>${imageHtml}</td>
                    <td><strong>${row.judul}</strong></td>
                    <td><span class="badge ${badgeClass}">${badgeText}</span></td>
                    <td style="text-align: center;" class="action-links">
                        <a href="${baseUrl}/admin/artikel/edit/${row.id}" class="link-edit">Ubah</a>
                        <a href="${baseUrl}/admin/artikel/delete/${row.id}" class="link-delete" onclick="return confirm('Apakah Anda yakin ingin menghapus artikel ini?')">Hapus</a>
                    </td>
                </tr>`;
            });
        } else {
            html += `<tr>
                <td colspan="5" style="text-align: center; color: var(--text-muted); padding: 30px;">
                    Belum ada data atau artikel tidak ditemukan.
                </td>
            </tr>`;
        }
        
        articleList.html(html);
    };

    // Fungsi Render Tautan Pagination List
    const renderPagination = (pager, q, kategori_id) => {
        let html = '<ul>';
        
        if (pager && pager.links && pager.links.length > 0) {
            pager.links.forEach(link => {
                // Suntik parameter filter pencarian & kategori ke URL pagination agar tidak hilang saat klik halaman
                let targetUrl = link.url ? `${link.url}&q=${q}&kategori_id=${kategori_id}` : '#';
                let activeClass = link.active ? 'active' : '';

                html += `<li class="${activeClass}">
                    <a class="page-link" href="${targetUrl}">${link.title}</a>
                </li>`;
            });
        }
        
        html += '</ul>';
        paginationList.html(html);
    };

    // Handler Submit Form Pencarian
    searchForm.on('submit', function(e) {
        e.preventDefault();
        const q = searchBox.val();
        const kategori_id = categoryFilter.val();
        fetchData(`${baseUrl}/admin/artikel?q=${q}&kategori_id=${kategori_id}`);
    });

    // Handler Filter Otomatis saat Dropdown Kategori Berubah
    categoryFilter.on('change', function() {
        searchForm.trigger('submit');
    });

    // Intersepsi Klik Tombol Pagination Link Agar Berjalan via AJAX
    $(document).on('click', '.pagination-container a', function(e) {
        e.preventDefault();
        let targetUrl = $(this).attr('href');
        if (targetUrl && targetUrl !== '#') {
            fetchData(targetUrl);
        }
    });

    // Pemuatan Awal Data (Initial Load) Saat Halaman Pertama Kali Dibuka
    fetchData(`${baseUrl}/admin/artikel`);
});
</script>

<?= $this->endSection() ?>