<?php
require_once __DIR__ . '/../models/Event.php';

class EventController
{
    public function __construct(private PDO $db) {}

    public function index(): void
    {
        $events = (new Event($this->db))->all();
        require __DIR__ . '/../views/events/index.php';
    }

    public function create(): void
    {
        requireOrganizer();
        $errors = [];
        $id = 0;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verifyCsrf();
            $data = $this->eventData();
            $errors = validateRequired($_POST, [
                'title' => 'Title',
                'venue' => 'Venue',
                'event_date' => 'Event date',
                'capacity' => 'Capacity',
                'price' => 'Price'
            ]);

            if (!isEventUpcoming($data['event_date'])) {
                $errors['event_date'] = 'Event date must be in the future.';
            }
            if ($data['capacity'] < 1) {
                $errors['capacity'] = 'Capacity must be a whole number greater than zero.';
            }
            if ($data['price'] < 0) {
                $errors['price'] = 'Price cannot be negative.';
            }

            if (!$errors) {
                $data['organizer_id'] = $_SESSION['user']['id'];
                $id = (new Event($this->db))->create($data);
                flash('success', 'Event created successfully.');
                redirect('event-details&id=' . $id);
            }
        }

        require __DIR__ . '/../views/events/create.php';
    }

    public function details(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        $event = (new Event($this->db))->find($id);
        if (!$event) { http_response_code(404); die('Event not found.'); }
        require __DIR__ . '/../views/events/details.php';
    }

    public function edit(): void
    {
        requireOrganizer();
        $id = (int)($_GET['id'] ?? 0);
        $model = new Event($this->db);
        $event = $model->find($id);
        if (!$event || (!hasRole('admin') && $event['organizer_id'] != $_SESSION['user']['id'])) die('Access denied.');
        $errors = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verifyCsrf();
            $data = $this->eventData();
            $errors = validateRequired($_POST, ['title'=>'Title','venue'=>'Venue','event_date'=>'Event date','capacity'=>'Capacity','price'=>'Price']);
            if (!isEventUpcoming($data['event_date'])) $errors['event_date'] = 'Event date must be in the future.';
            if ($data['capacity'] < 1) $errors['capacity'] = 'Capacity must be a whole number greater than zero.';
            if ($data['price'] < 0) $errors['price'] = 'Price cannot be negative.';

            $ticketCountStmt = $this->db->prepare("SELECT COUNT(*) FROM tickets WHERE event_id=? AND status IN ('reserved','paid')");
            $ticketCountStmt->execute([$id]);
            $reservedTicketCount = (int)$ticketCountStmt->fetchColumn();
            if ($data['capacity'] < $reservedTicketCount) {
                $errors['capacity'] = 'Capacity cannot be lower than the ' . $reservedTicketCount . ' existing ticket reservation(s).';
            }

            if (!$errors) {
                $model->update($id, (int)$event['organizer_id'], $data);
                flash('success', 'Event updated successfully.');
                redirect('event-details&id=' . $id);
            }
        }
        require __DIR__ . '/../views/events/edit.php';
    }

    public function delete(): void
    {
        requireOrganizer();
        verifyCsrf();

        $id = (int)($_POST['id'] ?? 0);
        $model = new Event($this->db);
        $event = $model->find($id);

        if (!$event) {
            http_response_code(404);
            die('Event not found.');
        }

        $isOwner = (int)$event['organizer_id'] === (int)$_SESSION['user']['id'];
        if (!$isOwner && $_SESSION['user']['role'] !== 'admin') {
            http_response_code(403);
            die('Access denied.');
        }

        // Admins delete under the event's organizer_id; organizers delete under their own id.
        $deleted = $model->delete($id, (int)$event['organizer_id']);
        if (!$deleted) {
            http_response_code(500);
            die('Unable to delete event.');
        }

        flash('success', 'Event deleted.');
        redirect('events');
    }

    private function eventData(): array
    {
        $capacityInput = trim((string)($_POST['capacity'] ?? ''));
        $priceInput = trim((string)($_POST['price'] ?? ''));

        return [
            'title' => trim($_POST['title']),
            'venue' => trim($_POST['venue']),
            'event_date' => $_POST['event_date'],
            'capacity' => ctype_digit($capacityInput) ? (int)$capacityInput : 0,
            'price' => is_numeric($priceInput) ? (float)$priceInput : -1,
        ];
    }
}
