<?php $id = (int)($m['member_id'] ?? 0); ?>
<section class="card">
    <h1><?= $id ? 'Edit member' : 'Add member' ?></h1>
    <?php require APP . '/views/errors.php'; ?>
    <form method="post" action="index.php?r=members/save" data-validate novalidate>
        <?= csrf_field() ?><input type="hidden" name="id" value="<?= $id ?>">
        <label>Full name <input name="full_name" required minlength="2" maxlength="100"
                value="<?= e($m['full_name'] ?? '') ?>"></label>
        <label>Phone <input name="phone" required pattern="[0-9+\s\-]{7,20}" title="7-20 digits; + space - allowed"
                value="<?= e($m['phone'] ?? '') ?>"></label>
        <label>Email <input type="email" name="email" required value="<?= e($m['email'] ?? '') ?>"></label>
        <label>Join date <input type="date" name="join_date" required
                value="<?= e($m['join_date'] ?? date('Y-m-d')) ?>"></label>
        <div class="row"><button class="btn" type="submit">Save member</button><a href="index.php?r=members">Cancel</a>
        </div>
    </form>
</section>