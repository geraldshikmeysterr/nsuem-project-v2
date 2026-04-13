<?php
class AuthController {

    public function register(): void {
        $error   = '';
        $success = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $pass  = trim($_POST['password'] ?? '');
            $pass2 = trim($_POST['password2'] ?? '');

            if (empty($email) || empty($pass)) {
                $error = 'Заполните все поля.';
            } elseif ($pass !== $pass2) {
                $error = 'Пароли не совпадают.';
            } elseif (strlen($pass) < 6) {
                $error = 'Пароль должен быть не менее 6 символов.';
            } else {
                $userModel = new User();
                if ($userModel->findByEmail($email)) {
                    $error = 'Этот email уже зарегистрирован.';
                } else {
                    $userModel->create($email, $pass);
                    header('Location: ?page=login&success=1');
                    exit;
                }
            }
        }

        require __DIR__ . '/../../templates/register.php';
    }

    public function login(): void {
        $error = '';

        if (isset($_SESSION['user_id'])) {
            header('Location: ?page=home');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $pass  = $_POST['password'] ?? '';

            $userModel = new User();
            $user = $userModel->findByEmail($email);

            if ($user && password_verify($pass, $user['password_hash'])) {
                $_SESSION['user_id']   = $user['id'];
                $_SESSION['user_role'] = $user['role'];

                header($user['role'] === 'admin' ? 'Location: ?page=admin' : 'Location: ?page=home');
                exit;
            }

            $error = 'Неверный логин или пароль.';
        }

        require __DIR__ . '/../../templates/login.php';
    }

    public function logout(): void {
        session_destroy();
        header('Location: ?page=login');
        exit;
    }
}
