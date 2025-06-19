<?= $this->extend('layout/supervisor_nav') ?>

<?= $this->section('stylePattern') ?>
<link rel="stylesheet" href="<?= base_url('assets/style/student/profile.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/style/shared/alert-flash.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/style/shared/toastui-editor.min.css') ?>">

<?= $this->endSection() ?>


<?= $this->section('scriptPattern') ?>
<script src="<?= base_url('assets/script/shared/toastui-editor-all.min.js'); ?>"></script>
<script src="<?= base_url('assets/script/supervisor/profile.js'); ?>"></script>
<script src="<?= base_url('assets/script/shared/bootstrap-flash-alert.js'); ?>"></script>
<script>
    var svRequirement = <?= json_encode($sv['sv_requirement'] ?? '') ?>;
</script>
<?= $this->endSection() ?>

<?= $this->section('main') ?>
<div class="title-row">
    <?= view("shared/page_title", ['title' => 'Profile', 'role' => 'Supervisor']) ?>
    <button id="changePwd" class="btn btn-primary">Change Password</button>
</div>
<?= view("shared/msg") ?>
<div class="top container">
    <div class="avatar col-12">
        <div class="avatar-area">
            <?php if (getAvatar() != base_url("assets/image/user_avatar/default_user.jpg")): ?>
                <form id="deleteAva" action="" data-submit-url="<?= route_to('deleteSVAvatar') ?>">
                    <div class="avatar-delete-btn">
                        <i class="fas fa-times"></i> <!-- or fa-xmark -->
                    </div>
                </form>
            <?php endif; ?>
            <img src="<?= getAvatar(); ?>" alt="">
        </div>
        <button type="button" class="btn btn-primary btn-lg avatar_btn" data-toggle="modal" data-target="#myModal">
            Update Image
        </button>
    </div>
    <form id="profileForm" class="profile_form" action="<?= route_to("updateSVProfile") ?>" method="post">

        <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
        <div class="title-option">

        </div>
        <div class="row">
            <div class="col-md-8 col-sm-12 profile">
                <div class="input-container">
                    <input type="text" name="user_name" id="user_name" class="form-control"
                           value="<?= $sv['name'] ?? '' ?>" required>
                    <label for="user_name">Username</label>
                </div>
            </div>
            <div class="col-md-2 col-sm-12 profile">
                <div class="input-container">
                    <input type="text" name="user_office" id="user_office" class="form-control"
                           value="<?= $sv['office'] ?>" required>
                    <label for="user_office">Office</label>
                </div>
            </div>
            <div class="col-md-2 col-sm-12 profile">
                <div class="input-container">
                    <input type="text" name="user_department" id="user_department" class="form-control"
                           value="<?= getCertainDepartment($sv['dep']) ?>" readonly>
                    <label for="user_phone">Department</label>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-8 col-sm-12 profile">
                <div class="input-container">
                    <input type="text" name="user_email" id="user_email" class="form-control"
                           value="<?= $sv['email'] ?>" required>
                    <label for="user_email">Email</label>
                </div>
            </div>
            <div class="col-md-4 col-sm-12 profile">
                <div class="input-container">
                    <input type="text" name="user_phone" id="user_phone" class="form-control"
                           value="<?= $sv['phone'] ?>" required>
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

        <input type="submit" class="btn btn-primary btn-lg mr-auto" value="Save">
    </form>
</div>

<div class="modal fade" id="myModal" role="dialog">
    <div class="modal-dialog">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Uploading New Image</h4>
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

<div class="modal fade" id="pwdModal" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Change Password</h4>
            </div>
            <form id="pwdForm" action="<?= route_to('updateSVPwd') ?>" method="post">
                <!--enable csrf-->
                <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
                <div class="modal-body">
                    <label name="old_password">Please provide old password</label>
                    <input type="password" class="form-control" name="old_password" id="old_password" placeholder="Old Password">
                    <br>
                    <p>Insert new password</p>
                    <input type="password" class="form-control" name="newpwd"  id="new_password">
                </div>
                <div class="modal-footer">
                    <input type="submit" class="btn btn-primary" value="Submit">
                </div>
            </form>


        </div>
    </div>
</div>
<?= $this->endSection() ?>
