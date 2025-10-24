<?php
// Create database connection using config file
include_once("koneksi.php");

	include "koneksi.php";
	mysql_query("delete from tbl_ranktopsis");	
	$i=0;
	
$query = "SELECT * from tbl_alternatif";
	$hasil = mysql_query($query);
	while ($data = mysql_fetch_row($hasil)){
	$id[$i]= $data[0];
	$nama[$i]= $data[1];
	$c1[$i]= $data[2];
	$c2[$i]= $data[3];
	$c3[$i]= $data[4];
	$c4[$i]= $data[5];
	$c5[$i]= $data[6];
	$c6[$i]= $data[7];
	$c7[$i]= $data[8];
	$pc1[$i]= pow($data[2],2);
	$pc2[$i]= pow($data[3],2);
	$pc3[$i]= pow($data[4],2);
	$pc4[$i]= pow($data[5],2);
	$pc5[$i]= pow($data[6],2);
	$pc6[$i]= pow($data[7],2);
	$pc7[$i]= pow($data[8],2);


	
	$i++;
	}
	
	

for($i=0; $i<count($c1); $i++){
$nilaip1[$i]=number_format($c1[$i]/(sqrt(array_sum($pc1))),4);

};


for($i=0; $i<count($c2); $i++){
$nilaip2[$i]=number_format($c2[$i]/(sqrt(array_sum($pc2))),4);
};
for($i=0; $i<count($c3); $i++){
$nilaip3[$i]=number_format($c3[$i]/(sqrt(array_sum($pc3))),4);
};
for($i=0; $i<count($c4); $i++){
$nilaip4[$i]=number_format($c4[$i]/(sqrt(array_sum($pc4))),4);
};

for($i=0; $i<count($c5); $i++){
$nilaip5[$i]=number_format($c5[$i]/(sqrt(array_sum($pc5))),4);
};
for($i=0; $i<count($c6); $i++){
$nilaip6[$i]=number_format($c6[$i]/(sqrt(array_sum($pc6))),4);
};
for($i=0; $i<count($c7); $i++){
$nilaip7[$i]=number_format($c7[$i]/(sqrt(array_sum($pc7))),4);
};

for($i=0; $i<count($nilaip1); $i++){
$nilaib1[$i]=$nilaip1[$i]*0.2;

};

for($i=0; $i<count($nilaip2); $i++){
$nilaib2[$i]=number_format($nilaip2[$i]*0.2,4);
};

for($i=0; $i<count($nilaip3); $i++){
$nilaib3[$i]=number_format($nilaip3[$i]*0.05,4);
};

for($i=0; $i<count($nilaip4); $i++){
$nilaib4[$i]=number_format($nilaip4[$i]*0.07,4);
};

for($i=0; $i<count($nilaip5); $i++){
$nilaib5[$i]=number_format($nilaip5[$i]*0.08,4);
};

for($i=0; $i<count($nilaip6); $i++){
$nilaib6[$i]=number_format($nilaip6[$i]*0.2,4);
};

for($i=0; $i<count($nilaip7); $i++){
$nilaib7[$i]=number_format($nilaip7[$i]*0.2,4);
};


$ymax1 = max($nilaib1);
$ymax2 = max($nilaib2);
$ymax3 = max($nilaib3);
$ymax4 = max($nilaib4);
$ymax5 = max($nilaib5);
$ymax6 = max($nilaib6);
$ymax7 = max($nilaib7);


$ymin1 = min($nilaib1);
$ymin2 = min($nilaib2);
$ymin3 = min($nilaib3);
$ymin4 = min($nilaib4);
$ymin5 = min($nilaib5);
$ymin6 = min($nilaib6);
$ymin7 = min($nilaib7);


for($i=0; $i<count($nilaib1); $i++){
	$dp[$i]=number_format(sqrt(((pow(($ymax1-$nilaib1[$i]),2))+(pow(($ymax2-$nilaib2[$i]),2))+(pow(($ymax3-$nilaib3[$i]),2))+(pow(($ymax4-$nilaib4[$i]),2))+(pow(($ymax5-$nilaib5[$i]),2))+(pow(($ymax6-$nilaib6[$i]),2))+(pow(($ymax7-$nilaib7[$i]),2)))),4);
};

for($i=0; $i<count($nilaib2); $i++){
	$dm[$i]=number_format(sqrt(((pow(($nilaib1[$i]-$ymin1),2))+(pow(($nilaib2[$i]-$ymin2),2))+(pow(($nilaib3[$i]-$ymin3),2))+(pow(($nilaib4[$i]-$ymin4),2))+(pow(($nilaib5[$i]-$ymin5),2))+(pow(($nilaib6[$i]-$ymin6),2))+(pow(($nilaib7[$i]-$ymin7),2)))),4);
};


