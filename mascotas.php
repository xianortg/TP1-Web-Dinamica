<?php

$nombre = "Firulais"; // nombre de la mascota
$especie = "perro"; // perro, gato, conejo, etc.
$edad = 4; // años
$peso = 8.5; // kg
$vacunado = true; // true o false
$duenio = "Ana García"; // nombre del dueño

var_dump($nombre);
var_dump($especie);
var_dump($edad);
var_dump($peso);
var_dump($vacunado);
var_dump($duenio);


$meses = $edad * 12;
$gramos = $peso * 1000;
$etapa = ($edad >= 7 ) ? "senior" : "Adulto joven";
$estado_vacunacion = ($vacunado) ? "Si" : "No";

echo "<pre>";
echo "\n";  
echo "=== FICHA DE MASCOTA === <br>";
echo "Paciente: $nombre ($especie)<br>";
echo "Dueño: $duenio<br>";
echo "Edad: $edad años ($meses meses) — $etapa<br>";
echo "Peso: $peso kg ($gramos gramos)<br>";
echo "Vacunado: $estado_vacunacion<br>";

$ultima_visita = '2024-11-15';
$hoy_timestamp = time();
$visita_timestamp = strtotime($ultima_visita);
$dif_segundos = $hoy_timestamp - $visita_timestamp;
$dias_pasados = floor($dif_segundos / (60 * 60 * 24));

echo "\n=== INFORMACIÓN ADICIONAL ===<br>";
echo "Última visita: {$ultima_visita}<br>";
echo "Días transcurridos: {$dias_pasados} días";

echo "</pre>";

