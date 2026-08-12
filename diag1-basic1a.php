<?php


$temp= array (); 
 
for($i = 0; $i < 5; $i=$i+1) { 
	$temp[$i]= readline ("Geef de temperatuur in Celsius (tussen 0 en 200):"); 
	if ($temp[$i] < 0 || $temp[$i] > 200) {  
	echo "De temperatuur moet tussen 0C en 200C liggen. Probeer het opnieuw. \n"; 
	$i--; 
	} 
} 
 
$koud= 0; 
$warm= 0; 
 
  
foreach ($temp as $value){  
	if ($value < 40) 
	{ 
		$koud++; 
	} 
	else if ($value > 65) 
	{ 
		$warm++; 
	} 
	 
} 

echo "Aantal processors onder de 40C:" . $koud . "\n";
echo "Aantal processors boven de 65C:" . $warm . "\n";
echo "De gemiddelde temperatuur is:" . array_sum($temp)/count($temp) . "\n";

?>
		
	

	
    
	
