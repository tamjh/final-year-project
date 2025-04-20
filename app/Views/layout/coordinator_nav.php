<?= $this->extend('layout/app') ?>

<?= $this->section('stylePattern') ?>
    <link rel="stylesheet" href="<?= base_url('assets/style/shared/nav.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
    <input type="checkbox" id="check">
    <!-- Header Area -->
    <header class="main-header">
        <div class="header-container">
            <div class="header-left">
                <div class="mobile-nav-toggle">
                    <label for="check">
                        <i class="fas fa-bars nav-toggle-btn"></i>
                    </label>
                </div>
                <div class="logo-container">
                    <h1 class="system-logo">FYP Management</h1>
                    <span class="system-version">FSKTM</span>
                </div>
            </div>

            <div class="header-right">
                <div class="user-profile">
                    <img src="<?= getAvatar() ?>" class="user-avatar" alt="User Avatar">
                    <span class="user-name"><?= user()->name ?? 'User' ?></span>
                </div>
            </div>
        </div>
    </header>

    <!-- Mobile Navigation -->
    <div class="mobile-nav">
        <div class="mobile-nav-content">
            <a href="<?= route_to('coordinatorDashboard') ?>" class="mobile-nav-item">
                <i class="fas fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
            <a href="<?= route_to('undergraduateList') ?>" class="mobile-nav-item">
                <i class="fas fa-users"></i>
                <span>Students</span>
            </a>
            <a href="<?= route_to("coor_lecturerList") ?>" class="mobile-nav-item">
                <i class="fas fa-chalkboard-teacher"></i>
                <span>Supervisors</span>
            </a>
            <a href="<?= route_to('request') ?>" class="mobile-nav-item">
                <i class="fas fa-envelope"></i>
                <span>Requests</span>
                <span class="badge">3</span>
            </a>
            <a href="<?= route_to("supervision") ?>" class="mobile-nav-item">
                <i class="fas fa-project-diagram"></i>
                <span>Supervision</span>
            </a>

            <a href="<?= route_to("control") ?>" class="mobile-nav-item">
                <i class="fas fa-project-diagram"></i>
                <span>System Control</span>
            </a>
        </div>
    </div>

    <!-- Sidebar Navigation -->
    <nav class="main-sidebar">
        <div class="sidebar-header">
            <i class="fas fa-university sidebar-icon"></i>
            <h3 class="sidebar-title">Coordinator Page</h3>
        </div>

        <ul class="sidebar-menu">
            <li class="menu-item">
                <a href="<?= route_to('coordinatorDashboard') ?>" class="menu-link">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <li class="menu-item">
                <a href="<?= route_to('undergraduateList') ?>" class="menu-link">
                    <i class="fas fa-users"></i>
                    <span>Students</span>
                </a>
            </li>

            <li class="menu-item">
                <a href="<?= route_to("coor_lecturerList") ?>" class="menu-link">
                    <i class="fas fa-chalkboard-teacher"></i>
                    <span>Supervisors</span>
                </a>
            </li>

            <li class="menu-item">
                <a href="<?= route_to('request') ?>" class="menu-link">
                    <i class="fas fa-envelope"></i>
                    <span>Requests</span>
                    <span class="badge">3</span>
                </a>
            </li>

            <li class="menu-item">
                <a href="<?= route_to("supervision") ?>" class="menu-link">
                    <i class="fas fa-project-diagram"></i>
                    <span>Supervision</span>
                </a>
            </li>

            <li class="menu-item">
                <a href="<?= route_to("control") ?>" class="menu-link">
                    <i class="fas fa-project-diagram"></i>
                    <span>System Control</span>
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