<?= $this->extend('layout/app') ?>

<?= $this->section('title') ?>
Login
<?= $this->endSection() ?>

<?= $this->section('stylePattern') ?>
<link rel="stylesheet" href="<?= base_url('assets/style/LoginRegister.css') ?>">
<?= $this->endSection() ?>


<?= $this->section('content') ?>

<body>
    <div class="login-card">
        <form method="POST" action="<?= route_to('submitLogin') ?>">
        <?= csrf_field() ?>
            <h3 class="text-center mb-4">Login</h3>
            <?= $this->include('shared/msg') ?>
            <!-- Email Input -->
            <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                <input type="email" id="email" name="email" class="form-control" value="<?= old('email') ?>" required autofocus>
            </div>

            <!-- Password Input -->
            <div class="mb-3 position-relative">
                <label for="password" class="form-label">Password</label>
                <input type="password" id="password" name="password" class="form-control" required>
                <i id="toggle-password" class="fa-solid fa-eye-slash password-icon"></i>
            </div>

            <!-- Submit Button -->
            <div class="d-grid">
                <button type="submit" class="btn login-btn">Log In</button>
            </div>

            <!-- Links -->
            <p class="form-text text-center mt-3">
                <a href="<?= route_to('registerForm') ?>">Register new account?</a>
            </p>
        </form>
    </div>

</body>
<?= $this->endSection() ?>

<?= $this->section('scriptPattern') ?>
<script src="<?= base_url('assets/script/login.js'); ?>"></script>

<?= $this->endSection()?>