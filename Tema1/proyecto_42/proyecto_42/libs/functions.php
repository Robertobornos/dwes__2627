<?php

/*
    fichero: functions.php
    Funciones auxiliares de la aplicación
*/

// Recoge los datos del formulario ($_POST) y devuelve un objeto Libro con el id indicado
function recoger_libro(int $id): Libro
{
    $titulo = $_POST['titulo'] ?? null;
    $fecha_publicacion = $_POST['fecha_publicacion'] ?? null;
    $autor = $_POST['autor'] ?? null;

    $categoria = isset($_POST['categoria']) && $_POST['categoria'] !== ''
        ? (int) $_POST['categoria']
        : null;

    $etiquetas = isset($_POST['etiquetas'])
        ? array_map('intval', $_POST['etiquetas'])
        : [];

    $numero_paginas = isset($_POST['numero_paginas']) ? (int) $_POST['numero_paginas'] : null;
    $stock = isset($_POST['stock']) ? (int) $_POST['stock'] : null;
    $precio = isset($_POST['precio']) ? (float) $_POST['precio'] : null;

    return new Libro(
        $id,
        $titulo,
        $fecha_publicacion,
        $autor,
        $categoria,
        $etiquetas,
        $numero_paginas,
        $stock,
        $precio
    );
}

// Devuelve una fecha (Y-m-d) con formato d/m/Y
function formatear_fecha(?string $fecha): string
{
    if (!$fecha) {
        return '';
    }

    return date('d/m/Y', strtotime($fecha));
}

// Devuelve un precio con 2 decimales y símbolo del euro
function formatear_precio(?float $precio): string
{
    return number_format($precio ?? 0, 2, ',', '.') . ' €';
}
