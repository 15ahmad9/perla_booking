<?php
require_once __DIR__.'/../includes/functions.php';
$error='';
if(post()){
 $f=trim($_POST['first_name']??'');$l=trim($_POST['last_name']??'');$email=trim($_POST['email']??'');$pw=$_POST['password']??'';
 $birth=$_POST['birth_date']??'';$phone=trim($_POST['phone']??'');$city=trim($_POST['city']??'');
 $d=DateTimeImmutable::createFromFormat('!Y-m-d',$birth);
 if(!$f||!$l||!$phone||!$city||!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($pw)<8||!$d||$d->format('Y-m-d')!==$birth||$d>new DateTimeImmutable()) $error='Please enter valid details and a password of at least 8 characters.';
 else if(q('SELECT id FROM users WHERE email=?',[$email])->fetch()) $error='Email already registered.';
 else {try{q("INSERT INTO users(name,first_name,last_name,email,password,phone,birth_date,city,role) VALUES(?,?,?,?,?,?,?,?,'customer')",[$f.' '.$l,$f,$l,$email,password_hash($pw,PASSWORD_DEFAULT),$phone,$birth,$city]);go('auth/login.php?registered=1');}catch(PDOException $ex){$error='Registration could not be completed.';}}
}
include __DIR__.'/../includes/header.php';
?><section class="container narrow"><h1>Create your account</h1><p class="error"><?= e($error) ?></p><form method="post"><?= token() ?><?php foreach(['first_name'=>'First name','last_name'=>'Last name','email'=>'Email','password'=>'Password','phone'=>'Phone number','birth_date'=>'Date of birth','city'=>'City'] as $k=>$label): ?><label><?= $label ?><input name="<?= $k ?>" type="<?= ['email'=>'email','password'=>'password','birth_date'=>'date','phone'=>'tel'][$k]??'text' ?>" required value="<?= $k==='password'?'':e($_POST[$k]??'') ?>"></label><?php endforeach; ?><button class="btn-custom">Register</button></form></section><?php include __DIR__.'/../includes/footer.php'; ?>
