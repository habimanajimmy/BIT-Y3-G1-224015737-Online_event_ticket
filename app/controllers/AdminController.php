<?php
require_once __DIR__ . '/../models/Payment.php';

class AdminController
{
    public function __construct(private PDO $db) {}

    public function dashboard(): void
    {
        requireOrganizer();

        $isAdmin = ($_SESSION['user']['role'] ?? '') === 'admin';
        $organizerId = (int)$_SESSION['user']['id'];

        $eventStatsSql = "SELECT e.event_id,e.title,e.venue,e.event_date,e.capacity,e.price,
                                 COUNT(t.ticket_id) AS tickets,
                                 SUM(CASE WHEN t.status='paid' THEN 1 ELSE 0 END) AS paid_tickets,
                                 COALESCE((
                                     SELECT SUM(p.amount)
                                     FROM payments p
                                     INNER JOIN tickets pt ON pt.ticket_id=p.ticket_id
                                     WHERE pt.event_id=e.event_id AND p.payment_status='successful'
                                 ),0) AS revenue
                          FROM events e
                          LEFT JOIN tickets t ON t.event_id=e.event_id
                          " . ($isAdmin ? '' : 'WHERE e.organizer_id=:organizer_id') . "
                          GROUP BY e.event_id,e.title,e.venue,e.event_date,e.capacity,e.price
                          ORDER BY e.event_date ASC";
        $eventStatsStmt = $this->db->prepare($eventStatsSql);
        if (!$isAdmin) $eventStatsStmt->bindValue(':organizer_id', $organizerId, PDO::PARAM_INT);
        $eventStatsStmt->execute();
        $eventStats = $eventStatsStmt->fetchAll();

        $statsSql = "SELECT
            COUNT(*) AS events,
            COALESCE(SUM(ticket_count),0) AS tickets,
            COALESCE(SUM(revenue),0) AS revenue
            FROM (
                SELECT e.event_id,
                       (SELECT COUNT(*) FROM tickets t WHERE t.event_id=e.event_id) AS ticket_count,
                       (SELECT COALESCE(SUM(p.amount),0)
                        FROM payments p
                        INNER JOIN tickets pt ON pt.ticket_id=p.ticket_id
                        WHERE pt.event_id=e.event_id AND p.payment_status='successful') AS revenue
                FROM events e
                " . ($isAdmin ? '' : 'WHERE e.organizer_id=:organizer_id') . "
            ) event_totals";
        $statsStmt = $this->db->prepare($statsSql);
        if (!$isAdmin) $statsStmt->bindValue(':organizer_id', $organizerId, PDO::PARAM_INT);
        $statsStmt->execute();
        $stats = $statsStmt->fetch();

        $payments = (new Payment($this->db))->allForOrganizer($isAdmin ? null : $organizerId);
        require __DIR__ . '/../views/admin/dashboard.php';
    }
}
