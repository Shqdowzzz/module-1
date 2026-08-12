<?php
//Vraag de gebruiker om een zin te typen
$zin = readline("typ een zin: ");

//zin in hoofdletters
$hoofdletters = strtoupper($zin); 

// zin in kleine letters
$kleine_letters = strtolower($zin);

// eerste letter van elk woord een hoofdletter
$titel_case = ucwords(strtolower($zin));

// eerste letter van de zin in een hoofdletter 
$eerstee_letter_hoofd = ucfirst(strtolower($zin));

// resultaten tonen
echo "\nZin in hoofdletters letters:\n";
echo $hoofdletters . "\n";

echo "\nZin in kleine letters:\n";
echo $kleine_letters . "\n";

echo "\neerste letter van elk woord een hoofdletter:\n";
echo $titel_case . "\n";

echo "\neerste letter van de zin in een hoofdletter:\n";
echo $eerstee_letter_hoofd . "\n";
?> 