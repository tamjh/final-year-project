<?= $this->extend('layout/coordinator_nav') ?>

<?= $this->section('stylePattern') ?>
<link rel="stylesheet" href="<?= base_url('assets/style/coordinator/undergraduateList.css') ?>">

<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css"/>

<?= $this->endSection() ?>



<?= $this->section('main') ?>

<?= view('shared/page_title', ['title' => 'Student List']) ?>

<div class="studentList">
    <!--        <p class="title-batch">Batch 2024/2025</p>-->

    <div class="container mt-3">
        <!--
        <div class="d-flex justify-content-between" style="height: 50px; align-items: end;">
            <h3 class="">Non-Supervisor Student</h3>
            <button class="btn btn-primary" id="download_non">Download</button>
        </div>
        <div class="table-responsive">

            <table id="non-sv-table" class="table table-bordered table-striped table-hover text-center">
                <thead class="table-dark">
                    <tr>
                        <th>Name</th>
                        <th>No. Matric</th>
                        <th>Phone</th>
                        <th>Email</th>
                    </tr>
                </thead>
                <tbody class="table-danger">
                    <tr>
                        <td>Tam Jin Horng</td>
                        <td>AI123343</td>
                        <td>0182637900</td>
                        <td>AI123343@student.uthm.edu.my</td>
                    </tr>
                    <tr>
                        <td>Goh Teck An</td>
                        <td>AD234453</td>
                        <td>0117593852</td>
                        <td>AD234453@student.uthm.edu.my</td>
                    </tr>
                    <tr>
                        <td>Kok Yuin Fong</td>
                        <td>AF234567</td>
                        <td>0164823572</td>
                        <td>AF234567@student.uthm.edu.my</td>
                    </tr>
                </tbody>
            </table>
        </div>
-->

        <div class="d-flex justify-content-between" style="height: 50px; align-items: end;">
            <h3 class="">All Student</h3>
            <button class="btn btn-primary" id="download_all">Download</button>
        </div>

        <div class="table-responsive">
            <table id="all-student-id" class="table table-bordered table-striped table-hover text-center">
                <thead class="table-dark">
                    <tr>
                        <th>Name</th>
                        <th>No. Matric</th>
                        <th style="text-align: left" ;>Phone</th>
                        <th>Email</th>
                        <th>Department</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    helper('department_helper');
                    ?>

                    <?php if (!empty($students)) {
                        foreach ($students as $student): ?>
                            <tr>
                                <td><?= $student['name'] ?></td>
                                <td><?= $student['matric'] ?></td>
                                <td style="text-align: left" ;><?= $student['phone'] ?></td>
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

    <!--    pass batch number to undergraduateList.js-->
    <script>
        var start_year = 2026;
        var end_year = 2027;
        var batch = start_year + "/" + end_year;
    </script>

    <script src="<?= base_url('assets/library/table2excel/dist/table2excel.js') ?>"></script>

    <script type="text/javascript" src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>

    <script src="<?= base_url('assets/script/coordinator/undergraduateList.js'); ?>"></script>

<?= $this->endSection() ?>