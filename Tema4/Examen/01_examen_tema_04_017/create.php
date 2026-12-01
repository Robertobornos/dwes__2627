<?php

require_once __DIR__ .'/class/Libro.php';
require_once __DIR__ .'/class/TablaLibros.php';
require_once __DIR__ .'/libs/functions.php';

// xrear tabla y cargar libros de ejemplo
$tabla_libros = new TablaLibros();

$tabla_libros->addLibros();

// crear nuevo libro con los datos del formulario
$libro = recoger_libro(count($tabla_libros->tlibros) + 1);

// añadir libro
$tabla_libros->create($libro);

// obtener datos para la vista
$libros = $tabla_libros->tlibros;


$categorias = TablaLibros::getCategorias();

$etiquetas = TablaLibros::getEtiquetas();

include 'views/index.view.php';

?>