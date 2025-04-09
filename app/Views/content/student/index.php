<?= $this->extend('layout/student_nav') ?>

<?= $this->section('stylePattern') ?>
    <link rel="stylesheet" href="<?= base_url('assets/style/shared/pageTitle.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/style/student/dashboard.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('scriptPattern') ?>
    <script src="<?= base_url('assets/script/student/profile.js'); ?>"></script>
<?= $this->endSection() ?>

<?= $this->section('main') ?>
<?= view('shared/page_title', ['title' => 'Dashboard', 'role' => 'student']) ?>
    <div class="container">
        <?php if (!empty($posts)): ?>
            <?php foreach ($posts as $post): ?>
                <a href="<?= route_to("studentAnnouncement", $post['ann_id']) ?>">
                    <div class="announcement">
                        <div class="ann_hint">
                            <div class="announ-title"><h1><?= esc($post['ann_title']) ?></h1></div>
                            <p>(Click to view more...)</p>
                        </div>
                        <div class="announ-time"><i>From FSKTM: <?= esc($post['created_at']) ?></i></div>
                        <div class="announ-details"><p><?= $post['ann_detail']  ?></p></div>
                    </div>
                </a>
            <?php endforeach; ?>
        <?php else: ?>
            <h1 id="empty-anno">No Posting Announcement Yet!</h1>
        <?php endif; ?>

    </div>


<?= $this->endSection() ?>