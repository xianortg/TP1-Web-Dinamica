<?php

function obtenerFactorEspecie(string $especie): float {
    return match ($especie) {
        "perro" => 1.0,
        "gato" => 1.1,
        "conejo", "hamster" => 1.2,
        "reptil", "ave" => 1.35,
        default => 1.15,
    };
}

function obtenerDescuentoEdad(int $edad): float {
    if ($edad < 1) {
        return 0.15;
    } elseif ($edad >= 1 && $edad <= 8) {
        return 0;
    } else {
        return 0.10;
    }
}

function calcularPrecio(int $precioBase, string $especie, int $edad): float {
    $factor = obtenerFactorEspecie($especie);
    $descuento = obtenerDescuentoEdad($edad);

    $precio = $precioBase * $factor * (1 - $descuento);

    return round($precio, 2);
}

function generarFicha(string $nombre, string $especie, int $edad): string {
    return <<<HTML
    <table>
        <tr><th>Nombre</th><td>{$nombre}</td></tr>
        <tr><th>Especie</th><td>{$especie}</td></tr>
        <tr><th>Edad</th><td>{$edad} años</td></tr>
    </table>
    HTML;
}
?>