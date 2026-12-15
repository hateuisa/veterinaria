<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MascotasSeeder extends Seeder
{
    public static function registros(): array
    {
        $ahora = now();

        return [
            [
                'nombre' => 'Luna',
                'especie' => 'Perro',
                'raza' => 'Labrador',
                'edad' => 5,
                'peso_kg' => '28.40',
                'dueno_id' => 1,
                'created_at' => $ahora,
                'updated_at' => $ahora,
            ],
            [
                'nombre' => 'Milo',
                'especie' => 'Gato',
                'raza' => 'Europeo común',
                'edad' => 3,
                'peso_kg' => '4.60',
                'dueno_id' => 2,
                'created_at' => $ahora,
                'updated_at' => $ahora,
            ],
            [
                'nombre' => 'Nube',
                'especie' => 'Conejo',
                'raza' => 'Belier',
                'edad' => 2,
                'peso_kg' => '1.90',
                'dueno_id' => 3,
                'created_at' => $ahora,
                'updated_at' => $ahora,
            ],
            [
                'nombre' => 'Toby',
                'especie' => 'Perro',
                'raza' => 'Beagle',
                'edad' => 4,
                'peso_kg' => '12.50',
                'dueno_id' => 2,
                'created_at' => $ahora,
                'updated_at' => $ahora,
            ],
            [
                'nombre' => 'Kira',
                'especie' => 'Gato',
                'raza' => 'Siamés',
                'edad' => 6,
                'peso_kg' => '3.80',
                'dueno_id' => 1,
                'created_at' => $ahora,
                'updated_at' => $ahora,
            ],
            [
                'nombre' => 'Coco',
                'especie' => 'Conejo',
                'raza' => 'Enano holandés',
                'edad' => 1,
                'peso_kg' => '1.20',
                'dueno_id' => 3,
                'created_at' => $ahora,
                'updated_at' => $ahora,
            ],
        ];
    }

    public function run(): void
    {
        foreach (self::registros() as $mascota) {
            DB::table('mascotas')->updateOrInsert(
                [
                    'nombre' => $mascota['nombre'],
                    'especie' => $mascota['especie'],
                    'dueno_id' => $mascota['dueno_id'],
                ],
                fn (bool $existe): array => $existe ? [] : $mascota
            );
        }
    }
}
