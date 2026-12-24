<?php
require_once __DIR__ . '/../config/db.php';
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
function e($v): string
{
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}
function url($p): string
{
    return BASE_URL . '/' . $p;
}
function go($p): never
{
    header('Location: ' . url($p));
    exit;
}
function role(): string
{
    return $_SESSION['role'] ?? '';
}
function uid(): int
{
    return (int)($_SESSION['user_id'] ?? 0);
}
function require_role(string ...$roles): void
{
    if (!uid()) go('auth/login.php?redirect=' . rawurlencode($_SERVER['REQUEST_URI'] ?? ''));
    if (!in_array(role(), $roles, true)) {
        http_response_code(403);
        exit('Access denied');
    }
}
function csrf(): string
{
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}
function token(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf()) . '">';
}
function post(): bool
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') return false;
    if (!hash_equals(csrf(), $_POST['csrf'] ?? '')) {
        http_response_code(403);
        exit('Invalid request');
    }
    return true;
}
function q($sql, $args = []): PDOStatement
{
    global $pdo;
    $s = $pdo->prepare($sql);
    $s->execute($args);
    return $s;
}
function booking_save(int $customer, int $service, string $date, string $time, string $status = 'pending', int $id = 0): void
{
    global $pdo;
    if (!in_array($status, ['pending', 'confirmed', 'completed', 'cancelled'], true)) throw new RuntimeException('Invalid status.');
    $dt = DateTimeImmutable::createFromFormat('!Y-m-d H:i', $date . ' ' . $time);
    if (!$dt || $dt->format('Y-m-d H:i') !== $date . ' ' . $time) throw new RuntimeException('Invalid appointment date or time.');
    $pdo->beginTransaction();
    try {
        // Lock the customer to serialize all booking writes for that customer.
        if (!q("SELECT id FROM users WHERE id=? AND role='customer' FOR UPDATE", [$customer])->fetch()) throw new RuntimeException('Invalid customer.');
        $s = q('SELECT s.*,a.opening_time,a.closing_time FROM services s JOIN salons a ON a.id=s.salon_id WHERE s.id=?', [$service])->fetch();
        if (!$s || (role() === 'provider' && (int)$s['provider_id'] !== uid())) throw new RuntimeException('Invalid service.');
        if (role() === 'customer' && $customer !== uid()) throw new RuntimeException('Invalid customer.');
        if ($id) {
            $old = q('SELECT b.*,s.provider_id FROM bookings b JOIN services s ON s.id=b.service_id WHERE b.id=? FOR UPDATE', [$id])->fetch();
            if (!$old || (int)$old['user_id'] !== $customer || (role() === 'provider' && (int)$old['provider_id'] !== uid())) throw new RuntimeException('Invalid booking.');
        }
        $end = $dt->modify('+' . (int)$s['duration_minutes'] . ' minutes');
        if (in_array($status, ['pending', 'confirmed'], true)) {
            if ($dt <= new DateTimeImmutable() || $dt->format('H:i:s') < $s['opening_time'] || $end->format('Y-m-d') !== $date || $end->format('H:i:s') > $s['closing_time']) throw new RuntimeException('Choose a future appointment within opening hours.');
            $conflict = q("SELECT b.id FROM bookings b JOIN services t ON t.id=b.service_id WHERE b.user_id=? AND t.salon_id=? AND b.booking_date=? AND b.status IN ('pending','confirmed') AND b.id<>? AND b.booking_time < ? AND ADDTIME(b.booking_time,SEC_TO_TIME(b.duration_minutes*60)) > ? LIMIT 1", [$customer, $s['salon_id'], $date, $id, $end->format('H:i:s'), $time . ':00'])->fetch();
            if ($conflict) throw new RuntimeException('You already have an overlapping appointment at this salon.');
        }
        if ($id) q('UPDATE bookings SET service_id=?,booking_date=?,booking_time=?,duration_minutes=?,status=? WHERE id=?', [$service, $date, $time, $s['duration_minutes'], $status, $id]);
        else q('INSERT INTO bookings(user_id,service_id,booking_date,booking_time,duration_minutes,status) VALUES(?,?,?,?,?,?)', [$customer, $service, $date, $time, $s['duration_minutes'], $status]);
        $pdo->commit();
    } catch (Throwable $ex) {
        $pdo->rollBack();
        throw $ex;
    }
}
