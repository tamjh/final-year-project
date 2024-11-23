<?= $this->extend('layout/student_nav') ?>

<?= $this->section('stylePattern') ?>
<link rel="stylesheet" href="<?= base_url('assets/style/student/lecturerList.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('scriptPattern') ?>
<script src="<?= base_url('assets/script/student/lecturerList.js'); ?>"></script>
<?= $this->endSection() ?>

<?= $this->section('main') ?>
<?= view('shared/page_title', ['title' => 'Supervisor List']) ?>

<div class="top container">
    <div class="selection-list">
        <a href="<?= route_to('student_lecturerList') ?>"><p class="selected">Supervisor</p></a> |
        <a href="<?= route_to('undergraduateApplication') ?>"><p>Application</p></a>
    </div>

    <?php for ($i = 0; $i < 7; $i++): ?>
        <a href="<?= route_to('lecturerDetail', $i) ?>">
            <div class="row lec-cont">
                <div class="lect col-md-10 col-sm-12 d-flex justify-content-between align-items-center">
                    <div>
                        <div class="lect-name">DR.XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX</div>
                        <div class="lect_quota">(5 / 6)</div>
                    </div>
                </div>
                <div class="col-md-2 col-sm-12 d-flex justify-content-center align-items-center">
                    <button class="btn btn-primary">Apply</button>
                </div>
            </div>
        </a>
    <?php endfor; ?>
</div>

<?= $this->endSection() ?>
