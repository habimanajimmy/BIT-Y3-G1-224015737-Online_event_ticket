<?php
class Payment
{
    public function __construct(private PDO $db) {}

    public function create(int $ticketId, float $amount, string $method, string $status = 'successful'): int
    {
        $reference = 'TXN-' . strtoupper(bin2hex(random_bytes(8)));
        $paidAt = $status === 'successful' ? date('Y-m-d H:i:s') : null;
        $stmt = $this->db->prepare('INSERT INTO payments (ticket_id,amount,method,paid_at,payment_status,transaction_reference) VALUES (?,?,?,?,?,?)');
        $stmt->execute([$ticketId, $amount, $method, $paidAt, $status, $reference]);
        return (int)$this->db->lastInsertId();
    }

    public function all(): array
    {
        return $this->allForOrganizer(null);
    }

    public function allForOrganizer(?int $organizerId): array
    {
        $sql = "SELECT p.*, t.attendee_name,t.ticket_code,e.event_id,e.title
                FROM payments p
                INNER JOIN tickets t ON t.ticket_id=p.ticket_id
                INNER JOIN events e ON e.event_id=t.event_id
                " . ($organizerId === null ? '' : 'WHERE e.organizer_id=?') . "
                ORDER BY p.payment_id DESC";
        $stmt = $this->db->prepare($sql);
        $organizerId === null ? $stmt->execute() : $stmt->execute([$organizerId]);
        return $stmt->fetchAll();
    }
}
