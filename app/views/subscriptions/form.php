<?php $id = (int)($s['subscription_id'] ?? 0); ?>
<section class="card">
    <h1><?= $id ? 'Edit subscription' : 'Add subscription' ?></h1>
    <?php require APP . '/views/errors.php'; ?>
    <?php if (!$members): ?><p class="empty">Add a member first, then come back to create a subscription.</p>
    <?php else: ?>
        <form method="post" action="index.php?r=subscriptions/save" data-validate novalidate>
            <?= csrf_field() ?><input type="hidden" name="id" value="<?= $id ?>">
            <label>Member
                <select name="member_id" required>
                    <option value="">Choose a member</option>
                    <?php foreach ($members as $m): ?><option value="<?= (int)$m['member_id'] ?>"
                            <?= (int)($s['member_id'] ?? 0) === (int)$m['member_id'] ? 'selected' : '' ?>>
                            <?= e($m['full_name']) ?></option><?php endforeach; ?>
                </select></label>
            <label>Plan
                <select name="plan_name" required><?php foreach (SubscriptionController::PLANS as $p): ?><option
                            <?= ($s['plan_name'] ?? '') === $p ? 'selected' : '' ?>><?= e($p) ?></option>
                    <?php endforeach; ?></select></label>
            <label>Start date <input type="date" name="start_date" required
                    value="<?= e($s['start_date'] ?? date('Y-m-d')) ?>"></label>
            <label>End date <input type="date" name="end_date" required value="<?= e($s['end_date'] ?? '') ?>"></label>
            <label>Amount <input type="number" name="amount" step="0.01" min="0" required
                    value="<?= e($s['amount'] ?? '') ?>"></label>
            <label>Status
                <select name="status" required><?php foreach (SubscriptionController::STATUSES as $st): ?><option
                            <?= ($s['status'] ?? 'active') === $st ? 'selected' : '' ?>><?= e($st) ?></option>
                    <?php endforeach; ?></select></label>
            <div class="row"><button class="btn" type="submit">Save subscription</button><a
                    href="index.php?r=subscriptions">Cancel</a></div>
        </form><?php endif; ?>
</section>