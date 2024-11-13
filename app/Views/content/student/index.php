<?= $this->extend('layout/student_nav') ?>

<?= $this->section('stylePattern') ?>
<link rel="stylesheet" href="<?= base_url('assets/style/shared/pageTitle.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/style/student/profile.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('main') ?>
<?= view('shared/page_title', ['title' => 'Profile', 'role' => 'student']) ?>


<div class="top container">
    <form action="#" method="post">
    <div class="avatar col-12">
        <img src="<?= getAvatar(); ?>" alt="">
        <button class="btn btn-primary">Upload Avatar</button>
    </div>
    </form>

</div>

<?= $this->endSection() ?>