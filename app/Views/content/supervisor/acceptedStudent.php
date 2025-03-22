<?= $this->extend('layout/supervisor_nav') ?>

<?= $this->section('stylePattern') ?>
    <link rel="stylesheet" href="<?= base_url('assets/style/shared/pageTitle.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/style/supervisor/acceptedStudent.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/style/shared/alert-flash.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/library/pop/css/dialogbox_acceptedStudent.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('metaPattern') ?>
    <meta name="csrf-token" content="<?= csrf_hash() ?>">
<?= $this->endSection() ?>

<?= $this->section('scriptPattern') ?>
    <script src="<?= base_url('assets/library/pop/js/jquery.dialogbox.js') ?>"></script>
    <script src="<?= base_url('assets/script/shared/bootstrap-flash-alert.js'); ?>"></script>

    <script src="<?= base_url('assets/script/supervisor/acceptedStudent.js') ?>"></script>
<?= $this->endSection() ?>

<?= $this->section('main') ?>
    <div class="page-title d-flex">
        <h1 id="title">My Student</h1>

        <p id="title-role">
            <select name="selection_batch" style="border: none; outline: none; background: transparent;">
                <?php foreach (getAllBatches() as $batch): ?>
                    <option value="<?php echo $batch['batch_id']; ?>">
                        <?php echo $batch['start_year'] . '/' . $batch['end_year']; ?>
                    </option>
                <?php endforeach; ?>
            </select>

        </p>

    </div>


    <div class="container py-5">
        <div class="row g-4">
            <!-- Repeat this column for each card -->
            <?php if (isset($students)) {
                foreach($students as $student): ?>
                    <div class="col-md-4">
                        <div class="card position-relative">
                            <button class="remove-btn btnDialog" data-id="<?= $student['stu_id']; ?>">Remove</button>

                            <img src="<?= getAvatar($student['user_id'], "student"); ?>" alt="Profile Picture">
                            <div class="card-body">
                                <h5 class="card-title">Name: <?= $student['stu_name'] ?></h5>
                                <p class="card-text">Title: <span><?= $student['pro_title'] ?? "N/A" ?></span></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach;
            } ?>
        </div>
    </div>
    <div class="modal fade" id="myModal" role="dialog">
        <div class="modal-dialog">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Reject this student?</h4>
                </div>
                <form id="reject-form" method="post">
                    <!--enable csrf-->
                    <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
                    <input type="hidden" name="stu_id" value="">
                    <input type="hidden" name="url" value="<?= route_to("removeStudent") ?>">
                    <label class="form-control">Please provide a reason</label>
                    <textarea name="reason" id="reason" cols="5" rows="3" class="form-control"></textarea>
                    <div class="modal-footer">
                        <input type="submit" class="btn btn-success" value="Yes">
                        <button type="button" class="btn btn-secondary cancel-btn" data-dismiss="modal">Cancel</button>
                    </div>

                </form>


            </div>
        </div>
    </div>

<?= $this->endSection() ?>