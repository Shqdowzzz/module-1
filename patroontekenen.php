<?php 

$aantalkeer = readline (" Hoe vaak wil je een regel met sterretjes zien");
for ($x = 0; $x < $aantalkeer; $x++) 
{
	
for ($j = 0; $j < $x+1; $j++) 
    {
	
       echo "*";
    }
	echo "\n";
} 
?>