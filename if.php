<?php
$saldo = readline ("wat is je saldo");

$tebetalen = readline ("wat moet je betalen");

if ( $saldo > $tebetalen)
{ 
        echo "Ja dat kan \n";
		$Saldo = $saldo - $tebetalen;
} 
else
{       
        echo "helaas je hebt te weinig saldo\n";
} 

echo "uw saldi is = " . $saldo;

?>
