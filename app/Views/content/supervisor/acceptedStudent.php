<?= $this->extend('layout/supervisor_nav') ?>

<?= $this->section('stylePattern') ?>
    <link rel="stylesheet" href="<?= base_url('assets/style/shared/pageTitle.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/style/supervisor/acceptedStudent.css') ?>">

    <link rel="stylesheet" href="<?= base_url('assets/library/pop/css/dialogbox_acceptedStudent.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('scriptPattern') ?>
    <script src="<?= base_url('assets/library/pop/js/jquery.dialogbox.js') ?>"></script>

    <script src="<?= base_url('assets/script/supervisor/acceptedStudent.js') ?>"></script>
<?= $this->endSection() ?>

<?= $this->section('main') ?>
<?= view('shared/page_title', ['title' => 'My Student', 'role' => '2024/2025']) ?>

    <div class="container py-5">
        <div class="row g-4">
            <!-- Repeat this column for each card -->
            <?php for ($i = 0; $i < 6; $i++): ?>
                <div class="col-md-4">
                    <div class="card position-relative">
                        <button class="remove-btn btnDialog" id="" data-id="<?= $i; ?>">Remove</button>

                        <img src="<?= getAvatar(); ?>" alt="Profile Picture">
                        <div class="card-body">
                            <h5 class="card-title">Name: lorem</h5>
                            <p class="card-text">Title: <span>Development of Multi-Authentication on E-commerce System</span></p>
                        </div>
                    </div>
                </div>
            <?php endfor ?>
        </div>
    </div>
    <div id="dialog"></div>

<?= $this->endSection() ?>