for($i=0; $i<count($nilaip1); $i++){
$nilaia[$i]=number_format($dm[$i]/($dp[$i]+$dm[$i]),4);
mysql_query("INSERT INTO tbl_ranktopsis VALUES('$id[$i]','$nama[$i]','$nilaia[$i]')");
};

//header("location:konsul.php");




 
// Fetch all users data from database

?>
 
<html>
<head>    
    <title>Homepage</title>
</head>
 
<body>
<br></br>
<h2>Matriks Normalisasi </h2><br></br>
  </table>
    <table width='80%' border=1>
   
    <?php  
       for($i=0; $i<count($c1); $i++){
echo "<tr align=center><td>".$nilaip1[$i]."</td><td>".$nilaip2[$i]."</td><td>".$nilaip3[$i]."</td><td>".$nilaip4[$i]."</td><td>".$nilaip5[$i]."</td><td>".$nilaip6[$i]."</td><td>".$nilaip7[$i]."</td></tr>";
//echo "<tr align=center>".$nilaip2[$i]."</tr><br></br>";

};
echo "<tr>";
?>
</table>
<br></br>

<h2>Bobot Ternormalisasi </h2><br></br>

  </table>
    <table width='80%' border=1>
   
    <?php  
       for($i=0; $i<count($c1); $i++){
echo "<tr align=center><td>".$nilaib1[$i]."</td><td>".$nilaib2[$i]."</td><td>".$nilaib3[$i]."</td><td>".$nilaib4[$i]."</td><td>".$nilaib5[$i]."</td><td>".$nilaib6[$i]."</td><td>".$nilaib7[$i]."</td></tr>";
//echo "<tr align=center>".$nilaip2[$i]."</tr><br></br>";

};
echo "<tr>";
?>
</table>
<br></br>
<h2>solusi ideal positif (A+)</h2> <br></br>
A+=(<?php echo $ymax1.", ".$ymax2.", ".$ymax3.", ".$ymax4.", ".$ymax5.", ".$ymax6.", ".$ymax7;?>)<br></br>
<h2>solusi ideal positif (A-) </h2><br></br>
A-=(<?php echo $ymin1.", ".$ymin2.", ".$ymin3.", ".$ymin4.", ".$ymin5.", ".$ymin6.", ".$ymin7;?>)<br></br>

  </table>
    <table width='30%' border=1>
<br></br>

<h2>Nilai Ideal Positif   </h2>
<br></br>
<?php  
       for($i=0; $i<count($nilaib1); $i++){
echo "<tr align=center><td>".$dp[$i]."</td></tr>";
//echo "<tr align=center>".$nilaip2[$i]."</tr><br></br>";

};
echo "<tr>";
?>
</table>

  </table>
    <table width='30%' border=1>
<br></br>

<h2>Nilai Ideal Negatif   </h2>
<br></br>
<?php  
       for($i=0; $i<count($nilaib1); $i++){
echo "<tr align=center><td>".$dm[$i]."</td></tr>";
//echo "<tr align=center>".$nilaip2[$i]."</tr><br></br>";

};
echo "<tr>";
?>


 </table>
    <table width='30%' border=1>
<br></br>

<h2>Nilai Hasil Prefrensi   </h2>
<br></br>
<?php  
       for($i=0; $i<count($nilaip1); $i++){
echo "<tr align=center><td>".$nilaia[$i]."</td></tr>";


};
echo "<tr>";
?>
</table>
<br></br>
<br></br>
<br></br>

<h2>Hasil</h2>
<?php
$result = mysql_query("SELECT * FROM tbl_ranktopsis order by nilai desc");
?>
    </table>
    <table width='80%' border=1>
    <tr >
        <th >No</th>    <th >Nama</th> <th>Nilai</th>
    </tr>
    <?php  
    while($user_data = mysql_fetch_array($result)) {         
        
		echo "<tr>";
		echo "<td align=center>".$user_data['kode']."</td>";
        echo "<td align=center>".$user_data['nama']."</td>";
        echo "<td align=center>".$user_data['nilai']."</td>";    



		// echo "<td align=center><a href='delete.php?id=$user_data[no_id]'>Delete</a></td></tr>";        
       // echo "<td align=center><a href='edit.php?id=$user_data[no_id]'>Edit</a> | <a href='delete.php?id=$user_data[no_id]'>Delete</a></td></tr>";        
    }
    ?>
    </table>
</body>
</html>