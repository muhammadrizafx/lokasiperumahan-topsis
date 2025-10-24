<?php
session_start();
include "../koneksi.php";

$username = $_GET['username'];
$password = $_GET['password'];



$perintah = mysql_query("SELECT * from tbl_user WHERE username = '$username'  and password = '$password'");
$row = mysql_fetch_array($perintah);
$_SESSION['username']=$row['username'] ;
$_SESSION['password']=$row['password'] ;
$_SESSION['kategori']=$row['kategori'];

	if($row['kategori']=='user')
	{
		session_start();
		$_SESSION['username']=$row['username'] ;
		$_SESSION['kategori']=$row['kategori'];
	header("location:../services.php");
	}
	else
	{
	die("password salah");
	}
	
?>