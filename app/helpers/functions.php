<?php
function esc($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function routeUrl(string $route): string
{
    global $baseUrl;
    $url = $baseUrl . '/public/index.php?r=' . $route;
    return str_replace('&', '&amp;', $url);
}

function redirect(string $path): never
{
    global $baseUrl;
    header('Location: ' . $baseUrl . '/public/index.php?r=' . ltrim($path, '/'));
    exit;
}

function flash(string $key, ?string $message = null): ?string
{
    if ($message !== null) {
        $_SESSION['flash'][$key] = $message;
        return null;
    }
    $message = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);
    return $message;
}

function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCsrf(): void
{
    if (($_POST['csrf_token'] ?? '') !== ($_SESSION['csrf_token'] ?? '')) {
        http_response_code(419);
        die('Invalid or expired form token.');
    }
}

function isLoggedIn(): bool
{
    return isset($_SESSION['user']);
}

function requireLogin(): void
{
    if (!isLoggedIn()) redirect('login');
}

function hasRole(string $role): bool
{
    return isLoggedIn() && ($_SESSION['user']['role'] === $role || $_SESSION['user']['role'] === 'admin');
}

function requireOrganizer(): void
{
    requireLogin();
    if (!hasRole('organizer')) {
        http_response_code(403);
        die('Organizer access required.');
    }
}

function formatFrw(float|int|string $amount): string
{
    return 'FRW ' . number_format((float)$amount, 0, '.', ',');
}

function isEventUpcoming($eventDate): bool
{
    $timestamp = is_numeric($eventDate) ? (int)$eventDate : strtotime((string)$eventDate);
    return $timestamp !== false && $timestamp > time();
}
