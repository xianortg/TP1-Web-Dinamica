<?php
$nombre = "Firulais";           
$especie = "gato";             
$edad = 10;                    
$peso = 8.5;                   
$vacunado = true;    

$factor_especie = 0;
$descuento = 0;

$servicios = [
    "consulta" => 3500,
    "vacuna" => 5000,
    "cirugia" => 25000,
    "internacion" => 8000, // por día
    "peluqueria" => 4000,
];


$factor_especie = match ($especie) {
    "perro" => 1.0,
    "gato" => 1.1,
    "conejo", "hamster" => 1.2,
    "reptil", "ave" => 1.35,
    default => 1.15,
};


if ($edad < 1) {
    $descuento = 0.15;
} elseif ($edad >= 1 && $edad <= 8) {
    $descuento = 0;
} else {
    $descuento = 0.10;
}


echo " TABLA DE PRECIOS PARA $nombre <br>";

foreach ($servicios as $servicio => $precio_base) {
    $precio_final = $precio_base * $factor_especie * (1 - $descuento);

    echo "$servicio: $" . number_format($precio_final, 2, ",", ".") . "<br>";
}

echo "<br>Factor especie: x$factor_especie";
echo " | Descuento por edad: " . ($descuento * 100) . "%";

echo "<br><br>COSTO DE INTERNACIÓN (1 a 7 días) <br>";

$precio_internacion = $servicios["internacion"];

for ($dias = 1; $dias <= 7; $dias++) {
    $total = $precio_internacion * $dias * $factor_especie * (1 - $descuento);

    echo "$dias día(s): $" . number_format($total, 2, ",", ".") . "<br>";
}

?>