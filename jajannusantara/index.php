<?php
require 'config.php';
const KAT=['Pedas','Asinan Pedas','Asam-Segar','Hangat Berempah','Asam-Manis-Pedas','Krispi/Renyah','Lumer/Meleleh','Kenyal/Aci','Dingin/Menyegarkan','Berkuah','Gorengan','Kukus/Panggang','Gurih','Manis','Kue Basah','Kue Kering'];
const KATD=['Pedas'=>'Level pedas yang bikin nagih','Asinan Pedas'=>'Berempah • Balado • Geprek','Asam-Segar'=>'Asam yang menyegarkan','Hangat Berempah'=>'Rempah yang menghangatkan badan','Asam-Manis-Pedas'=>'Nano-nano • Rujak','Krispi/Renyah'=>'Garing dan renyah','Lumer/Meleleh'=>'Lembut dan meleleh di mulut','Kenyal/Aci'=>'Kenyal khas olahan aci','Dingin/Menyegarkan'=>'Segar diminum dingin','Berkuah'=>'Hangat dan berkuah','Gorengan'=>'Gorengan favorit','Kukus/Panggang'=>'Dikukus atau dipanggang'];
const PAYG=['QRIS'=>['QRIS'],'Transfer Bank (Virtual Account)'=>['BCA Virtual Account','BNI Virtual Account','BRI Virtual Account','Mandiri Virtual Account'],'E-Wallet'=>['GoPay','OVO','DANA','ShopeePay'],'Bayar di Tempat'=>['COD (Bayar di Tempat)']];
const KURIR=['JNE Reguler','J&T Express','SiCepat REG','AnterAja'];
const VC=['JAJAN10'=>50000,'ONGKIR0'=>75000,'NUSANTARA15'=>100000];
const S_BAYAR='Menunggu Pembayaran';
const GROSIR=0.85, MIN_B2B=300000;
const ROLES=['beranda'=>0,'produk'=>0,'detail'=>0,'tentang'=>0,'kontak'=>0,'masuk'=>0,'daftar'=>0,
 'keranjang'=>['pembeli'],'checkout'=>['pembeli'],'bayar'=>['pembeli'],'pesanan'=>['pembeli'],'profil'=>['pembeli','admin'],
 'dash'=>['admin'],'kelolaproduk'=>['admin'],'editproduk'=>['admin'],'kelolapesanan'=>['admin'],'pengguna'=>['admin']];
const PSQL='SELECT p.*,(SELECT COUNT(*) FROM variants v WHERE v.product_id=p.id) nvar,(SELECT COALESCE(AVG(r.rating),0) FROM reviews r WHERE r.product_id=p.id) rate,(SELECT COUNT(*) FROM reviews r WHERE r.product_id=p.id) nrev FROM products p';

function pic($p){return $p['foto']?'<img src="uploads/'.e($p['foto']).'" alt="">':e($p['emoji']);}
function th($p){return $p['foto']?'<img class="th" src="uploads/'.e($p['foto']).'" alt="">':'<span class="th">'.e($p['emoji']).'</span>';}
function isb(){$u=me();return $u&&($u['tipe_akun']??'')==='bisnis';}
function bp($h){return isb()?(int)round($h*GROSIR):(int)$h;}
function sl($s){return str_replace(' ','',$s);}
function stars($r){$n=(int)round($r);return '<span class="star">'.str_repeat('★',$n).str_repeat('☆',5-$n).'</span>';}
function mask($n){$w=explode(' ',trim($n))[0];return strtolower(substr($w,0,1)).str_repeat('*',max(1,strlen($w)-2)).strtolower(substr($w,-1));}
function ptype($m){if($m==='QRIS')return 'qris';if(strpos($m,'Virtual')!==false)return 'va';if(strpos($m,'COD')===0)return 'cod';return 'ew';}
function vaNum($m){$p=['BCA'=>'39','BNI'=>'8810','BRI'=>'88','Mandiri'=>'89'][explode(' ',$m)[0]]??'88';return $p.str_pad((string)random_int(0,9999999999),10,'0',STR_PAD_LEFT);}
function logo($oid,$ket){q('INSERT INTO order_log(order_id,ket) VALUES(?,?)',[$oid,$ket]);}
function restock($oid){foreach(q('SELECT * FROM order_items WHERE order_id=?',[$oid])->fetchAll() as $i){if($i['variant_id'])q('UPDATE variants SET stok=stok+? WHERE id=?',[$i['qty'],$i['variant_id']]);q('UPDATE products SET stok=stok+?,terjual=GREATEST(terjual-?,0) WHERE id=?',[$i['qty'],$i['qty'],$i['product_id']]);}}
function cancelOrder($oid,$ket){q("UPDATE orders SET status='Dibatalkan' WHERE id=?",[$oid]);restock($oid);logo($oid,$ket);}
function expire(){foreach(q("SELECT id FROM orders WHERE status=? AND created_at < NOW() - INTERVAL 1 DAY",[S_BAYAR])->fetchAll() as $o)cancelOrder($o['id'],'Pesanan dibatalkan otomatis karena melewati batas waktu pembayaran');}
function qr($seed){mt_srand(crc32($seed));$n=25;$s=8;$o='<svg viewBox="0 0 '.($n*$s).' '.($n*$s).'" width="220" height="220" xmlns="http://www.w3.org/2000/svg"><rect width="100%" height="100%" fill="#fff"/>';
 for($y=0;$y<$n;$y++)for($x=0;$x<$n;$x++){if(($x<8&&$y<8)||($x>16&&$y<8)||($x<8&&$y>16))continue;if(mt_rand(0,99)<48)$o.='<rect x="'.($x*$s).'" y="'.($y*$s).'" width="'.$s.'" height="'.$s.'" fill="#000"/>';}
 foreach([[0,0],[17,0],[0,17]] as $c){$X=$c[0]*$s;$Y=$c[1]*$s;$o.='<rect x="'.$X.'" y="'.$Y.'" width="'.(7*$s).'" height="'.(7*$s).'" fill="#000"/><rect x="'.($X+$s).'" y="'.($Y+$s).'" width="'.(5*$s).'" height="'.(5*$s).'" fill="#fff"/><rect x="'.($X+2*$s).'" y="'.($Y+2*$s).'" width="'.(3*$s).'" height="'.(3*$s).'" fill="#000"/>';}
 mt_srand();return $o.'</svg>';}
function upload($f){if(empty($f['name'])||$f['error']!==0)return null;
 if($f['size']>2*1024*1024){flash('Ukuran foto maksimal 2 MB.');return false;}
 $i=@getimagesize($f['tmp_name']);$ext=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp','image/gif'=>'gif'][$i['mime']??'']??null;
 if(!$ext){flash('File harus berupa gambar JPG, PNG, WEBP, atau GIF.');return false;}
 $n=bin2hex(random_bytes(8)).'.'.$ext;if(!is_dir('uploads'))mkdir('uploads',0777,true);move_uploaded_file($f['tmp_name'],'uploads/'.$n);return $n;}
