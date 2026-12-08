<?php
declare(strict_types=1);

class AuthController
{
    public function __construct(private PDO $pdo) {}

    public function register(array $input): array
    {
        $errors = validate_required($input, ['name' => 'Name', 'email' => 'Email', 'password' => 'Password']);
        $name = trim((string)($input['name'] ?? ''));
        $email = trim((string)($input['email'] ?? ''));
        $password = (string)($input['password'] ?? '');

        if ($email !== '' && !valid_email($email)) $errors['email'] = 'Enter a valid email address.';
        if (strlen($password) < 8) $errors['password'] = 'Password must be at least 8 characters.';
        $users = new User($this->pdo);
        if ($email !== '' && $users->findByEmail($email)) $errors['email'] = 'This email is already registered.';

        if (!$errors) {
            $role = $users->countAll() === 0 ? 'admin' : 'user';
            $users->create($name, $email, $password, $role);
            return [];
        }
        return $errors;
    }

    public function login(string $email, string $password): bool
    {
        $user = (new User($this->pdo))->findByEmail(trim($email));
        if (!$user || !password_verify($password, $user['password'])) return false;

        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id' => (int)$user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role'],
        ];
        return true;
    }

    public function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
    }
}
