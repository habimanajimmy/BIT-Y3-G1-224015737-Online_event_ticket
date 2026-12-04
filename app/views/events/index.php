<?php require __DIR__ . '/../layouts/header.php'; ?>
<section class="page">
    <div class="hero">
        <div><p class="eyebrow">Curated experiences</p><h1>Find your next<br><span>great moment.</span></h1><p class="lead">Discover concerts, conferences, workshops and celebrations hosted by our community.</p></div>
        <div class="hero-panel" aria-hidden="true"></div>
    </div>
    <div class="section-head"><h2>Upcoming events</h2><?php if (isLoggedIn() && hasRole('organizer')): ?><a class="btn btn-primary" href="<?= routeUrl('event-create') ?>">+ Create Event</a><?php endif; ?></div>
    <?php if (!$events): ?><div class="empty"><h3>No events yet</h3><p>New experiences will appear here.</p></div><?php else: ?><div class="grid">
        <?php foreach ($events as $event): ?>
            <article class="card" data-event-card>
                <div class="card-accent"></div><div class="card-body">
                    <span class="badge"><?= esc((int)$event['capacity'] - (int)$event['ticket_count'] > 0 ? 'Tickets available' : 'Sold out') ?></span>
                    <h3><?= esc($event['title']) ?></h3>
                    <div class="meta"><span>◷ <?= date('M j, Y · g:i A', strtotime($event['event_date'])) ?></span><span>⌖ <?= esc($event['venue']) ?></span></div>
                    <div class="countdown" data-event-countdown data-event-date="<?= esc(date(DATE_ATOM, strtotime($event['event_date']))) ?>">
                        <span class="countdown-label">Starts in</span>
                        <strong class="countdown-time">Calculating…</strong>
                    </div>
                    <p class="muted">Organized by <?= esc($event['organizer_name']) ?></p>
                    <div class="card-actions"><span class="price"><?= esc(formatFrw($event['price'])) ?></span><a class="btn btn-primary" href="<?= routeUrl('event-details&id=' . $event['event_id']) ?>">View Event</a></div>
                </div>
            </article>
        <?php endforeach; ?>
    </div><?php endif; ?>
</section>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
