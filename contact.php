<!DOCTYPE php>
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
		<div class="contact">
			<h1>contact us</h1>
			<p>webiste ini dibuat untuk membantu dalam memilih lokasi perumahaan.</p>	
			<div>	
			<h3>Medan</h3>
				<ul>
					<li>Tel: +62 852 3421 1986</li>
		
					<li>Email: wahyuputrapratama7@gmail.com</li>
				</ul>
			
			</div>	
		</div>
<?php
include "footer.php";

?>