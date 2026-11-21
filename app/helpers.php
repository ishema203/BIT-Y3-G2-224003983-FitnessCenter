<?php
function db(): PDO
{
    return Database::pdo();
}
function e($v): string
{
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}
function redirect(string $route): never
{
    header('Location: index.php?r=' . $route);
    exit;
}
function flash(?string $msg = null)
{
    if ($msg !== null) {
        $_SESSION['flash'] = $msg;
        return null;
    }
    $m = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $m;
}
function csrf_token(): string
{
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}
function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}
function csrf_check(): void
{
    $sent = $_POST['csrf'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!hash_equals(csrf_token(), (string)$sent)) {
        http_response_code(419);
        exit('Invalid or missing CSRF token.');
    }
}
function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}
function is_admin(): bool
{
    return (current_user()['role'] ?? '') === 'admin';
}
function require_login(): void
{
    if (!current_user()) redirect('auth/login');
}
function require_admin(): void
{
    require_login();
    if (!is_admin()) {
        http_response_code(403);
        exit('403 - Admins only.');
    }
}
function valid_date(string $d): bool
{
    $x = DateTime::createFromFormat('Y-m-d', $d);
    return $x && $x->format('Y-m-d') === $d;
}
function view(string $name, array $data = []): void
{
    extract($data);
    ob_start();
    require APP . "/views/$name.php";
    $content = ob_get_clean();
    require APP . '/views/layout.php';
}
function not_found(): never
{
    http_response_code(404);
    view('404');
    exit;
}
