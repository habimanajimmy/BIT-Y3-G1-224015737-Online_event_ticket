<?php
class Ticket
{
    public function __construct(private PDO $db) {}

    public function availableSeats(int $eventId): int
    {
        $stmt = $this->db->prepare('SELECT capacity FROM events WHERE event_id=?');
        $stmt->execute([$eventId]);
        $capacity = (int)$stmt->fetchColumn();
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM tickets WHERE event_id=? AND status IN ('reserved','paid')");
        $stmt->execute([$eventId]);
        return max(0, $capacity - (int)$stmt->fetchColumn());
    }

    public function create(int $eventId, string $name, string $email): int
    {
        $code = 'EVT-' . strtoupper(bin2hex(random_bytes(6)));
        $stmt = $this->db->prepare('INSERT INTO tickets (event_id,attendee_name,attendee_email,ticket_code,status) VALUES (?,?,?,?,\'reserved\')');
        $stmt->execute([$eventId, $name, $email, $code]);
        return (int)$this->db->lastInsertId();
    }

    public function findByEmail(string $email): array
    {
        $stmt = $this->db->prepare("SELECT t.*, e.title,e.venue,e.event_date,e.price,
                                           p.payment_status,p.transaction_reference,p.amount,p.paid_at
                                    FROM tickets t
                                    INNER JOIN events e ON e.event_id=t.event_id
                                    LEFT JOIN payments p ON p.ticket_id=t.ticket_id
                                    WHERE t.attendee_email=? ORDER BY t.created_at DESC");
        $stmt->execute([$email]);
        return $stmt->fetchAll();
    }

    public function markPaid(int $ticketId): void
    {
        $this->db->prepare("UPDATE tickets SET status='paid' WHERE ticket_id=?")->execute([$ticketId]);
    }

    public function findOwnedPaid(int $ticketId, string $email): ?array
    {
        $stmt = $this->db->prepare("SELECT t.*, e.title,e.venue,e.event_date,e.price,
                                           p.payment_status,p.transaction_reference
                                    FROM tickets t
                                    INNER JOIN events e ON e.event_id=t.event_id
                                    LEFT JOIN payments p ON p.ticket_id=t.ticket_id
                                    WHERE t.ticket_id=? AND LOWER(t.attendee_email)=LOWER(?)
                                      AND (t.status='paid' OR p.payment_status='successful')
                                    LIMIT 1");
        $stmt->execute([$ticketId, $email]);
        $ticket = $stmt->fetch();
        return $ticket ?: null;
    }
}
