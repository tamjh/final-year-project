<?= $this->extend('layout/coordinator_nav') ?>

<?= $this->section('stylePattern') ?>
    <link rel="stylesheet" href="<?= base_url('assets/style/coordinator/lecturerList.css') ?>">
    <link rel="stylesheet" type="text/css" href="http://cdn.datatables.net/2.1.8/css/dataTables.dataTables.min.css"/>
    <link rel="stylesheet" href="<?= base_url('assets/style/shared/alert-flash.css') ?>">

<?= $this->endSection() ?>

<?= $this->section('metaPattern') ?>
    <meta name="csrf-token" content="<?= csrf_hash() ?>">
<?= $this->endSection() ?>

<?= $this->section('main') ?>
<?= view('shared/page_title', ['title' => 'Supervisor List']) ?>
<?= view("shared/msg") ?>
    <div class="supervisor-list-container">
        <div class="container" data-submit-url="<?= route_to("supervision") ?>">
            <label for="batch_id">Selection Batch : </label>
            <select name="selection_batch" class="batch-select">
                <?php foreach (getAllBatches() as $batch): ?>
                    <option value="<?php echo $batch['batch_id']; ?>">
                        <?php echo $batch['start_year'] . '/' . $batch['end_year']; ?>
                    </option>
                    <option value="2">2025/2026</option>
                <?php endforeach; ?>
            </select>
            <div class="table-section">
                <table id="sv-table" class="supervisor-table">
                    <thead>
                    <tr>
                        <th>Supervisor Name</th>
                        <th>Quota</th>
                        <th>Department</th>
                        <th>Student Name</th>
                        <th>No. Matric</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php if (!empty($supervisors)): ?>
                        <?php foreach ($supervisors as $supervisor): ?>
                            <?php $studentCount = count($supervisor['students']); ?>
                            <?php if ($studentCount > 0): ?>
                                <?php foreach ($supervisor['students'] as $index => $student): ?>
                                    <tr>
                                        <?php if ($index === 0): ?>
                                            <td rowspan="<?= $studentCount ?>"><?= esc($supervisor['sv_name']) ?></td>
                                            <td rowspan="<?= $studentCount ?>">
                                                <?= esc($supervisor['qt_leave']) ?> /
                                                <input type="number" class="qt-total-input"
                                                       data-id="<?= $supervisor['sv_id'] ?>"
                                                       value="<?= esc($supervisor['qt_total']) ?>"/>
                                            </td>
                                            <td rowspan="<?= $studentCount ?>"><?= esc($supervisor['department']) ?></td>

                                        <?php endif; ?>
                                        <td><?= esc($student['stu_name']) ?></td>
                                        <td><?= esc($student['stu_matric']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td><?= esc($supervisor['sv_name']) ?></td>
                                    <td><?= esc($supervisor['qt_leave']) ?> /
                                        <input type="number" class="qt-total-input"
                                               data-id="<?= $supervisor['sv_id'] ?>"
                                               value="<?= esc($supervisor['qt_total']) ?>"/></td>
                                    <td><?= esc(getCertainDepartment($supervisor['department'])) ?></td>
                                    <td colspan="2">No students assigned</td>
                                </tr>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5">No supervisors found.</td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?= $this->endSection() ?>

<?= $this->section('scriptPattern') ?>
    <script type="text/javascript" charset="utf8" src="http://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
    <script src="<?= base_url('assets/script/coordinator/supervision.js'); ?>"></script>
    <script src="<?= base_url('assets/script/shared/bootstrap-flash-alert.js'); ?>"></script>


<?= $this->endSection() ?>