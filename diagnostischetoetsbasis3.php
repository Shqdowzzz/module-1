<?php

$producten = array ("PRD1001"=>"Laptop",
                    "PRD1002"=>"Muis",
					"PRD1003"=>"Tablet",
					"PRD1004"=>"Smartwatch");
					
					
					
foreach ($producten as $key => $value)
{
	echo $key . " - " . $value . "\n";
}
?>
