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
                'nombre' => 'Coco',
                'especie' => 'Gato',
                'raza' => 'Siamés',
                'edad' => 2,
                'peso_kg' => '4.00',
                'dueno_id' => 1,
                'created_at' => $ahora,
                'updated_at' => $ahora,
            ],
            [
                'nombre' => 'Liliy',
                'especie' => 'Perro',
                'raza' => 'French',
                'edad' => 17,
                'peso_kg' => '8.00',
                'dueno_id' => 2,
                'created_at' => $ahora,
                'updated_at' => $ahora,
            ],
            [
                'nombre' => 'Coffe',
                'especie' => 'Cobaya',
                'raza' => 'Americana',
                'edad' => 1,
                'peso_kg' => '0.50',
                'dueno_id' => 3,
                'created_at' => $ahora,
                'updated_at' => $ahora,
            ],
            [
                'nombre' => 'Harold',
                'especie' => 'Perro',
                'raza' => 'Común',
                'edad' => 17,
                'peso_kg' => '10.00',
                'dueno_id' => 1,
                'created_at' => $ahora,
                'updated_at' => $ahora,
            ],
            [
                'nombre' => 'Sofi',
                'especie' => 'Gato',
                'raza' => 'Común',
                'edad' => 10,
                'peso_kg' => '6.00',
                'dueno_id' => 2,
                'created_at' => $ahora,
                'updated_at' => $ahora,
            ],
            [
                'nombre' => 'Zafi',
                'especie' => 'Perro',
                'raza' => 'Husky',
                'edad' => 3,
                'peso_kg' => '10.00',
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
