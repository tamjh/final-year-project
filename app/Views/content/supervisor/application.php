<?= $this->extend('layout/supervisor_nav') ?>

<?= $this->section('stylePattern') ?>
    <link rel="stylesheet" href="<?= base_url('assets/style/shared/pageTitle.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/style/supervisor/application.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/style/supervisor/application_cont.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/style/shared/alert-flash.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<?= $this->endSection() ?>

<?= $this->section('scriptPattern') ?>
    <script src="<?= base_url('assets/script/supervisor/application.js'); ?>"></script>
    <script src="<?= base_url('assets/script/supervisor/application_cont.js'); ?>"></script>
    <script src="<?= base_url('assets/script/shared/bootstrap-flash-alert.js'); ?>"></script>
    <script>
        // Wait for document ready and jQuery to be available
        $(document).ready(function() {
            // Store applications data
            const applications = <?= json_encode($application) ?>;




            // Setup sorting handler
            $("select[name='sorting']").on("change", function() {
                const sorted = sortApplications(parseInt(this.value));
                renderApplications(sorted);
            });

            // Sorting function
            function sortApplications(sortBy) {
                // Create a copy to avoid modifying original array
                const sorted = [...applications];

                switch(sortBy) {
                    case 0: // Date (newest first)
                        sorted.sort((a, b) => new Date(b.app_create_at) - new Date(a.app_create_at));
                        break;
                    case 1: // Name (A-Z)
                        sorted.sort((a, b) => a.student.stu_name.localeCompare(b.student.stu_name));
                        break;
                    case 2: // CGPA (highest first)
                        sorted.sort((a, b) => (b.student.stu_cgpa || 0) - (a.student.stu_cgpa || 0));
                        break;
                    case 3: // Has proposal (proposals first)
                        sorted.sort((a, b) => {
                            const hasA = a.proposal ? 1 : 0;
                            const hasB = b.proposal ? 1 : 0;
                            return hasB - hasA;
                        });
                        break;
                    default:
                        // No sorting
                        break;
                }

                return sorted;
            }

            // Rendering function
            function renderApplications(apps) {
                const container = $(".application-list");
                container.empty();

                if (apps.length === 0) {
                    container.html(`
            <div class="empty-state">
                <i class="fas fa-inbox"></i>
                <h3>No Applications Found</h3>
                <p>You currently have no pending student applications.</p>
            </div>
        `);
                    return;
                }

                apps.forEach(app => {
                    container.append(`
            <div class="stu-application" id="student-${app.stu_id}" data-created-at="${app.app_create_at}">
                <div class="application-card-header">
                    <div class="student-info">
                        <h3 class="student-name">
                            ${app.student.stu_name}
                            <span class="student-department">(${getCertainDepartment(app.student.dep_id)})</span>
                        </h3>
                        <div class="time-remaining">
                            <i class="far fa-clock"></i>
                            <span id="time"></span> hours remaining
                        </div>
                    </div>
                    <div class="application-actions">
                        <a href="stu/${app.app_id}" class="btn view-details">
                            <i class="fas fa-eye"></i> View Details
                        </a>
                    </div>
                </div>
                <div class="application-card-body">
                    <div class="proposal-info">
                        <h4>Proposed Title:</h4>
                        <p class="proposal-title">${app.proposal?.pro_title || "No title proposed yet"}</p>
                    </div>
                </div>
                <div class="application-card-footer">
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input"
                               value="${app.app_id}"
                               data-stu-id="${app.stu_id}"
                               id="student-application-approved-${app.stu_id}">
                        <label class="form-check-label" for="student-application-approved-${app.stu_id}">
                            Select for action
                        </label>
                    </div>
                </div>
                <div class="progress-indicator"></div>
            </div>
        `);
                });

                // Reattach action buttons if needed
                if (apps.length > 0) {
                    container.append(`
            <div class="action-buttons" data-submit-url="/result">
                <button type="button" class="btn btn-accept" id="accept-btn">
                    <i class="fas fa-check-circle"></i> Accept Selected
                </button>
                <button type="button" class="btn btn-reject" id="reject-btn">
                    <i class="fas fa-times-circle"></i> Reject Selected
                </button>
            </div>
        `);
                }
            }

            // Helper function (mock implementation - replace with your actual function)
            function getCertainDepartment(depId) {
                // This should be replaced with your actual department lookup logic
                depId = parseInt(depId);
                let dep = ""
                switch (depId){
                    case 1:
                        dep = "BIS"
                        break;
                    case 2:
                        dep = "BIM"
                        break;
                    case 3:
                        dep = "BIW"
                        break;
                    case 4:
                        dep = "BIP"
                        break;
                    case 5:
                        dep = "BIT"
                        break;
                }
                return dep;
            }
        });

        const qt_leave = <?= json_encode($quota['qt_total'] - $quota['qt_used']) ?>;
    </script>
