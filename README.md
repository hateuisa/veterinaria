# Veterinaria · Acceso a datos en Laravel 12

Práctica individual de **Harold Hernández · 2.º DAW**. La aplicación permite consultar y modificar las fichas de seis mascotas y sus tres dueños. Las mismas operaciones se resuelven con SQL directo, Query Builder y Eloquent para comparar cómo cambia el código sobre los mismos datos.

[Comparativa y reflexión personal](COMPARATIVA.md) · [Código de las rutas](routes/web.php) · [Modelo Mascota](app/Models/Mascota.php) · [Modelo Dueno](app/Models/Dueno.php)

## Instalación local

Necesitas Git, Composer, PHP con `pdo_mysql` y MySQL o MariaDB. Usa PHP 8.4.1 o superior compatible con [composer.lock](composer.lock). El entorno de desarrollo usa PHP 8.4.27 y MariaDB en XAMPP.

Con el servidor de base de datos arrancado, abre PowerShell y ejecuta estos pasos en una carpeta nueva.

```powershell
git clone https://github.com/hateuisa/veterinaria.git
Set-Location veterinaria
composer install
Copy-Item .env.example .env
php artisan key:generate
```

En `.env`, sustituye la configuración de base de datos por estas líneas y ajusta las credenciales locales. Usa una base vacía para la práctica. Mantén `.env` fuera de Git.

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=veterinaria
DB_USERNAME=TU_USUARIO
DB_PASSWORD="TU_CONTRASEÑA"
```

```powershell
php artisan migrate
php artisan serve --host=127.0.0.1 --port=8000
```

Si Laravel pregunta si debe crear `veterinaria`, confirma con `yes`. Las [migraciones](database/migrations) cargan los datos iniciales. El [seeder](database/seeders/MascotasSeeder.php) es opcional y comprueba la combinación de nombre, especie y dueño antes de insertar.

## Primera consulta

Abre [las mascotas de hasta 4 kg](http://127.0.0.1:8000/nivel1/mascotas/ligeros/4). Con los datos iniciales aparecen Coffe (0,50 kg) y Coco (4,00 kg), en ese orden. El límite incluye a Coco. La [misma consulta con Query Builder](http://127.0.0.1:8000/nivel2/mascotas/ligeros/4) devuelve ambas mascotas.

En [Eloquent con dueños](http://127.0.0.1:8000/nivel3/mascotas-con-dueno), cada mascota incluye su dueño y una ficha como «Coco (Gato) · 4.00 kg».

## Rutas de la práctica

Todas usan GET y devuelven JSON. Añade el prefijo del nivel a cada ruta de la tabla. Por ejemplo, `/nivel2` y `/stats` forman [`/nivel2/stats`](http://127.0.0.1:8000/nivel2/stats).

| Operación | SQL directo · `/nivel1` | Query Builder · `/nivel2` | Eloquent · `/nivel3` |
|---|---|---|---|
| Listar | `/mascotas` | `/mascotas` | `/mascotas` |
| Consultar por ID | `/mascotas/{id}` | `/mascotas/{id}` | `/mascotas/{id}` |
| Filtrar por especie exacta | `/mascotas/filtro/{valor}` | `/mascotas/filtro/{valor}` | `/mascotas/filtro/{valor}` |
| Filtrar por peso máximo | `/mascotas/ligeros/{peso}` | `/mascotas/ligeros/{peso}` | — |
| Estadísticas de peso | `/mascotas/stats` | `/stats` | — |
| Buscar por nombre | — | `/mascotas/buscar/{texto}` | — |
| Consultar con findOrFail | — | — | `/mascotas/{id}/seguro` |
| Incluir al dueño | — | — | `/mascotas-con-dueno` |
| Insertar | `/mascotas/insertar` | `/mascotas/insertar` | `/mascotas/insertar` |
| Actualizar peso | `/mascotas/actualizar/{id}/{valor}` | `/mascotas/actualizar/{id}/{valor}` | `/mascotas/actualizar/{id}` |
| Eliminar | `/mascotas/eliminar/{id}` | `/mascotas/eliminar/{id}` | `/mascotas/eliminar/{id}` |

## Probar cambios sin perder los datos iniciales

> **Solo para uso local.** Por el enunciado, las escrituras también usan GET. Cada recarga de una ruta de inserción añade otra fila.

1. Abre una sola vez `/nivel3/mascotas/insertar` y anota el ID devuelto para Laki. Los niveles 1 y 2 insertan a Maki y Trevor, respectivamente.
2. Sustituye `{id}` por ese ID en `/nivel3/mascotas/actualizar/{id}?peso=6.25`. Usa punto decimal. Si omites `?peso=6.25`, se guardan 7,50 kg.
3. Comprueba el peso en `/nivel3/mascotas/{id}`. Elimina solo esa fila con `/nivel3/mascotas/eliminar/{id}`.
4. Vuelve a consultar las estadísticas del nivel 2. Deben quedar 6 mascotas, con media de 6,416667 kg, mínimo de 0,50 kg y máximo de 10 kg.

## Ayuda

Un filtro sin coincidencias devuelve `[]` con HTTP 200. Un ID inexistente devuelve HTTP 404. Para comprobar las rutas disponibles ejecuta `php artisan route:list --path=nivel`. Si falla la conexión, comprueba que MySQL esté iniciado y que el puerto y las credenciales coincidan con `.env`.

Para comunicar un problema, abre una [incidencia](https://github.com/hateuisa/veterinaria/issues) con la ruta y el resultado que has obtenido. Evita incluir contraseñas o el contenido de `.env`.
