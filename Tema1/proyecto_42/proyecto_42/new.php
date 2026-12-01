<?php

require_once __DIR__ .'/class/Libro.php';
require_once __DIR__ .'/class/TablaLibros.php';
require_once __DIR__ .'/libs/functions.php';

$categorias = TablaLibros::getCategorias();

$etiquetas = TablaLibros::getEtiquetas();

include 'views/new.view.php';

?>
