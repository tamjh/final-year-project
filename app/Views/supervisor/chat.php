<?= $this->extend('layout/supervisor_nav') ?>

<?= $this->section('stylePattern') ?>
    <link rel="stylesheet" href="<?= base_url('assets/style/shared/chat.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('main') ?>
<div class="chatting-container">
    <?php if (isset($chatrooms) && count($chatrooms) > 0): ?>
        <!-- 聊天列表 -->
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

        <!-- 聊天内容 -->
        <div class="chat-content">
            <div class="heading">
                <!-- 移动端菜单按钮 - 确保在正确位置 -->
                <div class="menu-toggle">
                    <i class="fa-solid fa-bars"></i>
                </div>
                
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
                <button class="send" id="send-button" disabled>
                    <i class="fa-solid fa-paper-plane"></i>
                </button>
            </div>
        </div>
    <?php else: ?>
        <div class="empty-message empty-chatroom">
            <p>No chatroom yet!</p>
            <p>Accept student to create chatroom!</p>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>

<?= $this->section('scriptPattern') ?>
<script src="<?= base_url('assets/script/shared/chat-websocket.js') ?>"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // 移动端菜单切换
    const menuToggle = document.querySelector('.menu-toggle');
    const chatList = document.querySelector('.chat-list');
    
    if (menuToggle && chatList) {
        menuToggle.addEventListener('click', () => {
            chatList.classList.toggle('active');
        });

        // 点击聊天内容区域时关闭菜单
        document.querySelector('.chat-content').addEventListener('click', () => {
            if (window.innerWidth <= 768) {
                chatList.classList.remove('active');
            }
        });
    }

    // 调整器功能（仅在桌面端）
    const resizer = document.querySelector('.resizer');
    const chatListElement = document.querySelector('.chat-list');
    
    if (resizer && chatListElement && window.innerWidth > 768) {
        let isResizing = false;
        let startX;
        let startWidth;

        resizer.addEventListener('mousedown', (e) => {
            isResizing = true;
            startX = e.pageX;
            startWidth = chatListElement.offsetWidth;
        });

        document.addEventListener('mousemove', (e) => {
            if (!isResizing) return;
            
            const width = startWidth + (e.pageX - startX);
            if (width >= 200 && width <= 400) {
                chatListElement.style.width = `${width}px`;
            }
        });

        document.addEventListener('mouseup', () => {
            isResizing = false;
        });
    }
});
</script>
<?= $this->endSection() ?> 