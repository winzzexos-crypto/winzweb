<?php
require 'config.php'; require_login();
$s=settings(); $imgs=daftar(__DIR__.'/uploads/galeri'); $docs=daftar(DATA.'/files');
$bg=$s['bg']?'style="background-image:url(uploads/'.e($s['bg']).')"':'';
?><!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Dashboard</title><link rel="stylesheet" href="style.css"></head>
<body>
<nav><b><?=e($s['judul'])?></b><span><?=e($_SESSION['user'])?>
<?php if($_SESSION['role']==='admin') echo ' · <a href="admin.php">Admin</a>'; ?> · <a href="logout.php">Keluar</a></span></nav>
<header class="hero" <?=$bg?>><div><h1>Halo, <?=e($_SESSION['user'])?> 👋</h1><p><?=e($s['sambutan'])?></p></div></header>
<main>
<div class="stats"><div class="card"><h2><?=count($imgs)?></h2><p>Foto</p></div><div class="card"><h2><?=count($docs)?></h2><p>Dokumen</p></div><div class="card"><h2><?=date('d M Y')?></h2><p>Hari ini</p></div></div>
<h2>Galeri</h2>
<div class="grid"><?php foreach($imgs as $i) echo '<img src="uploads/galeri/'.e($i).'" alt="">'; if(!$imgs) echo '<p class="muted">Belum ada foto.</p>'; ?></div>
<h2>Dokumen</h2>
<ul class="list"><?php foreach($docs as $d) echo '<li><a href="download.php?f='.urlencode($d).'">'.e(preg_replace('/^[0-9a-f]{12}_/','',$d)).'</a></li>'; if(!$docs) echo '<li class="muted">Belum ada dokumen.</li>'; ?></ul>
</main></body></html>