function parseVar($t){$vs=[];foreach(preg_split('/\r?\n/',$t) as $ln){$x=array_map('trim',explode('|',$ln));if(count($x)>=3&&$x[0]!==''&&(int)$x[1]>=500)$vs[]=[$x[0],(int)$x[1],max(0,(int)$x[2])];}return $vs;}
function delFoto($n){if($n&&is_file('uploads/'.$n))@unlink('uploads/'.$n);}
function cartRows($uid){$R=q('SELECT c.id cid,c.qty,c.variant_id vid,p.*,v.nama varian,COALESCE(v.harga,p.harga) hrg,COALESCE(v.stok,p.stok) stk FROM cart c JOIN products p ON p.id=c.product_id LEFT JOIN variants v ON v.id=c.variant_id WHERE c.user_id=? ORDER BY c.id',[$uid])->fetchAll();foreach($R as $k=>$r)$R[$k]['hrg']=bp($r['hrg']);return $R;}
function capCart($uid){q('UPDATE cart c JOIN products p ON p.id=c.product_id LEFT JOIN variants v ON v.id=c.variant_id SET c.qty=LEAST(c.qty,COALESCE(v.stok,p.stok)) WHERE c.user_id=?',[$uid]);q('DELETE FROM cart WHERE user_id=? AND qty<=0',[$uid]);}
function calc($uid){$rows=cartRows($uid);$g=[];$sub=0;
 foreach($rows as $r){$s=$r['seller_id'];$g[$s]['it'][]=$r;$g[$s]['sub']=($g[$s]['sub']??0)+$r['hrg']*$r['qty'];$sub+=$r['hrg']*$r['qty'];}
 $vc=$_SESSION['vc']??null;$d=0;
 if($vc&&isset(VC[$vc])&&$sub>=VC[$vc]){if($vc==='JAJAN10')$d=(int)round($sub*.1);if($vc==='NUSANTARA15')$d=15000;}else $vc=null;
 $ong=0;foreach($g as $k=>$x){$g[$k]['o']=($x['sub']>=100000||$vc==='ONGKIR0')?0:15000;$g[$k]['d']=$sub?(int)round($d*$x['sub']/$sub):0;$ong+=$g[$k]['o'];}
 return['g'=>$g,'sub'=>$sub,'d'=>$d,'o'=>$ong,'t'=>$sub-$d+$ong,'vc'=>$vc,'n'=>count($rows)];}

