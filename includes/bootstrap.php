<?php
require_once __DIR__ . '/../config.php';
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.save_path', sys_get_temp_dir());
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => true,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}
try {
    $dsn = 'pgsql:host=' . DB_HOST . ';port=' . (defined('DB_PORT') ? DB_PORT : '5432') . ';dbname=' . DB_NAME . ';sslmode=require';
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    die('<h2>Database connection failed</h2><p>Check your Supabase schema and update <code>config.php</code>.</p><p>'.htmlspecialchars($e->getMessage()).'</p>');
}
function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function logged_in(): bool { return isset($_SESSION['user']); }
function current_user(): array { return $_SESSION['user'] ?? []; }
function require_login(): void { if (!logged_in()) { header('Location: index.php?page=login'); exit; } }
function require_roles(array $roles): void { require_login(); if (!in_array(current_user()['role'], $roles, true)) { http_response_code(403); die('Access denied. Your account does not have permission for this action.'); } }
function csrf_token(): string { if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function verify_csrf(): void { if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) { http_response_code(419); die('Your session token expired. Go back and reload the form.'); } }
function flash(string $type, string $message): void { $_SESSION['flash'] = ['type'=>$type, 'message'=>$message]; }
function redirect(string $page): never { header('Location: index.php?page='.urlencode($page)); exit; }
function audit(PDO $pdo, string $action, string $entity, ?int $entityId=null, string $details=''): void {
    if (!logged_in()) return;
    $st=$pdo->prepare('INSERT INTO audit_logs(user_id,action,entity,entity_id,details,ip_address) VALUES(?,?,?,?,?,?)');
    $st->execute([current_user()['user_id'],$action,$entity,$entityId,$details,$_SERVER['REMOTE_ADDR'] ?? '']);
}
function money($amount): string { return 'UGX '.number_format((float)$amount, 0); }
function setting(PDO $pdo, string $key, string $default=''): string { try { $s=$pdo->prepare('SELECT setting_value FROM settings WHERE setting_key=?'); $s->execute([$key]); return (string)($s->fetchColumn() ?: $default); } catch(Throwable $e) { return $default; } }
