<?php
echo "<!DOCTYPE html>";
echo "<html>";
echo "<head>";
echo "<title>Operaciones aritméticas</title>";
echo "</head>";
echo "<body>";

echo "<h1>Operaciones Aritméticas</h1>";

include 'funcionescalculo.php';

$op1 = 5;
$op2 = 3;

echo "Suma: " + suma($op1, $op2) + "<br>";
echo "Resta: " + resta($op1, $op2) + "<br>";
echo "Multiplicación: " + multiplicacion($op1, $op2) + "<br>";
echo "División: " + division($op1, $op2) + "<br>";

echo "</body>";
echo "</html>";
?>