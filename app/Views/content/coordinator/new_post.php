<?= $this->extend('layout/coordinator_nav') ?>

<?= $this->section('stylePattern') ?>
    <link rel="stylesheet" href="<?= base_url('assets/style/coordinator/newpost.css') ?>">
    <link href="
https://cdn.jsdelivr.net/npm/@toast-ui/editor@3.2.2/dist/toastui-editor.min.css
" rel="stylesheet">
<?= $this->endSection() ?>

<?= $this->section('main') ?>
<?= view('shared/page_title', ['title' => 'New Post']) ?>

    <div class="post-content">
        <form id="postForm" data-submit-url="<?= route_to('submitPosting') ?>" data-submit-successurl="<?= route_to('coordinatorDashboard') ?>">
            <?= csrf_field() ?>
            <label for="post-title">Title</label><br>
            <input type="text" class="form-control" name="post-title" id="post-title" placeholder="Announcement Title"
                   required><br>

            <label for="post-audience">Audience</label>
            <select class="form-select" name="post-audience" id="post-audience">
                <option value="0">Please select an audience</option>
                <option value="1">Student</option>
                <option value="2">Supervisor</option>
                <option value="3">Both</option>
            </select><br>

            <label for="post-content">Content</label>
            <!--        <textarea class="form-control" name="post-content" id="post-content" rows="10" placeholder="Write announcement here..." required></textarea><br>-->
            <div id="editor" class="resizable-content"></div>
            <input type="submit" id="submitContent" class="btn btn-primary submit-btn" value="Post"></input>
        </form>
    </div>
<?= $this->endSection() ?>

<?= $this->section('scriptPattern') ?>

    <script src="https://uicdn.toast.com/editor/latest/toastui-editor-all.min.js"></script>
    <script src="<?= base_url('assets/script/coordinator/new_post.js'); ?>"></script>

<?= $this->endSection() ?>