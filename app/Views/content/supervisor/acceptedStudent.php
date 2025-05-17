<?= $this->extend('layout/supervisor_nav') ?>

<?= $this->section('stylePattern') ?>
    <link rel="stylesheet" href="<?= base_url('assets/style/shared/pageTitle.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/style/supervisor/acceptedStudent.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<?= $this->endSection() ?>

<?= $this->section('scriptPattern') ?>
    <script src="<?= base_url('assets/script/supervisor/acceptedStudent.js') ?>"></script>
    <script>
        const whatsappIcon = "<?= base_url("assets/image/whatsappIcon.png") ?>"
    </script>
<?= $this->endSection() ?>

<?= $this->section('main') ?>
    <div class="supervisor-students-container">
        <div class="page-header">
            <div class="header-content">
                <h1 class="page-title">My Students</h1>
                <div class="batch-selector">
                    <select name="selection_batch" class="form-select" id="batch-select">
                        <?php foreach (getAllBatches() as $batch): ?>
                            <option value="<?= $batch['batch_id'] ?>"
                                <?= $batch['batch_id'] === getCurrentBatch()['batch_id'] ? 'selected' : '' ?>
                            >
                                <?= $batch['start_year'] . '/' . $batch['end_year'] . ' Semester '. $batch['semester'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        </div>

        <div class="students-grid-container">
            <?php if (!empty($students)): ?>
                <div class="students-grid">
                    <?php foreach ($students as $student): ?>
                        <div class="student-card">
                            <a href="<?= route_to("accStudentDetail", $student['stu_id']) ?>">

                            <div class="card-header">
                                <button class="remove-student-btn" data-id="<?= $student['stu_id'] ?>">
                                    <i class="fas fa-user-minus"></i> Remove
                                </button>
                            </div>
                            <div class="student-avatar">
                                <img src="<?= getAvatar($student['user_id'], "student") ?>"
                                     alt="<?= $student['stu_name'] ?>'s profile picture"
                                     class="profile-image">
                            </div>
                            <div class="student-info">
                                <div class="student-contact">
                                    <h3 class="student-name"><?= $student['stu_name'] ?></h3>
                                    <a href="https://wa.me/+60<?= $student['stu_phone'] ?>" target="_blank">
                                        <img src="<?= base_url("assets/image/whatsappIcon.png") ?>" alt="whatsapp">
                                    </a>
                                </div>

                                <div class="student-meta">
                                    <p class="project-title">
                                        <i class="fas fa-file-alt"></i>
                                        <span><?= $student['pro_title'] ?? "No title yet" ?></span>
                                    </p>
                                </div>
                            </div></a>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-user-graduate"></i>
                    <h2>No Students in This Batch</h2>
                    <p>You currently have no students assigned for the selected academic year.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Remove Student Modal -->
    <div class="modal fade" id="removeStudentModal" tabindex="-1" role="dialog" aria-labelledby="removeStudentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="removeStudentModalLabel">Remove Student</h5>
                </div>
                <form id="remove-student-form" method="post">
                    <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
                    <input type="hidden" name="stu_id" id="modal-stu-id" value="">
                    <input type="hidden" name="url" value="<?= route_to("removeStudent") ?>">

                    <div class="modal-body">
                        <div class="form-group">
                            <label for="remove-reason">Please provide a reason for removal:</label>
                            <textarea name="reason" id="remove-reason" class="form-control" rows="4" required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger">Confirm Removal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?= $this->endSection() ?>