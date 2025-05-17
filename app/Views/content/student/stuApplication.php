<?= $this->extend('layout/student_nav') ?>

<?= $this->section('stylePattern') ?>
    <link rel="stylesheet" href="<?= base_url('assets/style/student/studentApplication.css') ?>"/>
<?= $this->endSection() ?>

<?= $this->section('scriptPattern') ?>
    <script src="<?= base_url('assets/script/student/stuApplication.js'); ?>"></script>
<?= $this->endSection() ?>

<?= $this->section('main') ?>
<?= view('shared/page_title', ['title' => 'Supervisor List']) ?>

    <div class="top container">
        <div class="selection-list">
            <a href="<?= route_to('stu_lecturerList') ?>"><p>Supervisor</p></a> |
            <a href="<?= route_to('undergraduateApplication') ?>"><p class="selected">Application</p></a>
        </div>
        <?php if (!empty($history)) {
            foreach ($history as $historyItem): ?>
                <?php if ($historyItem['app_status'] == "pending"): ?>
                    <div class="row lec-cont">
                        <div class="lect col-md-10 col-sm-12 d-flex justify-content-between align-items-center">
                            <div class="detail-wrapper">
                                <div class="lect-name"><?= $historyItem['sv']['sv_name'] ?></div>
                                <div class="time"><i><?= $historyItem['app_create_at'] ?></i></div>
                            </div>
                        </div>
                        <div class="col-md-2 col-sm-12 d-flex justify-content-center align-items-center">
                            <button class="btn btn-warning" id="pending-btn" disabled>Pending</button>
                        </div>
                    </div>
                <?php elseif ($historyItem['app_status'] == "accepted"): ?>
                    <div class="row lec-cont">
                        <div class="lect col-md-10 col-sm-12 d-flex justify-content-between align-items-center">
                            <div class="detail-wrapper">
                                <div class="lect-name"><?= $historyItem['sv']['sv_name'] ?></div>
                                <div class="time"><i><?= $historyItem['app_create_at'] ?></i></div>

                            </div>
                        </div>
                        <div class="col-md-2 col-sm-12 d-flex justify-content-center align-items-center">
                            <button class="btn btn-success" id="pending-btn" disabled>Accepted</button>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="<?= route_to('applicationDetail', $historyItem['app_id']) ?>">
                        <div class="row lec-cont">

                            <div class="lect col-md-10 col-sm-12 d-flex justify-content-between align-items-center">
                                <div class="detail-wrapper">
                                    <div class="lect-name"><?= $historyItem['sv']['sv_name'] ?></div>
                                    <div class="time"><i><?= $historyItem['app_create_at'] ?></i></div>
                                </div>
                            </div>

                            <div class="col-md-2 col-sm-12 d-flex justify-content-center align-items-center">
                                <?php if ($historyItem['app_status'] == "rejected"): ?>
                                    <button class="btn btn-danger">Rejected</button>
                                <?php else: ?>
                                    <button class="btn btn-success">Success</button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </a>
                <?php endif; ?>

            <?php endforeach;
        }else{ ?>
            <div class="empty-state">
                <i class="fa-solid fa-person-chalkboard"></i>
                <h2>Empty Application Record</h2>
                <p>You are not sending any application.</p>
            </div>
        <?php } ?>

    </div>


<?= $this->endSection() ?>