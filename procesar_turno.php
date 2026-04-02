<?php
require "funciones.php";


if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: turno.html");
    exit;
}


$nombre = htmlspecialchars(trim($_POST["nombre_mascota"] ?? ""));
$especie = htmlspecialchars(trim($_POST["especie"] ?? ""));
$edad = (int) ($_POST["edad"] ?? 0);
$peso = (float) ($_POST["peso"] ?? 0);
$duenio = htmlspecialchars(trim($_POST["duenio"] ?? ""));
$email = htmlspecialchars(trim($_POST["email"] ?? ""));
$servicio = htmlspecialchars(trim($_POST["servicio"] ?? ""));
$mensaje = htmlspecialchars(trim($_POST["mensaje"] ?? ""));


$errores = [];

if (empty($nombre) || empty($especie) || empty($duenio) || empty($email) || empty($servicio)) {
    $errores[] = "Todos los campos obligatorios deben completarse.";
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errores[] = "Email inválido.";
}

if ($edad < 0 || $edad > 30) {
    $errores[] = "Edad fuera de rango.";
}

if ($peso <= 0) {
    $errores[] = "Peso inválido.";
}

//Mostrar errores
if (!empty($errores)) {

    echo "<h3 style='color:red;'>Errores:</h3><ul>";
    foreach ($errores as $e) {
        echo "<li>$e</li>";
    }
    echo "</ul>";

    echo "<p>Datos ingresados:</p>";
    echo "Mascota: $nombre<br>";
    echo "Especie: $especie<br>";
    echo "Edad: $edad<br>";
    echo "Peso: $peso<br>";
    echo "Dueño: $duenio<br>";
    echo "Email: $email<br>";

    exit;
}


$servicios = [
    "consulta" => 3500,
    "vacuna" => 5000,
    "cirugia" => 25000,
    "internacion" => 8000,
    "peluqueria" => 4000,
];

$precio = calcularPrecio($servicios[$servicio], $especie, $edad);

// Mostrar resultado
echo "<h1> TURNO CONFIRMADO </h1>";
echo "Mascota: $nombre ($especie, $edad años, $peso kg)<br>";
echo "Dueño: $duenio — $email<br>";
echo "Servicio: $servicio<br>";
echo "Precio estimado: $" . number_format($precio, 2, ",", ".") . "<br>";
echo "<br>Nos contactaremos para confirmar el horario.";
?>