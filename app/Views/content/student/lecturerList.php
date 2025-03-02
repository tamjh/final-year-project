<?= $this->extend('layout/student_nav') ?>

<?= $this->section('stylePattern') ?>
<link rel="stylesheet" href="<?= base_url('assets/style/student/lecturerList.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/library/pagination/simplePagination.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('scriptPattern') ?>
<script src="<?= base_url('assets/script/student/lecturerList.js'); ?>"></script>
<script src="<?= base_url('assets/library/pagination/jquery.simplePagination.js'); ?>"></script>
<script>
    var isRequest = <?= json_encode($isRequest) ?>;
</script>
<?= $this->endSection() ?>

<?= $this->section('main') ?>
<?= view('shared/page_title', ['title' => 'Supervisor List']) ?>

<div class="top container">
    <div class="selection-list">
        <a href="<?= route_to('student_lecturerList') ?>"><p class="selected">Supervisor</p></a> |
        <a href="<?= route_to('undergraduateApplication') ?>"><p>Application</p></a>
    </div>

    <?php
        if ($isRequest) {
            ?>
        <div class="alert alert-warning">
            You are request to DR.<?= esc($isRequest['sv_name']) ?>. Please waiting for approval.
        </div>
    <?php
        }
    ?>

    <div class="lect-list">
        <div class="paginated-items">

            <?php if (isset($supervisors)) {
                foreach ($supervisors as $supervisor): ?>
                    <a href="<?= route_to('lecturerDetail', $supervisor['sv_id']) ?>">
                        <div class="row lec-cont">
                            <div class="lect col-md-10 col-sm-12 ">
                                <div>
                                    <div class="lect-name">DR.<?= esc($supervisor['sv_name']) ?></div>
                                    <div class="lect_quota">(<?= esc($supervisor['quota']['qt_leave']) ?> / <?= esc($supervisor['quota']['qt_total']) ?>)</div>
                                </div>
                            </div>
                            <div class="col-md-2 col-sm-12 d-flex justify-content-center align-items-center">
                                <a id="submit-application" href="<?= route_to("sendApplication", $supervisor['sv_id']) ?>" onclick=""><button  class="applyButton btn btn-primary">Apply</button></a>
                            </div>
                        </div>
                    </a>
                <?php endforeach;
            } ?>
        </div>
        <div class="pagination-controls"></div>
    </div>
</div>

<?= $this->endSection() ?>
