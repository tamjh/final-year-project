<?= $this->extend('layout/supervisor_nav') ?>

<?= $this->section('stylePattern') ?>
    <link rel="stylesheet" href="<?= base_url('assets/style/shared/pageTitle.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/style/student/announDetail.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('scriptPattern') ?>
    <script src="<?= base_url('assets/script/student/profile.js'); ?>"></script>
<?= $this->endSection() ?>

<?= $this->section('main') ?>

<?= view("shared/backbtn") ?>

    <!--    <div class="blk"></div>-->
<?= view('shared/page_title', ['title' => 'Announcement']) ?>
    <div class="top container">
        <div class="anno-info">
            <p>Title: <b>Schedule for submit Form A</b></p>
            <p>Date: <b>2024-03-01 02:30:12PM</b></p>
        </div>

        <div class="anno-content">
            <p><span>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Atque autem beatae consequuntur culpa cumque debitis doloribus et hic maxime minima minus mollitia nihil nostrum numquam praesentium quas, tenetur, vero voluptatibus.</span><span>Ab, aperiam consequuntur culpa error excepturi harum incidunt magnam minima numquam quas similique sit soluta, voluptate? Ab aliquid, dicta dolorem eaque harum in nam, necessitatibus neque, pariatur quo reprehenderit veniam?</span></p>
        </div>
    </div>


<?= $this->endSection() ?>