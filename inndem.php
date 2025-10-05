<?php

// Definizione di 4 variabili di tipi diversi
$intero = 25;             // Integer
$decimale = 3.14;         // Float
$testo = "Ciao mondo";    // String
$veroFalso = true;        // Boolean

// Mostra il tipo di dato per ciascuna variabile
echo "$intero: ";
echo gettype($intero) . "<br>";

echo "$decimale: ";
echo gettype($decimale) . "<br>";

echo "$testo: ";
echo gettype($testo) . "<br>";

echo "$veroFalso: ";
echo gettype($veroFalso) . "<br>";




// Definizione di costanti
const INTERO = 25;
const DECIMALE = 3.14;
const TESTO = "Ciao mondo";
const VERO_FALSO = true;

// Mostra i tipi di dato
echo "INTERO: ";
echo INTERO . "<br>";

echo "DECIMALE: ";
echo DECIMALE . "<br>";

echo "TESTO: ";
echo TESTO . "<br>";

echo "VERO_FALSO: " . gettype(VERO_FALSO) . "<br>";

?>
