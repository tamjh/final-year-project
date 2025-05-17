<?= $this->extend('layout/student_nav') ?>

<?= $this->section('stylePattern') ?>
    <link rel="stylesheet" href="<?= base_url('assets/style/shared/pageTitle.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/style/student/dashboard.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/style/shared/pagination.css') ?>">

<?= $this->endSection() ?>

<?= $this->section('scriptPattern') ?>
    <script src="<?= base_url('assets/script/student/profile.js'); ?>"></script>
    <script src="<?= base_url('assets/script/shared/pagination.js'); ?>"></script>
    <script>


        $(document).ready(function() {

            if ($('#pagination-container').length) {
                var dataContainer = $('#announcement-container');
                var paginationContainer = $('#pagination-container');
                var postsData = <?= json_encode($posts ?? []) ?>;

                // 调试输出
                console.log('Posts data:', postsData);
                console.log('Pagination container:', paginationContainer);

                function escapeHtml(unsafe) {
                    return unsafe ? unsafe.toString()
                        .replace(/&/g, "&amp;")
                        .replace(/</g, "&lt;")
                        .replace(/>/g, "&gt;")
                        .replace(/"/g, "&quot;")
                        .replace(/'/g, "&#039;") : '';
                }

                if(postsData && postsData.length > 0) {
                    try {
                        paginationContainer.pagination({
                            dataSource: postsData,
                            pageSize: 5,
                            callback: function(data, pagination) {
                                var html = '';
                                $.each(data, function(index, post){
                                    html += `
                                <a href="student/announcement/${post.ann_id}">
                                    <div class="announcement">
                                        <div class="announ-title"><h1>${escapeHtml(post.ann_title)}</h1></div>
                                        <div class="announ-time"><i>From FSKTM: ${escapeHtml(post.created_at)}</i></div>
                                        <div class="announ-details"><p>${post.ann_detail}</p></div>
                                    </div>
                                </a>`;
                                });
                                dataContainer.html(html);
                            }
                        });
                    } catch (e) {
                        console.error('Pagination error:', e);
                        dataContainer.html('<p class="error">Error loading content</p>');
                    }
                } else {
                    dataContainer.html('<h1 id="empty-anno">No Announcement!</h1>');
                    paginationContainer.hide();
                }
            }
        });
    </script>
<?= $this->endSection() ?>

<?= $this->section('main') ?>
<?= view('shared/page_title', ['title' => 'Dashboard', 'role' => 'student']) ?>
    <div class="container">
        <div id="announcement-container">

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
    </div>

    <div id="pagination-container"></div>

<?= $this->endSection() ?>