function act($a){
 if(($_POST['t']??'')!==($_SESSION['t']??'x')){flash('Sesi tidak valid, coba lagi.');go('beranda');}
 switch($a){
 case 'login':
  $u=q('SELECT * FROM users WHERE email=?',[strtolower(trim($_POST['email']??''))])->fetch();
  if(!$u||!password_verify($_POST['password']??'',$u['password'])){flash('Email atau kata sandi salah.');go('masuk');}
  session_regenerate_id(true);$_SESSION['uid']=$u['id'];$b=$_SESSION['back']??null;unset($_SESSION['back']);flash('Selamat datang, '.$u['nama'].'!');
  if($b){header('Location: '.$b);exit;}go($u['role']==='pembeli'?'beranda':'dash');
 case 'register':
  $em=strtolower(trim($_POST['email']));$role='pembeli';
  if(strlen($_POST['password'])<6){flash('Kata sandi minimal 6 karakter.');go('daftar');}
  if(q('SELECT id FROM users WHERE email=?',[$em])->fetch()){flash('Email sudah terdaftar.');go('daftar');}
  $nm=trim($_POST['nama']);$tp=($_POST['tipe']??'')==='bisnis'?'bisnis':'konsumen';$us=trim($_POST['usaha']??'');
  if($tp==='bisnis'&&$us===''){flash('Isi nama usaha untuk akun bisnis.');go('daftar');}
  q('INSERT INTO users(nama,email,password,role,tipe_akun,nama_usaha) VALUES(?,?,?,?,?,?)',[$nm,$em,password_hash($_POST['password'],PASSWORD_DEFAULT),'pembeli',$tp,$tp==='bisnis'?$us:null]);
  session_regenerate_id(true);$_SESSION['uid']=db()->lastInsertId();flash('Akun berhasil dibuat.');go('beranda');
 case 'logout':session_destroy();session_start();flash('Kamu sudah keluar.');go('beranda');
 case 'kontak':flash('Pesan terkirim. Terima kasih!');go('kontak');
 case 'cart_add':
  $u=me();$id=(int)$_POST['id'];$vid=(int)($_POST['vid']??0);$qty=max(1,min(99,(int)($_POST['qty']??1)));
  if(!$u){$_SESSION['back']='index.php?p=detail&id='.$id;flash('Silakan masuk dulu untuk berbelanja.');go('masuk');}
  if($u['role']!=='pembeli'){flash('Hanya akun pembeli yang bisa berbelanja.');go('detail&id='.$id);}
  if((int)q('SELECT COUNT(*) FROM variants WHERE product_id=?',[$id])->fetchColumn()){
   $v=q('SELECT * FROM variants WHERE id=? AND product_id=?',[$vid,$id])->fetch();if(!$v||$v['stok']<1){flash('Pilih varian yang tersedia.');go('detail&id='.$id);}}else $vid=0;
  q('INSERT INTO cart(user_id,product_id,variant_id,qty) VALUES(?,?,?,?) ON DUPLICATE KEY UPDATE qty=qty+?',[$u['id'],$id,$vid,$qty,$qty]);capCart($u['id']);
  if(!empty($_POST['buy']))go('keranjang');flash('Ditambahkan ke keranjang.');go('detail&id='.$id);
 case 'cart_qty':
  $u=need(['pembeli']);q('UPDATE cart SET qty=qty+? WHERE user_id=? AND id=?',[(int)$_POST['d'],$u['id'],(int)$_POST['id']]);capCart($u['id']);go('keranjang');
 case 'voucher':
  $u=need(['pembeli']);$k=strtoupper(trim($_POST['kode']));$s=calc($u['id'])['sub'];
  if(!isset(VC[$k])){unset($_SESSION['vc']);flash('Kode voucher tidak valid.');}
  elseif($s<VC[$k]){unset($_SESSION['vc']);flash('Minimal belanja '.rp(VC[$k]).' untuk voucher ini.');}
  else{$_SESSION['vc']=$k;flash('Voucher '.$k.' dipakai.');}go('checkout');
 case 'order':
  $u=need(['pembeli']);$c=calc($u['id']);if(!$c['n']){go('keranjang');}
  if($u['tipe_akun']==='bisnis'&&$c['sub']<MIN_B2B){flash('Minimal belanja akun bisnis (B2B) adalah '.rp(MIN_B2B).'.');go('checkout');}
  $by=$_POST['bayar']??'';if(!in_array($by,array_merge(...array_values(PAYG)),true)){flash('Pilih metode pembayaran.');go('checkout');}
  $kr=in_array($_POST['kurir'],KURIR,true)?$_POST['kurir']:KURIR[0];$cod=ptype($by)==='cod';$hp=trim($_POST['hp']);
  $pdo=db();$pdo->beginTransaction();$first=null;
  try{foreach($c['g'] as $sid=>$x){
    $kode='JN'.date('ymd').random_int(1000,9999);$va=ptype($by)==='va'?vaNum($by):(ptype($by)==='ew'?$hp:null);
    q('INSERT INTO orders(kode,user_id,seller_id,total,ongkir,diskon,status,pay_status,kurir,bayar,va,penerima,alamat,hp,jenis,usaha) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)',[$kode,$u['id'],$sid,$x['sub']-$x['d']+$x['o'],$x['o'],$x['d'],$cod?'Dikemas':S_BAYAR,$cod?'COD':'Belum Dibayar',$kr,$by,$va,trim($_POST['penerima']),trim($_POST['alamat']),$hp,$u['tipe_akun']==='bisnis'?'B2B':'B2C',$u['nama_usaha']]);
    $oid=$pdo->lastInsertId();
    foreach($x['it'] as $i){
     if($i['vid']){$r=q('UPDATE variants SET stok=stok-? WHERE id=? AND stok>=?',[$i['qty'],$i['vid'],$i['qty']]);if($r->rowCount()===0)throw new Exception('Stok '.$i['nama'].' ('.$i['varian'].') tidak cukup.');q('UPDATE products SET stok=GREATEST(stok-?,0),terjual=terjual+? WHERE id=?',[$i['qty'],$i['qty'],$i['id']]);}
     else{$r=q('UPDATE products SET stok=stok-?,terjual=terjual+? WHERE id=? AND stok>=?',[$i['qty'],$i['qty'],$i['id'],$i['qty']]);if($r->rowCount()===0)throw new Exception('Stok '.$i['nama'].' tidak cukup.');}
     q('INSERT INTO order_items(order_id,product_id,variant_id,nama,varian,harga,qty) VALUES(?,?,?,?,?,?,?)',[$oid,$i['id'],$i['vid'],$i['nama'],$i['varian'],$i['hrg'],$i['qty']]);}
    logo($oid,'Pesanan dibuat');
    if($cod)logo($oid,'Pesanan dikonfirmasi, toko sedang mengemas pesanan');else{logo($oid,'Menunggu pembayaran via '.$by.' sebelum '.date('d/m/Y H:i',time()+86400));if(!$first)$first=$oid;}}
   q('DELETE FROM cart WHERE user_id=?',[$u['id']]);q('UPDATE users SET alamat=?,hp=? WHERE id=?',[trim($_POST['alamat']),$hp,$u['id']]);
   $pdo->commit();unset($_SESSION['vc']);flash('Pesanan berhasil dibuat!');go($first?'bayar&id='.$first:'pesanan');
  }catch(Exception $ex){$pdo->rollBack();flash($ex->getMessage());go('keranjang');}
 case 'pay':
  $u=need(['pembeli']);$o=q('SELECT * FROM orders WHERE id=? AND user_id=?',[(int)$_POST['id'],$u['id']])->fetch();
  if($o&&$o['status']===S_BAYAR){q("UPDATE orders SET status='Dikemas',pay_status='Dibayar',paid_at=NOW() WHERE id=?",[$o['id']]);logo($o['id'],'Pembayaran diterima via '.$o['bayar']);logo($o['id'],'Toko sedang mengemas pesanan');flash('Pembayaran berhasil! Pesanan akan segera dikemas toko.');}
  go('pesanan');
 case 'cancel':
  $u=need(['pembeli']);$o=q('SELECT * FROM orders WHERE id=? AND user_id=?',[(int)$_POST['id'],$u['id']])->fetch();
  if($o&&$o['status']===S_BAYAR){cancelOrder($o['id'],'Pesanan dibatalkan oleh pembeli');flash('Pesanan dibatalkan.');}go('pesanan');
 case 'status':
  $u=need(['pembeli','admin']);$o=q('SELECT * FROM orders WHERE id=?',[(int)$_POST['id']])->fetch();
  if($o&&$u['role']==='admin'&&$o['status']==='Dikemas'){
   $resi=substr(preg_replace('/[^A-Z]/','',strtoupper($o['kurir'])),0,3).str_pad((string)random_int(0,999999999999),12,'0',STR_PAD_LEFT);
   q("UPDATE orders SET status='Dikirim',resi=? WHERE id=?",[$resi,$o['id']]);logo($o['id'],'Pesanan diserahkan ke kurir '.$o['kurir'].'. No. resi: '.$resi);flash('Pesanan dikirim. Resi: '.$resi);}
  elseif($o&&$u['role']==='pembeli'&&$o['user_id']==$u['id']&&$o['status']==='Dikirim'){q("UPDATE orders SET status='Selesai' WHERE id=?",[$o['id']]);logo($o['id'],'Pesanan diterima pembeli. Transaksi selesai');flash('Terima kasih! Jangan lupa beri ulasan.');}
  go($u['role']==='admin'?'kelolapesanan':'pesanan');
 case 'review':
  $u=need(['pembeli']);$pid=(int)$_POST['pid'];
  if(q("SELECT 1 FROM orders o JOIN order_items i ON i.order_id=o.id WHERE o.id=? AND o.user_id=? AND o.status='Selesai' AND i.product_id=?",[(int)$_POST['oid'],$u['id'],$pid])->fetch()){
   q('INSERT IGNORE INTO reviews(product_id,user_id,nama,rating,komentar) VALUES(?,?,?,?,?)',[$pid,$u['id'],mask($u['nama']),min(5,max(1,(int)$_POST['rating'])),(preg_match('/^.{0,300}/su',trim($_POST['komentar']??''),$mm)?$mm[0]:'')?:'Barang sesuai pesanan.']);flash('Terima kasih atas ulasanmu!');}
  go('pesanan&s=Selesai');
 case 'prod_add':
  $u=need(['admin']);$f=upload($_FILES['foto']??[]);if($f===false)go('kelolaproduk');
  $vs=[];foreach(preg_split('/\r?\n/',$_POST['varian']??'') as $ln){$x=array_map('trim',explode('|',$ln));if(count($x)>=3&&$x[0]!==''&&(int)$x[1]>=500)$vs[]=[$x[0],(int)$x[1],max(0,(int)$x[2])];}
  $h=$vs?min(array_column($vs,1)):(int)($_POST['harga']??0);$st=$vs?array_sum(array_column($vs,2)):max(0,(int)($_POST['stok']??0));
  if($h<500){delFoto($f);flash('Isi harga produk, atau minimal satu varian dengan format Nama|Harga|Stok.');go('kelolaproduk');}
  q('INSERT INTO products(seller_id,nama,harga,kategori,stok,deskripsi,foto,emoji) VALUES(?,?,?,?,?,?,?,?)',[$u['id'],trim($_POST['nama']??''),$h,in_array($_POST['kategori']??'',KAT)?$_POST['kategori']:'Gurih',$st,trim($_POST['deskripsi']??'')?:'Jajanan khas Nusantara.',$f,trim($_POST['emoji']??'')?:'🍪']);
  $pid=db()->lastInsertId();foreach($vs as $v)q('INSERT INTO variants(product_id,nama,harga,stok) VALUES(?,?,?,?)',[$pid,$v[0],$v[1],$v[2]]);
  flash('Produk ditambahkan.');go('kelolaproduk');
 case 'prod_foto':
  $u=need(['admin']);$p=q('SELECT * FROM products WHERE id=?',[(int)$_POST['id']])->fetch();
  $f=upload($_FILES['foto']??[]);if($p&&$f){delFoto($p['foto']);q('UPDATE products SET foto=? WHERE id=?',[$f,$p['id']]);flash('Foto diperbarui.');}go('kelolaproduk');
 case 'prod_edit':
  need(['admin']);$id=(int)$_POST['id'];$p=q('SELECT * FROM products WHERE id=?',[$id])->fetch();if(!$p)go('kelolaproduk');
  $vs=parseVar($_POST['varian']??'');$h=$vs?min(array_column($vs,1)):(int)($_POST['harga']??0);$st=$vs?array_sum(array_column($vs,2)):max(0,(int)($_POST['stok']??0));
  if($h<500){flash('Isi harga produk, atau minimal satu varian dengan format Nama|Harga|Stok.');go('editproduk&id='.$id);}
  $f=upload($_FILES['foto']??[]);if($f===false)go('editproduk&id='.$id);if($f)delFoto($p['foto']);else $f=$p['foto'];
  q('UPDATE products SET nama=?,harga=?,kategori=?,stok=?,deskripsi=?,foto=?,emoji=? WHERE id=?',[trim($_POST['nama']??$p['nama']),$h,in_array($_POST['kategori']??'',KAT)?$_POST['kategori']:$p['kategori'],$st,trim($_POST['deskripsi']??'')?:'Jajanan khas Nusantara.',$f,trim($_POST['emoji']??'')?:'🍪',$id]);
  $ex=q('SELECT * FROM variants WHERE product_id=?',[$id])->fetchAll();$keep=[];
  foreach($vs as $v){$m=null;foreach($ex as $x1){if(strcasecmp($x1['nama'],$v[0])===0)$m=$x1;}
   if($m){q('UPDATE variants SET harga=?,stok=? WHERE id=?',[$v[1],$v[2],$m['id']]);$keep[]=$m['id'];}
   else{q('INSERT INTO variants(product_id,nama,harga,stok) VALUES(?,?,?,?)',[$id,$v[0],$v[1],$v[2]]);$keep[]=db()->lastInsertId();}}
  foreach($ex as $x1)if(!in_array($x1['id'],$keep)){q('DELETE FROM cart WHERE variant_id=?',[$x1['id']]);q('DELETE FROM variants WHERE id=?',[$x1['id']]);}
  flash('Produk diperbarui.');go('kelolaproduk');
 case 'prod_del':
  need(['admin']);$p=q('SELECT * FROM products WHERE id=?',[(int)$_POST['id']])->fetch();
  if($p){delFoto($p['foto']);q('DELETE FROM products WHERE id=?',[$p['id']]);flash('Produk dihapus.');}
  go('kelolaproduk');
 case 'user_del':
  need(['admin']);$id=(int)$_POST['id'];$t=q('SELECT role FROM users WHERE id=?',[$id])->fetch();
  if($t&&$t['role']==='pembeli'){foreach(q('SELECT foto FROM products WHERE seller_id=?',[$id])->fetchAll() as $r)delFoto($r['foto']);q('DELETE FROM users WHERE id=?',[$id]);flash('Pengguna dihapus.');}go('pengguna');
 case 'profil':
  $u=need();$pw=$_POST['pw']??'';if($pw!==''){if(strlen($pw)<6){flash('Kata sandi baru minimal 6 karakter.');go('profil');}q('UPDATE users SET password=? WHERE id=?',[password_hash($pw,PASSWORD_DEFAULT),$u['id']]);}
  q('UPDATE users SET nama=?,hp=?,alamat=? WHERE id=?',[trim($_POST['nama']),trim($_POST['hp']??$u['hp']),trim($_POST['alamat']??$u['alamat']),$u['id']]);
  if(($u['tipe_akun']??'')==='bisnis'&&trim($_POST['usaha']??'')!=='')q('UPDATE users SET nama_usaha=? WHERE id=?',[trim($_POST['usaha']),$u['id']]);flash('Profil disimpan.');go('profil');
 }
 go('beranda');
}
if($_SERVER['REQUEST_METHOD']==='POST')act($_POST['act']??'');

