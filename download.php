<?php
require 'config.php'; require_login();
$f=basename($_GET['f']??''); $p=DATA.'/files/'.$f;
if($f===''||!is_file($p)){ http_response_code(404); exit('Tidak ditemukan.'); }
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="'.preg_replace('/^[0-9a-f]{12}_/','',$f).'"');
header('Content-Length: '.filesize($p));
readfile($p);
