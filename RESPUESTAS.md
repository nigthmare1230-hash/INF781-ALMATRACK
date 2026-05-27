PARTE F — Pregunta teórica (5 pts)
¿Por qué Spatie/laravel-permission cachea los permisos y qué problema de seguridad o consistencia ocurre si olvidas limpiar esa caché tras un cambio en producción?

Spatie cachea los permisos porque consultarlos en cada request requeriría múltiples JOINs
a la base de datos (`roles`, `permissions`, `model_has_roles`, `role_has_permissions`), lo que
degrada el rendimiento. Al cachear la matriz completa de roles y permisos al inicio de cada
request (por defecto con el driver de caché de Laravel), el overhead de autorización se reduce
a una sola carga en memoria.

Problema de consistencia/seguridad:
Si en producción un administrador revoca un permiso
crítico —por ejemplo, elimina el permiso `eliminar productos` del rol `supervisor`— pero olvida
llamar a `app(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions()`, la caché
seguirá devolviendo la versión antigua. Durante el tiempo de expiración del caché (que puede ser
de minutos u horas), los supervisores **continuarán pudiendo eliminar productos** aunque en la
base de datos ya no tengan ese permiso. Es un caso de *privilege lingering*: el privilegio persiste
más allá de su revocación. En un contexto de auditoría o incidente de seguridad, esto implica que
acciones no autorizadas se ejecutaron con cobertura aparente del sistema. La solución oficial es
llamar a `forgetCachedPermissions()` inmediatamente tras cualquier cambio en la asignación de roles
o permisos, tal como se hace en el `RoleController` de este proyecto.

---

PARTE D — Punto 13: Por qué la separación de guards garantiza que un token de repartidor no puede evadir la seguridad web

Spatie/laravel-permission registra cada permiso como una entidad independiente por `guard_name`
en la tabla `permissions`. Así, `ver productos` del guard `web` y `ver productos` del guard `api`
son **registros distintos** en la base de datos, sin relación entre sí.

Cuando un repartidor realiza una petición con su token Sanctum a `/api/products`, Laravel activa
el guard `api`. El middleware `permission:ver productos` busca ese permiso **en el guard activo**
(`api`), lo encuentra, y permite el acceso. Pero si el mismo token intenta `POST /api/products`
(crear un producto), el middleware `permission:crear productos` busca ese permiso en el guard `api`
y **no lo encuentra**, porque solo fue registrado en el guard `web`. El resultado es HTTP 403 antes
de que el request llegue al controlador.

Esta separación es arquitectónica, no condicional: no existe ninguna rama de código que un atacante
pueda manipular para cruzar de un guard al otro. Incluso si el repartidor conoce las rutas web
(`/products`), esas rutas usan `auth:web` (sesión con cookie), que requiere un login de sesión
distinto al token Sanctum. Un token de la API **nunca** puede autenticar una sesión web, y
viceversa. Los dos universos de autenticación son compartimentos estancos.

---

*AlmaTrack SRL · Laravel 13 · PHP 8.3 · Spatie Permission ^7.0*
