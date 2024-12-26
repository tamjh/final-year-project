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

<div class="supervisorList">
    <p class="title-batch">Batch 2024/2025</p>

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

<?= $this->endSection() ?>

<?= $this->section('scriptPattern') ?>

<script
        type="text/javascript"
        charset="utf8"
        src="http://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>

<script src="<?= base_url('assets/script/coordinator/lecturerList.js'); ?>"></script>

<?= $this->endSection() ?>
