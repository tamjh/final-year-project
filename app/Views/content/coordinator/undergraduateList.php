<?= $this->extend('layout/coordinator_nav') ?>

<?= $this->section('stylePattern') ?>
    <link rel="stylesheet" href="<?= base_url('assets/style/coordinator/undergraduateList.css') ?>">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css"/>
<?= $this->endSection() ?>

<?= $this->section('main') ?>

<?= view('shared/page_title', ['title' => 'Student List']) ?>

    <div class="student-list-container">
        <div class="container">
            <div class="header-section">
                <div class="header-content" id="arrow-down">
                    <p>Non-Supervisor Student ▼</p>
                </div>
                <button class="download-button btn btn-primary" id="download_non">Download</button>
            </div>
            <div class="table-section" id="non-sv-student-table">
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
                <button class="download-button btn btn-primary" id="download_all">Download</button>
            </div>
            <div class="table-section" id="all-student-table">
                <div class="batch-selection">
                    Selection batch:
                    <select name="selection_batch">
                        <?php foreach (getAllBatches() as $batch): ?>
                            <option value="<?php echo $batch['batch_id']; ?>">
                                <?php echo $batch['start_year'] . '/' . $batch['end_year']; ?>
                            </option>
                            <option value="2">2</option>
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
                        <th>Action</th>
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
                                    <select name="dep_id" class="form-select"
                                            onchange="updateDepartment(this, <?= $student['stu_id'] ?>, <?= $student['department_id'] ?>)">
                                        <?php foreach (getDepartment() as $dep_id => $dep_name): ?>
                                            <option value="<?= $dep_id ?>"
                                                <?= ($student['department_id'] == $dep_id) ? "selected" : "" ?>>
                                                <?= htmlspecialchars($dep_name) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </td>
                                <td class="action-grp">
                                    <button class="btn btn-danger" data-stu-id="<?= $student['stu_id'] ?>">X</button>
                                </td>
                            </tr>
                        <?php endforeach;
                    } ?>

                    </tbody>
                </table>
            </div>
        </div>
    </div>


<?= $this->endSection() ?>

<?= $this->section('scriptPattern') ?>
    <script>
        var start_year = <?php echo getCurrentBatch()['start_year'] ?>;
        var end_year = <?php echo getCurrentBatch()['end_year'] ?>;
        var batch = start_year + "/" + end_year;
    </script>
    <script>
        const department = <?= json_encode(getDepartment(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    </script>
    <script src="<?= base_url('assets/library/table2excel/dist/table2excel.js') ?>"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="<?= base_url('assets/script/coordinator/undergraduateList.js'); ?>"></script>
<?= $this->endSection() ?>