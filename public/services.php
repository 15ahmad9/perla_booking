<?php require_once __DIR__.'/../includes/functions.php';
$id=(int)($_GET['salon_id']??0);$salon=$id?q('SELECT * FROM salons WHERE id=?',[$id])->fetch():null;
if($id&&!$salon){http_response_code(404);exit('Salon not found');}
$services=q('SELECT s.*,a.name AS salon_name FROM services s JOIN salons a ON a.id=s.salon_id'.($id?' WHERE s.salon_id=?':''),$id?[$id]:[])->fetchAll();
include __DIR__.'/../includes/header.php'; ?>
<section class="container"><h1><?= e($salon['name']??'Available Services') ?></h1><?php if($salon): ?><p><?= e($salon['location']) ?> · <?= e($salon['opening_time']) ?> – <?= e($salon['closing_time']) ?></p><?php endif; include __DIR__.'/../includes/service_cards.php'; ?></section><?php include __DIR__.'/../includes/footer.php'; ?>
