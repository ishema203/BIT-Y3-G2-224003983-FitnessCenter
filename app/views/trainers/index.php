<div class="bar">
    <h1>Trainers</h1><a class="btn" href="index.php?r=trainers/form">Add trainer</a>
</div>
<?php if (!$trainers): ?><p class="empty">No trainers yet. Add the first one.</p><?php else: ?>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Specialization</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th></th>
                </tr>
            </thead>
            <tbody><?php foreach ($trainers as $t): ?>
                    <tr>
                        <td><?= e($t['full_name']) ?></td>
                        <td><?= e($t['specialization']) ?></td>
                        <td><?= e($t['phone']) ?></td>
                        <td><?= e($t['email']) ?></td>
                        <td class="actions"><a href="index.php?r=trainers/form&amp;id=<?= (int)$t['trainer_id'] ?>">Edit</a>
                            <?php if (is_admin()): ?><form method="post" action="index.php?r=trainers/delete"
                                    class="inline js-delete"><?= csrf_field() ?>
                                    <input type="hidden" name="id" value="<?= (int)$t['trainer_id'] ?>"><button class="link danger"
                                        type="submit">Delete</button>
                                </form><?php endif; ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div><?php endif; ?>