<?php

require_once __DIR__ .'/class/Libro.php';
require_once __DIR__ .'/class/TablaLibros.php';
require_once __DIR__ .'/libs/functions.php';

// Recoger id
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// Crear tabla y cargar libros de ejemplo
$tabla_libros = new TablaLibros();

$tabla_libros->addLibros();

// Buscar índice
$indice = $tabla_libros->getIndiceById($id);

if ($indice !== null) {

    // Eliminar libro
    $tabla_libros->delete($indice);
}

// Obtener datos
$libros = $tabla_libros->tlibros;

$categorias = TablaLibros::getCategorias();

$etiquetas = TablaLibros::getEtiquetas();

// Mostrar listado
include 'views/index.view.php';

?>
