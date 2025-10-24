
	<?php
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
$nilaip1[$i]=$c1[$i]/(sqrt(array_sum($pc1)));
echo $nilaip1[$i]."<br></br>";
};

for($i=0; $i<count($c2); $i++){
$nilaip2[$i]=$c2[$i]/(sqrt(array_sum($pc2)));
echo $nilaip2[$i]."<br></br>";
};
for($i=0; $i<count($c3); $i++){
$nilaip3[$i]=$c3[$i]/(sqrt(array_sum($pc3)));
};
for($i=0; $i<count($c4); $i++){
$nilaip4[$i]=$c4[$i]/(sqrt(array_sum($pc4)));
};

for($i=0; $i<count($c5); $i++){
$nilaip5[$i]=$c5[$i]/(sqrt(array_sum($pc5)));
};
for($i=0; $i<count($c6); $i++){
$nilaip6[$i]=$c6[$i]/(sqrt(array_sum($pc6)));
};
for($i=0; $i<count($c7); $i++){
$nilaip7[$i]=$c7[$i]/(sqrt(array_sum($pc7)));
};

for($i=0; $i<count($nilaip1); $i++){
$nilaib1[$i]=$nilaip1[$i]*0.2;
};

for($i=0; $i<count($nilaip2); $i++){
$nilaib2[$i]=$nilaip2[$i]*0.2;
};

for($i=0; $i<count($nilaip3); $i++){
$nilaib3[$i]=$nilaip3[$i]*0.2;
};

for($i=0; $i<count($nilaip4); $i++){
$nilaib4[$i]=$nilaip4[$i]*0.05;
};

for($i=0; $i<count($nilaip5); $i++){
$nilaib5[$i]=$nilaip5[$i]*0.08;
};

for($i=0; $i<count($nilaip6); $i++){
$nilaib6[$i]=$nilaip6[$i]*0.2;
};

for($i=0; $i<count($nilaip7); $i++){
$nilaib7[$i]=$nilaip7[$i]*0.2;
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
	$dp[$i]=sqrt((pow(($ymax1-$nilaib1[$i]),2))+(pow(($ymax2-$nilaib2[$i]),2))+(pow(($ymax3-$nilaib3[$i]),2))+(pow(($ymax4-$nilaib4[$i]),2))+(pow(($ymax5-$nilaib5[$i]),2))+(pow(($ymax6-$nilaib6[$i]),2))+(pow(($ymax7-$nilaib7[$i]),2)));
};

for($i=0; $i<count($nilaib2); $i++){
	$dm[$i]=sqrt((pow(($nilaib1[$i]-$ymin1),2))+(pow(($nilaib2[$i]-$ymin2),2))+(pow(($nilaib3[$i]-$ymin3),2))+(pow(($nilaib4[$i]-$ymin4),2))+(pow(($nilaib5[$i]-$ymin5),2))+(pow(($nilaib6[$i]-$ymin6),2))+(pow(($nilaib7[$i]-$ymin7),2)));
};


for($i=0; $i<count($nilaip1); $i++){
$nilaia[$i]=number_format($dm[$i]/($dp[$i]+$dm[$i]),4);
mysql_query("INSERT INTO tbl_rangking VALUES('$id[$i]','$nama[$i]','$nilaia[$i]')");
};

//header("location:konsul.php");



