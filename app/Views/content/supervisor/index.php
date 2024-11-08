<?= $this->extend('layout/supervisor_nav') ?>

<?= $this->section('stylePattern')?>
<link rel="stylesheet" href="<?= base_url('assets/style/test.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('main') ?>
    <p>2. I am <?= user_role() ?></p>   
<?= $this->endSection() ?>
    