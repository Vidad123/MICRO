<?php
// scripts/create_admin.php
// Usage (CLI): php scripts/create_admin.php "Admin Name" admin@example.com "StrongPass123!"
// Or open in browser. This version will try multiple candidate paths to find includes/db.php.

function try_require_db() {
    $candidates = [];

    // current script directory
    $dir = __DIR__;

    // common relative candidates from scripts/ location
    $candidates[] = $dir . '/..' . '/includes/db.php';
    $candidates[] = $dir . '/../../' . 'includes/db.php';
    $candidates[] = $dir . '/../microfinance-main/includes/db.php';
    $candidates[] = $dir . '/../../microfinance-main/includes/db.php';

    // If running through webserver, try document root
    if (!empty($_SERVER['DOCUMENT_ROOT'])) {
        $candidates[] = rtrim($_SERVER['DOCUMENT_ROOT'], DIRECTORY_SEPARATOR) . '/microfinance-main/includes/db.php';
        $candidates[] = rtrim($_SERVER['DOCUMENT_ROOT'], DIRECTORY_SEPARATOR) . '/includes/db.php';
    }

    // Also add absolute lookups if repo placed directly under htdocs with different name
    $candidates[] = realpath($dir . '/../../../includes/db.php') ?: ($dir . '/../../../includes/db.php');

    foreach ($candidates as $path) {
        $real = realpath($path);
        if ($real && is_file($real)) {
            require_once $real;
            return $real;
        }
        // also try the path as-is if realpath fails (Windows path quirks)
        if (is_file($path)) {
            require_once $path;
            return $path;
        }
    }

    // Not found: throw and return candidates tested for debugging
    throw new RuntimeException('includes/db.php not found. Tried: ' . implode(', ', $candidates));
}

// create admin logic (same as before)
function create_admin($name, $email, $password) {
    // Make sure DB helper loaded
    if (!class_exists('DB')) {
        throw new RuntimeException('DB helper not loaded. Ensure includes/db.php was required.');
    }

    if (empty($email) || empty($password) || empty($name)) {
        throw new RuntimeException('Name, email and password are required.');
    }
    $exists = DB::fetch("SELECT id FROM users WHERE email = :email LIMIT 1", ['email' => $email]);
    if ($exists) {
        throw new RuntimeException('User with that email already exists.');
    }
    $hash = password_hash($password, PASSWORD_DEFAULT);
    DB::query("INSERT INTO users (name, email, password_hash, role) VALUES (:name, :email, :hash, 'admin')",
        ['name' => $name, 'email' => $email, 'hash' => $hash]);
    return DB::getConnection()->lastInsertId();
}

// Main bootstrap — attempt to require db.php
try {
    $loadedPath = try_require_db();
} catch (Exception $e) {
    // Helpful diagnostic output for CLI and browser
    $msg = "Cannot locate includes/db.php. Error: " . $e->getMessage() . "\n\n";
    $msg .= "Working directory: " . realpath(__DIR__) . "\n";
    if (!empty($_SERVER['DOCUMENT_ROOT'])) {
        $msg .= "Document root: " . $_SERVER['DOCUMENT_ROOT'] . "\n";
    }
    $msg .= "Please ensure includes/db.php exists and adjust the path or move this script.\n";
    if (PHP_SAPI === 'cli') {
        fwrite(STDERR, $msg);
    } else {
        echo "<pre>" . htmlspecialchars($msg) . "</pre>";
    }
    exit(1);
}

// If we reach this point includes/db.php was required successfully
if (php_sapi_name() === 'cli') {
    $name = $argv[1] ?? 'Administrator';
    $email = $argv[2] ?? null;
    $password = $argv[3] ?? null;
    try {
        $id = create_admin($name, $email, $password);
        echo "Created admin user id={$id}, email={$email}\n";
    } catch (Exception $e) {
        fwrite(STDERR, "Error: " . $e->getMessage() . "\n");
        exit(1);
    }
    exit(0);
}

// Browser form fallback
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $id = create_admin($_POST['name'] ?? '', $_POST['email'] ?? '', $_POST['password'] ?? '');
        echo "Created admin id={$id}. <a href=\"/microfinance-main/login.php\">Go to login</a>";
    } catch (Exception $e) {
        echo "Error: " . htmlspecialchars($e->getMessage());
    }
    exit;
}

// Show simple form if requested via browser
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Create Admin</title></head>
<body>
<h1>Create Admin</h1>
<p>DB helper loaded from: <?php echo htmlspecialchars($loadedPath); ?></p>
<form method="post">
  <label>Name: <input name="name" value="Administrator"></label><br>
  <label>Email: <input name="email" value="admin@localhost"></label><br>
  <label>Password: <input name="password" value="ChangeMe!"></label><br>
  <button type="submit">Create</button>
</form>
</body>
</html>