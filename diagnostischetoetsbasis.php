<?php  
  
$prijzen= array (5, 7, 9, 10, 11, 15); 
 
//echo "for-loop:\n "; 
//for($i = 0; $i < 5; $i++) { 
	//$uitkomst= $prijzen[$i] * 1.21;  
	//echo "$prijzen[$i] * 1.21= €$uitkomst" . "\n"; 
	//echo $prijzen[$i] . " x 1.21 = €" . $uitkomst . "\n"; 
//} 
 
echo "foreach-loop:\n "; 
 
foreach ($prijzen as $prijs) { 
	$uitkomst= $prijs * 1.21;  
	
	//$prijs = $prijs*1.21
	
	echo $prijs . " x 1.21 = €" . $uitkomst . "\n"; 
	if ($uitkomst >= 10) { 
		echo "Prijs is hoger dan 10\n"; 
	}else{ 
		echo "Prijs is lager dan 10\n"; 
	}
}
 
	
?>  