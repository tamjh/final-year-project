<?= $this->extend('layout/supervisor_nav') ?>

<?= $this->section('stylePattern') ?>
<link rel="stylesheet" href="<?= base_url('assets/style/supervisor/profile.css') ?>">
<link href="
https://cdn.jsdelivr.net/npm/@toast-ui/editor@3.2.2/dist/toastui-editor.min.css
" rel="stylesheet">
<?= $this->endSection() ?>

<?= $this->section('scriptPattern') ?>
<script src="https://uicdn.toast.com/editor/latest/toastui-editor-all.min.js"></script>
<script src="<?= base_url('assets/script/supervisor/profile.js'); ?>"></script>
<script>
    var svRequirement = <?= json_encode($sv['sv_requirement'] ?? '') ?>;
    //console.log(<?= json_encode($sv['sv_requirement'] ?? '') ?>);
</script>
<?= $this->endSection() ?>

<?= $this->section('main') ?>
<?= view("shared/page_title", ['title' => 'Profile', 'role' => 'Supervisor']) ?>
<?= view("shared/msg") ?>
<div class="top container">
    <div class="avatar col-12">
        <div class="avatar-area">
            <?php if (getAvatar() != base_url("assets/image/user_avatar/default_user.jpg")): ?>
                <form id="deleteAva" action="" data-submit-url="<?= route_to('deleteSVAvatar') ?>">
                    <i class="fa-solid fa-circle-xmark avatar-delete-btn"></i>
                </form>
            <?php endif; ?>
            <img src="<?= getAvatar(); ?>" alt="">
        </div>
        <button type="button" class="btn btn-primary btn-lg avatar_btn" data-toggle="modal" data-target="#myModal">
            Update Avatar
        </button>
    </div>
    <form id="profileForm" action="<?= route_to("updateSVProfile") ?>" method="post">

        <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">

        <div class="row">
            <div class="col-md-8 col-sm-12 profile">
                <div class="input-container">
                    <input type="text" name="user_name" id="user_name" class="form-control"
                           value="<?= $sv['name'] ?? '' ?>" placeholder="Supervisor Name" required>
                    <label for="user_name">Username</label>
                </div>
            </div>
            <div class="col-md-2 col-sm-12 profile">
                <div class="input-container">
                    <input type="text" name="user_office" id="user_office" class="form-control"
                           value="<?= $sv['office'] ?>" placeholder="Supervisor Office Location" required>
                    <label for="user_office">Office</label>
                </div>
            </div>
            <div class="col-md-2 col-sm-12 profile">
                <div class="input-container">
                    <input type="text" name="user_department" id="user_department" class="form-control"
                           value="<?= getCertainDepartment($sv['dep']) ?>" placeholder="Supervisor Department" readonly>
                    <label for="user_phone">Department</label>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-8 col-sm-12 profile">
                <div class="input-container">
                    <input type="text" name="user_email" id="user_email" class="form-control"
                           value="<?= $sv['email'] ?>" placeholder="Supervisor Email Address" required>
                    <label for="user_email">Email</label>
                </div>
            </div>
            <div class="col-md-4 col-sm-12 profile">
                <div class="input-container">
                    <input type="text" name="user_phone" id="user_phone" class="form-control"
                           value="<?= $sv['phone'] ?>" placeholder="Supervisor Phone Number" required>
                    <label for="user_phone">Phone</label>
                </div>
            </div>
        </div>

        <div class="row">
            <!--            <div class="col-12">-->
            <label for="user_requirement" class="requirement-label">Student Requirement: </label>
            <!--                <textarea name="user_requirement" class="form-control" id="user_requirement" rows="5" placeholder="Student requirement ..."></textarea>-->
            <!--            </div>-->
            <div id="editor" class="resizable-content"></div>
        </div>

        <input type="submit" class="btn btn-primary btn-lg mr-auto" value="Submit">
    </form>
</div>

<div class="modal fade" id="myModal" role="dialog">
    <div class="modal-dialog">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Uploading New Avatar</h4>
            </div>
            <form action="<?= route_to('updateSVAvatar') ?>" method="post" enctype="multipart/form-data">
                <!--enable csrf-->
                <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
                <div class="modal-body">
                    <p>Please upload an image.</p>
                    <input type="file" class="avatar_file" name="user_avatar">
                </div>
                <div class="modal-footer">
                    <input type="submit" class="btn btn-primary" value="Submit">
                </div>
            </form>


        </div>
    </div>
</div>
<?= $this->endSection() ?>
