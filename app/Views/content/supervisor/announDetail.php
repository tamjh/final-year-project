<?= $this->extend('layout/supervisor_nav') ?>

<?= $this->section('stylePattern') ?>
    <link rel="stylesheet" href="<?= base_url('assets/style/shared/pageTitle.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/style/supervisor/announDetail.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('scriptPattern') ?>
    <script src="<?= base_url('assets/script/student/profile.js'); ?>"></script>
<?= $this->endSection() ?>

<?= $this->section('main') ?>

<?= view("shared/backbtn") ?>

    <!--    <div class="blk"></div>-->
<?= view('shared/page_title', ['title' => 'Announcement']) ?>
    <div class="top container">
        <div class="anno-info">
            <p>Title: <b><?= $data['ann_title'] ?></b></p>
            <p>Date: <b><?= $data['created_at'] ?></b></p>
        </div>

        <div class="anno-content">
            <?= $data['ann_detail'] ?>
        </div>
    </div>


<?= $this->endSection() ?>