<?php

//$startgetal = 0;
//$eindgetal = 100;
//$stap= 10;

$startgetal = readline ("Wat is de start getal");

$eindgetal = readline ("Wat is eindgetal");

$stap = readline ("Wat is grote van de stap");

for ($x = $startgetal; $x <= $eindgetal; $x=$x+$stap) {
	//$stap +=10;
  echo "het getal is: " . $x . "\n";
}

?>  