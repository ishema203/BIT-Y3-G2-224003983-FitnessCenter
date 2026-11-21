<?php $id = (int)($a['attendance_id'] ?? 0); ?>
<section class="card">
    <h1><?= $id ? 'Edit attendance' : 'Record attendance' ?></h1>
    <?php require APP . '/views/errors.php'; ?>
    <?php if (!$members): ?><p class="empty">Add a member first, then come back to record attendance.</p><?php else: ?>
        <form method="post" action="index.php?r=attendance/save" data-validate novalidate>
            <?= csrf_field() ?><input type="hidden" name="id" value="<?= $id ?>">
            <label>Member
                <select name="member_id" required>
                    <option value="">Choose a member</option>
                    <?php foreach ($members as $m): ?><option value="<?= (int)$m['member_id'] ?>" <?= (int)($a['member_id'] ?? 0) === (int)$m['member_id'] ? 'selected' : '' ?>><?= e($m['full_name']) ?></option><?php endforeach; ?>
                </select></label>
            <label>Date <input type="date" name="attendance_date" required max="<?= e(date('Y-m-d')) ?>" value="<?= e($a['attendance_date'] ?? date('Y-m-d')) ?>"></label>
            <label>Check-in time <input type="time" name="check_in_time" required value="<?= e(substr((string)($a['check_in_time'] ?? date('H:i')), 0, 5)) ?>"></label>
            <label>Check-out time (optional) <input type="time" name="check_out_time" value="<?= e(substr((string)($a['check_out_time'] ?? ''), 0, 5)) ?>"></label>
            <div class="row"><button class="btn" type="submit">Save attendance</button><a href="index.php?r=attendance">Cancel</a></div>
        </form><?php endif; ?>
</section>
