<?php 
 
$temp= array (); 
 
for($i = 0; $i < 5; $i=$i+1) { 
	$temp[$i]= readline ("Geef de temperatuur in Celsius (tussen -30 en 50):"); 
	if ($temp[$i] < -30 || $temp[$i] > 50) {  
	echo "Ongeldige waarde, temp moet tussen -30 en 50 liggen. \n"; 
	$i--; 
	} 
} 
 
$dagenvors= 0; 
$dagenkoud= 0; 
$dagenzomer= 0; 
  
foreach ($temp as $value){  
	if ($value < 0) 
	{ 
		$dagenvors++; 
	} 
	else if ($value >= 0 && $value < 15) 
	{ 
		$dagenkoud++; 
	} 
	else  
	{ 
		$dagenzomer++; 
	} 
	 
	 
} 
 
Echo "Aantal dagen met vorst:" . $dagenvors . "\n"; 
echo "Aantal koude dagen:" . $dagenkoud . "\n"; 
echo "Aantal warme dagen:" . $dagenzomer . "\n"; 
 
echo "minimaal:" . min ($temp) . "\n"; 
echo "maximaal:" . max ($temp) . "\n"; 
echo "gemiddelde:" . array_sum($temp)/count($temp) . "\n"; 
 
?>