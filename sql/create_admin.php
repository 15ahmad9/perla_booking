<?php
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit;
}
require __DIR__ . '/../config/db.php';
if ($argc !== 3 || !filter_var($argv[1], FILTER_VALIDATE_EMAIL) || strlen($argv[2]) < 8) {
    exit("Usage: php sql/create_admin.php EMAIL PASSWORD (min 8 characters)\n");
}
$stmt = $pdo->prepare("INSERT INTO users(name,first_name,last_name,email,password,role) VALUES ('Perla Admin','Perla','Admin',?,?,'admin')");
$stmt->execute([$argv[1], password_hash($argv[2], PASSWORD_DEFAULT)]);
echo "Administrator created.\n";
