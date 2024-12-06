<?= $this->extend('layout/student_nav') ?>

<?= $this->section('stylePattern') ?>
<link rel="stylesheet" href="<?= base_url('assets/style/student/applicationDetail.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('scriptPattern') ?>
<!--<script src="--><?php //= base_url('assets/script/student/lecturerList.js'); ?><!--"></script>-->
<?= $this->endSection() ?>

<?= $this->section('main') ?>

<?= view("shared/backbtn"); ?>

<?= view('shared/page_title', ['title' => 'Application Result']) ?>

<div class="top container my-4 p-3 border rounded">
    <div class="row mb-3">
        <div class="col-12">
            <p class="lect-name fw-bold text-truncate">DR.XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX</p>
        </div>
    </div>
    <div class="row align-items-center mb-3">
        <div class="col-md-6 col-sm-12">
            <p class="mb-0">Result: <span class="badge bg-danger custom-badge">Reject</span></p>
        </div>
    </div>
    <div class="row mb-2">
        <div class="col-12">
            <p class="mb-1 fw-semibold">Message:</p>
        </div>
    </div>
    <div class="row">
        <div class="col-12">
            <div class="alert alert-secondary" role="alert">
                This idea is too general, please provide more creative and functional ideas.
            </div>
        </div>
    </div>
</div>



<?= $this->endSection() ?>
