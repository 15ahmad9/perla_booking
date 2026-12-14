<?php
require_once __DIR__.'/../includes/functions.php';
$error='';
$redirect=$_GET['redirect'] ?? '';
if(post()){
 $u=q('SELECT * FROM users WHERE email=?',[trim($_POST['email'] ?? '')])->fetch();
 if($u && password_verify($_POST['password'] ?? '',$u['password'])){
  session_regenerate_id(true); $_SESSION=['user_id'=>(int)$u['id'],'name'=>$u['name'],'role'=>$u['role']];
  if($u['role']==='customer' && str_starts_with($redirect,BASE_URL.'/public/') && !preg_match('/[\r\n\\\\]/',$redirect)){header('Location: '.$redirect);exit;}
  go(match($u['role']){'admin'=>'admin/admin_dashboard.php','provider'=>'provider/provider_dashboard.php',default=>'public/account.php'});
 } $error='Invalid email or password.';
}
include __DIR__.'/../includes/header.php';
?><section class="container narrow"><h1>Welcome back</h1><p>Sign in to your Perla account.</p><p class="error"><?= e($error) ?></p><form method="post"><?= token() ?><label>Email<input type="email" name="email" required></label><label>Password<input type="password" name="password" required></label><button class="btn-custom">Sign in</button></form><p>New to Perla? <a href="register.php">Create an account</a></p></section><?php include __DIR__.'/../includes/footer.php'; ?>
