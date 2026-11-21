<div class="bar">
    <h1>Subscriptions</h1><a class="btn" href="index.php?r=subscriptions/form">Add subscription</a>
</div>
<?php if (!$subs): ?><p class="empty">No subscriptions yet. Add one for an existing member.</p><?php else: ?>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Member</th>
                    <th>Plan</th>
                    <th>Start</th>
                    <th>End</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody><?php foreach ($subs as $s): ?>
                    <tr>
                        <td><?= e($s['full_name']) ?></td>
                        <td><?= e($s['plan_name']) ?></td>
                        <td><?= e($s['start_date']) ?></td>
                        <td><?= e($s['end_date']) ?></td>
                        <td><?= e(number_format((float)$s['amount'], 2)) ?></td>
                        <td><span class="pill <?= e($s['status']) ?>"><?= e($s['status']) ?></span></td>
                        <td class="actions"><a
                                href="index.php?r=subscriptions/form&amp;id=<?= (int)$s['subscription_id'] ?>">Edit</a>
                            <?php if (is_admin()): ?><form method="post" action="index.php?r=subscriptions/delete"
                                    class="inline js-delete"><?= csrf_field() ?>
                                    <input type="hidden" name="id" value="<?= (int)$s['subscription_id'] ?>"><button
                                        class="link danger" type="submit">Delete</button>
                                </form><?php endif; ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div><?php endif; ?>