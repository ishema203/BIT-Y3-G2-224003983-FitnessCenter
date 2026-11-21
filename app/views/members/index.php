<div class="bar">
    <h1>Members</h1><a class="btn" href="index.php?r=members/form">Add member</a>
</div>
<form method="get" action="index.php" class="search">
    <input type="hidden" name="r" value="members">
    <input type="search" id="live-search" name="q" placeholder="Search by name, phone or email" value="<?= e($q) ?>"
        autocomplete="off">
</form>
<div class="table-wrap">
    <table id="members-table" data-admin="<?= is_admin() ? '1' : '0' ?>">
        <thead>
            <tr>
                <th>Name</th>
                <th>Phone</th>
                <th>Email</th>
                <th>Joined</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($members as $m): ?>
                <tr>
                    <td><?= e($m['full_name']) ?></td>
                    <td><?= e($m['phone']) ?></td>
                    <td><?= e($m['email']) ?></td>
                    <td><?= e($m['join_date']) ?></td>
                    <td class="actions">
                        <a href="index.php?r=members/form&amp;id=<?= (int)$m['member_id'] ?>">Edit</a>
                        <?php if (is_admin()): ?>
                            <form method="post" action="index.php?r=members/delete" class="inline js-delete">
                                <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$m['member_id'] ?>">
                                <button class="link danger" type="submit">Delete</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<p id="no-results" class="empty" <?= $members ? 'hidden' : '' ?>>No members match. Try a different search or add a
    member.</p>