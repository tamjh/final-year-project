<?= $this->extend('layout/coordinator_nav') ?>

<?= $this->section('main') ?>
    <p>2. I am <?= user_role() ?></p>   
<?= $this->endSection() ?>
