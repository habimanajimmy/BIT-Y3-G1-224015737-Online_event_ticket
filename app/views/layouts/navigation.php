<nav class="navbar">
    <a class="brand" href="<?= routeUrl('events') ?>"><span class="brand-mark">E</span> EventFlow</a>
    <div class="nav-links">
        <a href="<?= routeUrl('events') ?>">Discover</a>
        <?php if (isLoggedIn()): ?>
            <a href="<?= routeUrl('my-tickets') ?>">My Tickets</a>
            <?php if (hasRole('organizer')): ?>
                <a href="<?= routeUrl('dashboard') ?>">Dashboard</a>
                <a href="<?= routeUrl('event-create') ?>">Create Event</a>
            <?php endif; ?>
            <a class="nav-user" href="<?= routeUrl('account') ?>">Hi, <?= esc($_SESSION['user']['username']) ?></a>
            <a class="logout-button" href="<?= routeUrl('logout') ?>" onclick="return confirm('Are you sure you want to log out?');">Logout</a>
        <?php else: ?>
            <a href="<?= routeUrl('login') ?>">Sign In</a>
            <a class="nav-button" href="<?= routeUrl('register') ?>">Join Now</a>
        <?php endif; ?>
    </div>
</nav>
