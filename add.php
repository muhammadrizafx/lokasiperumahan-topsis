<html>
<head>
	<title>Tambah</title>
</head>
 
<body>

 
	<form action="add.php" method="post" name="form1">
		<table width="25%" border="0">
			<tr> 
				<td>Nama Lokasi</td>
				<td><input type="text" name="nama"></td>
			</tr>
	
<tr> 
				<td>Luas</td>
<td>
			<select name="k1">  
			 <option value="">Silahkan Pilih</option>  
			 <option value="5">> 5000 m2</option>  
			 <option value="4">2500 m2 > 5000 m2</option>  
 			 <option value="3">2000 m2 >2500 m2</option>  
			 <option value="2">1500 m2 > 2000 m2</option>  
			 <option value="1">> 1000 m2</option>  
			</select>
</td>					</tr>

<tr> 
				<td>Harga</td>
<td>
			<select name="k2">  
			 <option value="">Silahkan Pilih</option>  
			 <option value="5"> > Rp. 15.000.000.000</option>  
			 <option value="4"> Rp 10.000.000.000 > Rp. 15.000.000.000</option>  
 			 <option value="3">Rp 5.000.000.000 > Rp. 10.000.000.000 </option>  
			 <option value="2">Rp 2.500.000.000 > Rp. 5.000.000.000 </option>  
			 <option value="1"> < Rp. 2.500.000.000</option>  
			</select>
</td>					</tr>




<tr> 
				<td>Status Tanah</td>
<td>
			<select name="k3">  
			 <option value="">Silahkan Pilih</option>  
 			 <option value="3">Surat Hak Milik </option>  
			 <option value="2"> Hak Guna Bangunan</option>  
			 <option value="1">lainnya (ppjb, girik, adat dll) </option>  
			</select>
</td>					</tr>

<tr> 
				<td>Jenis Lahan</td>
<td>
			<select name="k4">  
			 <option value="">Silahkan Pilih</option>  
			 <option value="5"> Sangat baik
</option>  
			 <option value="4">Baik
 </option>  
 			 <option value="3"> Cukup baik
</option>  
			 <option value="2"> Buruk
</option>  
			 <option value="1">Sangat buruk
 </option>  
			</select>
</td>					</tr>

<tr> 
<td>Akses Pasar
</td>
<td>
			<select name="k5">  
			 <option value="">Silahkan Pilih</option>  
			 <option value="5"> > 1 km </option>  
			 <option value="4"> 500 m - 750 m </option>  
 			 <option value="3"> 250 m - 500 m</option>  
			 <option value="2"> 50 m - 250 m</option>  
			 <option value="1"> <50 m</option>  
			</select>
</td>
</tr>	

<tr> 
<td>Akses Rumah Sakit
</td>
<td>
			<select name="k6">  
			 <option value="">Silahkan Pilih</option>  
			 <option value="5"> > 1 km </option>  
			 <option value="4"> 500 m - 750 m </option>  
 			 <option value="3"> 250 m - 500 m</option>  
			 <option value="2"> 50 m - 250 m</option>  
			 <option value="1"> <50 m</option>  
			</select>
</td>
</tr>

<tr> 
<td>Akses Pendidikan
</td>
<td>
			<select name="k7">  
			 <option value="">Silahkan Pilih</option>  
			 <option value="5"> > 1 km </option>  
			 <option value="4"> 500 m - 750 m </option>  
 			 <option value="3"> 250 m - 500 m</option>  
			 <option value="2"> 50 m - 250 m</option>  
			 <option value="1"> <50 m</option>  
			</select>
</td>
</tr>
		
			
			<tr> 
				<td></td>
				<td><input type="submit" name="Submit" value="Add"></td>
			</tr>
		</table>
	</form>
	
	<?php
 
	// Check If form submitted, insert form data into users table.
	if(isset($_POST['Submit'])) {
		$nama = $_POST['nama'];
		$k1 = $_POST['k1'];
		$k2 = $_POST['k2'];
		$k3 = $_POST['k3'];
		$k4 = $_POST['k4'];
		$k5 = $_POST['k5'];
		$k6 = $_POST['k6'];
		$k7 = $_POST['k7'];
		

	

		
		
	include "koneksi.php";
				
	$tampil=mysql_query("SELECT * FROM tbl_alternatif");
	$baris=mysql_num_rows($tampil);
	if($baris>0){
		$kodeid= $baris +1;
		$autoid = $kodeid;
	}else{
		$autoid="1";
	}
	mysql_query("INSERT INTO tbl_alternatif VALUES('$autoid','$nama','$k1','$k2','$k3','$k4','$k5','$k6','$k7')");
	
		include "koneksi.php";
		// Insert user data into table
	//	mysql_query("INSERT INTO tbl_lokasi VALUES('$autoid','$nama_lokasi','$jarak_lokasi','$jumlah_spot','$transportasi','$waktu','$biaya_lokasi','$tema')");
		
		// Show message when user added
		header("Location:services.php");
		//echo "User added successfully. <a href='library.php'>View Menu</a>";
	}
	?>
</body>
</html>