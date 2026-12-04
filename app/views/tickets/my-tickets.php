<?php require __DIR__ . '/../layouts/header.php'; ?>
<section class="page"><div class="section-head"><div><p class="eyebrow">My collection</p><h2>Your tickets</h2></div><a class="btn btn-outline" href="<?= routeUrl('events') ?>">Discover more</a></div>
<?php if (!$tickets): ?>
    <div class="empty"><h3>No tickets yet</h3><p>When you purchase a ticket, it will appear here.</p></div>
<?php else: ?>
    <?php foreach ($tickets as $ticket): ?>
        <?php
            $ticketStatus = $ticket['status'];
            $paymentStatus = $ticket['payment_status'] ?? null;
            $isPaid = $ticketStatus === 'paid' || $paymentStatus === 'successful';
            $currentStep = 1;

            if ($ticketStatus === 'cancelled' || $ticketStatus === 'refunded') {
                $currentStep = 0;
                $currentLabel = ucfirst($ticketStatus);
            } elseif ($isPaid) {
                $currentStep = 3;
                $currentLabel = 'Paid & confirmed';
            } elseif ($paymentStatus === 'failed') {
                $currentStep = 2;
                $currentLabel = 'Payment failed';
            } elseif ($paymentStatus === 'pending') {
                $currentStep = 2;
                $currentLabel = 'Payment pending';
            } else {
                $currentLabel = 'Booked';
            }
        ?>
        <article class="ticket-card">
            <div class="ticket-summary">
                <div><span class="badge ticket-status status-<?= esc(str_replace(' ', '-', strtolower($currentLabel))) ?>"><?= esc($currentLabel) ?></span><h3><?= esc($ticket['title']) ?></h3><p class="muted"><?= esc($ticket['venue']) ?> · <?= date('M j, Y · g:i A', strtotime($ticket['event_date'])) ?></p></div>
                <div class="ticket-code">
                    <?php if ($isPaid): ?>
                        <strong>Ticket code</strong><p><?= esc($ticket['ticket_code']) ?></p>
                        <div style="display:flex;gap:8px;flex-wrap:wrap">
                            <button class="btn btn-outline" data-copy-ticket="<?= esc($ticket['ticket_code']) ?>" type="button">Copy Code</button>
                            <a class="btn btn-primary" href="<?= routeUrl('ticket-download&ticket=' . (int)$ticket['ticket_id']) ?>">Download Ticket</a>
                        </div>
                    <?php else: ?>
                        <strong>Payment required</strong>
                        <p class="muted">Complete payment to receive your ticket code.</p>
                        <a class="btn btn-green" href="<?= routeUrl('checkout&ticket=' . (int)$ticket['ticket_id']) ?>">Proceed to Payment</a>
                    <?php endif; ?>
                    <p class="muted" style="margin-top:10px">
                        <strong>Booked:</strong> <?= date('M j, Y · g:i A', strtotime($ticket['created_at'])) ?><br>
                        <strong>Paid:</strong> <?= !empty($ticket['paid_at']) ? date('M j, Y · g:i A', strtotime($ticket['paid_at'])) : 'Not yet paid' ?>
                    </p>
                </div>
            </div>
            <div class="ticket-timeline" aria-label="Ticket status timeline">
                <div class="ticket-step <?= $currentStep >= 1 ? 'active' : '' ?> <?= $currentStep === 1 ? 'current' : '' ?>"><span>1</span><strong>Booked</strong></div>
                <div class="ticket-step <?= $currentStep >= 2 ? 'active' : '' ?> <?= $currentStep === 2 ? 'current' : '' ?>"><span>2</span><strong>Payment</strong><small><?= esc($paymentStatus ? ucfirst($paymentStatus) : 'Awaiting payment') ?></small></div>
                <div class="ticket-step <?= $isPaid ? 'active current' : '' ?>"><span>3</span><strong>Confirmed</strong><?= $isPaid ? '<small>Confirmed</small>' : '' ?></div>
            </div>
        </article>
    <?php endforeach; ?>
<?php endif; ?>
</section>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
