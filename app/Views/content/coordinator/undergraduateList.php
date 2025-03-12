<?= $this->extend('layout/coordinator_nav') ?>

<?= $this->section('stylePattern') ?>
    <link rel="stylesheet" href="<?= base_url('assets/style/coordinator/undergraduateList.css') ?>">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css"/>
<?= $this->endSection() ?>

<?= $this->section('metaPattern') ?>
    <meta name="csrf-token" content="<?= csrf_hash() ?>">
<?= $this->endSection() ?>

<?= $this->section('main') ?>

<?= view('shared/page_title', ['title' => 'Student List']) ?>

    <div class="student-list-container">
        <div class="container">
            <div class="header-section">
                <div class="header-content">
                    <h3>Non-Supervisor Student</h3>
                    <p id="arrow-down">▼</p>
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
                        <th>Department</th>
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
                                <td><?= getCertainDepartment($nonStu['department_id']) ?></td>
                            </tr>
                        <?php endforeach;
                    } ?>
                    </tbody>
                </table>
            </div>

            <div class="header-section header-all">
                <div class="header-content">
                    <h3>All Student</h3>
                    <p id="all-arrow-down">▼</p>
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
                    </tr>
                    </thead>
                    <tbody>
                    <?php if (!empty($students)) {
                        foreach ($students as $student): ?>
                            <tr>
                                <td><?= $student['name'] ?></td>
                                <td><?= $student['matric'] ?></td>
                                <td><?= $student['phone'] ?></td>
                                <td><?= $student['email'] ?></td>
                                <td><?= getCertainDepartment($student['department_id']) ?></td>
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
        var start_year = 2026;
        var end_year = 2027;
        var batch = start_year + "/" + end_year;
    </script>
    <script src="<?= base_url('assets/library/table2excel/dist/table2excel.js') ?>"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="<?= base_url('assets/script/coordinator/undergraduateList.js'); ?>"></script>
<?= $this->endSection() ?>