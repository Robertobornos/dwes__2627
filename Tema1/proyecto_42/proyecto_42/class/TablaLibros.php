<?php

/*
Archivo: TablaLibros.php
Descripción: Clase TablaLibros, se trata de un array de objetos de la clase Libro.
Características: POO sin encapsulamiento.
Atributos:
- tlibros []
Métodos:
- constructor. Inicializa la tabla a un array vacío.
- create() - añade un nuevo objeto Libro a la tabla.
- read() - Devuelve un objeto Libro a partir del índice.
- update() - Actualiza los detalles de un libro, los parámetros son el índice y el objeto Libro.
- delete() - Elimina un objeto Libro a partir del índice.
- addLibros() - añade a la tabla al menos 5 objetos de la clase Libro.
- getCategorias() - array con todas las categorías (estático)
- getEtiquetas() - array con todas las etiquetas (estático)
- getIndiceById() - devuelve el índice de un libro a partir de su id
- indice_etiquetas_a_nombres() - convierte índices de etiquetas en nombres
*/

class TablaLibros
{
    public array $tlibros;

    public function __construct()
    {
        $this->tlibros = [];
    }

    // Añadir libro
    public function create(Libro $libro): void
    {
        $this->tlibros[] = $libro;
    }

    // Leer libro
    public function read(int $indice): ?Libro
    {
        return $this->tlibros[$indice] ?? null;
    }

    // Actualizar libro
    public function update(int $indice, Libro $libro): void
    {
        if (isset($this->tlibros[$indice])) {
            $this->tlibros[$indice] = $libro;
        }
    }

    // Eliminar libro
    public function delete(int $indice): void
    {
        if (isset($this->tlibros[$indice])) {
            unset($this->tlibros[$indice]);
            $this->tlibros = array_values($this->tlibros);
        }
    }

    // Libros de ejemplo
    public function addLibros(): void
    {
        $this->tlibros = [
            new Libro(1, 'El faro de cristal', '2018-04-12', 'Marta Ledesma', 0, [0, 4], 320, 15, 18.90),
            new Libro(2, 'Naves de papel', '2021-09-03', 'Ignacio Brea', 1, [1, 2], 280, 8, 14.50),
            new Libro(3, 'Crónicas del Guadalete', '2015-01-20', 'Elena Cobos', 2, [3], 450, 4, 24.95),
            new Libro(4, 'Programar sin miedo', '2023-03-15', 'Raúl Santillana', 3, [1, 4], 380, 25, 32.00),
            new Libro(5, 'Cuentos de la luna menguante', '2019-11-28', 'Sofía Arjona', 5, [0, 2, 5], 96, 40, 9.99)
        ];
    }

    // Obtener categorías
    public static function getCategorias(): array
    {
        return [
            0 => 'Novela',
            1 => 'Ciencia ficción',
            2 => 'Historia',
            3 => 'Informática',
            4 => 'Ensayo',
            5 => 'Infantil'
        ];
    }

    // Obtener etiquetas
    public static function getEtiquetas(): array
    {
        return [
            0 => 'Bestseller',
            1 => 'Novedad',
            2 => 'Oferta',
            3 => 'Clásico',
            4 => 'Recomendado',
            5 => 'Edición limitada'
        ];
    }

    // Buscar posición mediante id
    public function getIndiceById(int $id): ?int
    {
        foreach ($this->tlibros as $indice => $libro) {
            if ($libro->id === $id) {
                return $indice;
            }
        }

        return null;
    }

    // Convertir índices de etiquetas en nombres
    public function indice_etiquetas_a_nombres(array $indices): array
    {
        $etiquetas = self::getEtiquetas();

        $nombres = [];

        foreach ($indices as $indice) {
            if (isset($etiquetas[$indice])) {
                $nombres[] = $etiquetas[$indice];
            }
        }

        return $nombres;
    }
}
