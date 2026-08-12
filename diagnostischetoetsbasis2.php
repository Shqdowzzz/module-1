<?php 

$spelerscore = array ();
for($i = 0; $i<=4; $i=$i+1)
{
	$spelerscore[$i] = readline ("geef de score van de speler " . ($i+1) . ": ");
}

$aantalgeslaagd = 0;

foreach($spelerscore as $value)
{
	if ($value >=6)
	{
		$aantalgeslaagd++;
	}
}

echo "Aantal geslaagde spelers: " . $aantalgeslaagd . "\n";
echo "Aantal niet geslaagde spelers: " . (count($spelerscore) - $aantalgeslaagd) . "\n";

?>