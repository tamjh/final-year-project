<?= $this->extend('layout/supervisor_nav') ?>

<?= $this->section('stylePattern') ?>
    <link rel="stylesheet" href="<?= base_url('assets/style/shared/pageTitle.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/style/supervisor/undergraduateDetails.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/style/shared/alert-flash.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<?= $this->endSection() ?>

<?= $this->section('scriptPattern') ?>
    <script src="<?= base_url('assets/script/shared/pdfobject.min.js'); ?>"></script>
    <script src="<?= base_url('assets/script/supervisor/undergraduateDetail.js'); ?>" defer></script>
    <script src="<?= base_url('assets/script/shared/bootstrap-flash-alert.js'); ?>"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            <?php if (isset($student['proposal']['pro_filePath'])): ?>
            const initPDFViewer = () => {
                const pdfContainer = document.getElementById("pdf-viewer");
                const filePath = "<?= $student['proposal']['pro_filePath'] ?>";

                // Calculate responsive height
                const calculateHeight = () => {
                    const viewportHeight = Math.max(document.documentElement.clientHeight, window.innerHeight || 0);
                    return Math.min(800, viewportHeight);
                };

                // Initialize PDF viewer
                PDFObject.embed("<?= base_url('assets/pdf/') ?>" + filePath, "#pdf-viewer", {
                    width: "100%",
                    height: calculateHeight() + "px",
                    fallbackLink: `
                        <div class="pdf-fallback">
                            <i class="fas fa-file-pdf"></i>
                            <p>This browser doesn't support inline PDFs. Please download the file to view it.</p>
                            <a href="<?= base_url('assets/pdf/') ?>${filePath}" class="btn btn-primary">
                                <i class="fas fa-download"></i> Download PDF
                            </a>
                        </div>
                    `
                });

                // Make responsive on resize
                window.addEventListener('resize', function() {
                    const iframe = pdfContainer.querySelector('iframe');
                    if (iframe) {
                        iframe.style.height = calculateHeight() + 'px';
                    }
                });
            };

            initPDFViewer();
            <?php endif; ?>

        });
    </script>
<?= $this->endSection() ?>

<?= $this->section('main') ?>
    <div class="student-detail-container" data-id="<?= $student['stu_id'] ?>" data-app-id="<?= $student['app_id'] ?>">
        <?= view("shared/backbtn", ['url' => route_to('applicationList')]) ?>

        <div class="student-header">
            <div class="student-title">
                <h1><?= $student['stu_name'] ?></h1>
                <div class="student-meta">
                    <span class="badge department-badge"><?= getCertainDepartment($student['dep_id']) ?></span>
                    <span class="matric-number"><?= strtoupper($student['stu_matric']) ?></span>
                </div>
            </div>

            <div class="action-buttons" data-submit-url="<?= route_to("result") ?>">
                <button class="btn btn-reject reject_btn" data-toggle="modal" data-target="#rejectModal">
                    <i class="fas fa-times-circle"></i> Reject Application
                </button>
                <button class="btn btn-accept" id="accept-btn">
                    <i class="fas fa-check-circle"></i> Accept Application
                </button>
            </div>
        </div>

        <div class="student-detail-card">
            <div class="detail-section contact-info">
                <h2><i class="fas fa-id-card"></i> Contact Information</h2>
                <div class="info-grid">
                    <div class="info-item">
                        <span class="info-label">Email:</span>
                        <span class="info-value"><?= $student['email'] ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Phone:</span>
                        <span class="info-value"><?= $student['stu_phone'] ?></span>
                    </div>
                </div>
            </div>

            <div class="detail-section proposal-info">
                <h2><i class="fas fa-file-alt"></i> Proposal Details</h2>
                <div class="proposal-content">
                    <div class="proposal-title">
                        <span class="label">Title:</span>
                        <span class="value"><?= $student['proposal']['pro_title'] ?? "No title proposed yet" ?></span>
                    </div>

                    <div class="proposal-description">
                        <span class="label">Description:</span>
                        <div class="description-content">
                            <?= $student['proposal']['pro_description'] ?? "No description provided" ?>
                        </div>
                    </div>

                    <?php if (isset($student['proposal']['pro_filePath'])): ?>
                        <div class="proposal-document">
                            <span class="label">Document:</span>
                            <div id="pdf-viewer" class="pdf-container"></div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Rejection Modal -->
    <div class="modal fade" id="rejectModal" tabindex="-1" role="dialog" aria-labelledby="rejectModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="rejectModalLabel">Reject Application</h5>
                </div>
                <form id="reject-form">
                    <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
                    <input type="hidden" name="result" value="rejected" />
                    <input type="hidden" id="id" value="<?= $student['stu_id'] ?>" />

                    <div class="modal-body">
                        <div class="form-group">
                            <label for="rejectReason">Please provide a detailed reason for rejection:</label>
                            <textarea name="reason" id="rejectReason" class="form-control" rows="5" required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger">Submit Rejection</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?= $this->endSection() ?>