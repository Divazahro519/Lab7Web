<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
    <h1><?= $title; ?></h1>
    <hr>
    <?php if($artikel): foreach($artikel as $row): ?>
        <article class="entry">
            <h2><a href="<?= base_url('/artikel/'.$row['slug']);?>"><?= $row['judul']; ?></a></h2>
            <p><?= substr($row['isi'], 0, 200); ?></p>
        </article>
    <?php endforeach; endif; ?>
<?= $this->endSection() ?>