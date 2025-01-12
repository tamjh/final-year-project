<?= $this->extend('layout/app') ?>



<?= $this->section('stylePattern') ?>
<link rel="stylesheet" href="<?= base_url('assets/style/shared/nav.css') ?>">
<?= $this->endSection() ?>


<?= $this->section('content') ?>
<input type="checkbox" id="check">
<!--header area start-->
<header>

    <div class="left_area">
        <h3>FYP SSP</h3>
    </div>
    <label for="check">
        <i class="fas fa-bars" id="sidebar_btn"></i>
    </label>

    <div class="right_area">
        <img src="<?= getAvatar() ?>" class="nav-avatar">
        <h4>Hi, Supervisor</h4>
    </div>
</header>
<!--header area end-->
<!--mobile navigation bar start-->
<div class="mobile_nav">
    <div class="nav_bar">
        <i class="fa fa-bars nav_btn"></i>
    </div>
    <div class="mobile_nav_items">
        <a href="<?= route_to('supervisorHome') ?>"><i class="fas fa-desktop"></i><span>Dashboard</span></a>
        <a href="<?= route_to("supervisorProfile") ?>"><i class="fas fa-user"></i><span>Profile</span></a>
<!--        <a href="--><?php //= route_to('applicationList') ?><!--"><i class="fa-solid fa-question"></i><span>Application</span></a>-->
<!--        <a href="--><?php //= route_to("acceptedStudentList") ?><!--"><i class="fas fa-school"></i><span>Student</span></a>-->
<!--        <a href="#"><i class="fa-brands fa-rocketchat"></i><span>Chat</span></a>-->
        <a href="<?= route_to('logout') ?>" class="logout_btn"><i class="fa fa-sign-out" aria-hidden="true"></i><span>Logout</span></a>
    </div>
</div>
<!--mobile navigation bar end-->
<!--sidebar start-->
<div class="sidebar">
    <a href="<?= route_to('supervisorHome') ?>"><i class="fas fa-desktop"></i><span>Dashboard</span></a>
    <a href="<?= route_to("supervisorProfile") ?>"><i class="fas fa-user"></i><span>Profile</span></a>
<!--    <a href="--><?php //= route_to('applicationList') ?><!--"><i class="fa-solid fa-question"></i><span>Application</span></a>-->
<!--    <a href="--><?php //= route_to("acceptedStudentList") ?><!--"><i class="fas fa-school"></i><span>Student</span></a>-->
<!--    <a href="#"><i class="fa-brands fa-rocketchat"></i><span>Chat</span></a>-->
    <a href="<?= route_to('logout') ?>" class="logout_btn"><i class="fa fa-sign-out" aria-hidden="true"></i><span>Logout</span></a>
</div>

<div class="content">
    <?= $this->renderSection('main') ?>

</div>


<?= $this->endSection() ?>



<?= $this->section('scriptPattern') ?>
<script src="<?= base_url('assets/script/shared/nav.js'); ?>"></script>

<?= $this->endSection() ?>