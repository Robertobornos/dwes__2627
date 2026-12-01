<?php

/*
    Ejemplo: conexión objeto de la clase mysqli
    Servidor: localhost
    Base de Datos: dwes_tienda
    Usuario: user_dwes_tienda
    Contraseña: 123456
    Obtener todos los productos de la tabla productos
*/

declare(strict_types=1);
// Conexión a la base de datos
$conexion = new mysqli('localhost', 'user_dwes_tienda', '123456', 'dwes_tienda');
// Comprobamos si hay error de conexión
// Ya no es necesario a partir de la version PHP 8.1, ya que mysqli lanza una excepción en caso de error
if ($conexion->connect_errno) {
    echo "Error al conectar con la base de datos: " . $conexion->connect_error;
    exit();
}
// Juego de caracteres en español UTF-8
$conexion->set_charset('utf8mb4');
// Consulta a la base de datos
$resultado = $conexion->query('SELECT * FROM productos');

var_dump($resultado);