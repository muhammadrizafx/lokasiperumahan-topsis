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
				<li class="selected"><a href="services.php"><span>services</span></a></li>
				<li><a href="contact.php"><span>contact us</span></a></li>			
			</ul>
	</div>
	<div id="body">
		<div class="services">
			<h1>services</h1>
			<?php

			include "tesfinal.php";
			?>
			<br></br>
			<center>
			     <input type='button' value='Cetak' onClick='top.location="report.php"'>
				 </center>

			</div>
		</div>
	</div>
	