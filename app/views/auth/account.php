<?php require __DIR__ . '/../layouts/header.php'; ?>
<section id="auth" class="page">
    <form class="form-card" method="post">
        <input type="hidden" name="csrf_token" value="<?= esc(csrfToken()) ?>">
        <div class="auth-title">
            <p class="eyebrow">Account settings</p>
            <h1>Edit your profile</h1>
            <p>Update your username or permanently delete your account.</p>
        </div>

        <?php if (!empty($errors['username'])): ?>
            <div class="auth-error"><?= esc($errors['username']) ?></div>
        <?php endif; ?>
        <?php if (!empty($errors['account'])): ?>
            <div class="auth-error"><?= esc($errors['account']) ?></div>
        <?php endif; ?>

        <div class="field">
            <label>Username</label>
            <input name="username" required maxlength="80" value="<?= esc($_POST['username'] ?? $user['username']) ?>">
        </div>
        <div class="field">
            <label>Email</label>
            <input type="email" value="<?= esc($user['email']) ?>" disabled>
        </div>

        <button class="btn btn-primary auth-submit" type="submit" name="update_username" value="1">Save Username</button>
    </form>

    <form class="form-card" method="post" onsubmit="return confirm('Delete your account permanently? This cannot be undone.');">
        <input type="hidden" name="csrf_token" value="<?= esc(csrfToken()) ?>">
        <h3 style="color:#dc2626;margin-top:0">Danger zone</h3>
        <p class="muted">Deleting your account also removes your tickets and ticket records.</p>
        <button class="btn btn-danger auth-submit" type="submit" name="delete_account" value="1">Delete My Account</button>
    </form>
</section>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
