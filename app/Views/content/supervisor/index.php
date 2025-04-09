<?= $this->extend('layout/supervisor_nav') ?>

<?= $this->section('stylePattern') ?>
    <link rel="stylesheet" href="<?= base_url('assets/style/shared/pageTitle.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/style/supervisor/dashboard.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('scriptPattern') ?>
<?= $this->endSection() ?>

<?= $this->section('main') ?>
    <!--    <div class="blk"></div>-->
<?= view('shared/page_title', ['title' => 'Dashboard', 'role' => 'Supervisor']) ?>

    <div class="container">

        <?php if (!empty($posts)): ?>
            <?php foreach ($posts as $post): ?>
                <a href="<?= route_to("supervisorAnnouncement", $post['ann_id']) ?>">
                    <div class="announcement">
                        <div class="announ-title"><h1><?= esc($post['ann_title']) ?></h1></div>
                        <div class="announ-time"><i>From FSKTM: <?= esc($post['created_at']) ?></i></div>
                        <div class="announ-details"><p><?= $post['ann_detail']  ?></p></div>
                    </div>
                </a>
            <?php endforeach; ?>
        <?php else: ?>
            <h1 id="empty-anno">No Announcement!</h1>
        <?php endif; ?>
    </div>


<?= $this->endSection() ?>