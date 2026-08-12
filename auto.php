<?php

 
$autos = [  
["Bmw", "M3", "Blauw", "2019", "45000"], 
["Audi", "Q7", "Zwart", "2018"], 
["Mercedes", "SLK", "Rood", "2020"] 
];
 
foreach ($autos as $auto) { 
	foreach ($auto as $waarde) 
	echo $waarde . " "; //"\n";
	echo "\n"; 
	 
	 
} 
?> 