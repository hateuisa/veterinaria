<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mascotas', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('especie');
            $table->string('raza');
            $table->unsignedSmallInteger('edad');
            $table->decimal('peso_kg', 5, 2)->unsigned();
            $table->foreignId('dueno_id')->constrained('duenos');
            $table->timestamps();
        });

        $ahora = now();

        DB::table('mascotas')->insert([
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
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('mascotas');
    }
};
