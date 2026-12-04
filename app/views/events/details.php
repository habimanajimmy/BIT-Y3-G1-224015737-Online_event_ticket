<?php require __DIR__ . '/../layouts/header.php'; ?>
<section class="page">
    <div class="detail-card">
        <div class="detail-banner"></div>
        <div class="detail-head"><div><p class="eyebrow">Featured event</p><h1><?= esc($event['title']) ?></h1><p class="muted">Hosted by <?= esc($event['organizer_name']) ?></p></div>
            <?php if (isLoggedIn() && ((int)$event['organizer_id'] === (int)$_SESSION['user']['id'] || $_SESSION['user']['role'] === 'admin')): ?>
                <div style="display:flex;gap:10px;flex-wrap:wrap">
                    <a class="btn btn-green" href="<?= routeUrl('event-edit&id=' . $event['event_id']) ?>">Edit</a>
                    <form method="post" action="<?= routeUrl('event-delete') ?>" onsubmit="return confirm('Delete this event? This will also remove its tickets and payments.')">
                        <input type="hidden" name="csrf_token" value="<?= esc(csrfToken()) ?>">
                        <input type="hidden" name="id" value="<?= (int)$event['event_id'] ?>">
                        <button class="btn btn-danger" type="submit">Delete Event</button>
                    </form>
                </div>
            <?php endif; ?>
        </div>
        <div class="detail-grid"><div><h3>About this event</h3><p class="lead">Join this experience at <?= esc($event['venue']) ?>. Your ticket confirmation will be sent after payment.</p><p><strong>Date:</strong> <?= date('l, F j, Y · g:i A', strtotime($event['event_date'])) ?></p><p><strong>Venue:</strong> <?= esc($event['venue']) ?></p>
            <div class="event-countdown-large" data-event-countdown data-event-date="<?= esc(date(DATE_ATOM, strtotime($event['event_date']))) ?>">
                <span class="countdown-label">Time remaining</span>
                <strong class="countdown-time">Calculating…</strong>
            </div>
        </div>
            <aside class="summary-box"><span class="muted">Ticket price</span><strong class="price"><?= esc(formatFrw($event['price'])) ?></strong><span class="badge"><?= isEventUpcoming($event['event_date']) ? 'Capacity ' . (int)$event['capacity'] : 'Event ended' ?></span><div style="margin-top:18px"><?php if (!isEventUpcoming($event['event_date'])): ?><button class="btn btn-outline" style="display:block;width:100%" disabled>Purchases Closed</button><?php elseif (isLoggedIn()): ?><a class="btn btn-green" style="display:block;text-align:center" href="<?= routeUrl('ticket-purchase&id=' . $event['event_id']) ?>">Get a Ticket</a><?php else: ?><a class="btn btn-green" style="display:block;text-align:center" href="<?= routeUrl('login') ?>">Sign in to Buy</a><?php endif; ?></div></aside>
        </div>
    </div>
</section>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
