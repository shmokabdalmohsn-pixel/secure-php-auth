<?php use App\View; ?>
<?php if (!empty($flash)): ?>
    <p class="notice"><?= View::e($flash) ?></p>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <p class="error" role="alert"><?= View::e($error) ?></p>
<?php endif; ?>
<form method="post" action="?page=login" novalidate>
    <input type="hidden" name="csrf_token" value="<?= View::e($csrf) ?>">

    <label for="email">Email</label>
    <input id="email" name="email" type="email" autocomplete="email" required value="<?= View::e($email) ?>">

    <label for="password">Password</label>
    <input id="password" name="password" type="password" autocomplete="current-password" required>

    <button type="submit">Log in</button>
</form>
<p class="muted">No account yet? <a href="?page=register">Create one</a></p>
