<?= $this->extend('layout/student_nav') ?>

<?= $this->section('stylePattern') ?>
<link rel="stylesheet" href="<?= base_url('assets/style/student/studentApplication.css') ?>"></link>
<?= $this->endSection() ?>

<?= $this->section('scriptPattern') ?>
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
        <a href="<?= route_to('applicationDetail') ?>">
            <div class="row lec-cont">
                <div class="lect col-md-10 col-sm-12 d-flex justify-content-between align-items-center">
                    <div>
                        <div class="lect-name">DR.<?= $historyItem['sv']['sv_name'] ?></div>
                    </div>
                </div>
                <div class="col-md-2 col-sm-12 d-flex justify-content-center align-items-center">
                    <?php if($historyItem['app_status'] == "pending"): ?>
                <button class="btn btn-warning">Pending</button>
            <?php elseif($historyItem['app_status'] == "rejected"): ?>
            <button class="btn btn-danger">Rejected</button>
            <?php else: ?>
                <button class="btn btn-success">Success</button>
            <?php endif; ?>
                </div>
            </div>
        </a>
        <?php endforeach;
    } ?>
</div>

<?= $this->endSection() ?>
