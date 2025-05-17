<?= $this->extend('layout/coordinator_nav') ?>

<?= $this->section('stylePattern') ?>
    <link rel="stylesheet" href="<?= base_url('assets/style/coordinator/lecturerList.css') ?>">

<?= $this->endSection() ?>

<?= $this->section('main') ?>
<?= view('shared/page_title', ['title' => 'Supervision']) ?>
<?= view("shared/msg") ?>
    <label for="batch_id">Selection Batch : </label>
    <select name="selection_batch" class="batch-select form-select">
        <?php foreach (getAllBatches() as $batch): ?>
            <option value="<?php echo $batch['batch_id']; ?>"
                    selected="<?= getCurrentBatch()['batch_id'] == $batch['batch_id'] ?>">
                <?php echo $batch['start_year'] . '/' . $batch['end_year'] . ' Semester ' . $batch['semester'] ?>
            </option>
        <?php endforeach; ?>
    </select>
    <div class="supervisor-list-container">
        <div class="container" data-submit-url="<?= route_to("supervision") ?>">

            <button class="download-button btn btn-primary" onclick="downloadStart()">Download Report PDF</button>

            <div class="table-section">
                <table id="sv-table" class="supervisor-table">
                    <thead>
                    <tr>
                        <th>Supervisor Name</th>
                        <th>Number of student</th>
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
                                                <?= esc($supervisor['qt_used']) ?> /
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
                                    <td><?= esc($supervisor['qt_used']) ?> /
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

            <div id="report-pdf" style="display: none;">
                <ol>
                    <?php foreach ($supervisors as $supervisor): ?>

                        <li>
                            <?= $supervisor['sv_name'] ?>
                            <ul>
                                <?php $studentCount = count($supervisor['students']); ?>
                                <?php if ($studentCount > 0): ?>
                                    <?php foreach ($supervisor['students'] as $student): ?>
                                        <li><?= $student['stu_name'] ?> - (<?= $student['stu_matric'] ?>)</li>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <li>No students assigned</li>
                                <?php endif; ?>
                            </ul>
                        </li>
                    <?php endforeach; ?>
                </ol>
            </div>
        </div>
    </div>
<?= $this->endSection() ?>

<?= $this->section('scriptPattern') ?>
    <script src="<?= base_url('assets/script/coordinator/supervision.js'); ?>"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

<?= $this->endSection() ?>