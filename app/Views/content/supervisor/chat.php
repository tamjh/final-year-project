<?= $this->extend('layout/supervisor_nav') ?>

<?= $this->section('stylePattern') ?>
    <link rel="stylesheet" href="<?= base_url('assets/style/shared/chat.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('scriptPattern') ?>
    <script src="<?= base_url('assets/script/shared/chat.js') ?>"></script>
    <script src="<?= base_url('assets/script/shared/chat-websocket.js') ?>"></script>
    <script>
        let base_url = '<?= base_url() ?>'
    </script>
<?= $this->endSection() ?>

<?= $this->section('metaPattern') ?>
    <meta name="csrf-token" content="<?= csrf_hash() ?>">
<?= $this->endSection() ?>

<?= $this->section('main') ?>

    <div class="chatting-container">
        <?php if (isset($chatrooms)) {
            if (count($chatrooms) > 0) { ?>
                <div class="chat-list">
                    <div class="search">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="text" placeholder="Search...">
                    </div>
                    <div class="person-grp">
                        <?php foreach ($chatrooms as $chatroom): ?>
                            <div class="person" data-chatroom-id="<?= $chatroom['cr_id'] ?>">
                                <div class="chat-details">
                                    <div class="chat-name">FYP Batch <?= $chatroom['year'] ?></div>
                                    <div class="chat-desc">
                                        <?= $chatroom['participant_count'] ?> participants
                                    </div>
                                </div>
                                <div class="chat-time">
                                    <div class="chat-date"><?= isset($chatroom['last_message_date']) ? $chatroom['last_message_date'] : '' ?></div>
                                    <div class="chat-non-seen"><?= isset($chatroom['unread_count']) ? $chatroom['unread_count'] : '0' ?></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="resizer"></div>
                <div class="chat-content">
                    <div class="heading">
                        <div class="heading-name">
                            <span class="heading-name-meta" id="current-chatroom-name">Select a chatroom</span>
                        </div>
                        <div class="heading-dot">
                            <i class="fa fa-ellipsis-v fa-2x" aria-hidden="true"></i>
                        </div>
                    </div>
                    <div class="chat-box" id="chat-messages">
                        <div class="empty-message" id="empty-message">Select a chatroom to start messaging</div>
                    </div>
                    <div class="texting">
                        <input type="text" id="message-input" placeholder="Type a message..." disabled>
                        <button class="send" id="send-button" disabled><i class="fa-solid fa-paper-plane"></i></button>

                        <!-- Hidden fields for WebSocket connection -->
                        <input type="hidden" id="user-id" value="<?= user_id() ?>">
                        <input type="hidden" id="chatroom-id" value="">
                        <input type="hidden" id="session-id" value="<?= session_id() ?>">
                        <input type="hidden" id="user-role" value="supervisor">

                    </div>
                </div>
            <?php } else { ?>
                <div class="empty-message empty-chatroom">
                    <p>No chatroom yet!</p>
                    <p>Accept student to create chatroom!</p>
                </div>
            <?php }
        } ?>
    </div>

<?= $this->endSection() ?>