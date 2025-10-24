<!DOCTYPE php>
<!-- Template by freewebsitetemplates.com -->
<html>
<head>
<meta charset="utf-8" />
<title>Lokasi Perumahaan</title>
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
		<div class="header">
			<div>
				<ul>
					<li><img src="images/discuss.jpg" alt="" /></li>	
					<li><img src="images/flags.jpg" alt="" /></li>
					<li><img src="images/graph.jpg" alt="" /></li>		
				</ul>		
				<div>
					<h3>SISTEM PENDUKUNG KEPUTUSAN PEMILIHAN LOKASI PERUMAHAN.</span></h3>	
					<p>semoga dengan adanya program ini dapat membantu dalam memilih lokasi perumahaan.</p>		
				</div>
			</div>
		</div>
	
	<?php
	
	include "footer.php";
	?>