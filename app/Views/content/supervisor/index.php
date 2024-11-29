<?= $this->extend('layout/supervisor_nav') ?>

<?= $this->section('stylePattern') ?>
    <link rel="stylesheet" href="<?= base_url('assets/style/shared/pageTitle.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/style/supervisor/dashboard.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('scriptPattern') ?>
    <script src="<?= base_url('assets/script/coordinator/profile.js'); ?>"></script>
<?= $this->endSection() ?>

<?= $this->section('main') ?>
    <!--    <div class="blk"></div>-->
<?= view('shared/page_title', ['title' => 'Dashboard', 'role' => 'Supervisor']) ?>

    <div class="container">
        <?php for ($i = 0; $i < 5; $i++): ?>
            <a href="#">
                <div class="announcement">
                    <div class="announ-title"><h1>Schedule for submit Form A</h1></div>
                    <div class="announ-time"><i>From FSKTM: 2024-03-01 02:30:12PM</i></div>
                    <div class="announ-details"><p>Every student plz submit Form A before week 1. Refer Form A! Thank
                            You</p></div>
                </div>
            </a>
        <?php endfor; ?>
    </div>


<?= $this->endSection() ?>