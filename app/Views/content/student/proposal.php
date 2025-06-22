<?= $this->extend('layout/student_nav') ?>

<?= $this->section('stylePattern') ?>

<link rel="stylesheet" href="<?= base_url('assets/style/student/proposal.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('scriptPattern') ?>
<!--<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfobject/2.2.8/pdfobject.min.js"></script>-->
<script src="<?= base_url('assets/script/shared/pdfobject.min.js'); ?>"></script>
<?php if (isset($proposal['pro_filePath']) && !empty($proposal['pro_filePath'])): ?>
    <script>
        PDFObject.embed("<?= base_url('assets/pdf/' . $proposal['pro_filePath']) ?>", "#my-pdf", {
            height: "100%",
            width: "100%",
        });
    </script>
<?php endif; ?>
<script src="<?= base_url('assets/script/student/proposal.js'); ?>"></script>
<?= $this->endSection() ?>

<?= $this->section('main') ?>
<?= view('shared/page_title', ['title' => 'Proposal Idea']) ?>
<?= view("shared/msg") ?>
<div class="top container">
    <form action="<?= route_to("submitProposal") ?>" method="post" enctype="multipart/form-data">
        <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">

        <div class="row mb-5 mt-1">
            <label for="title" class="ptitle col-md-2 col-sm-12 col-form-label">Title:</label>
            <div class="col-md-10 col-sm-12">
                <input type="text" class="form-control" name="pro_title" id="title"
                       placeholder="Title"
                       value="<?= isset($proposal['pro_title']) ? esc($proposal['pro_title']) : ''; ?>" required>
            </div>
        </div>

        <div class="row mb-5">
            <label for="description" class="mb-2">Please simple describe your idea</label><br>
            <textarea name="pro_description" class="form-control" id="description" cols="30" rows="10"
                      required><?= isset($proposal['pro_description']) ? esc($proposal['pro_description']) : ''; ?></textarea>
        </div>

        <div class="row mb-3">
            <label for="proposal" class="mb-3">Proposal Submission (Optional):</label><br>
            <div>
                <div class="custom-file-upload">
                    <input type="file" name="pro_filePath" id="proposal" onchange="updateFileName()">
                    <button type="button" class="btn btn-primary"
                            onclick="document.getElementById('proposal').click();">Upload Proposal
                    </button>
                    <span id="file-name" class="text-muted">No file chosen</span>
                </div>
            </div>
        </div>
        <br>

        <div>
            <label for="supervisor" class="md-3">Apply to Supervisor (Optional):</label><br>
            <div class="supervisor">
                <?php
                $status = $proposal['isRequest']['app_status'] ?? null;

                switch ($status) {
                    case 'accepted':
                        $allow = false;
                        $buttonClass = 'btn-success';
                        $buttonText = 'Accepted by';
                        break;

                    case 'pending':
                        $allow = false;
                        $buttonClass = 'btn-warning';
                        $buttonText = 'Waiting for approval';
                        break;

                    case 'rejected':
                    case null:
                    default:
                        $allow = true;
                        $buttonClass = 'btn-primary';
                        $buttonText = 'Choose Supervisor';
                        break;
                }
                ?>
                <button id="sv_selection"
                        class="btn <?= esc($buttonClass) ?>"
                    <?= $allow ? '' : 'disabled' ?>>
                    <?= esc($buttonText) ?>
                </button>


                <?php
                if (isset($proposal['isRequest'])) {
                    echo "<i>" . $proposal['isRequest']['sv_name'] . "</i>";
                } else {
                    echo "<i>No selection</i>";
                }

                ?>

                <input type="hidden" value="0" name="sv_id">
            </div>
        </div>
        <br><br>

        <input type="submit" class="btn btn-primary submit-btn" value="Submit">
    </form>
    <?php if (isset($proposal['pro_filePath']) && !empty($proposal['pro_filePath'])): ?>
        <div class="proposal-content">
            <div class="pdf_header">
                <p class="proposal-display">Current Proposal: </p>
                <button type="submit" class="btn btn-danger delete_pdf_btn" data-toggle="modal" data-target="#myModal">
                    Delete Current Proposal
                </button>
            </div>

            <div class="pdf-container">
                <div id="my-pdf" style="height: 1000px"></div>
            </div>
        </div>
    <?php endif; ?>


    <div class="modal fade" id="myModal" role="dialog">
        <div class="modal-dialog">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Delete Proposal</h4>
                </div>
                <form action="<?= route_to('deleteProposal') ?>" method="post">
                    <!--enable csrf-->
                    <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>"/>
                    <input type="hidden" name="_method" value="DELETE">
                    <div class="modal-body">
                        <p>Are you sure to Delete the proposal file.</p>
                    </div>
                    <div class="modal-footer">
                        <input type="submit" class="btn btn-danger" value="Yes">
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="svModal" role="dialog">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Supervisor Selection</h4>
                </div>
                <div class="modal-body">
                    <label class="form-label" for="sv">Select a supervisor</label>
                    <select class="form-select" name="sv" id="sv">
                        <option value="0" data-name="No Selection">Choose a supervisor</option>
                        <?php
                        if (isset($proposal['supervisor'])) {
                            foreach ($proposal['supervisor'] as $sv) {
                                ?>
                                <option value="<?= $sv['sv_id'] ?>"
                                        data-name="<?= $sv['sv_name'] ?>"><?= $sv['sv_name'] ?></option>
                                <?php
                            }
                        }
                        ?>
                    </select>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-primary sv_btn">Select</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function updateFileName() {
            var fileInput = document.getElementById('proposal');
            var fileName = fileInput.files.length > 0 ? fileInput.files[0].name : 'No file chosen';
            document.getElementById('file-name').textContent = fileName;
        }
    </script>

    <script>
        <?php
        if (isset($proposal['pro_filePath']) && !empty($proposal['pro_filePath'])): ?>
        document.addEventListener('DOMContentLoaded', function () {
            const options = {
                fallbackLink: '<p>This browser does not support PDFs. <a href="<?= base_url('assets/pdf/' . $proposal['pro_filePath']) ?>">Download the PDF</a></p>',
                forceIframe: true,
                width: '100%',
                height: '100%'
            };

            PDFObject.embed("<?= base_url('assets/pdf/' . $proposal['pro_filePath']) ?>", "#my-pdf", options);
        });
        <?php endif; ?>
    </script>
</div>

<?= $this->endSection() ?>
