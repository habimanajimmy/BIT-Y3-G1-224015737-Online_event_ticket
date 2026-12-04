<?php
require_once __DIR__ . '/../models/Payment.php';
require_once __DIR__ . '/../models/Ticket.php';

class PaymentController
{
    public function __construct(private PDO $db) {}

    public function checkout(): void
    {
        requireLogin();
        $ticketId = (int)($_GET['ticket'] ?? 0);
        $stmt = $this->db->prepare("SELECT t.*,e.title,e.price FROM tickets t INNER JOIN events e ON e.event_id=t.event_id WHERE t.ticket_id=?");
        $stmt->execute([$ticketId]);
        $ticket = $stmt->fetch();
        if (!$ticket) die('Ticket not found.');
        $errors = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verifyCsrf();
            $method = trim($_POST['method'] ?? '');
            if ($method === '') $errors['method'] = 'Select a payment method.';
            if (!$errors) {
                (new Payment($this->db))->create($ticketId, (float)$ticket['price'], $method, 'successful');
                (new Ticket($this->db))->markPaid($ticketId);
                flash('success', 'Payment successful. Your ticket is confirmed!');
                redirect('my-tickets');
            }
        }
        require __DIR__ . '/../views/payments/checkout.php';
    }
}
