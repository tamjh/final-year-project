<?= $this->extend('layout/student_nav') ?>

<?= $this->section('stylePattern') ?>
    <link rel="stylesheet" href="<?= base_url('assets/style/shared/pageTitle.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/style/student/profile.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('scriptPattern') ?>
    <script src="<?= base_url('assets/script/student/profile.js'); ?>"></script>
<?= $this->endSection() ?>

<?= $this->section('main') ?>
    <!--    <div class="blk"></div>-->
<?= view('shared/page_title', ['title' => 'Dashboard', 'role' => 'student']) ?>

click the button


<?= $this->endSection() ?>