$p=$_GET['p']??'beranda';if(!isset(ROLES[$p]))$p='beranda';
$u=ROLES[$p]?need(ROLES[$p]):me();
if($u&&in_array($p,['masuk','daftar']))go('beranda');
$role=$u['role']??'guest';
$MENU=['guest'=>[['beranda','Beranda'],['produk','Produk'],['tentang','Tentang Kami'],['kontak','Kontak']],
'pembeli'=>[['beranda','Beranda'],['produk','Produk'],['pesanan','Pesanan Saya'],['tentang','Tentang Kami'],['kontak','Kontak']],
'admin'=>[['dash','Dashboard'],['kelolaproduk','Kelola Produk'],['kelolapesanan','Kelola Pesanan'],['pengguna','Kelola Pembeli'],['beranda','Lihat Toko']]];
$cn=$u&&$role==='pembeli'?(int)q('SELECT COALESCE(SUM(qty),0) FROM cart WHERE user_id=?',[$u['id']])->fetchColumn():0;
function card($p){$rt=$p['nrev']?'<span class="star">★</span> '.number_format($p['rate'],1).' ':'';
 return '<a class="p" href="index.php?p=detail&id='.$p['id'].'"><div class="im">'.pic($p).'</div><div class="pi"><div class="pn">'.e($p['nama']).'</div><div class="pp">'.($p['nvar']>1?'<span class="mt" style="font-weight:400">mulai </span>':'').rp(bp($p['harga'])).'</div><div class="mt">'.$rt.'• '.(int)$p['terjual'].' terjual</div><div style="margin-top:6px"><span class="tg b">Toko Resmi</span>'.(isb()?'<span class="tg b">Harga Grosir</span>':'').'<span class="tg c">Gratis Ongkir*</span></div></div></a>';}
function otbl($L){echo '<div class="tw"><table><tr><th>Kode</th><th>Tanggal</th><th>Pembeli</th><th>Item</th><th>Total</th><th>Pembayaran</th><th>Status</th><th>Aksi</th></tr>';
 foreach($L as $o){$it=array_map(function($i){return e($i['nama']).($i['varian']?' ('.e($i['varian']).')':'').' ×'.$i['qty'];},q('SELECT * FROM order_items WHERE order_id=?',[$o['id']])->fetchAll());
  echo '<tr><td>'.e($o['kode']).'</td><td>'.date('d/m/Y',strtotime($o['created_at'])).'</td><td>'.e($o['penerima']).' <span class="tg '.($o['jenis']==='B2B'?'b':'').'">'.e($o['jenis']).'</span>'.($o['usaha']?'<br><b>'.e($o['usaha']).'</b>':'').'<br><span class="mt">'.e($o['hp']).' • '.e($o['alamat']).'</span></td><td>'.implode(', ',$it).'</td><td>'.rp($o['total']).'</td><td>'.e($o['bayar']).'<br><span class="mt">'.e($o['pay_status']).' • '.e($o['kurir']).'</span></td><td><span class="st '.sl($o['status']).'">'.e($o['status']).'</span>'.($o['resi']?'<br><span class="mt">Resi '.e($o['resi']).'</span>':'').'</td><td>'.($o['status']==='Dikemas'?'<form class="i" method="post">'.tok().'<input type="hidden" name="act" value="status"><input type="hidden" name="id" value="'.$o['id'].'"><button class="btn s">Kirim Pesanan</button></form>':'').'</td></tr>';}
 echo '</table></div>';if(!$L)echo '<p class="mt">Belum ada pesanan.</p>';}
