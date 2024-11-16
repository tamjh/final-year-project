<?= $this->extend('layout/coordinator_nav') ?>

<?= $this->section('stylePattern') ?>
<link rel="stylesheet" href="<?= base_url('assets/style/coordinator/lecturerList.css') ?>">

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
                <!-- Row for first supervisor -->
                <tr class="supervisor-group">
                    <td rowspan="2">PROF. Ts. Dr. MOHD FARHAN BIN MD. FUDZEE</td>
                    <td rowspan="2">5/6</td>
                    <td>Tam Jin Horng</td>
                    <td>AI202222</td>
                </tr>
                <tr class="supervisor-group">
                    <td>John Smith</td>
                    <td>AI202223</td>
                </tr>

                <!-- Row for second supervisor -->
                <tr class="supervisor-group">
                    <td rowspan="2">Dr. Kok Yuin Fong</td>
                    <td rowspan="2">3/6</td>
                    <td>Jane Doe</td>
                    <td>AD213341</td>
                </tr>
                <tr class="supervisor-group">
                    <td>Emily Tan</td>
                    <td>AD213342</td>
                </tr>
                </tbody>
            </table>

        </div>

    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scriptPattern') ?>

<?= $this->endSection() ?>
