<?= $this->extend('layout/supervisor_nav') ?>

<?= $this->section('stylePattern') ?>
<link rel="stylesheet" href="<?= base_url('assets/style/shared/pageTitle.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/style/supervisor/application.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/style/shared/alert-flash.css') ?>">
<?= $this->endSection() ?>


<?= $this->section('scriptPattern') ?>
<script src="<?= base_url('assets/script/supervisor/application.js'); ?>"></script>
<script src="<?= base_url('assets/script/shared/bootstrap-flash-alert.js'); ?>"></script>
<?= $this->endSection() ?>

<?= $this->section('main') ?>

<?= view('shared/page_title', ['title' => 'Application', 'role' => 'Supervisor']) ?>

<div class="container">
    <div class="current">
        <p>Current Accepted Student: <span id="qt_used"><?= $quota['qt_used'] ?? 0 ?></span>
            / <?= $quota['qt_total'] ?? 0 ?></p>
    </div>
    <?php if (count($application) > 0) {?>
        <div class="reminder">
            <p>Please reply student application ASAP, the application will auto rejected after 7 days.</p>
        </div>
    <?php } ?>

    <?php if (count($application) > 0) {
        foreach ($application as $app): ?>
            <div class="stu-application" id="student-<?= $app['stu_id'] ?>"
                 data-created-at="<?= $app['app_create_at'] ?>">
                <div class="left">
                    <!-- Unique id for each input -->
                    <input type="checkbox"
                           value="<?= $app['app_id'] ?>"
                           data-stu-id="<?= $app['stu_id'] ?>"
                           id="student-application-approved-<?= $app['stu_id'] ?>">
                </div>
                <div class="right">
                    <!-- Label for attribute points to the input's id -->
                    <label for="student-application-approved-<?= $app['stu_id'] ?>">
                        <div class="stu-inform">
                            <div class="row">
                                <div class="col-md-8 col-sm-12 stu-name"><?= $app['student']['stu_name'] ?>
                                    (<?= getCertainDepartment($app['student']['dep_id']) ?>)
                                </div>
                                <div class="col-md-4 col-sm-12 stu-name">Leave <span id="time"></span> hours</div>
                            </div>
                            <div class="row">
                                <div class="col-md-8 col-sm-12 stu-title">
                                    <p>Proposed
                                        Title: <?= $app['proposal']['pro_title'] ?? "Haven't propose any title yet" ?></p>
                                </div>
                                <div class="col-md-4 col-sm-12">
                                    <a href="<?= route_to("studentDetail", $app['stu_id']) ?>" class="btn btn-primary">View
                                        Details</a>
                                </div>
                            </div>
                        </div>
                    </label>
                </div>

            </div>
        <?php endforeach; ?>
    <?php } else {
        ?>
        <div class="empty-hint">No application requests found.</div>
        <?php
    } ?>

    <?php if (count($application) > 0): ?>
        <div class="button-group" data-submit-url="<?= route_to("result") ?>">
            <button class="btn btn-primary" id="accept-btn">Accept</button>
            <button class="btn btn-danger" id="reject-btn">Reject</button>
        </div>
    <?php endif; ?>
</div>

<div class="modal fade" id="myModal" role="dialog">
    <div class="modal-dialog">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Reject student?</h4>
            </div>
            <form action="#" id="reject-form" method="post">
                <!--enable csrf-->
                <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
                <div class="modal-body">
                    <p>Please provide a rejected reason.</p>
                    <!--                    <input type="text" class="reason form-control" name="reason">-->
                    <textarea name="reason" cols="30" rows="10" class="reason form-control"></textarea>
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
}