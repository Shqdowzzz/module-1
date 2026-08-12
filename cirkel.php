<?php
// Vraag de gebruiker om de diameter in te voeren
echo "Voer de diameter van de cirkel in: ";
$diameter = trim(fgets(STDIN));

// Bereken de straal
$straal = $diameter / 2;

// Bereken de omtrek (2 * pi * straal)
$omtrek = 2 * pi() * $straal;

// Bereken de oppervlakte (pi * straal^2)
$oppervlakte = pi() * pow($straal, 2);

// Toon de resultaten
echo "De omtrek van de cirkel is: " . round($omtrek, 2) . "\n";
echo "De oppervlakte van de cirkel is: " . round($oppervlakte, 2) . "\n";
?> 