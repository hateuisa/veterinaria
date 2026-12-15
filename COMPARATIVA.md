# Ejercicio 10 · Acceso a datos en Veterinaria

## Listar todas las mascotas

En [routes/web.php](routes/web.php), cada listado ocupa tres líneas contando la apertura y el cierre de la ruta. La consulta y la respuesta JSON comparten una sola línea.

| Criterio | SQL directo | Query Builder | Eloquent |
|---|---|---|---|
| Expresión de consulta | `DB::select('SELECT * FROM mascotas ORDER BY id')` | `DB::table('mascotas')->orderBy('id')->get()` | `Mascota::all()` |
| Líneas de consulta | 1 | 1 | 1 |
| ¿Hay que escribir SQL? | Sí. Los valores dinámicos van en parámetros separados. | No en estas consultas. Laravel genera el SQL a partir de métodos. | No en estas consultas. El modelo representa la tabla. |
| Resultado antes de convertirlo a JSON | Array de objetos `stdClass` | Colección de objetos `stdClass` | Colección de modelos `Mascota` |
| Orden | Por ID ascendente | Por ID ascendente | `all()` no garantiza un orden concreto |
| Legibilidad | Permite ver la sentencia completa y revisar los parámetros. | Se distinguen bien el filtro de peso y la ordenación. | Es el más breve para listar y permite leer la relación con el dueño por su nombre. |
| Uso en un proyecto real | Consultas específicas del motor que necesiten SQL preciso. | Informes y agregaciones como la media de peso. | Gestión de fichas de mascotas y sus dueños. |

## Decisión para esta aplicación

Eloquent encaja en las fichas porque `Mascota::with('dueno')->get()` carga los dueños de forma anticipada y evita una consulta por cada mascota. El modelo también centraliza el formato del peso y la limpieza del nombre. Para las estadísticas de una clínica, Query Builder permite obtener los agregados sin convertir cada fila en un modelo.

Por ejemplo, los tres listados devuelven un array JSON, pero solo el de Eloquent añade `ficha` con valores como «Milo (Gato) · 4.60 kg». La diferencia se aprecia aunque los tres listados ocupen las mismas líneas.

## Mi reflexión personal

**Para completar por Harold.** ¿Qué método te resultó más fácil al filtrar por especie? ¿Cuál elegirías para una clínica real? Explica tu elección en dos o tres frases con un ejemplo de esta práctica.
