<?php
require_once __DIR__ . '/../models/User.php';

class AuthController
{
    public function __construct(private PDO $db) {}

    public function login(): void
    {
        $errors = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verifyCsrf();
            $email = strtolower(trim($_POST['email'] ?? ''));
            $password = $_POST['password'] ?? '';
            $user = (new User($this->db))->verify($email, $password);
            if (!$user) {
                $errors['login'] = 'Invalid email or password.';
            } else {
                $_SESSION['user'] = ['id' => (int)$user['user_id'], 'username' => $user['username'], 'email' => $user['email'], 'role' => $user['role']];
                redirect('events');
            }
        }
        require __DIR__ . '/../views/auth/login.php';
    }

    public function register(): void
    {
        $errors = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verifyCsrf();
            $username = trim($_POST['username'] ?? '');
            $email = strtolower(trim($_POST['email'] ?? ''));
            $password = $_POST['password'] ?? '';
            $role = ($_POST['role'] ?? '') === 'organizer' ? 'organizer' : 'attendee';
            $errors = validateRequired($_POST, ['username' => 'Username', 'email' => 'Email', 'password' => 'Password']);
            if ($email && !validateEmail($email)) $errors['email'] = 'Enter a valid email address.';
            if (strlen($password) < 6) $errors['password'] = 'Password must be at least 6 characters.';
            if (!$errors) {
                $result = (new User($this->db))->create($username, $email, $password, $role);
                if (!$result['ok']) $errors['register'] = $result['error'];
                else {
                    flash('success', 'Account created. Please sign in.');
                    redirect('login');
                }
            }
        }
        require __DIR__ . '/../views/auth/register.php';
    }

    public function logout(): void
    {
        session_destroy();
        header('Location: ' . $GLOBALS['baseUrl'] . '/public/index.php?r=events');
        exit;
    }
}
