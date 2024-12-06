<?= $this->extend('layout/supervisor_nav') ?>

<?= $this->section('stylePattern') ?>
    <link rel="stylesheet" href="<?= base_url('assets/style/shared/pageTitle.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/style/supervisor/application.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('scriptPattern') ?>

<?= $this->endSection() ?>

<?= $this->section('main') ?>
    <!--    <div class="blk"></div>-->
<?= view('shared/page_title', ['title' => 'Application', 'role' => 'Supervisor']) ?>

    <div class="container">
        <div class="current">
            <p>Current Available Quota: 3 / 6</p>
        </div>
        <div class="reminder">
            <p>Please reply student application ASAP, the application will auto rejected after 7 days.</p>
        </div>

        <?php for ($i = 0; $i < 5; $i++): ?>
                <div class="stu-application">
                    <div class="left">
                        <!-- Unique id for each input -->
                        <input type="checkbox" value="<?= $i ?>" name="stu_id[]" id="student-application-approved-<?= $i ?>">
                    </div>
                    <div class="right">
                        <!-- Label for attribute points to the input's id -->
                        <label for="student-application-approved-<?= $i ?>">
                            <div class="stu-inform">
                                <div class="row">
                                    <div class="col-md-8 col-sm-12 stu-name">Student Name AA (BIS)</div>
                                    <div class="col-md-4 col-sm-12 stu-name">Leave 15 hours</div>
                                </div>
                                <div class="row">
                                    <div class="col-md-8 col-sm-12 stu-title">
                                        <p>Proposed Title: Development of Multi-Authentication on E-commerce System</p>
                                    </div>
                                    <div class="col-md-4 col-sm-12">
                                        <a href="<?= route_to("studentDetail", 9) ?>" class="btn btn-primary">View Details</a>
                                    </div>
                                </div>
                            </div>
                        </label>
                    </div>

                </div>
        <?php endfor; ?>


    </div>


<?= $this->endSection() ?>