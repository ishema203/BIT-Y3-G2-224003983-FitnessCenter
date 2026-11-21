<h1>Users</h1>
<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Username</th>
                <th>Email</th>
                <th>Role</th>
                <th>Created</th>
                <th></th>
            </tr>
        </thead>
        <tbody><?php foreach ($users as $u): $self = (int)$u['user_id'] === (int)current_user()['id']; ?>
            <tr>
                <td><?= e($u['username']) ?><?= $self ? ' (you)' : '' ?></td>
                <td><?= e($u['email']) ?></td>
                <td><?php if ($self): ?><?= e($u['role']) ?><?php else: ?>
                    <form method="post" action="index.php?r=users/role" class="inline"><?= csrf_field() ?><input
                            type="hidden" name="id" value="<?= (int)$u['user_id'] ?>">
                        <select name="role" onchange="this.form.submit()"><?php foreach (['admin','staff'] as $r): ?>
                            <option <?= $u['role'] === $r ? 'selected' : '' ?>><?= $r ?></option>
                            <?php endforeach; ?>
                        </select>
                    </form><?php endif; ?>
                </td>
                <td><?= e($u['created_at']) ?></td>
                <td class="actions"><?php if (!$self): ?><form method="post" action="index.php?r=users/delete"
                        class="inline js-delete"><?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= (int)$u['user_id'] ?>"><button class="link danger"
                            type="submit">Delete</button>
                    </form><?php endif; ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>