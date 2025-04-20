<?= $this->extend('layout/coordinator_nav') ?>

<?= $this->section('stylePattern') ?>
    <link rel="stylesheet" href="<?= base_url('assets/style/coordinator/newpost.css') ?>">
    <link href="https://cdn.jsdelivr.net/npm/@toast-ui/editor@3.2.2/dist/toastui-editor.min.css" rel="stylesheet">
<?= $this->endSection() ?>

<?= $this->section('main') ?>
    <div class="post-container">
        <?= view("shared/backbtn") ?>
        <?= view('shared/page_title', ['title' => isset($data['ann_id']) ? 'Edit Announcement' : 'New Announcement']) ?>

        <div class="alert alert-danger err-msg" style="display: none;"></div>

        <div class="post-card">
            <form id="postForm" data-submit-url="<?= route_to('submitPosting') ?>" data-submit-successurl="<?= route_to('coordinatorDashboard') ?>">
                <?= csrf_field() ?>

                <?php if(isset($data['ann_id'])): ?>
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="post_id" value="<?= $data['ann_id'] ?>">
                <?php endif; ?>

                <div class="form-group">
                    <label for="post-title" class="form-label">Title</label>
                    <input type="text" class="form-control" name="post-title" id="post-title"
                           placeholder="Enter announcement title" value="<?= $data['ann_title'] ?? '' ?>" required>
                </div>

                <div class="form-group">
                    <label for="post-audience" class="form-label">Audience</label>
                    <select class="form-select" name="post-audience" id="post-audience" required>
                        <option value="" disabled <?= !isset($data['ann_view']) ? "selected" : "" ?>>Select target audience</option>
                        <option value="1" <?= isset($data['ann_view']) && $data['ann_view'] == 1 ? "selected" : "" ?>>Students Only</option>
                        <option value="2" <?= isset($data['ann_view']) && $data['ann_view'] == 2 ? "selected" : "" ?>>Supervisors Only</option>
                        <option value="3" <?= isset($data['ann_view']) && $data['ann_view'] == 3 ? "selected" : "" ?>>Both Students and Supervisors</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="editor" class="form-label">Content</label>
                    <div class="editor-container">
                        <div id="editor" class="resizable-content"></div>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" id="submitContent" class="btn btn-primary submit-btn">
                        <?= isset($data['ann_id']) ? 'Update' : 'Publish' ?> Announcement
                    </button>
                </div>
            </form>
        </div>
    </div>
<?= $this->endSection() ?>

<?= $this->section('scriptPattern') ?>
    <script>
        var annContent = <?= json_encode($annContent ?? '') ?>;
    </script>
    <script src="https://uicdn.toast.com/editor/latest/toastui-editor-all.min.js"></script>
    <script src="<?= base_url('assets/script/coordinator/new_post.js'); ?>"></script>
<?= $this->endSection() ?>