<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../app/helpers/functions.php';
require_once __DIR__ . '/../app/helpers/validation.php';

$route = $_GET['r'] ?? 'events';

try {
    switch ($route) {
        case 'login': require_once __DIR__.'/../app/controllers/AuthController.php'; (new AuthController($db))->login(); break;
        case 'register': require_once __DIR__.'/../app/controllers/AuthController.php'; (new AuthController($db))->register(); break;
        case 'logout': require_once __DIR__.'/../app/controllers/AuthController.php'; (new AuthController($db))->logout(); break;
        case 'account': require_once __DIR__.'/../app/controllers/AccountController.php'; (new AccountController($db))->settings(); break;
        case 'events': require_once __DIR__.'/../app/controllers/EventController.php'; (new EventController($db))->index(); break;
        case 'event-create': require_once __DIR__.'/../app/controllers/EventController.php'; (new EventController($db))->create(); break;
        case 'event-details': require_once __DIR__.'/../app/controllers/EventController.php'; (new EventController($db))->details(); break;
        case 'event-edit': require_once __DIR__.'/../app/controllers/EventController.php'; (new EventController($db))->edit(); break;
        case 'event-delete': require_once __DIR__.'/../app/controllers/EventController.php'; (new EventController($db))->delete(); break;
        case 'ticket-purchase': require_once __DIR__.'/../app/controllers/TicketController.php'; (new TicketController($db))->purchase(); break;
        case 'my-tickets': require_once __DIR__.'/../app/controllers/TicketController.php'; (new TicketController($db))->myTickets(); break;
        case 'ticket-download': require_once __DIR__.'/../app/controllers/TicketController.php'; (new TicketController($db))->download(); break;
        case 'checkout': require_once __DIR__.'/../app/controllers/PaymentController.php'; (new PaymentController($db))->checkout(); break;
        case 'dashboard': require_once __DIR__.'/../app/controllers/AdminController.php'; (new AdminController($db))->dashboard(); break;
        default: http_response_code(404); echo '<h1>404 - Page not found</h1>'; 
    }
} catch (Throwable $e) {
    http_response_code(500);
    echo '<main class="error-page"><h1>Application error</h1><pre>' . esc($e->getMessage()) . '</pre></main>';
}
