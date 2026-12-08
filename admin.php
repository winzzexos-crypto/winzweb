<?php
require 'config.php'; require_admin();
@mkdir(__DIR__.'/uploads/galeri',0755,true);
$msg=''; $s=settings();
if($_SERVER['REQUEST_METHOD']==='POST'){
  csrf_check(); $act=$_POST['act']??'';
  if($act==='teks'){
    $s['judul']=mb_substr(trim($_POST['judul']??''),0,60)?:'Website Saya';
    $s['sambutan']=mb_substr(trim($_POST['sambutan']??''),0,300);
    jsave('settings.json',$s); $msg='Tampilan disimpan.';
  }elseif($act==='bg'){
    [$ok,$r]=simpan_upload($_FILES['file']??[],IMG,__DIR__.'/uploads');
    if($ok){ if($s['bg']) @unlink(__DIR__.'/uploads/'.basename($s['bg'])); $s['bg']=$r; jsave('settings.json',$s); $msg='Background diganti.'; } else $msg=$r;
  }elseif($act==='foto'){
    [$ok,$r]=simpan_upload($_FILES['file']??[],IMG,__DIR__.'/uploads/galeri'); $msg=$ok?'Foto diupload.':$r;
  }elseif($act==='dok'){
    [$ok,$r]=simpan_upload($_FILES['file']??[],DOK,DATA.'/files',10485760); $msg=$ok?'Dokumen diupload.':$r;
  }elseif($act==='hapus'){
    $t=($_POST['tipe']??'')==='foto'?__DIR__.'/uploads/galeri/':DATA.'/files/'; $p=$t.basename($_POST['nama']??'');
    if(is_file($p)){ unlink($p); $msg='Dihapus.'; }
  }
}
$imgs=daftar(__DIR__.'/uploads/galeri'); $docs=daftar(DATA.'/files');
function up($act,$label,$accept){ echo '<form class="card" method="post" enctype="multipart/form-data">'.csrf_field().'<input type="hidden" name="act" value="'.$act.'"><label>'.$label.'</label><input type="file" name="file" accept="'.$accept.'" required><button>Upload</button></form>'; }
function del($tipe,$nama){ return '<form method="post" class="inline">'.csrf_field().'<input type="hidden" name="act" value="hapus"><input type="hidden" name="tipe" value="'.$tipe.'"><input type="hidden" name="nama" value="'.e($nama).'"><button class="del">Hapus</button></form>'; }
?><!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Admin</title><link rel="stylesheet" href="style.css"></head>
<body>
<nav><b>Panel Admin</b><span><a href="dashboard.php">Dashboard</a> · <a href="logout.php">Keluar</a></span></nav>
<main>
<?php if($msg) echo '<p class="ok">'.e($msg).'</p>'; ?>
<h2>Teks Tampilan</h2>
<form class="card" method="post"><?=csrf_field()?><input type="hidden" name="act" value="teks">
<label>Judul situs</label><input name="judul" value="<?=e($s['judul'])?>">
<label>Teks sambutan</label><textarea name="sambutan" rows="3"><?=e($s['sambutan'])?></textarea><button>Simpan</button></form>
<h2>Upload</h2>
<div class="stats"><?php up('bg','Background dashboard (gambar)','image/*'); up('foto','Foto galeri','image/*'); up('dok','Dokumen (pdf/docx/xlsx/pptx/zip/txt)','.pdf,.docx,.xlsx,.pptx,.zip,.txt'); ?></div>
<h2>Kelola Foto</h2>
<div class="grid"><?php foreach($imgs as $i) echo '<div><img src="uploads/galeri/'.e($i).'" alt="">'.del('foto',$i).'</div>'; ?></div>
<h2>Kelola Dokumen</h2>
<ul class="list"><?php foreach($docs as $d) echo '<li>'.e(preg_replace('/^[0-9a-f]{12}_/','',$d)).' '.del('dok',$d).'</li>'; ?></ul>
</main></body></html>
