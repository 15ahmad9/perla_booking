<?php require_once __DIR__.'/../includes/functions.php';require_role('customer');
$id=(int)($_GET['service_id']??0);$s=q('SELECT s.*,a.name AS salon_name FROM services s JOIN salons a ON a.id=s.salon_id WHERE s.id=?',[$id])->fetch();
if(!$s){http_response_code(404);exit('Service not found');}$error='';
if(post()){try{booking_save(uid(),$id,$_POST['booking_date']??'',$_POST['booking_time']??'');go('public/account.php?booked=1');}catch(RuntimeException $ex){$error=$ex instanceof PDOException?'Could not save appointment.':$ex->getMessage();}}
include __DIR__.'/../includes/header.php'; ?>
<section class="container narrow"><h1>Book <?= e($s['name']) ?></h1><p><?= e($s['salon_name']) ?> · JD <?= e($s['price']) ?> · <?= e($s['duration_minutes']) ?> min</p><p class="error"><?= e($error) ?></p><form method="post"><?= token() ?><label>Date<input type="date" name="booking_date" min="<?= date('Y-m-d') ?>" required></label><label>Time<input type="time" name="booking_time" required></label><button class="btn-custom">Confirm Booking</button></form></section><?php include __DIR__.'/../includes/footer.php'; ?>