?><!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Jajan Nusantara</title><link rel="stylesheet" href="style.css"></head><body>
<header><div class="w nav"><a class="logo" href="index.php">🍘 Jajan Nusantara</a><nav class="menu">
<?php foreach($MENU[$role] as $m)echo '<a href="index.php?p='.$m[0].'" class="'.($m[0]===$p?'on':'').'">'.$m[1].'</a>';?></nav>
<div class="ac"><?php if($u){ if($role==='pembeli')echo '<a href="index.php?p=keranjang">🛒 <span class="bg">'.$cn.'</span></a>';
 echo '<a href="index.php?p=profil" class="nm">'.e(explode(' ',$u['nama'])[0]).' <span class="tg b">'.($role==='pembeli'&&$u['tipe_akun']==='bisnis'?'B2B':$role).'</span></a><form class="i" method="post">'.tok().'<input type="hidden" name="act" value="logout"><button class="btn o s">Keluar</button></form>';
}else echo '<a href="index.php?p=masuk" class="btn o s">Masuk</a><a href="index.php?p=daftar" class="btn s">Daftar</a>';?></div></div>
<?php if($m=flash())echo '<div class="fl">'.e($m).'</div>';?></header>
<main><div class="w">
<?php
switch($p){
case 'beranda':
 $L=q(PSQL.' ORDER BY p.terjual DESC LIMIT 8')->fetchAll();?>
 <div class="hero"><h1>Jajanan Khas Nusantara, Langsung ke Rumahmu</h1><p>Belanja keripik, kue, dodol, dan oleh-oleh khas daerah langsung dari toko resmi Jajan Nusantara.</p><form class="hs" action="index.php"><input type="hidden" name="p" value="produk"><input name="q" placeholder="Cari jajanan favoritmu..."><button>Cari</button></form></div>
 <div class="g3" style="margin-top:14px"><div class="box"><h3>🚚 Gratis Ongkir</h3><span class="mt">*Untuk belanja per toko mulai Rp100.000.</span></div><div class="box"><h3>💳 Bayar Mudah</h3><span class="mt">QRIS, Virtual Account bank, e-wallet, atau COD.</span></div><div class="box"><h3>🎟️ Voucher Hemat</h3><span class="mt">Kode JAJAN10, ONGKIR0, atau NUSANTARA15.</span></div><div class="box"><h3>📦 Harga Grosir (B2B)</h3><span class="mt">Akun bisnis dapat harga grosir 15%, min. belanja Rp300.000.</span></div></div>
 <h2>Kategori</h2><div class="bar"><?php foreach(KAT as $k)echo '<a class="chip" href="index.php?p=produk&k='.urlencode($k).'">'.e($k).'</a>';?></div>
 <h2>Terlaris</h2><div class="grid"><?php foreach($L as $r)echo card($r);?></div>
 
<?php break;
case 'produk':
 $qq=trim($_GET['q']??'');$k=$_GET['k']??'Semua';$s=$_GET['s']??'baru';$w=['1=1'];$a=[];
 if($qq!==''){$w[]='p.nama LIKE ?';$a[]="%$qq%";}if(in_array($k,KAT)){$w[]='p.kategori=?';$a[]=$k;}else $k='Semua';
 $ord=['murah'=>'p.harga ASC','mahal'=>'p.harga DESC','laris'=>'p.terjual DESC','rating'=>'rate DESC, nrev DESC'][$s]??'p.id DESC';
 $L=q(PSQL.' WHERE '.implode(' AND ',$w).' ORDER BY '.$ord,$a)->fetchAll();?>
 <h1><?=$k==='Semua'?'Semua Produk':e($k)?></h1><?php if(isset(KATD[$k]))echo '<p class="mt" style="margin-top:-8px">'.e(KATD[$k]).'</p>';?>
 <form class="bar" action="index.php"><input type="hidden" name="p" value="produk"><input type="hidden" name="k" value="<?=e($k)?>"><input name="q" value="<?=e($qq)?>" placeholder="Cari produk..."><select name="s" onchange="this.form.submit()"><?php foreach(['baru'=>'Terbaru','laris'=>'Terlaris','rating'=>'Rating Tertinggi','murah'=>'Harga Terendah','mahal'=>'Harga Tertinggi'] as $v=>$t)echo '<option value="'.$v.'" '.($s===$v?'selected':'').'>'.$t.'</option>';?></select><button class="btn">Cari</button></form>
 <div class="bar"><?php foreach(array_merge(['Semua'],KAT) as $c)echo '<a class="chip '.($c===$k?'on':'').'" href="index.php?p=produk&k='.urlencode($c).'&q='.urlencode($qq).'&s='.urlencode($s).'">'.e($c).'</a>';?></div>
 <div class="grid"><?php foreach($L as $r)echo card($r);?></div><?php if(!$L)echo '<p class="mt">Produk tidak ditemukan.</p>';
break;
case 'detail':
 $r=q(PSQL.' WHERE p.id=?',[(int)($_GET['id']??0)])->fetch();if(!$r){echo '<p>Produk tidak ditemukan.</p>';break;}
 $V=q('SELECT * FROM variants WHERE product_id=? ORDER BY harga',[$r['id']])->fetchAll();$RV=q('SELECT * FROM reviews WHERE product_id=? ORDER BY id DESC LIMIT 10',[$r['id']])->fetchAll();
 $fi=-1;foreach($V as $k=>$v)if($v['stok']>0){$fi=$k;break;}$hg=$V?($fi>=0?$V[$fi]['harga']:$V[0]['harga']):$r['harga'];$sk=$V?($fi>=0?$V[$fi]['stok']:0):$r['stok'];?>
 <div class="two"><div class="big <?=$r['foto']?'ph':''?>"><?=pic($r)?></div><div><span class="tg"><?=e($r['kategori'])?></span><h1 style="margin-top:6px"><?=e($r['nama'])?></h1>
 <div class="mt" style="font-size:14px"><?=$r['nrev']?stars($r['rate']).' <b>'.number_format($r['rate'],1).'</b> • '.$r['nrev'].' ulasan':'Belum ada ulasan'?> • <?=(int)$r['terjual']?> terjual</div>
 <div class="pp" style="font-size:28px;margin:8px 0" id="hg"><?=rp(bp($hg))?></div><?=isb()?'<div class="nt">Harga grosir akun bisnis (B2B) sudah diterapkan.</div>':''?><p><?=nl2br(e($r['deskripsi']))?></p>
 <div class="box"><b><?=e(TOKO_NAMA)?></b> <span class="tg b">Toko Resmi</span><div class="mt">Dikirim dari <?=e(TOKO_KOTA)?> • Gratis ongkir belanja min. Rp100.000</div></div>
 <?php if($u&&$role!=='pembeli')echo '<div class="nt">Akun '.$role.' tidak dapat berbelanja. Gunakan akun pembeli.</div>';
 elseif($sk<1&&!$V)echo '<div class="nt">Stok habis.</div>';
 else{?><form method="post" style="margin-top:14px"><?=tok()?><input type="hidden" name="act" value="cart_add"><input type="hidden" name="id" value="<?=$r['id']?>">
 <?php if($V){echo '<div class="mt" style="margin-bottom:6px">Pilih varian</div>';foreach($V as $k=>$v)echo '<label class="vo"><input type="radio" name="vid" value="'.$v['id'].'" data-h="'.rp(bp($v['harga'])).'" data-s="'.$v['stok'].'" '.($v['stok']<1?'disabled':'').($k===$fi?' checked':'').' required><span>'.e($v['nama']).'</span></label>';}?>
 <div class="mt" style="margin:8px 0">Jumlah <input class="f" type="number" name="qty" id="qty" value="1" min="1" max="<?=max(1,$sk)?>" style="width:80px;padding:6px"> &nbsp;Stok: <b id="sk"><?=$sk?></b></div>
 <div style="display:flex;gap:8px"><button class="btn o">+ Keranjang</button><button class="btn" name="buy" value="1">Beli Sekarang</button></div></form>
 <script>document.querySelectorAll('input[name=vid]').forEach(function(x){x.onchange=function(){document.getElementById('hg').textContent=x.dataset.h;document.getElementById('sk').textContent=x.dataset.s;var q=document.getElementById('qty');q.max=x.dataset.s;if(+q.value>+x.dataset.s)q.value=x.dataset.s}})</script>
 <?php if(!$u)echo '<div class="nt">Kamu perlu masuk sebagai pembeli untuk berbelanja.</div>';}?></div></div>
 <h2>Ulasan Pembeli</h2><div class="box"><?php foreach($RV as $v)echo '<div class="rv"><b>'.e($v['nama']).'</b> '.stars($v['rating']).' <span class="mt">'.date('d/m/Y',strtotime($v['created_at'])).'</span><div>'.e($v['komentar']).'</div></div>';if(!$RV)echo '<p class="mt">Belum ada ulasan untuk produk ini.</p>';?></div>
<?php break;
case 'tentang':?><h1>Tentang Kami</h1><div class="box"><p>Jajan Nusantara adalah toko online yang menjual jajanan dan oleh-oleh khas daerah di seluruh Indonesia.</p><p>Kami melayani <b>B2C</b> (konsumen pribadi) dan <b>B2B</b> (akun bisnis seperti warung, reseller, dan catering yang mendapat harga grosir). Semua produk dijual langsung oleh toko resmi kami.</p><p>Model bisnis: online direct marketing, deep discount lewat voucher dan promo, serta affiliate marketing.</p></div><?php break;
case 'kontak':?><h1>Kontak</h1><div class="two"><div class="box"><p>📍 Jakarta, Indonesia<br>✉️ cs@jajannusantara.id<br>📞 0812-0000-0000<br>🕘 Senin–Sabtu, 09.00–17.00</p></div><form class="box fw" method="post"><?=tok()?><input type="hidden" name="act" value="kontak"><input class="f" required placeholder="Nama"><input class="f" type="email" required placeholder="Email" style="margin-top:8px"><textarea class="f" required rows="4" placeholder="Pesan" style="margin-top:8px"></textarea><button class="btn full">Kirim</button></form></div><?php break;
case 'masuk':?><form class="fm box" method="post"><h1>Masuk</h1><?=tok()?><input type="hidden" name="act" value="login"><label>Email</label><input class="f" name="email" type="email" required><label>Kata Sandi</label><input class="f" name="password" type="password" required><button class="btn full">Masuk</button><p class="mt">Belum punya akun? <a href="index.php?p=daftar" style="color:var(--pr)">Daftar</a></p><div class="nt"><b>Akun demo</b><br>Pembeli: pembeli@jajan.id / pembeli123<br>Bisnis (B2B): bisnis@jajan.id / bisnis123<br>Admin: admin@jajan.id / admin123</div></form><?php break;
case 'daftar':?><form class="fm box" method="post"><h1>Daftar</h1><?=tok()?><input type="hidden" name="act" value="register"><label>Jenis akun</label><select class="f" name="tipe" onchange="document.getElementById('us').style.display=this.value=='bisnis'?'block':'none'"><option value="konsumen">Konsumen (pribadi) - B2C</option><option value="bisnis">Bisnis: warung, reseller, catering - B2B</option></select><div id="us" style="display:none"><label>Nama Usaha</label><input class="f" name="usaha"></div><label>Nama Lengkap</label><input class="f" name="nama" required><label>Email</label><input class="f" name="email" type="email" required><label>Kata Sandi (min. 6 karakter)</label><input class="f" name="password" type="password" minlength="6" required><button class="btn full">Buat Akun</button><p class="mt">Sudah punya akun? <a href="index.php?p=masuk" style="color:var(--pr)">Masuk</a></p></form><?php break;
case 'keranjang':
 $c=calc($u['id']);echo '<h1>Keranjang</h1>';
 if(!$c['n']){echo '<div class="box">Keranjang masih kosong. <a href="index.php?p=produk" style="color:var(--pr)">Mulai belanja</a></div>';break;}
 echo '<div class="box">';foreach($c['g'] as $x)foreach($x['it'] as $i){?>
 <div class="row"><?=th($i)?><div class="gr"><?=e($i['nama'])?><?=$i['varian']?' <span class="tg">'.e($i['varian']).'</span>':''?><div class="mt"><?=e(TOKO_NAMA)?></div><b style="color:var(--pr)"><?=rp($i['hrg'])?></b></div>
 <form class="i" method="post"><?=tok()?><input type="hidden" name="act" value="cart_qty"><input type="hidden" name="id" value="<?=$i['cid']?>"><button class="btn o s" name="d" value="-1">−</button> <?=$i['qty']?> <button class="btn o s" name="d" value="1">+</button></form></div>
 <?php }?><div class="ln" style="margin-top:10px"><b>Subtotal</b><b><?=rp($c['sub'])?></b></div><a class="btn full" style="text-align:center" href="index.php?p=checkout">Lanjut ke Checkout</a></div><?php break;
case 'checkout':
 $c=calc($u['id']);if(!$c['n']){go('keranjang');}?>
 <h1>Checkout</h1><div class="two"><form class="box fw" method="post"><?=tok()?><input type="hidden" name="act" value="order"><h3>Pengiriman</h3>
 <input class="f" name="penerima" value="<?=e($u['nama'])?>" required placeholder="Nama penerima"><input class="f" name="hp" value="<?=e($u['hp'])?>" required placeholder="No. HP (aktif di e-wallet jika bayar e-wallet)" style="margin-top:8px"><textarea class="f" name="alamat" rows="3" required placeholder="Alamat lengkap" style="margin-top:8px"><?=e($u['alamat'])?></textarea>
 <label>Kurir</label><select class="f" name="kurir"><?php foreach(KURIR as $k)echo '<option>'.e($k).'</option>';?></select>
 <label>Metode Pembayaran</label><select class="f" name="bayar"><?php foreach(PAYG as $g=>$ms){echo '<optgroup label="'.e($g).'">';foreach($ms as $m)echo '<option>'.e($m).'</option>';echo '</optgroup>';}?></select><button class="btn full">Buat Pesanan</button></form>
 <div class="box"><h3>Ringkasan</h3><?php if(isb())echo '<div class="nt">Akun bisnis (B2B): harga grosir '.round((1-GROSIR)*100).'% sudah diterapkan. Minimal belanja '.rp(MIN_B2B).'.</div>';?><?php foreach($c['g'] as $x)foreach($x['it'] as $i)echo '<div class="ln"><span>'.e($i['nama']).($i['varian']?' ('.e($i['varian']).')':'').' ×'.$i['qty'].'</span><span>'.rp($i['hrg']*$i['qty']).'</span></div>';?><hr style="border:0;border-top:1px solid var(--bd)">
 <form method="post" style="display:flex;gap:6px"><?=tok()?><input type="hidden" name="act" value="voucher"><input class="f" name="kode" placeholder="Kode voucher" value="<?=e($c['vc'])?>" style="flex:1"><button class="btn o s">Pakai</button></form>
 <div class="ln"><span>Subtotal</span><span><?=rp($c['sub'])?></span></div><div class="ln"><span>Diskon</span><span>-<?=rp($c['d'])?></span></div><div class="ln"><span>Ongkir</span><span><?=$c['o']?rp($c['o']):'<b style="color:var(--ok)">GRATIS</b>'?></span></div><div class="ln"><b>Total</b><b style="color:var(--pr)"><?=rp($c['t'])?></b></div><p class="mt">Pesanan dari beberapa toko akan dipisah per toko.</p></div></div><?php break;
case 'bayar':
 expire();$o=q('SELECT *,TIMESTAMPDIFF(SECOND,NOW(),created_at+INTERVAL 1 DAY) sisa FROM orders WHERE id=? AND user_id=?',[(int)($_GET['id']??0),$u['id']])->fetch();
 if(!$o||$o['status']!==S_BAYAR){go('pesanan');}$t=ptype($o['bayar']);$nm=explode(' ',$o['bayar'])[0];?>
 <div class="fm"><h1>Pembayaran</h1><div class="box" style="text-align:center">
 <div class="mt">Selesaikan pembayaran dalam</div><div id="cd" style="font-size:26px;font-weight:700;color:var(--pr)" data-s="<?=max(0,(int)$o['sisa'])?>">--:--:--</div>
 <div class="mt" style="margin-top:8px">Total Pembayaran</div><div class="pp" style="font-size:28px"><?=rp($o['total'])?></div><div class="mt">Pesanan <?=e($o['kode'])?> • <?=e($o['bayar'])?></div><hr style="border:0;border-top:1px solid var(--bd);margin:14px 0">
 <?php if($t==='qris'){echo '<div class="qr">'.qr($o['kode']).'</div><p class="mt">Scan dengan GoPay, OVO, DANA, ShopeePay, atau mobile banking apa pun yang mendukung QRIS.</p>';}
 elseif($t==='va'){echo '<div class="mt">Nomor Virtual Account '.e($nm).'</div><div class="va">'.e(trim(chunk_split($o['va'],4,' '))).'</div><div style="text-align:left;font-size:13px;margin-top:10px"><b>Cara bayar:</b><ol style="padding-left:18px;margin:6px 0"><li>Buka aplikasi mobile banking atau ATM '.e($nm).'.</li><li>Pilih menu Transfer, lalu Virtual Account.</li><li>Masukkan nomor VA di atas, cek nominal, lalu konfirmasi.</li></ol></div>';}
 else{echo '<div class="mt">Tagihan dikirim ke aplikasi</div><div class="va">'.e($nm).'</div><div class="mt">Nomor terhubung: '.e($o['va']).'</div><div style="text-align:left;font-size:13px;margin-top:10px"><b>Cara bayar:</b><ol style="padding-left:18px;margin:6px 0"><li>Buka aplikasi '.e($nm).' di ponselmu.</li><li>Cek notifikasi tagihan Jajan Nusantara.</li><li>Konfirmasi dengan PIN untuk membayar.</li></ol></div>';}?>
 <form method="post"><?=tok()?><input type="hidden" name="act" value="pay"><input type="hidden" name="id" value="<?=$o['id']?>"><button class="btn full">Saya Sudah Membayar</button></form>
 <form method="post" onsubmit="return confirm('Batalkan pesanan ini?')"><?=tok()?><input type="hidden" name="act" value="cancel"><input type="hidden" name="id" value="<?=$o['id']?>"><button class="btn o full">Batalkan Pesanan</button></form>
 <p class="mt">Mode simulasi: tombol di atas mengonfirmasi pembayaran tanpa transaksi uang sungguhan.</p></div></div>
 <script>(function(){var el=document.getElementById('cd'),s=+el.dataset.s;function t(){var h=Math.floor(s/3600),m=Math.floor(s%3600/60),d=s%60;el.textContent=[h,m,d].map(function(n){return String(n).padStart(2,'0')}).join(':');if(s>0)s--}t();setInterval(t,1000)})()</script><?php break;
case 'pesanan':
 expire();$s=$_GET['s']??'';$TB=[''=>'Semua',S_BAYAR=>'Belum Dibayar','Dikemas'=>'Dikemas','Dikirim'=>'Dikirim','Selesai'=>'Selesai','Dibatalkan'=>'Dibatalkan'];if(!isset($TB[$s]))$s='';
 echo '<h1>Pesanan Saya</h1><div class="bar">';foreach($TB as $k=>$v)echo '<a class="chip '.($k===$s?'on':'').'" href="index.php?p=pesanan&s='.urlencode($k).'">'.$v.'</a>';echo '</div>';
 $L=q('SELECT o.* FROM orders o WHERE o.user_id=?'.($s?' AND o.status=?':'').' ORDER BY o.id DESC',$s?[$u['id'],$s]:[$u['id']])->fetchAll();
 if(!$L)echo '<div class="box">Belum ada pesanan. <a href="index.php?p=produk" style="color:var(--pr)">Belanja sekarang</a></div>';
 foreach($L as $o){$I=q('SELECT * FROM order_items WHERE order_id=?',[$o['id']])->fetchAll();
  echo '<div class="box" style="margin-bottom:10px"><div class="ln"><b>'.e(TOKO_NAMA).'</b><span class="st '.sl($o['status']).'">'.e($o['status']).'</span></div><div class="mt">'.e($o['kode']).' • '.date('d/m/Y H:i',strtotime($o['created_at'])).' • '.e($o['kurir']).' • '.e($o['bayar']).' ('.e($o['pay_status']).')</div>';
  foreach($I as $i)echo '<div class="ln"><span>'.e($i['nama']).($i['varian']?' <span class="tg">'.e($i['varian']).'</span>':'').' ×'.$i['qty'].'</span><span>'.rp($i['harga']*$i['qty']).'</span></div>';
  echo '<div class="ln"><span>Ongkir</span><span>'.($o['ongkir']?rp($o['ongkir']):'Gratis').'</span></div><div class="ln"><b>Total</b><b style="color:var(--pr)">'.rp($o['total']).'</b></div>';
  if($o['resi'])echo '<div class="mt">No. resi: <b>'.e($o['resi']).'</b></div>';
  echo '<div class="ol">';
  if($o['status']===S_BAYAR)echo '<a class="btn s" href="index.php?p=bayar&id='.$o['id'].'">Bayar Sekarang</a><form class="i" method="post" onsubmit="return confirm(\'Batalkan pesanan ini?\')">'.tok().'<input type="hidden" name="act" value="cancel"><input type="hidden" name="id" value="'.$o['id'].'"><button class="btn o s">Batalkan</button></form>';
  if($o['status']==='Dikirim')echo '<form class="i" method="post">'.tok().'<input type="hidden" name="act" value="status"><input type="hidden" name="id" value="'.$o['id'].'"><button class="btn s">Pesanan Diterima</button></form>';
  echo '</div>';
  if($o['status']==='Selesai')foreach($I as $i){if($i['product_id']&&!q('SELECT 1 FROM reviews WHERE product_id=? AND user_id=?',[$i['product_id'],$u['id']])->fetch())
   echo '<form class="ol" method="post">'.tok().'<input type="hidden" name="act" value="review"><input type="hidden" name="oid" value="'.$o['id'].'"><input type="hidden" name="pid" value="'.$i['product_id'].'"><span class="mt">Ulas '.e($i['nama']).':</span><select class="f" name="rating"><option value="5">★★★★★</option><option value="4">★★★★☆</option><option value="3">★★★☆☆</option><option value="2">★★☆☆☆</option><option value="1">★☆☆☆☆</option></select><input class="f" name="komentar" placeholder="Tulis ulasan..." maxlength="300" style="flex:1;min-width:140px"><button class="btn s">Kirim Ulasan</button></form>';}
  echo '<details><summary>Lacak pesanan</summary><ul class="tl">';foreach(q('SELECT * FROM order_log WHERE order_id=? ORDER BY id DESC',[$o['id']])->fetchAll() as $lg)echo '<li><b>'.date('d/m/Y H:i',strtotime($lg['created_at'])).'</b> — '.e($lg['ket']).'</li>';echo '</ul></details></div>';}
break;
case 'profil':?><form class="fm box" method="post"><h1>Profil</h1><?=tok()?><input type="hidden" name="act" value="profil"><label>Nama</label><input class="f" name="nama" value="<?=e($u['nama'])?>" required><label>Email</label><input class="f" value="<?=e($u['email'])?>" disabled>
 <?php if($role==='pembeli'){if(isb())echo '<label>Nama Usaha (akun bisnis B2B)</label><input class="f" name="usaha" value="'.e($u['nama_usaha']).'">';?><label>No. HP</label><input class="f" name="hp" value="<?=e($u['hp'])?>"><label>Alamat</label><textarea class="f" name="alamat" rows="3"><?=e($u['alamat'])?></textarea><?php }?><label>Kata sandi baru (kosongkan jika tidak diganti)</label><input class="f" name="pw" type="password" minlength="6" autocomplete="new-password"><button class="btn full">Simpan</button></form><?php break;
case 'dash':
 $AC="('Dikemas','Dikirim','Selesai')";
 $st=[['Pembeli',q("SELECT COUNT(*) FROM users WHERE role='pembeli'")->fetchColumn()],['Produk',q('SELECT COUNT(*) FROM products')->fetchColumn()],['Total Pesanan',q('SELECT COUNT(*) FROM orders')->fetchColumn()],['Perlu Dikirim',q("SELECT COUNT(*) FROM orders WHERE status='Dikemas'")->fetchColumn()],['Belum Dibayar',q("SELECT COUNT(*) FROM orders WHERE status='Menunggu Pembayaran'")->fetchColumn()],['Pesanan B2B',q("SELECT COUNT(*) FROM orders WHERE jenis='B2B'")->fetchColumn()],['Pesanan B2C',q("SELECT COUNT(*) FROM orders WHERE jenis='B2C'")->fetchColumn()],['Omzet',rp(q("SELECT COALESCE(SUM(total),0) FROM orders WHERE status IN $AC")->fetchColumn())]];
 echo '<h1>Dashboard '.e(TOKO_NAMA).'</h1><div class="sg">';foreach($st as $s)echo '<div class="box"><b>'.$s[1].'</b>'.$s[0].'</div>';echo '</div>';
 $LS=q('SELECT id,nama,stok FROM products WHERE stok<=5 ORDER BY stok LIMIT 8')->fetchAll();
 echo '<h2>Stok Menipis</h2>';if(!$LS)echo '<p class="mt">Semua stok aman.</p>';foreach($LS as $r)echo '<div class="ln"><a href="index.php?p=editproduk&id='.$r['id'].'" style="color:var(--pr)">'.e($r['nama']).'</a><b>sisa '.$r['stok'].'</b></div>';break;
case 'kelolaproduk':?>
 <h1>Kelola Produk</h1><form class="box fw" method="post" enctype="multipart/form-data"><?=tok()?><input type="hidden" name="act" value="prod_add"><h3>Tambah Produk</h3>
 <div class="g3"><input class="f" name="nama" required placeholder="Nama produk"><select class="f" name="kategori"><?php foreach(KAT as $k)echo '<option>'.e($k).'</option>';?></select><input class="f" name="emoji" maxlength="4" placeholder="Emoji cadangan (contoh: 🍪)"></div>
 <label>Varian (opsional, satu per baris: Nama|Harga|Stok)</label><textarea class="f" name="varian" rows="3" placeholder="Small 100g|15000|30&#10;Medium 250g|32000|20&#10;Large 500g|58000|10"></textarea>
 <label>Atau tanpa varian: harga dan stok</label><div class="g3"><input class="f" name="harga" type="number" min="500" placeholder="Harga (Rp)"><input class="f" name="stok" type="number" min="0" placeholder="Stok"></div>
 <label>Foto produk (JPG/PNG/WEBP, maks. 2 MB)</label><input class="f" type="file" name="foto" accept="image/*"><textarea class="f" name="deskripsi" rows="2" placeholder="Deskripsi produk" style="margin-top:8px"></textarea><button class="btn" style="margin-top:8px">Simpan Produk</button></form>
 <h2>Daftar Produk</h2><div class="tw"><table><tr><th>Produk</th><th>Kategori</th><th>Harga</th><th>Varian</th><th>Stok</th><th>Terjual</th><th>Aksi</th></tr>
 <?php foreach(q(PSQL.' ORDER BY p.id DESC')->fetchAll() as $r){?><tr><td><?=th($r).e($r['nama'])?></td><td><?=e($r['kategori'])?></td><td><?=($r['nvar']>1?'mulai ':'').rp($r['harga'])?></td><td><?=$r['nvar']?></td><td><?=$r['stok']<=5?'<b style="color:#b42318">'.$r['stok'].'</b>':$r['stok']?></td><td><?=(int)$r['terjual']?></td><td>
 <a class="btn s" href="index.php?p=editproduk&id=<?=$r['id']?>">Edit</a> <form class="i" method="post" enctype="multipart/form-data"><?=tok()?><input type="hidden" name="act" value="prod_foto"><input type="hidden" name="id" value="<?=$r['id']?>"><input type="file" name="foto" accept="image/*" required style="width:150px;font-size:11px"><button class="btn o s">Ganti Foto</button></form>
 <form class="i" method="post" onsubmit="return confirm('Hapus produk ini?')"><?=tok()?><input type="hidden" name="act" value="prod_del"><input type="hidden" name="id" value="<?=$r['id']?>"><button class="btn d s">Hapus</button></form></td></tr><?php }?></table></div><?php break;
case 'editproduk':
 $r=q('SELECT * FROM products WHERE id=?',[(int)($_GET['id']??0)])->fetch();if(!$r){go('kelolaproduk');}
 $VL=q('SELECT * FROM variants WHERE product_id=? ORDER BY harga',[$r['id']])->fetchAll();$vt=implode("\n",array_map(function($v){return $v['nama'].'|'.$v['harga'].'|'.$v['stok'];},$VL));?>
 <h1>Edit Produk</h1><form class="box fw" method="post" enctype="multipart/form-data"><?=tok()?><input type="hidden" name="act" value="prod_edit"><input type="hidden" name="id" value="<?=$r['id']?>">
 <div class="g3"><input class="f" name="nama" value="<?=e($r['nama'])?>" required><select class="f" name="kategori"><?php foreach(KAT as $k)echo '<option'.($k===$r['kategori']?' selected':'').'>'.e($k).'</option>';?></select><input class="f" name="emoji" maxlength="4" value="<?=e($r['emoji'])?>"></div>
 <label>Varian (satu per baris: Nama|Harga|Stok). Hapus baris untuk menghapus varian.</label><textarea class="f" name="varian" rows="5"><?=e($vt)?></textarea>
 <label>Atau tanpa varian: harga dan stok</label><div class="g3"><input class="f" name="harga" type="number" min="500" value="<?=$VL?'':(int)$r['harga']?>"><input class="f" name="stok" type="number" min="0" value="<?=$VL?'':(int)$r['stok']?>"></div>
 <label>Foto produk (kosongkan jika tidak diganti)</label><div><?=th($r)?><input type="file" name="foto" accept="image/*"></div>
 <textarea class="f" name="deskripsi" rows="3" style="margin-top:8px"><?=e($r['deskripsi'])?></textarea><div style="display:flex;gap:8px;margin-top:10px"><button class="btn">Simpan Perubahan</button><a class="btn o" href="index.php?p=kelolaproduk">Batal</a></div></form>
<?php break;
case 'kelolapesanan':
 expire();$s=$_GET['s']??'';$TB=[''=>'Semua',S_BAYAR=>'Belum Dibayar','Dikemas'=>'Perlu Dikirim','Dikirim'=>'Dikirim','Selesai'=>'Selesai','Dibatalkan'=>'Dibatalkan'];if(!isset($TB[$s]))$s='';
 echo '<h1>Kelola Pesanan</h1><div class="bar">';foreach($TB as $k=>$v)echo '<a class="chip '.($k===$s?'on':'').'" href="index.php?p=kelolapesanan&s='.urlencode($k).'">'.$v.'</a>';echo '</div>';
 otbl(q('SELECT * FROM orders'.($s?' WHERE status=?':'').' ORDER BY id DESC',$s?[$s]:[])->fetchAll());break;
case 'pengguna':
 echo '<h1>Kelola Pembeli</h1><div class="tw"><table><tr><th>Nama</th><th>Email</th><th>No. HP</th><th>Jenis Akun</th><th>Peran</th><th>Pesanan</th><th></th></tr>';
 foreach(q('SELECT u.*,(SELECT COUNT(*) FROM orders o WHERE o.user_id=u.id) jml FROM users u ORDER BY u.id')->fetchAll() as $r){echo '<tr><td>'.e($r['nama']).'</td><td>'.e($r['email']).'</td><td>'.e($r['hp']?:'-').'</td><td>'.($r['role']==='pembeli'?($r['tipe_akun']==='bisnis'?'B2B • '.e($r['nama_usaha']):'B2C'):'-').'</td><td><span class="tg b">'.$r['role'].'</span></td><td>'.(int)$r['jml'].'</td><td>'.($r['role']==='admin'?'':'<form class="i" method="post" onsubmit="return confirm(\'Hapus pembeli ini beserta data pesanannya?\')">'.tok().'<input type="hidden" name="act" value="user_del"><input type="hidden" name="id" value="'.$r['id'].'"><button class="btn d s">Hapus</button></form>').'</td></tr>';}
 echo '</table></div>';break;

}?>
</div></main>
<footer><div class="w ft"><div><b>Jajan Nusantara</b><br>Marketplace jajanan dan oleh-oleh khas Indonesia.</div><div>Tugas Pertemuan 11 • Asih Hasanah • 08TPLE001<br>© 2026 Jajan Nusantara</div></div></footer>
</body></html>
