<div class="bar">
    <h1>Attendance</h1><a class="btn" href="index.php?r=attendance/form">Record attendance</a>
</div>
<form method="get" action="index.php" class="search row">
    <input type="hidden" name="r" value="attendance">
    <label>Filter by date <input type="date" name="date" value="<?= e($date) ?>"></label>
    <button class="btn" type="submit">Filter</button>
    <?php if ($date !== ''): ?><a href="index.php?r=attendance">Show all</a><?php endif; ?>
</form>
<?php if (!$rows): ?><p class="empty">No attendance records found. Record the first visit.</p><?php else: ?>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Member</th>
                    <th>Date</th>
                    <th>Check-in</th>
                    <th>Check-out</th>
                    <th></th>
                </tr>
            </thead>
            <tbody><?php foreach ($rows as $a): ?>
                    <tr>
                        <td><?= e($a['full_name']) ?></td>
                        <td><?= e($a['attendance_date']) ?></td>
                        <td><?= e(substr($a['check_in_time'], 0, 5)) ?></td>
                        <td><?= $a['check_out_time'] ? e(substr($a['check_out_time'], 0, 5)) : '<span class="pill active">in gym</span>' ?></td>
                        <td class="actions"><a href="index.php?r=attendance/form&amp;id=<?= (int)$a['attendance_id'] ?>">Edit</a>
                            <?php if (is_admin()): ?><form method="post" action="index.php?r=attendance/delete" class="inline js-delete"><?= csrf_field() ?>
                                    <input type="hidden" name="id" value="<?= (int)$a['attendance_id'] ?>"><button class="link danger" type="submit">Delete</button>
                                </form><?php endif; ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div><?php endif; ?>