<?= $this->endSection() ?>

<?= $this->section('main') ?>

    <div class="application-container">
        <?= view('shared/page_title', ['title' => 'Student Applications', 'role' => 'Supervisor']) ?>

        <div class="application-header">
            <div class="quota-indicator">
                <div class="quota-progress">
                    <div class="progress-bar" style="width: <?= ($quota['qt_used']/$quota['qt_total'])*100 ?>%"></div>
                </div>
                <span class="quota-text">Supervision Quota: <?= $quota['qt_used'] ?? 0 ?> of <?= $quota['qt_total'] ?? 0 ?> students</span>
            </div>

            <?php if (count($application) > 0): ?>
                <div class="reminder-alert">
                    <i class="fas fa-exclamation-circle"></i>
                    <p>Please respond to student applications promptly. Unanswered applications will be automatically rejected after 7 days.</p>
                </div>
            <?php endif; ?>
        </div>

        <div class="sorting d-flex mb-4 align-items-center">
                <p class="col-md-1 mb-0">Sort By: </p>
                <select name="sorting" class="form-select">
                    <option value="0">Date</option>
                    <option value="1">Name</option>
                    <option value="2">CGPA</option>
                    <option value="3">Include Proposal</option>
                </select>
        </div>

        <div class="application-list">
            <?php if (count($application) > 0): ?>
                <?php foreach ($application as $app): ?>
                    <div class="stu-application" id="student-<?= $app['stu_id'] ?>" data-created-at="<?= $app['app_create_at'] ?>">
                        <div class="application-card-header">
                            <div class="student-info">
                                <h3 class="student-name">
                                    <?= $app['student']['stu_name'] ?>
                                    <span class="student-department">(<?= getCertainDepartment($app['student']['dep_id']) ?>)</span>
                                </h3>
                                <div class="time-remaining">
                                    <i class="far fa-clock"></i>
                                    <span id="time"></span>  hours remaining
                                </div>
                            </div>
                            <div class="application-actions">
                                <a href="<?= route_to("studentDetail", $app['app_id']) ?>" class="btn view-details">
                                    <i class="fas fa-eye"></i> View Details
                                </a>
                            </div>
                        </div>

                        <div class="application-card-body">
                            <div class="proposal-info">
                                <h4>Proposed Title:</h4>
                                <p class="proposal-title"><?= $app['proposal']['pro_title'] ?? "No title proposed yet" ?></p>
                            </div>
                        </div>

                        <div class="application-card-footer">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input"
                                       value="<?= $app['app_id'] ?>"
                                       data-stu-id="<?= $app['stu_id'] ?>"
                                       id="student-application-approved-<?= $app['stu_id'] ?>">
                                <label class="form-check-label" for="student-application-approved-<?= $app['stu_id'] ?>">
                                    Select for action
                                </label>
                            </div>
                        </div>

                        <div class="progress-indicator"></div>
                    </div>
                <?php endforeach; ?>

                <div class="action-buttons" data-submit-url="<?= route_to('result') ?>">
                    <button type="button" class="btn btn-accept" id="accept-btn">
                        <i class="fas fa-check-circle"></i> Accept Selected
                    </button>
                    <button type="button" class="btn btn-reject" id="reject-btn">
                        <i class="fas fa-times-circle"></i> Reject Selected
                      </button>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-inbox"></i>
                    <h3>No Applications Found</h3>
                    <p>You currently have no pending student applications.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <div class="all-student-trigger" id="allStudentTrigger">
        <i class="fas fa-users"></i>
        <h6>All Students</h6>
    </div>

    <div class="all-student-container" id="allStudentContainer">
        <div class="title">
            All Student
            <span><?= getCurrentBatch()['start_year'] ?> / <?= getCurrentBatch()['end_year'] ?></span>
        </div>
        <div class="all-student-content">
        </div>
    </div>


    <!-- Rejection Modal -->
    <div class="modal fade" id="rejectionModal" tabindex="-1" role="dialog" aria-labelledby="rejectionModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="rejectionModalLabel">Confirm Rejection</h5>
                </div>
                <form id="reject-form">
                    <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="rejectionReason">Please provide a reason for rejection:</label><br><br>
                            <textarea class="form-control" id="rejectionReason" name="reason" rows="4" required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger">Confirm Rejection</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

<?= $this->endSection() ?>