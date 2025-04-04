<?= $this->extend('layout/supervisor_nav') ?>

<?= $this->section('stylePattern') ?>
    <link rel="stylesheet" href="<?= base_url('assets/style/shared/pageTitle.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/style/supervisor/undergraduateDetails.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/style/shared/alert-flash.css') ?>">
<?= $this->endSection() ?>


<?= $this->section('scriptPattern') ?>

    <script src="https://unpkg.com/pdfobject"></script>
<?php if (isset($student['proposal']['pro_filePath'])): ?>
<?php endif; ?>
    <script src="<?= base_url('assets/script/supervisor/undergraduateDetail.js'); ?>" defer></script>
    <script>
        var filePath = "<?= $student['proposal']['pro_filePath'] ?? '' ?>";
        if (filePath) {
            // Get the container element
            var pdfContainer = document.getElementById("my-pdf");

            // Calculate height based on viewport
            var viewportHeight = Math.max(document.documentElement.clientHeight || 0, window.innerHeight || 0);
            var pdfHeight = Math.min(1000, viewportHeight * 0.7); // Limit to 70% of viewport height

            // Set container height
            pdfContainer.style.height = pdfHeight + "px";

            // Embed PDF with responsive settings
            PDFObject.embed("<?= base_url('assets/pdf/') ?>" + filePath, "#my-pdf", {
                width: "100%",
                height: "100%",
                fallbackLink: "<p>This browser does not support PDFs. Please download the PDF to view it: <a href='<?= base_url('assets/pdf/') ?>" + filePath + "'>Download PDF</a></p>"
            });
        } else {
            document.getElementById("my-pdf").innerHTML = "<p>No PDF available.</p>";
        }

        // Make PDF responsive on window resize
        window.addEventListener('resize', function() {
            if (filePath) {
                var viewportHeight = Math.max(document.documentElement.clientHeight || 0, window.innerHeight || 0);
                var pdfHeight = Math.min(1000, viewportHeight * 0.7);
                document.getElementById("my-pdf").style.height = pdfHeight + "px";
            }
        });
    </script>
    <script src="<?= base_url('assets/script/shared/bootstrap-flash-alert.js'); ?>"></script>
<?= $this->endSection() ?>

<?= $this->section('main') ?>
<?= view("shared/backbtn"); ?>

    <div class="top container">
        <div class="stu-top">
            <p class="stu-name"><?= $student['stu_name'] ?></p>
            <div class="option-btn button" data-submit-url="<?= route_to("result") ?>">
                <button class="btn btn-danger reject_btn" data-toggle="modal" data-target="#rejectModal">Reject</button>
                <button class="btn btn-success">Accept</button>
            </div>
        </div>
        <div class="stu-info">
            <div class="info-top">
                <input type="hidden" id="id" value="<?= $student['stu_id'] ?>" />
                <p><b>Program: </b><span class="capsule"><?= getCertainDepartment($student['dep_id']) ?></span></p>
                <p><b>Matric Number: </b><span class="capsule"><?= $student['stu_matric'] ?></span></p>
            </div>
            <div class="info-bottom">
                <p><b>Email: </b><span><?= $student['email'] ?></span></p>
                <p><b>Phone: </b><span><?= $student['stu_phone'] ?></span></p>
                <p><b>Proposed
                        Title: </b><span><?= $student['proposal']['pro_title'] ?? "Haven't propose any title yet" ?></span>
                </p>
                <p><b>Description:</b></p>
                <p class="des-content">
                    <span><?= $student['proposal']['pro_description'] ?? "No Content！" ?></span>
                </p>
                <?php if (isset($student['proposal'])): ?>
                    <?php if ($student['proposal']['pro_filePath'] != null): ?>
                        <div id="my-pdf" style="height: 1000px"></div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="modal fade" id="rejectModal" role="dialog">
        <div class="modal-dialog">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Reject this application</h4>
                </div>
                <form id="reject-form" method="post">
                    <!--enable csrf-->
                    <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />

                    <div class="modal-body">
                        <p>Please write the rejection reason.</p>
                        <textarea name="rejectReason" id="rejectReason" cols="30" rows="5"
                                  class="form-control"></textarea>
                    </div>
                    <div class="modal-footer">
                        <input type="submit" class="btn btn-primary" value="Submit">
                    </div>
                </form>


            </div>
        </div>
    </div>
<?= $this->endSection() ?>