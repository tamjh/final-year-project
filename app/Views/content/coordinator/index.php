<?= $this->extend('layout/coordinator_nav') ?>

<?= $this->section('stylePattern') ?>
<link rel="stylesheet" href="<?= base_url('assets/style/coordinator/dashboard.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('main') ?>
<div class="top">
    <?= view("shared/page_title", ['title' => 'Dashboard', 'role' => 'Coordinator']) ?>
    <a href="<?= route_to('posting') ?>" style="text-decoration: none; color: black; text-align: center" class="post-btn">POST</a>
</div>



<div class="db-bottom">
    <div id="msg-container"></div>
    <div class="db-row">
        <div class="db-left">
            <p class="db-title">Notice AAA</p>
            <p class="db-content">XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXxXXXXX</p>
            <p class="db-date"><i>19 November 2024 10:31:40 PM  </i></p>
        </div>
        <div class="db-right">
            <button class="btn btn-danger btn-control">Delete</button>
            <button class="btn btn-success btn-control">Edit</button>
        </div>
    </div>

    <div class="db-row">
        <div class="db-left">
            <p class="db-title">Notice AAA</p>
            <p class="db-content">XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXxXXXXX</p>
            <p class="db-date"><i>19 November 2024 10:31:40 PM  </i></p>
        </div>
        <div class="db-right">
            <button class="btn btn-danger btn-control">Delete</button>
            <button class="btn btn-success btn-control">Edit</button>
        </div>
    </div>

    <div class="db-row">
        <div class="db-left">
            <p class="db-title">Notice AAA</p>
            <p class="db-content">XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXxXXXXX</p>
            <p class="db-date"><i>19 November 2024 10:31:40 PM  </i></p>
        </div>
        <div class="db-right">
            <button class="btn btn-danger btn-control">Delete</button>
            <button class="btn btn-success btn-control">Edit</button>
        </div>
    </div>

    <div class="db-row">
        <div class="db-left">
            <p class="db-title">Notice AAA</p>
            <p class="db-content">XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXxXXXXX</p>
            <p class="db-date"><i>19 November 2024 10:31:40 PM  </i></p>
        </div>
        <div class="db-right">
            <button class="btn btn-danger btn-control">Delete</button>
            <button class="btn btn-success btn-control">Edit</button>
        </div>
    </div>

    <div class="db-row">
        <div class="db-left">
            <p class="db-title">Notice AAA</p>
            <p class="db-content">XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXxXXXXX</p>
            <p class="db-date"><i>19 November 2024 10:31:40 PM  </i></p>
        </div>
        <div class="db-right mb-10">
            <button class="btn btn-danger btn-control">Delete</button>
            <button class="btn btn-success btn-control">Edit</button>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scriptPattern') ?>

<?= $this->endSection() ?>
