<?= $this->extend('layout/coordinator_nav') ?>

<?= $this->section('stylePattern') ?>
    <link rel="stylesheet" href="<?= base_url('assets/style/coordinator/dashboard.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('scriptPattern') ?>
    <script src="<?= base_url('assets/script/coordinator/dashboard.js'); ?>"></script>

<?= $this->endSection() ?>

<?= $this->section('main') ?>
    <div class="top">
        <?= view("shared/page_title", ['title' => 'Dashboard', 'role' => 'Coordinator']) ?>

        <a href="<?= route_to('posting') ?>" style="text-decoration: none; color: black; text-align: center"
           class="post-btn">POST</a>
    </div>
<?= view("shared/msg") ?>

<?php if ($length > 0): ?>
    <div class="announcement-container">
        <?php for ($i = 0; $i < $length; $i++): ?>
            <div class="announcement">
                <div class="announ-title">
                    <h3><?= $post[$i]['ann_title'] ?></h3>
                </div>
                <div class="announ-time">
                    <i>From Coordinator: <?= $post[$i]['created_at'] ?></i>
                </div>
                <div class="announ-details">
                    <p><?= $post[$i]['ann_detail'] ?></p>
                </div>
                <div class="announ-actions">
                    <button class="btn btn-danger dlt-btn"
                            data-toggle="modal"
                            data-target="#myModal"
                            data-id="<?= $post[$i]['ann_id'] ?>"
                            data-title="<?= $post[$i]['ann_title'] ?>">
                        Delete
                    </button>
                    <a href="<?= route_to('postingWithId', $post[$i]['ann_id']) ?>" class="btn btn-success">Edit</a>
                </div>
            </div>
        <?php endfor; ?>
    </div>
<?php else: ?>
    <div class="announcement-container">
        <div id="empty-anno">
            <p>No Posting Announcement Yet!</p>
            <span>Create a new announcement to inform student or supervisor</span>
        </div>
    </div>
<?php endif; ?>

    <div class="modal fade" id="myModal" role="dialog">
        <div class="modal-dialog">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Delete the announcement?</h4>
                </div>
                <form action="<?= route_to('deleteAnnouncement') ?>" method="post">
                    <!-- Enable CSRF -->
                    <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
                    <input type="hidden" name="_method" value="delete">

                    <!-- Hidden input for announcement ID -->
                    <input type="hidden" name="ann_id" id="modal-ann-id">

                    <div class="modal-body">
                        <p>Are you sure you want to delete the following announcement?</p>
                        <p id="modal-ann-title" style="font-weight: bold;"></p>
                    </div>
                    <div class="modal-footer">
                        <input type="submit" class="btn btn-primary" value="Delete">
                        <button type="button" class="btn btn-secondary cancel-btn" data-dismiss="modal">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>


<?= $this->endSection() ?>