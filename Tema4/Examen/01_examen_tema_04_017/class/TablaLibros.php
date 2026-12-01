<?php


class TablaLibros
{
    public array $tlibros;

    public function __construct()
    {
        $this->tlibros = [];
    }

    // añadir libro
    public function create(Libro $libro): void
    {
        $this->tlibros[] = $libro;
    }

    // leer libro
    public function read(int $indice): ?Libro
    {
        return $this->tlibros[$indice] ?? null;
    }

    // actuliza el libro
    public function update(int $indice, Libro $libro): void
    {
        if (isset($this->tlibros[$indice])) {
            $this->tlibros[$indice] = $libro;
        }
    }

    // delete , maestro lo hago porque lo pone en los apuntes pero el fichero delete.php esta vacio
    public function delete(int $indice): void
    {
        if (isset($this->tlibros[$indice])) {
            unset($this->tlibros[$indice]);
            $this->tlibros = array_values($this->tlibros);
        }
    }

    // libros de ejemplo
    public function addLibros(): void
    {
        $this->tlibros = [
                new Libro(1, 'El roberto', '2018-04-12', 'Marta', 0, [0, 4], 320, 15, 18.90),
                new Libro(2,'El marchante','2020-02-02', 'Oscar', 0,[1,5],632,23,9.2),
                new Libro(3,'PHP history','1999-12-02', 'Ramon', 0,[3,2],322,31,5.2),
                new Libro(4,'Ubrique','1986-01-07', 'Paquito', 0,[5,2],222,23,6.2),
                new Libro(5,'AAA','2023-04-22', 'PABLO', 0,[3,2],342,3,9.2)
           
        ];
    }


    //para obetener las categorias de los libros 
   
    public static function getCategorias(): array
    {
        return [
            0 => 'Novela',
            1 => 'Ciencia ficción',
            2 => 'Historia',
            3 => 'Informática',
            4 => 'Anime',
            5 => 'Infantil'
        ];
    }

//funcion para obtener las etiquetas 
    public static function getEtiquetas(): array
    {
        return [
            0 => 'A',
            1 => 'Novedad',
            2 => 'Oferta',
            3 => 'Clásico',
            4 => 'Recomendado',
            5 => 'Edición limitada'
        ];
    }

//funcion para obtener el indie del ids
    public function getIndiceById(int $id): ?int
    {
        foreach ($this->tlibros as $indice => $libro) {
            if ($libro->id === $id) {
                return $indice;
            }
        }

        return null;
    }

    // convertir índices de etiquetas en nombres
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
