<?php require __DIR__ . '/../layouts/header.php'; ?>
<section class="page">
    <div class="section-head">
        <div><p class="eyebrow">Organizer overview</p><h2>Dashboard</h2></div>
        <a class="btn btn-primary" href="<?= routeUrl('event-create') ?>">+ New Event</a>
    </div>

    <div class="stats-grid">
        <article class="stat"><span class="muted">Events</span><strong><?= (int)$stats['events'] ?></strong></article>
        <article class="stat"><span class="muted">Tickets Sold</span><strong><?= (int)$stats['tickets'] ?></strong></article>
        <article class="stat"><span class="muted">Total Revenue</span><strong><?= esc(formatFrw($stats['revenue'])) ?></strong></article>
    </div>

    <h3>Revenue by Event</h3>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Event</th><th>Date</th><th>Capacity</th><th>Tickets</th><th>Paid</th><th>Remaining</th><th>Revenue</th></tr></thead>
            <tbody>
            <?php if (!$eventStats): ?>
                <tr><td colspan="7">No events found.</td></tr>
            <?php else: ?>
                <?php foreach ($eventStats as $event): ?>
                    <?php
                        $paidTickets = (int)$event['paid_tickets'];
                        $totalTickets = (int)$event['tickets'];
                        $remaining = max(0, (int)$event['capacity'] - $totalTickets);
                    ?>
                    <tr>
                        <td><strong><?= esc($event['title']) ?></strong><br><span class="muted"><?= esc($event['venue']) ?></span></td>
                        <td><?= date('M j, Y', strtotime($event['event_date'])) ?></td>
                        <td><?= (int)$event['capacity'] ?></td>
                        <td><?= $totalTickets ?></td>
                        <td><?= $paidTickets ?></td>
                        <td><?= $remaining ?></td>
                        <td><strong><?= esc(formatFrw($event['revenue'])) ?></strong></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

    <h3>Recent payments</h3>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Attendee</th><th>Event</th><th>Ticket</th><th>Amount</th><th>Status</th><th>Payment Time</th><th>Reference</th></tr></thead>
            <tbody>
            <?php if (!$payments): ?>
                <tr><td colspan="7">No payments found.</td></tr>
            <?php else: ?>
                <?php foreach ($payments as $payment): ?>
                    <tr>
                        <td><?= esc($payment['attendee_name']) ?></td>
                        <td><?= esc($payment['title']) ?></td>
                        <td><?= esc($payment['ticket_code']) ?></td>
                        <td><?= esc(formatFrw($payment['amount'])) ?></td>
                        <td><span class="badge"><?= esc($payment['payment_status']) ?></span></td>
                        <td><?= !empty($payment['paid_at']) ? esc(date('M j, Y · g:i A', strtotime($payment['paid_at']))) : 'Not paid' ?></td>
                        <td><?= esc($payment['transaction_reference']) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
