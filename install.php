<?php
// Jalankan SEKALI untuk membuat akun admin, lalu HAPUS file ini.
require 'config.php';
if(is_file(DATA.'/users.json')){ http_response_code(403); exit('Sudah terpasang. Hapus install.php.'); }
$err='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  csrf_check();
  $u=trim($_POST['u']??''); $p=$_POST['p']??'';
  if(!preg_match('/^[A-Za-z0-9_]{3,30}$/',$u)) $err='Username 3-30 karakter (huruf/angka/_).';
  elseif(strlen($p)<10) $err='Password minimal 10 karakter.';
  else{
    jsave('users.json',[$u=>['hash'=>password_hash($p,PASSWORD_DEFAULT),'role'=>'admin']]);
    exit('Admin dibuat. <b>Hapus file install.php</b>, lalu <a href="login.php">login</a>.');
  }
}
?><!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Install</title><link rel="stylesheet" href="style.css"></head><body class="center">
<form class="card" method="post"><h1>Buat Akun Admin</h1>
<?php if($err) echo '<p class="err">'.e($err).'</p>'; ?>
<?=csrf_field()?>
<label>Username</label><input name="u" required>
<label>Password (min 10 karakter)</label><input type="password" name="p" required>
<button>Buat</button></form></body></html>
