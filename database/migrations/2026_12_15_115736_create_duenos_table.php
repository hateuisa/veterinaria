<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('duenos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('telefono');
            $table->timestamps();
        });

        $ahora = now();

        DB::table('duenos')->insert([
            [
                'id' => 1,
                'nombre' => 'Sofia Carrillo',
                'telefono' => '000000001',
                'created_at' => $ahora,
                'updated_at' => $ahora,
            ],
            [
                'id' => 2,
                'nombre' => 'Barbara Sandoval',
                'telefono' => '000000002',
                'created_at' => $ahora,
                'updated_at' => $ahora,
            ],
            [
                'id' => 3,
                'nombre' => 'Samuel Hernandez',
                'telefono' => '000000003',
                'created_at' => $ahora,
                'updated_at' => $ahora,
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('duenos');
    }
};
