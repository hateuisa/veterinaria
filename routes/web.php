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
