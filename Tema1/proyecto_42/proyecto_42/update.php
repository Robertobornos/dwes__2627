<?php

require_once __DIR__ .'/class/Libro.php';
require_once __DIR__ .'/class/TablaLibros.php';
require_once __DIR__ .'/libs/functions.php';

// Recoger id
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// Crear tabla y cargar libros de ejemplo
$tabla_libros = new TablaLibros();

$tabla_libros->addLibros();

// Buscar posición
$indice = $tabla_libros->getIndiceById($id);

if ($indice === null) {
    header('Location: index.php');
    exit;
}

// Crear libro actualizado con los datos del formulario
$libro_actualizado = recoger_libro($id);

// Actualizar libro
$tabla_libros->update($indice, $libro_actualizado);

// Obtener datos
$libros = $tabla_libros->tlibros;

$categorias = TablaLibros::getCategorias();

$etiquetas = TablaLibros::getEtiquetas();

// Mostrar listado
include 'views/index.view.php';

?>
