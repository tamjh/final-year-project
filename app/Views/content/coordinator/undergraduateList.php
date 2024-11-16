<?= $this->extend('layout/coordinator_nav') ?>

<?= $this->section('stylePattern') ?>
    <link rel="stylesheet" href="<?= base_url('assets/style/coordinator/undergraduateList.css') ?>">

    <link
            rel="stylesheet"
            type="text/css"
            href="http://cdn.datatables.net/2.1.8/css/dataTables.dataTables.min.css"
    />
<?= $this->endSection() ?>

<?= $this->section('main') ?>
<?= view('shared/page_title', ['title' => 'Student List']) ?>

    <div class="studentList">
        <p class="title-batch">Batch 2024/2025</p>

        <div class="container mt-3">
            <h3 class="mb-4">Non-supervisor Student</h3>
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

            <h3 class="mb-4 mt-5">All Student</h3>
            <div class="table-responsive">
                <table id="all-student-id" class="table table-bordered table-striped table-hover text-center">
                    <thead class="table-dark">
                    <tr>
                        <th>Name</th>
                        <th>No. Matric</th>
                        <th>Phone</th>
                        <th>Email</th>
                    </tr>
                    </thead>
                    <tbody>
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
        </div>


    </div>

<?= $this->endSection() ?>

<?= $this->section('scriptPattern') ?>

    <script
            type="text/javascript"
            charset="utf8"
            src="http://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>


    <script src="<?= base_url('assets/script/coordinator/undergraduateList.js'); ?>"></script>

<?= $this->endSection() ?>