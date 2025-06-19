<?= $this->extend('layout/student_nav') ?>

<?= $this->section('stylePattern') ?>
    <link rel="stylesheet" href="<?= base_url('assets/style/student/profile.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/style/shared/alert-flash.css') ?>">
<?= $this->endSection() ?>


<?= $this->section('scriptPattern') ?>
    <script src="<?= base_url('assets/script/student/profile.js'); ?>"></script>
    <script src="<?= base_url('assets/script/shared/bootstrap-flash-alert.js'); ?>"></script>
<?= $this->endSection() ?>

<?= $this->section('main') ?>
<div class="title-row">
    <?= view('shared/page_title', ['title' => 'Profile', 'role' => 'student']) ?>
    <button id="changePwd" class="btn btn-primary">Change Password</button>
</div>

<?= view("shared/msg") ?>

    <div class="top container">
        <div class="avatar col-12">
            <div class="avatar-area">
                <?php if (getAvatar() != base_url("assets/image/user_avatar/default_user.jpg")): ?>
                    <form id="deleteAva" action="" data-submit-url="<?= route_to('deleteStudentAvatar') ?>">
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

        <form action="<?= route_to('updateStudentProfile') ?>" method="post" class="profile_form">
            <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">

            <div class="row">
                <div class="col-md-8 col-sm-12 profile">
                    <div class="input-container">
                        <input type="text" name="user_name" id="user_name" class="form-control"
                               value="<?= esc($student['name']); ?>">
                        <label for="user_name">Username</label>
                    </div>
                </div>
                <div class="col-md-4 col-sm-12 profile">
                    <div class="input-container">
                        <input type="text" name="user_matric" id="user_matric" class="form-control"
                               value="<?= esc($student['matric']); ?>">
                        <label for="user_matric">Matric Number</label>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-8 col-sm-12 profile">
                    <div class="input-container">
                        <input type="email" name="user_email" id="user_email" class="form-control"
                               value="<?= esc($student['email']); ?> ">
                        <label for="user_email">Email</label>
                    </div>
                </div>
                <div class="col-md-4 col-sm-12 profile">
                    <div class="input-container">
                        <input type="text" name="user_phone" id="user_phone" class="form-control"
                               value="<?= esc($student['phone']); ?> ">
                        <label for="user_phone">Phone Number</label>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 col-sm-12 profile">
                    <div class="input-container">
                        <input type="text" name="user_batch" id="user_batch" class="form-control"
                               value="<?= $student['batch'] ?>" readonly>
                        <label for="user_batch">Batch</label>
                    </div>
                </div>
                <div class="col-md-4 col-sm-12 profile">
                    <div class="input-container">
                        <input type="text" name="user_department" id="user_department" class="form-control"
                               value=" <?= getCertainDepartment($student['department']) ?>" readonly>
                        <label for="user_department">Course</label>
                    </div>
                </div>
                <div class="col-md-4 col-sm-12 profile">
                    <div class="input-container">
                        <!-- if update cgpa, display cgpa, else display N/A -->
                        <input type="number" name="user_cgpa" id="user_cgpa" class="form-control"
                               value="<?= esc($student['cgpa']); ?>"
                               step="0.01"
                               min="0"
                            <?= $student['cgpa'] ? "" : "placeholder=''" ?>>
                        <label for="user_cgpa">CGPA</label>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12 profile">
                    <div class="input-container">
                        <!-- if have sv, display sv name, else display N/A -->
                        <input type="text" name="sv_name" id="" class="form-control" value="<?= esc($student['svName']) ?? 'N/A' ?>"
                               readonly>
                        <label for="">FYP Supervisor</label>
                    </div>
                </div>
            </div>

            <input type="submit" class="btn btn-primary btn-lg mr-auto" value="Submit">
        </form>

    </div>

    <div class="modal fade" id="myModal" role="dialog">
        <div class="modal-dialog">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Uploading New Image</h4>
                </div>
                <form action="<?= route_to('updateStudentAvatar') ?>" method="post" enctype="multipart/form-data">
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
                <form id="pwdForm" action="<?= route_to('updatePwd') ?>" method="post">
                    <!--enable csrf-->
                    <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
                    <div class="modal-body">
                        <label name="old_password">Please provide old password</label>
                        <input type="password" class="form-control" name="old_password" id="old_password" placeholder="Old Password">
                        <br><label name="newpwd">Insert new password</label>
                        <input type="password" class="form-control" name="newpwd" id="new_password">
                    </div>
                    <div class="modal-footer">
                        <input type="submit" class="btn btn-primary" value="Save">
                    </div>
                </form>


            </div>
        </div>
    </div>


<?= $this->endSection() ?>