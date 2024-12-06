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
        <img src="<?= getAvatar(); ?>" alt="">
        <p class="lect-name">DR.xxxxxxxxxxxxxxxxxxxxxxxxxx</p>
    </div>
    <div class="information">
        <table class="lect-info">
            <tr>
                <td>Department</td>
                <td>:</td>
                <td>BIW</td>
            </tr>
            <tr>
                <td>Office</td>
                <td>:</td>
                <td>FSKTM Layer 5</td>
            </tr>
            <tr>
                <td>Phone</td>
                <td>:</td>
                <td>01234567889</td>
            </tr>
            <tr>
                <td>Email</td>
                <td>:</td>
                <td>xxxxxxx@gmail.com</td>
            </tr>
        </table>
        <p class="lect-req">Student Requirement: </p>
        <div class="alert alert-secondary" role="alert" style="width: 100%;">
            Need know laravel, need discipline to self-study
        </div>
    </div>
</div>


<?= $this->endSection() ?>

