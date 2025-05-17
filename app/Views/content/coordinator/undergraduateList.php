<?= $this->extend('layout/coordinator_nav') ?>

<?= $this->section('stylePattern') ?>
    <link rel="stylesheet" href="<?= base_url('assets/style/coordinator/undergraduateList.css') ?>">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css"/>
<?= $this->endSection() ?>

<?= $this->section('main') ?>

    <div class="header">
        <?= view('shared/page_title', ['title' => 'Student List']) ?>
        <div class="new-group">
            <button class="btn btn-primary" id="new-btn">Add New Student</button>
<!--            <button class="btn btn-primary" id="batch-btn">Create New Batch</button>-->
        </div>
    </div>

<?= view("shared/msg") ?>

    <div class="student-list-container">
        <div class="container">
            <div class="header-section">
                <div class="header-content" id="arrow-down">
                    <p>Student with no supervisor ▼</p>
                </div>
                <div class="btn-options">
                    <button class="download-button btn btn-primary" id="download_non_pdf" onclick="non_downloadPDF()">Download As PDF</button>
                    <button class="download-button btn btn-primary" id="download_non">Download As Excel</button>
                </div>

            </div>
            <div class="table-section" id="non-sv-student-table">
<!--                <div class="batch-selection">-->
<!--                    Selection batch:-->
<!--                    <select name="non_stu_selection_batch">-->
<!--                        --><?php //foreach (getAllBatches() as $batch): ?>
<!--                            <option value="--><?php //echo $batch['batch_id']; ?><!--" selected="--><?php //= getCurrentBatch()['batch_id'] == $batch['batch_id'] ?><!--">-->
<!--                                --><?php //echo $batch['start_year'] . '/' . $batch['end_year']; ?>
<!--                            </option>-->
<!--                        --><?php //endforeach; ?>
<!--                    </select>-->
<!--                </div>-->
                <table id="non-sv-table" class="student-table">
                    <thead>
                    <tr>
                        <th>Name</th>
                        <th>No. Matric</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th class="table-col-dep">Department</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php if (isset($non)) {
                        foreach ($non as $nonStu): ?>
                            <tr>
                                <td><?= $nonStu['name'] ?></td>
                                <td><?= $nonStu['matric'] ?></td>
                                <td><?= $nonStu['phone'] ?></td>
                                <td><?= $nonStu['email'] ?></td>
                                <td class="table-col-dep"><?= getCertainDepartment($nonStu['department_id']) ?></td>
                            </tr>
                        <?php endforeach;
                    } ?>
                    </tbody>
                </table>
            </div>

            <div class="header-section" style="margin-top: 10px">
                <div class="header-content" id="all-arrow-down">
                    <p>All Student ▼</p>
                </div>
                <div class="btn-options">

                <button class="download-button btn btn-primary" id="download_all_pdf" onclick="all_downloadPDF()">Download As PDF</button>

                <button class="download-button btn btn-primary" id="download_all">Download As Excel</button>
                </div>
            </div>
            <div class="table-section" id="all-student-table">
                <div class="batch-selection">
                    Selection batch:
                    <select name="selection_batch">
                        <?php foreach (getAllBatches() as $batch): ?>
                            <option value="<?php echo $batch['batch_id']; ?>" selected="<?= getCurrentBatch()['batch_id'] == $batch['batch_id'] ?>">
                                <?php echo $batch['start_year'] . '/' . $batch['end_year'] . ' Semester ' . $batch['semester']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <table id="all-student-id" class="student-table">
                    <thead>
                    <tr>
                        <th>Name</th>
                        <th>No. Matric</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th>Course</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php if (!empty($students)) {
                        foreach ($students as $student): ?>
                            <tr>
                                <td><?= htmlspecialchars($student['name']) ?></td>
                                <td><?= htmlspecialchars($student['matric']) ?></td>
                                <td><?= htmlspecialchars($student['phone']) ?></td>
                                <td><?= htmlspecialchars($student['email']) ?></td>
                                <td>

                                    <?= getCertainDepartment($student['department_id']) ?>
                                </td>
                            </tr>
                        <?php endforeach;
                    } ?>

                    </tbody>
                </table>
            </div>

            <div class="non-sv-student-pdf-section">
                <?= view("content/coordinator/non_sv_student_pdf") ?>
            </div>

            <div class="all-student-pdf-section">
                <?= view("content/coordinator/all_student_pdf") ?>
            </div>

        </div>
    </div>

    <div class="modal fade" id="myModal" role="dialog">
        <div class="modal-dialog">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Add new student?</h4>
                </div>
                <div class="modal-body" style="text-align: center">
                    <button class="btn btn-primary" id="single-stu">Insert One Student</button>
                    <button class="btn btn-primary" id="multi-stu">Insert Batch of Student</button>

                    <div class="form-single">
                        <form action="<?= route_to("createStuSingle") ?>" method="post">
                            <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">

                            <input type="text" name="stu_name" class="form-control" placeholder="Student Name"
                                   required/>
                            <input type="text" name="stu_matric" class="form-control" placeholder="Student Matric"
                                   required/>
                            <input type="email" name="stu_email" class="form-control" placeholder="Student Email"
                                   required/>
                            <input type="text" name="stu_phone" class="form-control" placeholder="Student Phone"
                                   required/>
                            <select name="stu_department" class="form-select" id="stu_department">
                                <option value="1">BIS</option>
                                <option value="2">BIM</option>
                                <option value="3">BIW</option>
                                <option value="4">BIP</option>
                                <option value="5">BIT</option>
                            </select>

                            <input type="submit" class="btn btn-primary" style="float: right" value="Submit">
                        </form>
                    </div>

                    <div class="form-multi">
                        <form action="<?= route_to("createStuBatch") ?>" method="post" enctype="multipart/form-data">
                            <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">

                            <p class="form-description">Upload an Excel file containing supervisor records.</p>
                            <p class="template-info">
                                Excel Template:
                                <a href="<?= base_url('assets/library/stu_register_template.xlsx') ?>"
                                   class="template-link"
                                   download>Download Template</a>
                            </p>
                            <label for="stu_file" class="file-label">Choose Excel File:</label>
                            <input type="file" name="stu_file" id="stu_file" class="form-control" accept=".xls, .xlsx"/>
                            <button type="submit" class="btn btn-primary">Upload File</button>
                        </form>
                    </div>

                </div>

            </div>
        </div>
    </div>

    <div class="modal fade" id="batchModel" role="dialog">
        <div class="modal-dialog">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Create new batch?</h4>
                </div>
                <div class="modal-body">
                    <?php
                    $next_start = getCurrentBatch()['start_year'] + 1;
                    $next_end = getCurrentBatch()['end_year'] + 1;
                    ?>
                    <h5>Confirm start a new batch?</h5>
                    <h6>Batch: (<?= $next_start ?> / <?= $next_end ?>)</h6>

                    <div class="reminder" style="color: red; text-align: center">
                        <p>This step cannot be rollback! The new register student will auto assign to this batch</p>
                    </div>

                    <form action="<?= route_to("newBatch") ?>" method="post">
                        <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
                        <label for="quota-total" class="form-label">Please provide initial available quota for all supervisor</label><br>
                        <input type="number" name="quota_total" id="quota-total" min="1" class="form-control" placeholder="Quota" required>
                        <input type="submit" class="btn btn-primary" style="float: right" value="Submit">
                    </form>


                </div>

            </div>
        </div>
    </div>

<?= $this->endSection() ?>

<?= $this->section('scriptPattern') ?>
    <script>
        var start_year = <?php echo getCurrentBatch()['start_year'] ?>;
        var end_year = <?php echo getCurrentBatch()['end_year'] ?>;
        var semester = <?php echo getCurrentBatch()['semester'] ?>;
        var batch = start_year + "/" + end_year + " Semester " + semester;
    </script>
    <script>
        const department = <?= json_encode(getDepartment(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    </script>
    <script src="<?= base_url('assets/library/table2excel/dist/table2excel.js') ?>"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="<?= base_url('assets/script/coordinator/undergraduateList.js'); ?>"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

<?= $this->endSection() ?>