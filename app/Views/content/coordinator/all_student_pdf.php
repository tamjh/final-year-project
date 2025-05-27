<div id="all-report-pdf" style="display: none; font-family: Arial, sans-serif; font-size: 14px; color: #333;">
    <h2 style="text-align: center; border-bottom: 2px solid #333; padding-bottom: 5px; margin-bottom: 20px;">

    </h2>

    <?php if (isset($non) && is_array($non) && count($students) > 0): ?>
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
            <tr style="background-color: #f2f2f2;">
                <th style="border: 1px solid #ccc; padding: 8px; text-align: left;">#</th>
                <th style="border: 1px solid #ccc; padding: 8px; text-align: left;">Name</th>
                <th style="border: 1px solid #ccc; padding: 8px; text-align: left;">Matric No</th>
                <th style="border: 1px solid #ccc; padding: 8px; text-align: left;">Email</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($students as $index => $nonStu): ?>
                <tr>
                    <td style="border: 1px solid #ccc; padding: 8px;"><?= $index + 1 ?></td>
                    <td style="border: 1px solid #ccc; padding: 8px;"><?= htmlspecialchars($nonStu['name']) ?></td>
                    <td style="border: 1px solid #ccc; padding: 8px;"><?= htmlspecialchars($nonStu['matric']) ?></td>
                    <td style="border: 1px solid #ccc; padding: 8px;" class="email-address-span"><?= htmlspecialchars($nonStu['email']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p style="text-align: center; color: #888;">No student data available</p>
    <?php endif; ?>
</div>
