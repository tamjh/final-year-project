<div id="all-report-pdf" style="display: none">
    <ol>
        <?php if(isset($non) && is_array($non)): ?>
            <?php foreach ($students as $nonStu): ?>
                <li>
                    <?= $nonStu['name'] ?> (<?= $nonStu['matric'] ?>)
                    <span class="email-address-span"><?= $nonStu['email'] ?></span>
                </li>
            <?php endforeach; ?>
        <?php else: ?>
            <li>No student data available</li>
        <?php endif; ?>
    </ol>
</div>