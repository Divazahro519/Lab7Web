<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<style>
    .text-danger {
        color: #ef4444;
        font-size: 12px;
        font-weight: 600;
        margin-top: 5px;
        display: block;
    }
    .is-invalid {
        border-color: #fca5a5 !important;
        background-color: #fef2f2;
    }
</style>

<div style="max-width: 700px; margin: 0 auto;">
    <h2><?= $title; ?></h2>
    <p style="color: var(--text-muted); margin-bottom: 30px;">Silakan isi formulir di bawah ini untuk menambahkan artikel baru ke database.</p>

    <form action="" method="post" enctype="multipart/form-data">
        <div class="form-group">
            <label for="judul">Judul Artikel</label>
            <input type="text" name="judul" id="judul" class="form-control <?= isset($validation) && $validation->hasError('judul') ? 'is-invalid' : ''; ?>" value="<?= set_value('judul'); ?>" placeholder="Masukkan judul menarik...">
            <?php if (isset($validation) && $validation->hasError('judul')): ?>
                <span class="text-danger"><?= $validation->getError('judul'); ?></span>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="id_kategori">Kategori Artikel</label>
            <select name="id_kategori" id="id_kategori" class="form-control" required>
                <option value="">-- Pilih Kategori Relasi --</option>
                <?php foreach($kategori as $k): ?>
                    <option value="<?= $k['id_kategori']; ?>" <?= set_select('id_kategori', $k['id_kategori']); ?>><?= $k['nama_kategori']; ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="isi">Isi Konten</label>
            <textarea name="isi" id="isi" rows="8" class="form-control <?= isset($validation) && $validation->hasError('isi') ? 'is-invalid' : ''; ?>" placeholder="Tulis isi pembahasan artikel di sini..."><?= set_value('isi'); ?></textarea>
            <?php if (isset($validation) && $validation->hasError('isi')): ?>
                <span class="text-danger"><?= $validation->getError('isi'); ?></span>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="gambar">File Gambar Pendukung</label>
            <input type="file" name="gambar" id="gambar" class="form-control <?= isset($validation) && $validation->hasError('gambar') ? 'is-invalid' : ''; ?>" style="padding: 8px;">
            <?php if (isset($validation) && $validation->hasError('gambar')): ?>
                <span class="text-danger"><?= $validation->getError('gambar'); ?></span>
            <?php endif; ?>
        </div>

        <div style="margin-top: 30px; display: flex; gap: 10px;">
            <button type="submit" class="btn">Simpan Artikel</button>
            <a href="<?= base_url('/admin/artikel'); ?>" class="btn btn-danger">Batal</a>
        </div>
    </form>
</div>

<?= $this->endSection() ?>