<?php
// ===== Konfigurasi & fungsi keamanan =====
session_set_cookie_params(['lifetime'=>0,'path'=>'/','httponly'=>true,'samesite'=>'Strict','secure'=>!empty($_SERVER['HTTPS'])]);
session_start();
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: no-referrer');
header("Content-Security-Policy: default-src 'self'; img-src 'self' data:; style-src 'self'; frame-ancestors 'none'");

const DATA = __DIR__.'/data';
const MAX_GAGAL = 5;      // maksimal salah password
const KUNCI_MENIT = 15;   // lama diblokir

function e($s){ return htmlspecialchars((string)$s, ENT_QUOTES|ENT_SUBSTITUTE, 'UTF-8'); }
function jload($f,$d=[]){ $p=DATA.'/'.$f; return is_file($p) ? (json_decode(file_get_contents($p),true) ?: $d) : $d; }
function jsave($f,$a){ file_put_contents(DATA.'/'.$f, json_encode($a, JSON_PRETTY_PRINT), LOCK_EX); }

function csrf(){ if(empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function csrf_field(){ return '<input type="hidden" name="csrf" value="'.csrf().'">'; }
function csrf_check(){ if(!hash_equals($_SESSION['csrf']??'', $_POST['csrf']??'')){ http_response_code(403); exit('Token tidak valid.'); } }

function require_login(){
  if(empty($_SESSION['user'])){ header('Location: login.php'); exit; }
  if(time()-($_SESSION['last']??0) > 1800){ session_destroy(); header('Location: login.php?exp=1'); exit; } // auto logout 30 menit
  $_SESSION['last']=time();
}
function require_admin(){ require_login(); if(($_SESSION['role']??'')!=='admin'){ http_response_code(403); exit('Akses ditolak.'); } }

function settings(){ return jload('settings.json',['judul'=>'Website Saya','sambutan'=>'Selamat datang!','bg'=>'']); }

// Upload aman: cek MIME asli, batasi ukuran, nama diacak
const IMG = ['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp','image/gif'=>'gif'];
const DOK = ['application/pdf'=>'pdf','text/plain'=>'txt','application/zip'=>'zip',
  'application/vnd.openxmlformats-officedocument.wordprocessingml.document'=>'docx',
  'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'=>'xlsx',
  'application/vnd.openxmlformats-officedocument.presentationml.presentation'=>'pptx'];
function simpan_upload($f,$allowed,$dir,$max=5242880){
  if(!isset($f['error']) || $f['error']!==UPLOAD_ERR_OK) return [false,'Upload gagal.'];
  if($f['size']>$max) return [false,'File terlalu besar (maks '.($max/1048576).' MB).'];
  $mime=(new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
  if(!isset($allowed[$mime])) return [false,'Tipe file tidak diizinkan.'];
  if($allowed===IMG && !getimagesize($f['tmp_name'])) return [false,'Bukan gambar valid.'];
  $base=preg_replace('/[^A-Za-z0-9_-]/','_',pathinfo($f['name'],PATHINFO_FILENAME));
  $nama=bin2hex(random_bytes(6)).'_'.substr($base,0,40).'.'.$allowed[$mime];
  if(!move_uploaded_file($f['tmp_name'],$dir.'/'.$nama)) return [false,'Gagal menyimpan.'];
  return [true,$nama];
}
function daftar($dir,$ext=null){ $o=[]; foreach(glob($dir.'/*') as $p){ if(is_file($p)&&basename($p)!=='.htaccess') $o[]=basename($p);} rsort($o); return $o; }
