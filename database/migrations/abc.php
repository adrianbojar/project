
<?php

$wiek = (int) readline("Podaj swój wiek: ");
$rok = (int) date('Y') - $wiek;

echo "Twój rok urodzenia to: $rok\n";
