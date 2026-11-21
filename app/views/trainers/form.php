<?php $id = (int)($t['trainer_id'] ?? 0); ?>
<section class="card">
        <h1><?= $id ? 'Edit trainer' : 'Add trainer' ?></h1>
        <?php require APP . '/views/errors.php'; ?>
        <form method="post" action="index.php?r=trainers/save" data-validate novalidate>
                <?= csrf_field() ?><input type="hidden" name="id" value="<?= $id ?>">
                <label>Full name <input name="full_name" required minlength="2" maxlength="100"
                                value="<?= e($t['full_name'] ?? '') ?>"></label>
                <label>Specialization <input name="specialization" required maxlength="100"
                                value="<?= e($t['specialization'] ?? '') ?>"></label>
                <label>Phone <input name="phone" required pattern="[0-9+\s\-]{7,20}" title="7-20 digits; + space - allowed"
                                value="<?= e($t['phone'] ?? '') ?>"></label>
                <label>Email <input type="email" name="email" required value="<?= e($t['email'] ?? '') ?>"></label>
                <div class="row"><button class="btn" type="submit">Save trainer</button><a
                                href="index.php?r=trainers">Cancel</a></div>
        </form>
</section>