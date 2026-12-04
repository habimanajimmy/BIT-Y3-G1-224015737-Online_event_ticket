<?php require __DIR__ . '/../layouts/header.php'; ?>
<section id="auth" class="page">
    <form class="form-card" method="post">
        <input type="hidden" name="csrf_token" value="<?= esc(csrfToken()) ?>">
        <div class="auth-title"><p class="eyebrow">Welcome back</p><h1>Sign in to EventFlow</h1><p>Manage events and tickets in one place.</p></div>
        <?php if (!empty($errors['login'])): ?><div class="auth-error"><?= esc($errors['login']) ?></div><?php endif; ?>
        <div class="field"><label for="email">Email address</label><input id="email" type="email" name="email" required value="<?= esc($_POST['email'] ?? '') ?>"></div>
        <div class="field"><label for="password">Password</label><input id="password" type="password" name="password" required></div>
        <button class="btn btn-primary auth-submit" type="submit">Sign In</button>
        <p class="auth-switch">New here? <a href="<?= routeUrl('register') ?>">Create an account</a></p>
    </form>
</section>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
