<?= $this->extend('layout/coordinator_nav') ?>

<?= $this->section('stylePattern') ?>
    <link rel="stylesheet" href="<?= base_url('assets/style/coordinator/newpost.css') ?>">
    <link href="
https://cdn.jsdelivr.net/npm/@toast-ui/editor@3.2.2/dist/toastui-editor.min.css
" rel="stylesheet">
<?= $this->endSection() ?>

<?= $this->section('main') ?>
<?= view("shared/backbtn") ?>
<?= view('shared/page_title', ['title' => 'New Post']) ?>

<div class="alert alert-danger err-msg" style="display: none;"></div>

    <div class="post-content">
        <form id="postForm" data-submit-url="<?= route_to('submitPosting') ?>" data-submit-successurl="<?= route_to('coordinatorDashboard') ?>">
            <?= csrf_field() ?>

            <?php if(isset($data['ann_id'])): ?>
                <input type="hidden" name="action" value="insert">
                <input type="hidden" name="post_id" value="<?= $data['ann_id'] ?>">
            <?php endif; ?>

            <label for="post-title">Title</label><br>
            <input type="text" class="form-control" name="post-title" id="post-title" placeholder="Announcement Title" value="<?= $data['ann_title'] ?? '' ?>" required><br>

            <label for="post-audience">Audience</label>
            <select class="form-select" name="post-audience" id="post-audience">
                <option value="0" <?= isset($data['ann_view']) && $data['ann_view'] == 0 ? "selected" : "" ?>>Please select an audience</option>
                <option value="1" <?= isset($data['ann_view']) && $data['ann_view'] == 1 ? "selected" : "" ?>>Student</option>
                <option value="2" <?= isset($data['ann_view']) && $data['ann_view'] == 2 ? "selected" : "" ?>>Supervisor</option>
                <option value="3" <?= isset($data['ann_view']) && $data['ann_view'] == 3 ? "selected" : "" ?>>Both</option>
            </select><br>


            <label for="post-content">Content</label>
            <!--        <textarea class="form-control" name="post-content" id="post-content" rows="10" placeholder="Write announcement here..." required></textarea><br>-->
            <div id="editor" class="resizable-content"></div>
            <input type="submit" id="submitContent" class="btn btn-primary submit-btn" value="Post"></input>
        </form>
    </div>
<?= $this->endSection() ?>

<?= $this->section('scriptPattern') ?>

    <script>
        // console.log("Hello World");
        var annContent = <?= json_encode($annContent ?? '') ?>;
        // console.log("AnnContent = ", annContent);
    </script>
    <script src="https://uicdn.toast.com/editor/latest/toastui-editor-all.min.js"></script>
    <script src="<?= base_url('assets/script/coordinator/new_post.js'); ?>"></script>

<?= $this->endSection() ?>