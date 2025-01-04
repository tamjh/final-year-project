<?= $this->extend('layout/coordinator_nav') ?>

<?= $this->section('stylePattern') ?>
<link rel="stylesheet" href="<?= base_url('assets/style/coordinator/lecturerList.css') ?>">

<link
        rel="stylesheet"
        type="text/css"
        href="http://cdn.datatables.net/2.1.8/css/dataTables.dataTables.min.css"
/>

<?= $this->endSection() ?>

<?= $this->section('main') ?>
<?= view('shared/page_title', ['title' => 'Supervisor List']) ?>
<?= view("shared/msg") ?>

<div class="supervisorList">
    <div class="header">
        <p class="title-batch">Batch 2024/2025</p>
        <div class="btn-grp">
            <button class="btn btn-primary" id="new-btn" data-toggle="modal" data-target="#myModal">Add New Supervisor
            </button>
        </div>
    </div>


    <div class="container mt-3">
        <div class="table-responsive">
            <table id="sv-table" class="table table-bordered table-striped table-hover text-center">
                <thead class="table-dark">
                <tr>
                    <th>Supervisor Name</th>
                    <th>Quota</th>
                    <th>Student Name</th>
                    <th>No. Matric</th>
                </tr>
                </thead>
                <tbody>
                <?php
                // Simulated data (e.g., fetched from the database)
                $supervisors = [
                    [
                        'name' => 'PROF. Ts. Dr. MOHD FARHAN BIN MD. FUDZEE',
                        'quota' => '5/6',
                        'students' => [
                            ['name' => 'Tam Jin Horng', 'matric' => 'AI202222'],
                            ['name' => 'John Smith', 'matric' => 'AI202223']
                        ]
                    ],
                    [
                        'name' => 'Dr. Kook Yuin Fong',
                        'quota' => '3/6',
                        'students' => [
                            ['name' => 'Jane Doe', 'matric' => 'AD213341'],
                            ['name' => 'Emily Tan', 'matric' => 'AD213342']
                        ]
                    ]
                ];

                // Loop through the supervisors and students to create table rows
                foreach ($supervisors as $supervisor) {
                    foreach ($supervisor['students'] as $student) {
                        echo "<tr>
                                    <td>{$supervisor['name']}</td>
                                    <td>{$supervisor['quota']}</td>
                                    <td>{$student['name']}</td>
                                    <td>{$student['matric']}</td>
                                  </tr>";
                    }
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>
</div>


<div class="modal fade" id="myModal" role="dialog">
    <div class="modal-dialog">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Add new supervisor?</h4>
            </div>
                <div class="modal-body" style="text-align: center">
                    <button class="btn btn-primary" id="single-lect">Insert One Supervisor</button>
                    <button class="btn btn-primary" id="multi-lect">Insert Batch of Supervisor</button>

                    <div class="form-single">
                        <form action="<?= route_to("createSingle") ?>" method="post">
                            <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">

                            <input type="text" name="sv_name" class="form-control" placeholder="Supervisor Name" required/>
                            <input type="text" name="sv_email" class="form-control" placeholder="Supervisor Email" required/>
                            <input type="text" name="sv_phone" class="form-control" placeholder="Supervisor Phone" required/>
                            <select name="sv_department" class="form-select" id="sv_department">
                                <option value="1">BIS</option>
                                <option value="2">BIM</option>
                                <option value="3">BIW</option>
                                <option value="4">BIP</option>
                                <option value="5">BIT</option>
                            </select>
                            <input type="text" name="sv_office" class="form-control" placeholder="Supervisor Office" required/>
                            <input type="submit" class="btn btn-primary" value="Submit">
                        </form>
                    </div>

                    <div class="form-multi">
                        <form action="<?= route_to("createBatch") ?>" method="post" enctype="multipart/form-data">
                            <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">

                            <p class="form-description">Upload an Excel file containing supervisor records.</p>
                            <p class="template-info">
                                Excel Template:
                                <a href="<?= base_url('assets/library/sv_register_template.xlsx') ?>" class="template-link" download>Download Template</a>
                            </p>
                            <label for="sv_file" class="file-label">Choose Excel File:</label>
                            <input type="file" name="sv_file" id="sv_file" class="form-control" accept=".xls, .xlsx"/>
                            <button type="submit" class="btn btn-primary">Upload File</button>
                        </form>
                    </div>

                </div>
                <div class="modal-footer">
<!--                    <input type="submit" class="btn btn-primary" value="Delete">-->
                    <button type="button" class="btn btn-secondary cancel-btn" data-dismiss="modal">Cancel</button>
                </div>
        </div>
    </div>
</div>


<?= $this->endSection() ?>

<?= $this->section('scriptPattern') ?>

<script
        type="text/javascript"
        charset="utf8"
        src="http://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>

<script src="<?= base_url('assets/script/coordinator/lecturerList.js'); ?>"></script>

<?= $this->endSection() ?>
