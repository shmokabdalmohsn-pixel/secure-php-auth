<?php use App\View; ?>
<p>Welcome, <strong><?= View::e($user['full_name']) ?></strong>.</p>
<p class="muted">Signed in as <?= View::e($user['email']) ?></p>

<!-- Logout uses POST + CSRF token so another site cannot log the user out with a link. -->
<form method="post" action="?page=logout">
    <input type="hidden" name="csrf_token" value="<?= View::e($csrf) ?>">
    <button type="submit" class="secondary">Log out</button>
</form>
