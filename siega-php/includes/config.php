<?php
// ============================================================
// ETS SIEGA — Configuration v2
// ============================================================

define('DB_HOST',    'localhost');
define('DB_NAME', 'siega_ets');
define('DB_USER',    'root');
define('DB_PASS',    '');
define('DB_CHARSET', 'utf8mb4');
define('SESSION_DURATION', 7200);
define('ADMIN_CODE', 'SIEGA-2026');  // Code secret admin

// Anti brute-force
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOCKOUT_MINUTES',    15);

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => SESSION_DURATION,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

// ── Connexion PDO ─────────────────────────────────────────────
function getDB(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset='.DB_CHARSET;
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            die('<p style="font-family:sans-serif;color:#900;padding:20px;">Impossible de se connecter à la base de données.<br><small>'.htmlspecialchars($e->getMessage()).'</small></p>');
        }
    }
    return $pdo;
}

// ── Auth ──────────────────────────────────────────────────────
function requireClient(): array {
    if (empty($_SESSION['user']) || $_SESSION['user']['role'] !== 'client') {
        header('Location: '._baseUrl().'/partenaire/connexion.php'); exit;
    }
    return $_SESSION['user'];
}

function requireAdmin(): array {
    if (empty($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
        header('Location: '._baseUrl().'/partenaire/connexion.php'); exit;
    }
    return $_SESSION['user'];
}

function _baseUrl(): string {
    $script = $_SERVER['SCRIPT_NAME'];
    $depth  = substr_count(str_replace(dirname($_SERVER['SCRIPT_NAME'],1),'',$script),'/');
    return rtrim(dirname($_SERVER['SCRIPT_NAME'],$depth+1),'/');
}

// ── Anti brute-force ─────────────────────────────────────────
function checkBruteForce(string $email): bool {
    $ip    = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    $since = date('Y-m-d H:i:s', time() - LOCKOUT_MINUTES * 60);
    try {
        $stmt = getDB()->prepare(
            'SELECT COUNT(*) FROM login_attempts WHERE (email=? OR ip=?) AND date_tentative > ?'
        );
        $stmt->execute([$email, $ip, $since]);
        return (int)$stmt->fetchColumn() >= MAX_LOGIN_ATTEMPTS;
    } catch (PDOException $e) { return false; }
}

function recordAttempt(string $email): void {
    $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    try {
        getDB()->prepare('INSERT INTO login_attempts (email,ip) VALUES (?,?)')->execute([$email,$ip]);
    } catch (PDOException $e) {}
}

function clearAttempts(string $email): void {
    $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    try {
        getDB()->prepare('DELETE FROM login_attempts WHERE email=? OR ip=?')->execute([$email,$ip]);
    } catch (PDOException $e) {}
}

// ── Logs admin ────────────────────────────────────────────────
function logAdmin(int $idAdmin, string $action, string $details = ''): void {
    $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    try {
        getDB()->prepare('INSERT INTO logs_admin (id_admin,action,details,ip) VALUES (?,?,?,?)')
               ->execute([$idAdmin, $action, $details, $ip]);
    } catch (PDOException $e) {}
}

// ── Notifications email ───────────────────────────────────────
function sendNotification(string $to, string $sujet, string $message): void {
    // En production, remplacer par PHPMailer
    $headers  = "From: ETS SIEGA <noreply@ets-siega.cm>\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    $html = '<!DOCTYPE html><html><body style="font-family:Inter,sans-serif;background:#FBF7F0;padding:32px;">
        <div style="max-width:500px;margin:0 auto;background:#fff;border-radius:12px;overflow:hidden;border:1px solid #E0D5C0;">
          <div style="background:#2C1A0E;padding:24px;text-align:center;">
            <span style="font-family:Georgia,serif;font-size:20px;color:#F2E8D5;font-weight:600;">ETS SIEGA</span>
          </div>
          <div style="padding:28px;">
            <p style="color:#3B2316;font-size:15px;line-height:1.7;">'.$message.'</p>
          </div>
          <div style="background:#F2E8D5;padding:14px;text-align:center;">
            <p style="font-size:12px;color:#9C8E72;">ETS SIEGA &middot; Douala, Cameroun &middot; contact@ets-siega.cm</p>
          </div>
        </div>
    </body></html>';
    @mail($to, '=?UTF-8?B?'.base64_encode($sujet).'?=', $html, $headers);
}

// ── Statuts logistique ────────────────────────────────────────
function statutLabel(int $step): string {
    return ['En attente','Collecte & tri','Conditionnement','Dédouanement','En mer','Livré'][$step] ?? 'Inconnu';
}

function statutBadge(int $step): string {
    $classes = [0=>'badge-gray',1=>'badge-amber',2=>'badge-amber',3=>'badge-blue',4=>'badge-blue',5=>'badge-green'];
    return '<span class="badge '.($classes[$step]??'badge-gray').'">'.statutLabel($step).'</span>';
}

// ── CSRF ──────────────────────────────────────────────────────
function csrfToken(): string {
    if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf_token'];
}

function verifyCsrf(): void {
    if (!hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'] ?? '')) {
        http_response_code(403); die('Token CSRF invalide.');
    }
}

// ── Messages flash ────────────────────────────────────────────
function flash(string $type, string $msg): void {
    $_SESSION['flash'] = ['type'=>$type,'msg'=>$msg];
}

function getFlash(): ?array {
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash']; unset($_SESSION['flash']); return $f;
    }
    return null;
}

function showFlash(): void {
    $f = getFlash();
    if (!$f) return;
    $cls = $f['type'] === 'success' ? 'notice-green' : ($f['type'] === 'error' ? 'notice-red' : 'notice-amber');
    echo '<div class="notice '.$cls.'">'.htmlspecialchars($f['msg']).'</div>';
}

// ── Compteur messages non lus (admin) ─────────────────────────
function unreadMessages(): int {
    try {
        return (int)getDB()->query("SELECT COUNT(*) FROM messages WHERE expediteur='client' AND lu=0")->fetchColumn();
    } catch (PDOException $e) { return 0; }
}
