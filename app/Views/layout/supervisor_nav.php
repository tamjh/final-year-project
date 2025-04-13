<?= $this->extend('layout/app') ?>

<?= $this->section('stylePattern') ?>
    <link rel="stylesheet" href="<?= base_url('assets/style/shared/nav.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
    <input type="checkbox" id="check">
    <!-- Main Header -->
    <header class="main-header">
        <div class="header-container">
            <div class="header-left">
                <div class="mobile-nav-toggle">
                    <label for="check">
                        <i class="fas fa-bars nav-toggle-btn"></i>
                    </label>
                </div>
                <div class="logo-container">
                    <h1 class="system-logo">FYP Supervisor</h1>
                    <span class="system-version">FSKTM</span>
                </div>
            </div>

            <div class="header-right">
                <div class="user-profile">
                    <img src="<?= getAvatar() ?>" class="user-avatar" alt="User Avatar">
                    <span class="user-name"><?= user()->name ?? 'Supervisor' ?></span>
                    <div class="user-dropdown">
                        <a href="<?= route_to('supervisorProfile') ?>"><i class="fas fa-user"></i> My Profile</a>
                        <a href="<?= route_to('settings') ?>"><i class="fas fa-cog"></i> Settings</a>
                        <a href="<?= route_to('logout') ?>"><i class="fas fa-sign-out-alt"></i> Logout</a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Mobile Navigation -->
    <div class="mobile-nav">
        <div class="mobile-nav-content">
            <a href="<?= route_to('supervisorHome') ?>" class="mobile-nav-item">
                <i class="fas fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
            <a href="<?= route_to("supervisorProfile") ?>" class="mobile-nav-item">
                <i class="fas fa-user-tie"></i>
                <span>Profile</span>
            </a>
            <a href="<?= route_to('applicationList') ?>" class="mobile-nav-item">
                <i class="fas fa-file-alt"></i>
                <span>Applications</span>
                <span class="badge">5</span>
            </a>
            <a href="<?= route_to("acceptedStudentList") ?>" class="mobile-nav-item">
                <i class="fas fa-user-graduate"></i>
                <span>Students</span>
            </a>
            <a href="<?= route_to("sv_chat") ?>" class="mobile-nav-item">
                <i class="fas fa-comments"></i>
                <span>Chat</span>
                <span class="badge">2</span>
            </a>
        </div>
    </div>

    <!-- Sidebar Navigation -->
    <nav class="main-sidebar">
        <div class="sidebar-header">
            <i class="fas fa-chalkboard-teacher sidebar-icon"></i>
            <h3 class="sidebar-title">Supervisor Menu</h3>
        </div>

        <ul class="sidebar-menu">
            <li class="menu-item">
                <a href="<?= route_to('supervisorHome') ?>" class="menu-link">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <li class="menu-item">
                <a href="<?= route_to("supervisorProfile") ?>" class="menu-link">
                    <i class="fas fa-user-tie"></i>
                    <span>Profile</span>
                </a>
            </li>

            <li class="menu-item">
                <a href="<?= route_to('applicationList') ?>" class="menu-link">
                    <i class="fas fa-file-alt"></i>
                    <span>Applications</span>
                    <span class="badge">5</span>
                </a>
            </li>

            <li class="menu-item">
                <a href="<?= route_to("acceptedStudentList") ?>" class="menu-link">
                    <i class="fas fa-user-graduate"></i>
                    <span>Students</span>
                </a>
            </li>

            <li class="menu-item">
                <a href="<?= route_to("sv_chat") ?>" class="menu-link">
                    <i class="fas fa-comments"></i>
                    <span>Chat</span>
                    <span class="badge">2</span>
                </a>
            </li>
        </ul>

        <div class="sidebar-footer">
            <a href="<?= route_to('logout') ?>" class="logout-btn">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>
        </div>
    </nav>

    <!-- Main Content Area -->
    <main class="content-wrapper">
        <?= $this->renderSection('main') ?>
    </main>

    <input type="hidden" id="current-user-id" value="<?= user_id() ?>">
<?= $this->endSection() ?>

<?= $this->section('scriptPattern') ?>
    <script src="<?= base_url('assets/script/shared/nav.js'); ?>"></script>
<?= $this->endSection() ?>