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
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('mascotas');
    }
};
