
<?php
//cargar
require_once __DIR__ .'/class/Libro.php';
require_once __DIR__ .'/class/TablaLibros.php';
require_once __DIR__ .'/libs/functions.php';

// recogemos el id 
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0 ;

// creo tabla y cargar libros de ejemplo
$tabla_libros = new TablaLibros();

$tabla_libros->addLibros();

// buscamos el indice del libro
$indice = $tabla_libros->getIndiceById($id);



// leemos el libro
$libro = $tabla_libros->read($indice);

// obtenemos la categoria y etiqueta dell libro
$categorias = TablaLibros::getCategorias();

$etiquetas = TablaLibros::getEtiquetas();


include 'views/edit.view.php';

?>
