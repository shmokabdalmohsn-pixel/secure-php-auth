<?php use App\View; ?>
<form method="post" action="?page=register" novalidate>
    <input type="hidden" name="csrf_token" value="<?= View::e($csrf) ?>">

    <label for="full_name">Full name</label>
    <input id="full_name" name="full_name" type="text" autocomplete="name" required maxlength="100" value="<?= View::e($old['full_name']) ?>">
    <?php if (isset($errors['full_name'])): ?><p class="error"><?= View::e($errors['full_name']) ?></p><?php endif; ?>

    <label for="email">Email</label>
    <input id="email" name="email" type="email" autocomplete="email" required value="<?= View::e($old['email']) ?>">
    <?php if (isset($errors['email'])): ?><p class="error"><?= View::e($errors['email']) ?></p><?php endif; ?>

    <label for="password">Password</label>
    <input id="password" name="password" type="password" autocomplete="new-password" required minlength="10" maxlength="72">
    <p class="muted">At least 10 characters, with at least one letter and one number.</p>
    <?php if (isset($errors['password'])): ?><p class="error"><?= View::e($errors['password']) ?></p><?php endif; ?>

    <label for="confirm_password">Confirm password</label>
    <input id="confirm_password" name="confirm_password" type="password" autocomplete="new-password" required>
    <?php if (isset($errors['confirm_password'])): ?><p class="error"><?= View::e($errors['confirm_password']) ?></p><?php endif; ?>

    <button type="submit">Create account</button>
</form>
<p class="muted">Already registered? <a href="?page=login">Log in</a></p>
