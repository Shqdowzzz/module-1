<?php

$cars = array ("Volvo", "BMW", "Toyota", "Citroen");
$nummers = array (20000, 50000, 30, 40000);

// var_dump($nummers';

// echo "De eerste auto in de array is: " . $cars[1];

// $uitkomst = $nummers[0]
echo "De ".$cars[0]." is €" .$nummers[0]."\n";

echo "De ".$cars[1]." is €" .$nummers[1]."\n";

echo "De ".$cars[2]." is €" .$nummers[2]."\n";

echo "De ".$cars[3]." is €" .$nummers[3]."\n";

$uitkomst1 = $nummers[0] + $nummers [1] + $nummers [2] + $nummers [3];
echo "Alle auto's bij elkaar zijn: " . $uitkomst1."\n";



for($i = 0; $i<=3; $i=$i+1) {
	//echo $i."\n";
	echo "De ".$cars[$i]." is €" .$nummers[$i]."\n";
}

?>