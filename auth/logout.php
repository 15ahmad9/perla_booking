<?php require_once __DIR__ . '/../includes/functions.php';
if (post()) {
    $_SESSION = [];
    session_destroy();
}
go('public/index.php');
