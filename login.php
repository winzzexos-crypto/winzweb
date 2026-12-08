<?php
require 'config.php';
if(!empty($_SESSION['user'])){ header('Location: dashboard.php'); exit; }
$err=''; $ip=hash('sha256',$_SERVER['REMOTE_ADDR']??'x');
$users=jload('users.json'); $att=jload('attempts.json');
$a=$att[$ip]??['n'=>0,'t'=>0];
if($a['n']>=MAX_GAGAL && time()-$a['t']<KUNCI_MENIT*60) $err='Terlalu banyak percobaan. Coba lagi nanti.';
elseif($_SERVER['REQUEST_METHOD']==='POST'){
  csrf_check();
  $u=$_POST['username']??''; $p=$_POST['password']??'';
  $hash=$users[$u]['hash']??password_hash('dummy',PASSWORD_DEFAULT); // cegah timing attack
  if(isset($users[$u]) && password_verify($p,$hash)){
    session_regenerate_id(true);
    $_SESSION=['user'=>$u,'role'=>$users[$u]['role'],'last'=>time()];
    unset($att[$ip]); jsave('attempts.json',$att);
    header('Location: dashboard.php'); exit;
  }
  $a['n']=($a['t']&&time()-$a['t']>=KUNCI_MENIT*60)?1:$a['n']+1; $a['t']=time(); $att[$ip]=$a; jsave('attempts.json',$att);
  usleep(500000);
  $err='Username atau password salah.';
}
if(isset($_GET['exp'])) $err='Sesi habis, silakan login lagi.';
$s=settings();
?><!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Login</title><link rel="stylesheet" href="style.css"></head><body class="center">
<form class="card" method="post" autocomplete="off"><h1><?=e($s['judul'])?></h1><p class="muted">Silakan login</p>
<?php if($err) echo '<p class="err">'.e($err).'</p>'; ?>
<?=csrf_field()?>
<label>Username</label><input name="username" required>
<label>Password</label><input type="password" name="password" required>
<button>Masuk</button></form></body></html>
