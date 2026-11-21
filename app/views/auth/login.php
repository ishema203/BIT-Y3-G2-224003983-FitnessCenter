<section class="card narrow">
    <h1>Sign in</h1>
    <?php require APP . '/views/errors.php'; ?>
    <form method="post" action="index.php?r=auth/login" data-validate novalidate>
        <?= csrf_field() ?>
        <label>Username<input name="username" required value="<?= e($old['username'] ?? '') ?>"
                autocomplete="username"></label>
        <label>Password <input type="password" name="password" required autocomplete="current-password"></label>
        <button class="btn" type="submit">Sign in</button>
    </form>
    <p>No account? <a href="index.php?r=auth/register">Register</a></p>
</section>