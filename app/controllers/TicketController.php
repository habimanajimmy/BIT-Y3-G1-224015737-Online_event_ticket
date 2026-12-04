<?php
require_once __DIR__ . '/../models/Ticket.php';
require_once __DIR__ . '/../models/Event.php';

class TicketController
{
    public function __construct(private PDO $db) {}

    public function purchase(): void
    {
        requireLogin();
        $id = (int)($_GET['id'] ?? 0);
        $event = (new Event($this->db))->find($id);
        if (!$event) die('Event not found.');
        $errors = [];
        if (!isEventUpcoming($event['event_date'])) {
            $errors['event'] = 'Ticket purchases are closed because this event has already started.';
        }
        $ticketModel = new Ticket($this->db);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verifyCsrf();
            $name = trim($_POST['attendee_name'] ?? '');
            $email = strtolower(trim($_POST['attendee_email'] ?? ''));
            $errors = validateRequired($_POST, ['attendee_name'=>'Attendee name','attendee_email'=>'Attendee email']);
            if (!isEventUpcoming($event['event_date'])) {
                $errors['event'] = 'Ticket purchases are closed because this event has already started.';
            }
            if ($email && !validateEmail($email)) $errors['attendee_email'] = 'Enter a valid email address.';
            if ($ticketModel->availableSeats($id) < 1) $errors['capacity'] = 'This event is sold out.';
            if (!$errors) {
                $ticketId = $ticketModel->create($id, $name, $email);
                redirect('checkout&ticket=' . $ticketId);
            }
        }
        require __DIR__ . '/../views/tickets/purchase.php';
    }

    public function myTickets(): void
    {
        requireLogin();
        $tickets = (new Ticket($this->db))->findByEmail($_SESSION['user']['email']);
        require __DIR__ . '/../views/tickets/my-tickets.php';
    }

    public function download(): void
    {
        requireLogin();
        $ticketId = (int)($_GET['ticket'] ?? 0);
        $ticketModel = new Ticket($this->db);
        $ticket = $ticketModel->findOwnedPaid($ticketId, (string)$_SESSION['user']['email']);

        if (!$ticket) {
            http_response_code(404);
            die('Paid ticket not found or not available for download.');
        }

        $ticketCode = (string)$ticket['ticket_code'];
        $safeCode = preg_replace('/[^A-Z0-9-]/', '-', strtoupper($ticketCode));
        $filename = 'ticket-' . $safeCode . '.txt';
        $content = "EVENT TICKET\n\n"
            . 'Event: ' . $ticket['title'] . "\n"
            . 'Attendee: ' . $ticket['attendee_name'] . "\n"
            . 'Venue: ' . $ticket['venue'] . "\n"
            . 'Date: ' . date('M j, Y \a\t g:i A', strtotime($ticket['event_date'])) . "\n"
            . 'Ticket code: ' . $ticketCode . "\n"
            . 'Reference: ' . ($ticket['transaction_reference'] ?: 'N/A') . "\n"
            . 'Status: CONFIRMED' . "\n";

        header('Content-Type: text/plain; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Content-Length: ' . strlen($content));
        header('Cache-Control: private, no-store, max-age=0');
        header('Pragma: no-cache');
        echo $content;
        exit;
    }
}
