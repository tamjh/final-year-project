<?= $this->extend('layout/supervisor_nav') ?>

<?= $this->section('stylePattern') ?>
    <link rel="stylesheet" href="<?= base_url('assets/style/shared/pageTitle.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/style/supervisor/application.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('scriptPattern') ?>
<script src="<?= base_url('assets/script/supervisor/application.js'); ?>"></script>

<?= $this->endSection() ?>

<?= $this->section('main') ?>
    <!--    <div class="blk"></div>-->
<?= view('shared/page_title', ['title' => 'Application', 'role' => 'Supervisor']) ?>

    <div class="container">
        <div class="current">
            <p>Current Available Quota: <?= $quota['qt_leave'] ?> / <?= $quota['qt_total'] ?></p>
        </div>
        <div class="reminder">
            <p>Please reply student application ASAP, the application will auto rejected after 7 days.</p>
        </div>

        <?php if(isset($application)){
        foreach ($application as $app): ?>
            <div class="stu-application" data-created-at="<?= $app['app_create_at'] ?>">
                    <div class="left">
                        <!-- Unique id for each input -->
                        <input type="checkbox" value="<?= $app['stu_id'] ?>" name="<?= $app['stu_id'] ?>" id="student-application-approved-<?= $app['stu_id'] ?>">
                    </div>
                    <div class="right">
                        <!-- Label for attribute points to the input's id -->
                        <label for="student-application-approved-<?= $app['stu_id'] ?>">
                            <div class="stu-inform">
                                <div class="row">
                                    <div class="col-md-8 col-sm-12 stu-name"><?= $app['student']['stu_name'] ?> (<?= getCertainDepartment($app['student']['dep_id'])  ?>)</div>
                                    <div class="col-md-4 col-sm-12 stu-name">Leave <span id="time"></span> hours</div>
                                </div>
                                <div class="row">
                                    <div class="col-md-8 col-sm-12 stu-title">
                                        <p>Proposed Title: <?= $app['proposal']['pro_title'] ?? "Haven't propose any title yet" ?></p>
                                    </div>
                                    <div class="col-md-4 col-sm-12">
                                        <a href="<?= route_to("studentDetail", $app['stu_id']) ?>" class="btn btn-primary">View Details</a>
                                    </div>
                                </div>
                            </div>
                        </label>
                    </div>

                </div>
        <?php endforeach; ?>
        <?php } ?>

        <div class="button-group">
        <button class="btn btn-primary" id="accept-btn">Accept</button>
        <button class="btn btn-danger" id="reject-btn">Reject</button>
        </div>


    </div>


<?= $this->endSection() ?>
}