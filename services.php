
<?php
include ("koneksi.php");


session_start();
if(!isset($_SESSION['username'])){
	?>
	
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/normalize/5.0.0/normalize.min.css">

  


	<br></br>
	<br></br>
	<?php

	echo "<center><a href='login/'>Login</a></center>";
die("<center>Silahkan Login kembali</center>");

}
?>

<!DOCTYPE html>
<!-- Template by freewebsitetemplates.com -->
<html>
<head>
<meta charset="utf-8" />
<title>Business Solutions</title>
<link rel="stylesheet" type="text/css" href="style.css" media="all" />
</head>
<body>
	<div id="header">
			<div id="logo">
				<a href="index.php"><img src="images/logo.jpg" alt="" /></a>		
			</div>		
			<ul>
			<li><a href="index.php"><span>home</span></a></li>
				<li><a href="about.php"><span>about us</span></a></li>
				<li><a href="services.php"><span>services</span></a></li>
				<li><a href="contact.php"><span>contact us</span></a></li>
<?php
error_reporting(0);
if(	$_SESSION['kategori']=="user"){
	?>
<li class="last"><a href="logout.php">Logout</a></li>
<?php
}
?>			
			</ul>
	</div>
	<div id="body">
		<div class="services">
			<h1>services</h1>
			<?php

			include "tes.php";
			?>
			
			<center>
			     <input type='button' value='Process' onClick='top.location="konsul.php"'>
				 </center>

			</div>
		</div>
<?php
include "footer.php";
?>