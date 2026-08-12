<?php 
$getal = readline ("geef een getal\n"); 
echo "de begingetal is 0\n";
echo "de eindgetal is $getal * 50= $uitkomst\n";


for ($x = 0; $x <= 50; $x++) {
  //echo "The number is: $x <br>"; 
 
	  
	$uitkomst = $getal * $x ; 
	echo "\033[32m $getal * $x= $uitkomst\n";  
} 
?> 