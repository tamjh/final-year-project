<?= $this->extend('layout/student_nav') ?>

<?= $this->section('stylePattern') ?>

<link rel="stylesheet" href="<?= base_url('assets/style/student/proposal.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('scriptPattern') ?>
<script src="<?= base_url('assets/script/student/proposal.js'); ?>"></script>
<?= $this->endSection() ?>

<?= $this->section('main') ?>
<?= view('shared/page_title', ['title' => 'Proposal Idea']) ?>

<div class="top container">
    <form action="#" method="post">
        <div class="row mb-5">
            <label for="title" class="ptitle col-md-2 col-sm-12 col-form-label">Title:</label>
            <div class="col-md-10 col-sm-12">
                <input type="text" class="form-control" name="title" id="title" placeholder="Title" required>
            </div>
        </div>
        <div class="row mb-5">
            <label for="description" class="mb-2">Please simple describe your idea</label><br>
            <textarea name="description" class="form-control" id="description" cols="30" rows="10"></textarea>
        </div>
        <div class="row mb-3">
            <label for="proposal" class="mb-3">Proposal Submission (Optional):</label><br>
            <div>
                <div class="custom-file-upload">
                    <input type="file" name="proposal" id="proposal">
                    <button type="button" class="btn btn-primary" onclick="document.getElementById('proposal').click();">Upload Proposal</button>
                    <span id="file-name" class="text-muted">No file chosen</span>
                </div>
            </div>
        </div>

        <input type="submit" class="btn btn-primary submit-btn" value="Submit">
    </form>
</div>

<?= $this->endSection() ?>
