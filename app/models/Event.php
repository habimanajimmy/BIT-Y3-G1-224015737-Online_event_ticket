<?php
class Event
{
    public function __construct(private PDO $db) {}

    public function all(): array
    {
        $sql = "SELECT e.*, u.username AS organizer_name,
                       COUNT(t.ticket_id) AS ticket_count
                FROM events e
                INNER JOIN users u ON u.user_id = e.organizer_id
                LEFT JOIN tickets t ON t.event_id = e.event_id
                WHERE e.event_date > NOW()
                GROUP BY e.event_id
                ORDER BY e.event_date ASC";
        return $this->db->query($sql)->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT e.*, u.username AS organizer_name
                                    FROM events e
                                    INNER JOIN users u ON u.user_id=e.organizer_id
                                    WHERE e.event_id=?");
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare('INSERT INTO events (organizer_id,title,venue,event_date,capacity,price) VALUES (?,?,?,?,?,?)');
        $stmt->execute([$data['organizer_id'], $data['title'], $data['venue'], $data['event_date'], $data['capacity'], $data['price']]);
        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, int $organizerId, array $data): bool
    {
        $stmt = $this->db->prepare("UPDATE events SET title=?,venue=?,event_date=?,capacity=?,price=? WHERE event_id=? AND organizer_id=?");
        return $stmt->execute([$data['title'],$data['venue'],$data['event_date'],$data['capacity'],$data['price'],$id,$organizerId]);
    }

    public function delete(int $id, int $organizerId): bool
    {
        $stmt = $this->db->prepare('DELETE FROM events WHERE event_id=? AND organizer_id=?');
        return $stmt->execute([$id, $organizerId]);
    }
}
