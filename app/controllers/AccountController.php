<?php
require_once __DIR__ . '/../models/User.php';

class AccountController
{
    public function __construct(private PDO $db) {}

    public function settings(): void
    {
        requireLogin();
        $errors = [];
        $userModel = new User($this->db);
        $userId = (int)$_SESSION['user']['id'];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verifyCsrf();

            if (isset($_POST['update_username'])) {
                $username = trim($_POST['username'] ?? '');
                if ($username === '') {
                    $errors['username'] = 'Username is required.';
                } elseif (strlen($username) > 80) {
                    $errors['username'] = 'Username must be 80 characters or fewer.';
                } else {
                    $result = $userModel->updateUsername($userId, $username);
                    if (!$result['ok']) {
                        $errors['username'] = $result['error'];
                    } else {
                        $_SESSION['user']['username'] = $username;
                        flash('success', 'Username updated successfully.');
                        redirect('account');
                    }
                }
            } elseif (isset($_POST['delete_account'])) {
                if ($userModel->deleteAccount($userId)) {
                    session_destroy();
                    session_start();
                    flash('success', 'Your account has been deleted.');
                    redirect('events');
                }
                $errors['account'] = 'Unable to delete your account.';
            }
        }

        $user = $userModel->findById($userId);
        require __DIR__ . '/../views/auth/account.php';
    }
}
