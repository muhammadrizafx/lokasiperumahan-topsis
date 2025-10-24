<?php

include "koneksi.php";

$tampil=mysql_query("SELECT * FROM tbl_biodata");
	$baris=mysql_num_rows($tampil);
	if($baris>0){
		$kodeid= $baris+1;
		$autoid = "PS000".$kodeid;
	}else{
		$autoid="PS0001";
	}


//$idbiodata=mysql_real_escape_string($_GET[idbiodata]);
$nama=mysql_real_escape_string($_GET['nama']);
$umur=mysql_real_escape_string($_GET['umur']);
$tgllahir=mysql_real_escape_string($_GET['tgllahir']);
$alamat=mysql_real_escape_string($_GET['alamat']);
$username=mysql_real_escape_string($_GET['username']);
$password=mysql_real_escape_string($_GET['password']);





mysql_query("INSERT INTO tbl_biodata values('$autoid','$nama','$alamat','$umur','$username')");


mysql_query("INSERT INTO tbl_user values('$username','$password','user')");

header('location:../');
?>
