<?= $this->extend('layout/student_nav') ?>

<?= $this->section('stylePattern') ?>
    <link rel="stylesheet" href="<?= base_url('assets/style/student/lecturerDetail.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('scriptPattern') ?>
<?= $this->endSection() ?>

<?= $this->section('main') ?>

<?= view("shared/backbtn"); ?>

<?= view('shared/page_title', ['title' => 'Supervisor Detail']) ?>

    <div class="top container">
        <div class="avatar col-12">
            <img src="<?= getAvatar(isset($SVProfile['user_id']) ? $SVProfile['user_id'] : '', 'supervisor'); ?>" alt="">
            <p class="lect-name"><?= isset($SVProfile['sv_name']) ? $SVProfile['sv_name'] : 'N/A' ?></p>
        </div>
        <div class="information">
            <table class="lect-info">
                <tr>
                    <td>Department</td>
                    <td>:</td>
                    <td><?= isset($SVProfile['department_id']) ? getCertainDepartment($SVProfile['department_id']) : 'N/A' ?></td>
                </tr>
                <tr>
                    <td>Office</td>
                    <td>:</td>
                    <td><?= isset($SVProfile['sv_office']) ? $SVProfile['sv_office'] : 'N/A' ?></td>
                </tr>
                <tr>
                    <td>Phone</td>
                    <td>:</td>
                    <td><?= isset($SVProfile['sv_phone']) ? $SVProfile['sv_phone'] : 'N/A' ?></td>
                </tr>
                <tr>
                    <td>Email</td>
                    <td>:</td>
                    <td><?= isset($email) ? $email : 'N/A' ?></td>
                </tr>
            </table>
            <p class="lect-req">Student Requirement: </p>
            <div class="alert alert-secondary" role="alert">
                <?= isset($SVProfile['sv_requirement']) ? $SVProfile['sv_requirement'] : 'No Specific Requirement' ?>
            </div>
        </div>
    </div>

<?= $this->endSection() ?>