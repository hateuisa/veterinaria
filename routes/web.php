<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// ==== Ej 2 · Nivel 1: consultas básicas ====

Route::get('/nivel1/mascotas', function () {
    return response()->json(DB::select('SELECT * FROM mascotas ORDER BY id'));
});

Route::get('/nivel1/mascotas/filtro/{valor}', function ($valor) {
    $mascotas = DB::select('SELECT * FROM mascotas WHERE especie = ? ORDER BY id', [$valor]);

    return response()->json($mascotas);
});

// ==== Ej 3 · Nivel 1: filtros y estadísticas ====

Route::get('/nivel1/mascotas/ligeros/{peso}', function ($peso) {
    $mascotas = DB::select(
        'SELECT * FROM mascotas WHERE peso_kg <= ? ORDER BY peso_kg, id',
        [$peso]
    );

    return response()->json($mascotas);
})->where('peso', '[0-9]+(?:\.[0-9]+)?');

Route::get('/nivel1/mascotas/stats', function () {
    $stats = DB::select('SELECT COUNT(*) AS total, AVG(peso_kg) AS media FROM mascotas');

    return response()->json($stats[0]);
});

// ==== Ej 4 · Nivel 1: inserción, actualización y borrado ====

Route::get('/nivel1/mascotas/insertar', function () {
    $ahora = now();
    DB::insert(
        'INSERT INTO mascotas (nombre, especie, raza, edad, peso_kg, dueno_id, created_at, updated_at)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
        ['Brisa', 'Perro', 'Mestizo', 3, '9.40', 1, $ahora, $ahora]
    );
    $id = DB::select('SELECT LAST_INSERT_ID() AS id')[0]->id;

    return response()->json(['id' => $id, 'mensaje' => 'Mascota creada'], 201);
});

Route::get('/nivel1/mascotas/actualizar/{id}/{valor}', function ($id, $valor) {
    if (!DB::select('SELECT id FROM mascotas WHERE id = ?', [$id])) {
        return response()->json(['mensaje' => 'Mascota no encontrada'], 404);
    }

    if ($valor > 999.99 || !preg_match('/^[0-9]+(?:\.[0-9]{1,2})?$/', $valor)) {
        return response()->json(['mensaje' => 'Peso máximo de 999.99 kg y dos decimales'], 422);
    }

    DB::update('UPDATE mascotas SET peso_kg = ?, updated_at = ? WHERE id = ?', [$valor, now(), $id]);

    return response()->json(['mensaje' => 'Peso actualizado']);
})->whereNumber('id')->where('valor', '[0-9]+(?:\.[0-9]+)?');

Route::get('/nivel1/mascotas/eliminar/{id}', function ($id) {
    $eliminadas = DB::delete('DELETE FROM mascotas WHERE id = ?', [$id]);

    if (!$eliminadas) {
        return response()->json(['mensaje' => 'Mascota no encontrada'], 404);
    }

    return response()->json(['mensaje' => 'Mascota eliminada']);
})->whereNumber('id');

Route::get('/nivel1/mascotas/{id}', function ($id) {
    $mascota = DB::select('SELECT * FROM mascotas WHERE id = ?', [$id])[0] ?? null;

    if (!$mascota) {
        return response()->json(['mensaje' => 'Mascota no encontrada'], 404);
    }

    return response()->json($mascota);
})->whereNumber('id');

Route::get('/nivel1/{ruta}', function () {
    return response()->json(['mensaje' => 'Ruta no encontrada'], 404);
})->where('ruta', '.*');

// ==== Ej 5 · Nivel 2: consultas básicas ====

Route::get('/nivel2/mascotas', function () {
    return response()->json(DB::table('mascotas')->orderBy('id')->get());
});

Route::get('/nivel2/mascotas/filtro/{valor}', function ($valor) {
    $mascotas = DB::table('mascotas')->where('especie', $valor)->orderBy('id')->get();

    return response()->json($mascotas);
});

// ==== Ej 6 · Nivel 2: filtros y estadísticas ====

Route::get('/nivel2/mascotas/ligeros/{peso}', function ($peso) {
    $mascotas = DB::table('mascotas')
        ->where('peso_kg', '<=', $peso)
        ->orderBy('peso_kg')
        ->orderBy('id')
        ->get();

    return response()->json($mascotas);
})->where('peso', '[0-9]+(?:\.[0-9]+)?');

Route::get('/nivel2/mascotas/buscar/{texto}', function ($texto) {
    $mascotas = DB::table('mascotas')->where('nombre', 'like', '%' . $texto . '%')->get();

    return response()->json($mascotas);
});

Route::get('/nivel2/stats', function () {
    $mascotas = DB::table('mascotas');

    return response()->json([
        'count' => $mascotas->count(),
        'avg' => $mascotas->avg('peso_kg'),
        'max' => $mascotas->max('peso_kg'),
        'min' => $mascotas->min('peso_kg'),
    ]);
});

// ==== Ej 7 · Nivel 2: inserción, actualización y borrado ====

Route::get('/nivel2/mascotas/insertar', function () {
    $ahora = now();
    DB::table('mascotas')->insert([
        'nombre' => 'Oliva',
        'especie' => 'Gato',
        'raza' => 'Europeo común',
        'edad' => 2,
        'peso_kg' => '4.20',
        'dueno_id' => 2,
        'created_at' => $ahora,
        'updated_at' => $ahora,
    ]);
    $id = (int) DB::connection()->getPdo()->lastInsertId();

    return response()->json(['id' => $id, 'mensaje' => 'Mascota creada'], 201);
});

Route::get('/nivel2/mascotas/actualizar/{id}/{valor}', function ($id, $valor) {
    if (!DB::table('mascotas')->where('id', $id)->exists()) {
        return response()->json(['mensaje' => 'Mascota no encontrada'], 404);
    }

    if ($valor > 999.99 || !preg_match('/^[0-9]+(?:\.[0-9]{1,2})?$/', $valor)) {
        return response()->json(['mensaje' => 'Peso máximo de 999.99 kg y dos decimales'], 422);
    }

    DB::table('mascotas')->where('id', $id)->update([
        'peso_kg' => $valor,
        'updated_at' => now(),
    ]);

    return response()->json(['mensaje' => 'Peso actualizado']);
})->whereNumber('id')->where('valor', '[0-9]+(?:\.[0-9]+)?');

Route::get('/nivel2/mascotas/eliminar/{id}', function ($id) {
    $eliminadas = DB::table('mascotas')->where('id', $id)->delete();

    if (!$eliminadas) {
        return response()->json(['mensaje' => 'Mascota no encontrada'], 404);
    }

    return response()->json(['mensaje' => 'Mascota eliminada']);
})->whereNumber('id');

Route::get('/nivel2/mascotas/{id}', function ($id) {
    $mascota = DB::table('mascotas')->where('id', $id)->first();

    if (!$mascota) {
        return response()->json(['mensaje' => 'Mascota no encontrada'], 404);
    }

    return response()->json($mascota);
})->whereNumber('id');

Route::get('/nivel2/{ruta}', function () {
    return response()->json(['mensaje' => 'Ruta no encontrada'], 404);
})->where('ruta', '.*');
