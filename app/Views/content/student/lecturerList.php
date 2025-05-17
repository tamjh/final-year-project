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
    if (!empty($isRequest)) {
        if ($isRequest['app_status'] == 'pending') {
            ?>
            <div class="alert alert-warning">
                You are request to <?= esc($isRequest['sv_name']) ?>. Please waiting for approval.
            </div>
            <?php
        } else if ($isRequest['app_status'] == 'accepted') {
            ?>
            <div class="alert alert-success">
                You are accepted to <?= esc($isRequest['sv_name']) ?>. Congratulation!
            </div>
            <?php
        }
    }
    ?>

    <?php if(getIsCurrentBatch()): ?>
        <div class="lect-list">
            <div class="paginated-items">
                <?php if (isset($supervisors)) {
                    foreach ($supervisors as $supervisor): ?>
                        <div class="row lec-cont">
                            <div class="lect col-md-8 col-sm-12">
                                <a href="<?= route_to('lecturerDetail', $supervisor['sv_id']) ?>" class="lect-link">
                                    <div>
                                        <div class="lect-name"><?= esc($supervisor['sv_name']) ?></div>
                                        <div class="lect_quota">Available Quota: <?= esc($supervisor['quota']['qt_total']-$supervisor['quota']['qt_used']) ?>
                                            / <?= esc($supervisor['quota']['qt_total']) ?>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="col-md-4 col-sm-12 d-flex justify-content-center align-items-center">
                                <button class="applyButton btn btn-primary" data-id="<?= $supervisor['sv_id'] ?>"
                                        data-name="<?= $supervisor['sv_name'] ?>">Apply
                                </button>
                            </div>
                        </div>
                    <?php endforeach;
                } ?>
            </div>
            <div class="control-class" style="float: right;">
                <div class="pagination-controls"></div>
            </div>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <i class="fas fa-user-graduate"></i>
            <h2>Not Student in This Batch</h2>
            <p>You are not belonging to this batch.</p>
        </div>
    <?php endif; ?>

</div>

<div class="modal fade" id="myModal" role="dialog">
    <div class="modal-dialog">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Confirm Application <span id="nameplaceholder"></span></h4>
            </div>
            <form action="<?= route_to('sendApplication') ?>" method="post">
                <!--enable csrf-->
                <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>"/>
                <input id="submitId" type="hidden" name="svid"/>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Are you sure to apply?</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <input type="submit" class="btn btn-success" value="Yes">
                    <button type="button" class="btn btn-secondary cancel-btn" data-dismiss="modal">Cancel</button>
                </div>
            </form>


        </div>
    </div>
</div>

<?= $this->endSection() ?>
