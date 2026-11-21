<section class="card narrow">
    <h1>Create account</h1>
    <?php require APP . '/views/errors.php'; ?>
    <form method="post" action="index.php?r=auth/register" data-validate novalidate>
        <?= csrf_field() ?>
        <label>Username<input name="username" required pattern="[A-Za-z0-9_]{3,30}"
                title="3-30 letters, numbers or underscores" value=" pla<?= e($old['username'] ?? '') ?>"></label>
        <label>Email <input type="email" name="email" required value="<?= e($old['email'] ?? '') ?>"></label>
        <label>Password <input type="password" name="password" required minlength="8"
                title="At least 8 characters"></label>
        <label>Confirm password <input type="password" name="password2" required minlength="8"
                data-match="password"></label>
        <button class="btn" type="submit">Create account</button>
    </form>
    <p>Already registered? <a href="index.php?r=auth/login">Sign in</a></p>
</section>