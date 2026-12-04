<?php require __DIR__ . '/../layouts/header.php'; ?>
<section id="auth" class="page">
    <form class="form-card" method="post">
        <input type="hidden" name="csrf_token" value="<?= esc(csrfToken()) ?>">
        <div class="auth-title"><p class="eyebrow">Join the community</p><h1>Create your account</h1><p>Attend events or organize unforgettable experiences.</p></div>
        <?php if (!empty($errors['register'])): ?><div class="auth-error"><?= esc($errors['register']) ?></div><?php endif; ?>
        <div class="field"><label>Username</label><input name="username" required value="<?= esc($_POST['username'] ?? '') ?>"><small class="error"><?= esc($errors['username'] ?? '') ?></small></div>
        <div class="field"><label>Email address</label><input type="email" name="email" required value="<?= esc($_POST['email'] ?? '') ?>"><small class="error"><?= esc($errors['email'] ?? '') ?></small></div>
        <div class="field"><label>Password</label><input type="password" name="password" required minlength="6"><small class="error"><?= esc($errors['password'] ?? '') ?></small></div>
        <div class="field"><label>Account type</label><select name="role"><option value="attendee">Attendee</option><option value="organizer">Event organizer</option></select></div>
        <button class="btn btn-primary auth-submit" type="submit">Create Account</button>
        <p class="auth-switch">Already registered? <a href="<?= routeUrl('login') ?>">Sign in</a></p>
    </form>
</section>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
