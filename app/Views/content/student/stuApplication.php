<?= $this->extend('layout/student_nav') ?>

<?= $this->section('stylePattern') ?>
<link rel="stylesheet" href="<?= base_url('assets/style/student/studentApplication.css') ?>"></link>
<?= $this->endSection() ?>

<?= $this->section('scriptPattern') ?>
<script src="<?= base_url('assets/script/student/lecturerList.js'); ?>"></script>
<?= $this->endSection() ?>

<?= $this->section('main') ?>
<?= view('shared/page_title', ['title' => 'Supervisor List']) ?>

<div class="top container">
    <div class="selection-list">
        <a href="<?= route_to('stu_lecturerList') ?>"><p>Supervisor</p></a> |
        <a href="<?= route_to('undergraduateApplication') ?>"><p class="selected">Application</p></a>
    </div>
    <a href="<?= route_to('applicationDetail') ?>">
        <div class="row lec-cont">
            <div class="lect col-md-10 col-sm-12 d-flex justify-content-between align-items-center">
                <div>
                    <div class="lect-name">DR.XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX</div>
                </div>
            </div>
            <div class="col-md-2 col-sm-12 d-flex justify-content-center align-items-center">
                <button class="btn btn-danger">Reject</button>
            </div>
        </div>
    </a>
    <a href="<?= route_to('applicationDetail') ?>">
        <div class="row lec-cont">
            <div class="lect col-md-10 col-sm-12 d-flex justify-content-between align-items-center">
                <div>
                    <div class="lect-name">DR.XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX</div>
                </div>
            </div>
            <div class="col-md-2 col-sm-12 d-flex justify-content-center align-items-center">
                <button class="btn btn-success">Accept</button>
            </div>
        </div>
    </a>
</div>

<?= $this->endSection() ?>
