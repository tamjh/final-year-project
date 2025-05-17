<?= $this->extend('layout/app') ?>

<?= $this->section('title') ?>
Register
<?= $this->endSection() ?>

<?= $this->section('stylePattern') ?>
<link rel="stylesheet" href="<?= base_url('assets/style/LoginRegister.css') ?>">
<?= $this->endSection() ?>


<?= $this->section('content') ?>

<body>
    <div class="login-card">
        <form method="POST" action="<?= route_to('submitRegister') ?>">
            <?= csrf_field() ?>
            <h3 class="text-center mb-4">Register</h3>
            <?= $this->include('shared/msg') ?>

            <!-- Name and Matric Number Row -->
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="name" class="form-label">Name</label>
                    <input type="text" id="name" name="name" class="form-control" value="<?= old('name') ?>" autofocus>
                </div>
                <div class="col-md-6">
                    <label for="matric_number" class="form-label">Matric Number</label>
                    <input type="text" id="matric_number" name="matric_number" class="form-control" value="<?= old('matric_number') ?>">
                </div>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" id="email" name="email" class="form-control" value="<?= old('email') ?>">
            </div>

            <!-- Course and CGPA Row -->
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="course" class="form-label">Course</label>
                    <select name="course" id="course" class="form-select">
                        <option value="0">Select course</option>
                        <?php
                        $departments = getDepartment();
                        foreach ($departments as $dep_id => $dep_name):
                        ?>
                            <option value="<?= $dep_id ?>" <?= old('course') == $dep_id ? "selected" : " " ?> ><?= $dep_name ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label for="phone" class="form-label">Phone</label>
                    <div class="input-group">
                        <span class="input-group-addon">+60</span>
                        <input type="tel" id="phone" name="phone" class="form-control" value="<?= old('phone') ?>">
                    </div>
                </div>
            </div>

            <!-- Password Input -->
            <div class="mb-3 position-relative">
                <label for="password" class="form-label">Password</label>
                <input type="password" id="password" name="password" class="form-control">
                <i class="fa-solid fa-eye-slash password-icon" id="toggle-password"></i>
            </div>

            <!-- Re-Password Input -->
            <div class="mb-3 position-relative">
                <label for="repassword" class="form-label">Re-Password</label>
                <input type="password" id="repassword" name="repassword" class="form-control">
                <i class="fa-solid fa-eye-slash password-icon" id="toggle-repassword"></i>
            </div>

            <!-- Submit Button -->
            <div class="d-grid">
                <button type="submit" class="btn login-btn">Register</button>
            </div>

            <!-- Links -->
            <p class="form-text text-center mt-3">
                <a href="<?= route_to('login') ?>">Already have account?</a>
            </p>
        </form>
    </div>
</body>

<?= $this->endSection() ?>

<?= $this->section('scriptPattern') ?>
<script src="<?= base_url('assets/script/login.js'); ?>"></script>

<?= $this->endSection() ?>