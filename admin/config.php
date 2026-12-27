<?php
// ============================================================
// config.php  -  সব page এই ফাইলটা require করে।
// Database settings + connection + session + ছোট helper function।
// Local XAMPP-এর default values দেওয়া আছে। Group-এর shared DB হলে এখানে বদলাও।
// ============================================================

define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');
define('DB_NAME', getenv('DB_NAME') ?: 'carepoint_hospital');

define('APP_TIMEZONE', 'Asia/Dhaka');
define('APPOINTMENTS_TABLE', getenv('APPOINTMENTS_TABLE') ?: 'appointments');

date_default_timezone_set(APP_TIMEZONE);

// ---------- Session ----------
function startAppSession(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    ini_set('session.use_strict_mode', '1');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => isSecureRequest(),
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    session_start();
}

function isSecureRequest(): bool
{
    return !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
}

// ---------- Database ----------
function connectDB()
{
    mysqli_report(MYSQLI_REPORT_OFF);
    // '@' দিয়ে PHP warning চাপা হয়েছে: connect না হলে নিচে নিজেরাই log করি ও false ফেরত দিই।
    // Warning screen-এ ছাপা হলে পরের redirect (header) কাজ করত না।
    $conn = @mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

    if (!$conn) {
        error_log('CarePoint database connection failed: ' . mysqli_connect_error());
        return false;
    }

    if (!mysqli_set_charset($conn, 'utf8mb4')) {
        error_log('CarePoint could not set utf8mb4: ' . mysqli_error($conn));
        mysqli_close($conn);
        return false;
    }

    return $conn;
}

function databaseTableExists($conn, string $tableName): bool
{
    $sql = 'SELECT COUNT(*) AS total FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = ?';
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) {
        return false;
    }

    mysqli_stmt_bind_param($stmt, 's', $tableName);
    $ok = mysqli_stmt_execute($stmt);
    $result = $ok ? mysqli_stmt_get_result($stmt) : false;
    $row = $result ? mysqli_fetch_assoc($result) : null;
    mysqli_stmt_close($stmt);

    return $row && (int)$row['total'] > 0;
}

function databaseSchemaReady($conn): bool
{
    return databaseTableExists($conn, 'users') && databaseTableExists($conn, 'departments');
}

function adminExists($conn): bool
{
    $result = mysqli_query($conn, "SELECT id FROM users WHERE role = 'Admin' LIMIT 1");
    if (!$result) {
        return false;
    }
    $exists = (bool)mysqli_fetch_assoc($result);
    mysqli_free_result($result);
    return $exists;
}

// Database connect হয়, table আছে এবং Admin account আছে - এই তিনটা ঠিক না থাকলে setup.php-তে পাঠায়।
// ঠিক থাকলে connection ($conn) ফেরত দেয়।
function requireReadyDatabase()
{
    $conn = connectDB();
    if (!$conn || !databaseSchemaReady($conn) || !adminExists($conn)) {
        if ($conn) {
            mysqli_close($conn);
        }
        redirectTo('setup.php');
    }
    return $conn;
}

// ---------- Output / security helpers ----------
function h($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCsrfToken($token): bool
{
    return isset($_SESSION['csrf_token'])
        && is_string($token)
        && hash_equals($_SESSION['csrf_token'], $token);
}

function setFlash(string $type, string $message): void
{
    $_SESSION['flash_message'] = [
        'type' => $type === 'success' ? 'success' : 'error',
        'message' => $message
    ];
}

function consumeFlash(): ?array
{
    if (!isset($_SESSION['flash_message'])) {
        return null;
    }
    $message = $_SESSION['flash_message'];
    unset($_SESSION['flash_message']);
    return $message;
}

function redirectTo(string $url): void
{
    header('Location: ' . $url);
    exit();
}

// ---------- Auth ----------
function isAdminLoggedIn(): bool
{
    return isset($_SESSION['auth_user'])
        && is_array($_SESSION['auth_user'])
        && ($_SESSION['auth_user']['role'] ?? '') === 'Admin'
        && (int)($_SESSION['auth_user']['id'] ?? 0) > 0;
}

function requireAdmin(): void
{
    if (!isAdminLoggedIn()) {
        redirectTo('login.php');
    }
}

startAppSession();
