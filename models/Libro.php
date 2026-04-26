<?php
// ============================================================
// MODEL — Libro
// ============================================================
// REGLA DE ORO: Este archivo NO genera HTML, NO hace echo,
// NO conoce $_GET ni $_POST.
// Su único trabajo: gestionar los datos de los libros.
// ============================================================

class Libro
{
    // TODO 11: Define el array estático $catalogo con al menos 5 libros.
    // Cada libro debe tener estas claves:
    //   'id'          → entero único
    //   'titulo'      → string
    //   'autor'       → string
    //   'genero'      → string  (ej: 'Novela', 'Ciencia', 'Historia', 'Tecnología')
    //   'anio'        → entero
    //   'precio'      → entero (en pesos colombianos)
    //   'descripcion' → string
    //   'color'       → string hex (ej: '#16a085') — para el estilo de la tarjeta
    //
    // Sugerencias de libros:
    //   Cien años de soledad (García Márquez), Cosmos (Sagan),
    //   Sapiens (Harari), Clean Code (Martin), El principito (Saint-Exupéry)
    private static array $catalogo;
     public static function init(){ [
        [
            'id' => 1,
            'titulo' => 'cien años de soledad',
            'autor' => 'Gabriel García Márquez',
            'genero' => 'Novela',
            'año' => 1967,
            'precio' => number_format(39, 3, '.'),
            'Descripcion' => 'La historia de la famili buendía en el plueblo ficticio de Macondo.',
            'Color' => '#FFFF00'
        ],

        [
            'id' => 2,
            'titulo' => 'Cosmo',
            'autor' => 'Carl Sagan',
            'genero' => 'Ciencia',
            'año' => 1980,
            'precio' => number_format(167, 3, '.'),
            'Descripcion' => 'viaja a travez del tiempo y el espacio explorando la naturalza del universo.',
            'Color' => '#2980d9'
        ],

        [
            'id' => 3,
            'titulo' => 'Sapiens',
            'autor' => 'Yuval Noah Harari',
            'genero' => 'Historia',
            'año' => 2011,
            'precio' => number_format(55, 3, '.'),
            'Descripcion' => 'Una breve historia de la humanidad,
        desde los primeros humanos hasta hoy.',
            'Color' => '#d35400'
        ],

        [
            'id' => 4,
            'titulo' => 'Clean Code',
            'autor' => 'Robert C. Martin',
            'genero' => 'Técnologia',
            'año' => 2008,
            'precio' => number_format(23, 3, '.'),
            'Descripcion' => 'Manual de artesanía ágil para escribir codigo limpio y mantenible.',
            'Color' => '#2c3e50'
        ],

        [
            'id' => 5,
            'titulo' => 'El principito',
            'autor' => 'Antoine de Saint-Exupéry',
            'genero' => 'Novela',
            'año' => 1943,
            'precio' => number_format(150, 3, '.'),
            'Descripcion' => 'Un relato filosófico sobre la importancia de la inocecia y los lazos humanos. ',
            'Color' => '#f1c40f'
        ]
    ];
    }
    // TODO 12: Implementa todos() — retorna todo el array $catalogo
    public static function todos(): array
    {
        return self::$catalogo;
    }

    // TODO 13: Implementa buscar($id) — retorna el libro con ese id,
    //          o null si no existe.
    //          Recorre $catalogo con foreach y compara $libro['id'] === $id
    public static function buscar(int $id): ?array
    {
        foreach (self::$catalogo as $libro) {
            if ($libro['id'] === $id) {
                return $libro;
            }
        }
                return null;
    }

    // TODO 14: Implementa porGenero($genero) — retorna solo los libros
    //          cuyo 'genero' coincida con $genero.
    //          Pista: array_filter() + array_values()
    public static function porGenero(string $genero): array
    {
        $filtros = array_filter(self::$catalogo, function ($libro) use ($genero){
           return strtolower($libro['$genero']) === strtolower($genero); 
        });
        $valor_del_filtrado = array_values($filtros);
        return $valor_del_filtrado;
    }

    // TODO 15: Implementa generos() — retorna la lista de géneros únicos.
    //          Pista: array_unique() + array_column()
    public static function generos(): array
    {
        $lista_de_genero = array_column(self::$catalogo, '$genero');
        $unicos_generos = array_unique($lista_de_genero);
        return $unicos_generos;
    }

    // Helper: formatea precio como "$ 45.000"
    public static function formatearPrecio(int $precio): string
    {
        return '$ ' . number_format($precio, 0, ',', '.');
    }
}
