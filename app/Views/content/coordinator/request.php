<?= $this->extend('layout/coordinator_nav') ?>

<?= $this->section('stylePattern') ?>
    <link rel="stylesheet" href="<?= base_url('assets/style/coordinator/request.css') ?>">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css"/>

<?= $this->endSection() ?>


<?= $this->section('main') ?>
<?= view('shared/page_title', ['title' => 'Request Management']) ?>

    <div class="batch-select-container">
        <p>Batch </p>
        <select onchange="batchChangeHandler(this)" class="form-select" name="batch_id" id="batch">
            <?php foreach ($batches as $batch) { ?>
                <option value="<?= $batch['batch_id'] ?>"><?= $batch['start_year'] ?>
                <option value=" 2">HIHH</option>
                    /<?= $batch['end_year'] ?></option>
            <?php } ?>
        </select>
    </div>


    <div class="req-container">
        <div class="course">
            <input type="radio" name="course" value="0" id="all-course" checked>
            <label for="all-course">
                <div class="opt">All Course</div>
            </label>
            <input type="radio" name="course" value="1" id="bis-course">
            <label for="bis-course">
                <div class="opt">BIS</div>
            </label>
            <input type="radio" name="course" value="2" id="bim-course">
            <label for="bim-course">
                <div class="opt">BIM</div>
            </label>
            <input type="radio" name="course" value="3" id="biw-course">
            <label for="biw-course">
                <div class="opt">BIW</div>
            </label>
            <input type="radio" name="course" value="4" id="bip-course">
            <label for="bip-course">
                <div class="opt">BIP</div>
            </label>
            <input type="radio" name="course" value="5" id="bit-course">
            <label for="bit-course">
                <div class="opt">BIT</div>
            </label>
        </div>

        <div>
            <table id="req-table">
                <thead>
                <tr>
                    <th>Course</th>
                    <th>Student</th>
                    <th>Requested Date</th>
                    <th class="propose-title-col">Propose Title</th>
                    <th>Status</th>
                    <th>Accept</th>
                </tr>
                </thead>
                <tbody>
                <?php if (isset($requests)) {
                    foreach ($requests as $request) {
                        ?>
                        <tr>
                            <td><?= getCertainDepartment($request['dep_id']) ?></td>
                            <td><?= $request['stu_name'] ?></td>
                            <td><?= $request['app_create_at'] ?></td>
                            <td class="propose-title-col"><?= $request['pro_title'] ?? "No propose title" ?></td>
                            <td><?= $request['app_status'] ?></td>
                            <td>
                                <button class="submit-btn btn btn-success" data-student-id="<?= $request['stu_id'] ?>"
                                        data-action="accept">Accept
                                </button>
                                <button class="submit-btn btn btn-danger" data-student-id="<?= $request['stu_id'] ?>"
                                        data-action="reject">Reject
                                </button>
                            </td>
                        </tr>
                        <?php
                    }
                } ?>
                </tbody>
            </table>
        </div>
    </div>

    <!--
        如果accept了，可以换成Remove button
        如果reject了，可以换成Reconsider button
    -->
<?= $this->endSection() ?>

<?= $this->section('scriptPattern') ?>
    <script src="<?= base_url('assets/script/coordinator/request.js'); ?>"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>

<?= $this->endSection() ?>