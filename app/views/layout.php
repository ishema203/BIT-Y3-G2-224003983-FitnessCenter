<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
    <title>Lane One - Fitness Center</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <header class="top">
        <a class="brand" href="index.php?r=dashboard">Lane One - FCMS</a>
        <?php if (current_user()): ?>
            <input type="checkbox" id="nav-toggle" class="nav-toggle" aria-label="Toggle menu">
            <label for="nav-toggle" class="burger" aria-hidden="true">Menu</label>
            <nav>
                <a href="index.php?r=dashboard">Dashboard</a>
                <a href="index.php?r=members">Members</a>
                <a href="index.php?r=subscriptions">Subscriptions</a>
                <a href="index.php?r=trainers">Trainers</a>
                <a href="index.php?r=attendance">Attendance</a>
                <?php if (is_admin()): ?><a href="index.php?r=users">Users</a><?php endif; ?>
                <form method="post" action="index.php?r=auth/logout" class="inline">
                    <?= csrf_field() ?>
                    <button class="link" type="submit">Sign out (<?= e(current_user()['username']) ?>)</button>
                </form>
            </nav>
        <?php endif; ?>
    </header>
    <main>
        <?php if ($m = flash()): ?><div class="notice" role="status"><?= e($m) ?></div><?php endif; ?>
        <?= $content ?>
    </main>
    <script src="assets/js/app.js"></script>
</body>

</html>