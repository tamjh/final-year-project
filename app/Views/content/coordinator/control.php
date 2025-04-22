<?= $this->extend('layout/coordinator_nav') ?>

<?= $this->section('stylePattern') ?>
    <link rel="stylesheet" href="<?= base_url('assets/style/coordinator/control.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('scriptPattern') ?>
    <script src="<?= base_url('assets/script/coordinator/control.js'); ?>"></script>
<?= $this->endSection() ?>

<?= $this->section('main') ?>

<?= view("shared/page_title", ['title' => 'System Control']) ?>

<?= view("shared/msg") ?>

    <div class="coordinator-controls">
        <!-- System Controls Section -->
        <div class="system-controls">
            <h2 class="section-title">
                <i class="fas fa-sliders-h"></i> System Controls
            </h2>
            <div class="control-panel">
                <!-- Submission Control -->
                <div class="control-group">
                    <div class="control-header">
                        <h3>Submission System</h3>
                        <div class="toggle-switch">
                            <input type="checkbox" id="submissionToggle">
                            <label for="submissionToggle"></label>
                            <span>Enabled</span>
                        </div>
                    </div>
                    <div class="control-actions">
                        <div class="date-input">
                            <label>Deadline:</label>
                            <input type="datetime-local" class="form-control" value="2024-05-15T23:59">
                        </div>
                        <button class="btn btn-outline">
                            <i class="fas fa-download"></i> Export All
                        </button>
                    </div>
                </div>

                <!-- Registration Control -->
                <div class="control-group">
                    <div class="control-header">
                        <h3>Student Registration Limit</h3>
                        <div class="toggle-switch">
                            <input type="checkbox" name="registration_date-limits-enabled" id="registrationToggle"
                                <?= $data['config']['registration']['date-limits']['enabled'] ? 'checked' : '' ?>>
                            <label for="registrationToggle"></label>
                            <span>Enable</span>
                        </div>
                    </div>
                    <div class="control-actions">
                        <div class="date-range-picker">
                            <div class="date-input">
                                <label>Start:</label>
                                <input type="date" name="registration_period_start" class="form-control"
                                    <?php if (getRegistrationLimit()): ?>
                                        value=""
                                        readonly
                                    <?php else: ?>
                                        value="<?= !empty($data['config']['registration']['period']['start'])
                                            ? date('Y-m-d', strtotime($data['config']['registration']['period']['start']))
                                            : '' ?>"
                                    <?php endif ?>>

                            </div>
                            <div class="date-input">
                                <label>End:</label>
                                <input type="date" name="registration_period_end" class="form-control"
                                    <?php if (getRegistrationLimit()): ?>
                                        value=""
                                        readonly
                                    <?php else: ?>
                                        value="<?= !empty($data['config']['registration']['period']['end'])
                                            ? date('Y-m-d', strtotime($data['config']['registration']['period']['end']))
                                            : '' ?>"
                                    <?php endif ?>>

                            </div>
                        </div>
                    </div>
                </div>

                <!-- Notification Control -->
                <!-- 修改后的Notification Control部分 -->
                <div class="control-group">
                    <div class="control-header">
                        <h3>Notification Controls</h3>
                    </div>

                    <!-- Announcement Notifications -->
                    <div class="notification-type">
                        <h4>Announcements</h4>
                        <div class="notification-options">
                            <div class="toggle-option">
                                <div class="toggle-switch">
                                    <input type="checkbox" id="announcementEmailToggle"
                                           name="notifications_announcements_email" value="1"
                                        <?= $data['config']['notifications']['announcements']['email']['enabled'] ? 'checked' : '' ?>>
                                    <label for="announcementEmailToggle"></label>
                                    <span>Email</span>
                                </div>

                            </div>

                            <div class="toggle-option">
                                <div class="toggle-switch">
                                    <input type="checkbox" id="announcementWhatsAppToggle"
                                           name="notifications_announcements_whatsapp" value="1"
                                        <?= $data['config']['notifications']['announcements']['whatsapp']['enabled'] ? 'checked' : '' ?>>
                                    <label for="announcementWhatsAppToggle"></label>
                                    <span>WhatsApp</span>
                                </div>

                            </div>
                        </div>
                    </div>

                    <!-- Request Notifications -->
                    <div class="notification-type">
                        <h4>Requests</h4>
                        <div class="notification-options">
                            <div class="toggle-option">
                                <div class="toggle-switch">
                                    <input type="checkbox" id="requestEmailToggle"
                                           name="notifications_requests_email" value="1"
                                        <?= $data['config']['notifications']['requests']['email']['enabled'] ? 'checked' : '' ?>>
                                    <label for="requestEmailToggle"></label>
                                    <span>Email</span>
                                </div>

                            </div>

                            <div class="toggle-option">
                                <div class="toggle-switch">
                                    <input type="checkbox" id="requestWhatsAppToggle"
                                           name="notifications_requests_whatsapp" value="1"
                                        <?= $data['config']['notifications']['requests']['whatsapp']['enabled'] ? 'checked' : '' ?>>
                                    <label for="requestWhatsAppToggle"></label>
                                    <span>WhatsApp</span>
                                </div>

                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <!-- Batch Creation Section -->
        <div class="batch-creation">
            <h2 class="section-title">
                <i class="fas fa-layer-group"></i> Batch Management
            </h2>
            <div class="batch-panel">
                <div class="current-batch">
                    <h3>Current Active Batch</h3>
                    <div class="batch-card">
                        <div class="batch-years"><?= getCurrentBatch()['start_year'] ?>
                            /<?= getCurrentBatch()['end_year'] ?></div>
                        <div class="batch-meta">
                            <span><i class="fas fa-users"></i> <?= $data['numberStu'] ?> Students</span>
                            <span><i class="fas fa-user-tie"></i> <?= $data['numberSv'] ?> Supervisors</span>
                        </div>
                    </div>
                </div>

                <div class="new-batch">
                    <h3>Create New Batch</h3>
                    <div class="batch-form">
                        <form action="<?= route_to("newBatch") ?>" method="post">
                            <?= csrf_field() ?>
                            <div class="form-group">
                                <label>Academic Year:</label>
                                <div class="year-inputs">
                                    <input type="number" class="form-control"
                                           value="<?= getCurrentBatch()['start_year'] + 1 ?>" disabled>
                                    <span>/</span>
                                    <input type="number" class="form-control"
                                           value="<?= getCurrentBatch()['end_year'] + 1 ?>" disabled>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Supervisor Quota For New Batch:</label>
                                <input type="number" name="quota_total" class="form-control" value="5" min="1" max="10">
                                <small>Max students per supervisor</small>
                            </div>
                            <input type="submit" class="btn btn-primary btn-block" value="Create New Batch">
                        </form>


                        <div class="warning-message">
                            <i class="fas fa-exclamation-triangle"></i>
                            <p>This action cannot be undone. All new registrations will automatically join this
                                batch.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?= $this->endSection() ?>