<?php

/*
    fichero: Libro.php
*/

/**
 * Clase Libro
 *
 * @description Clase que representa un libro con propiedades y métodos para manejar su información. POO sin encapsulamiento.
 *
 * @atributos:
 *  - $id: Identificador único del libro.
 *  - $titulo: título del libro.
 *  - $fecha_publicacion: fecha de publicación del libro.
 *  - $autor: autor del libro.
 *  - $categoria: índice de la categoría (array de categorías predefinidas).
 *  - $etiquetas: array con los índices de las etiquetas asignadas.
 *  - $numero_paginas: número de páginas del libro.
 *  - $stock: unidades disponibles.
 *  - $precio: precio del libro.
 *
 * @métodos:
 *  - constructor: parámetros opcionales
 */

class Libro
{
    public ?int $id;
    public ?string $titulo;
    public ?string $fecha_publicacion;
    public ?string $autor;
    public ?int $categoria;
    public ?array $etiquetas;
    public ?int $numero_paginas;
    public ?int $stock;
    public ?float $precio;

    public function __construct(
        ?int $id = null,
        ?string $titulo = null,
        ?string $fecha_publicacion = null,
        ?string $autor = null,
        ?int $categoria = null,
        ?array $etiquetas = [],
        ?int $numero_paginas = null,
        ?int $stock = null,
        ?float $precio = null
    ) {
        $this->id = $id;
        $this->titulo = $titulo;
        $this->fecha_publicacion = $fecha_publicacion;
        $this->autor = $autor;
        $this->categoria = $categoria;
        $this->etiquetas = $etiquetas;
        $this->numero_paginas = $numero_paginas;
        $this->stock = $stock;
        $this->precio = $precio;
    }
}
