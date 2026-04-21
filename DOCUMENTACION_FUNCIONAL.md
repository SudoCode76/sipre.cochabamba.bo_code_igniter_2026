# Documentacion Funcional de SIPRE

## 1. Vision general

SIPRE es una aplicacion web legacy construida sobre CodeIgniter 3.1.3. El sistema esta orientado a la gestion de proyectos, items, insumos, parametros y permisos de usuario. Su funcionamiento es principalmente server-rendered: los controladores consultan la base de datos PostgreSQL, preparan arreglos de datos y renderizan vistas PHP ubicadas en `application/views/`.

El punto de entrada real de la aplicacion es `index.php` en la raiz del proyecto. A partir de ahi, CodeIgniter carga configuraciones, helpers, librerias y el modelo principal autoloaded.

## 2. Stack tecnico real

- Framework: CodeIgniter 3.1.3
- Lenguaje: PHP
- Base de datos: PostgreSQL
- Renderizado: vistas PHP tradicionales
- Sesiones: archivos (`files` driver)
- Autenticacion: tabla `usuario` con contrasena en MD5 sobre texto en mayusculas
- Auditoria: helper `audit()` escribiendo en tabla `auditoria`

## 3. Estructura general del proyecto

### Directorios clave

- `application/controllers/`: logica principal por modulo
- `application/models/`: acceso a datos reutilizable
- `application/views/`: plantillas HTML/PHP
- `application/helpers/`: helpers globales, especialmente `main_helper.php`
- `application/config/`: configuracion general, rutas, base de datos, autoload
- `system/`: core de CodeIgniter
- `public/` e `img/`: archivos estaticos y uploads

### Archivos importantes

- `index.php`: bootstrap de CodeIgniter
- `application/config/routes.php`: mapa principal de rutas
- `application/config/autoload.php`: carga automatica de librerias, helpers y modelo principal
- `application/config/config.php`: configuracion base del sistema
- `application/config/database.php`: configuracion legacy de BD
- `application/config/development/database.php`: configuracion para Docker/desarrollo
- `application/config/development/config.php`: override de sesiones para Docker

## 4. Como arranca una peticion

1. Apache resuelve la URL usando `.htaccess`.
2. Si la URL no corresponde a un archivo fisico, se redirige a `index.php/...`.
3. CodeIgniter carga configuracion base y, si existe, overrides por entorno (`development`).
4. Se cargan automaticamente:
   - librerias: `database`, `session`, `form_validation`, `breadcrumbs`, `pdf`, `user_agent`
   - helpers: `html`, `url`, `language`, `form`, `cookie`, `text`, `main`, `date`
   - modelo: `main_model` con alias `$this->main`
5. El router identifica controlador y metodo a ejecutar.
6. El controlador consulta la base de datos, valida permisos, arma `$data` y renderiza una vista.

## 5. Logica de autenticacion

La autenticacion esta centralizada principalmente en `application/helpers/main_helper.php` y tambien existe `application/controllers/Auth.php`.

### Flujo de login real

1. Si el usuario no tiene sesion, varios controladores llaman a `login()` del helper.
2. El formulario envia:
   - `login`
   - `pass`
3. El sistema transforma ambos a mayusculas antes de validar.
4. La contrasena se compara como:

```php
md5(strtoupper(set_value('pass')))
```

5. La busqueda se hace sobre la tabla `usuario` filtrando tambien `estado = 'AC'`.
6. Si coincide:
   - se guarda `usuario` en sesion
   - se guarda `is_logged_in = TRUE`
   - se hace `redirect(current_url())`
7. Si falla, se usa `flashdata` para mostrar mensaje y se vuelve a la pantalla actual.

### Datos de sesion relevantes

- `usuario`: objeto completo del usuario autenticado
- `is_logged_in`: bandera booleana de sesion activa

### Logout

Se realiza destruyendo la sesion y redirigiendo a login.

## 6. Logica de permisos

El sistema aplica control de acceso por rol y funcion.

### Como funciona

1. Cada usuario tiene un `rol` en la tabla `usuario`.
2. Los permisos se almacenan en la tabla `permiso`.
3. La tabla `funcion` define la relacion entre:
   - clase/controlador
   - metodo/accion
4. `Main_model::get_permissions($role_id)` arma la lista efectiva de permisos para el usuario actual.

### Regla especial

- El rol `1` se trata como administrador total en varios controladores (`Administrador`, `Proyecto`, `Parametros`, `Items`, `Insumo`): si `rol == 1`, el acceso se concede sin revisar permiso por permiso.

### Validacion en controladores

Muchos controladores modernos implementan `check_permissions()` en su constructor:

1. Si no hay sesion, redirige a `login`
2. Si el rol es `1`, permite acceso total
3. Si no, compara el controlador y metodo actual contra la lista de permisos del rol
4. Si no hay coincidencia, redirige a `no_autorizado`

## 7. Auditoria

El helper `audit($proceso)` registra actividad del usuario en la tabla `auditoria`.

### Que guarda

- nombre completo del usuario autenticado
- fecha y hora
- descripcion del proceso
- direccion IP

### Donde se usa

Se invoca frecuentemente despues de:

- listados
- registros
- ediciones
- eliminaciones
- procesos especiales como recalculos o conversiones

Esto hace que el sistema tenga trazabilidad funcional bastante fuerte, aunque no por hooks automaticos, sino por llamadas explicitas dentro de los controladores.

## 8. Modelo de acceso a datos

El corazon de acceso a datos es `application/models/Main_model.php`.

### Helpers de consulta mas usados

- `get()`
- `getSelect()`
- `getList()`
- `getListSelect()`
- `getListOrder()`
- `total()`
- `insert()`
- `update()`
- `delete()`
- `dropdown()`

### Patron dominante

Los controladores no suelen escribir SQL completo todo el tiempo. En cambio:

1. arman joins con `$this->db->join(...)`
2. definen campos `select`
3. llaman a `Main_model`
4. pasan el resultado a vistas

Esto produce una arquitectura muy acoplada al query builder de CodeIgniter.

## 9. Modulos principales del sistema

## 9.1. Modulo Welcome

Archivo principal: `application/controllers/Welcome.php`

### Responsabilidad

- funciona como ruta por defecto
- fuerza autenticacion temprana
- muestra pantalla inicial con insumos y combos relacionados
- ofrece vista de `no_autorizado`

### Observacion

Aunque el controlador se llama `Welcome`, en la practica es un dashboard/listado inicial de negocio, no un ejemplo base del framework.

## 9.2. Modulo Administrador

Archivo principal: `application/controllers/Administrador.php`

### Responsabilidad

- gestion de usuarios
- gestion de roles
- gestion de funciones del sistema
- asignacion de permisos
- gestion de unidades/departamentos
- gestiones administrativas
- autorizaciones de eliminacion

### Logica funcional

Este modulo administra la seguridad operativa del sistema. Aqui se define quien puede entrar y que puede hacer.

### Entidades clave

- `usuario`
- `rol`
- `funcion`
- `permiso`
- `unidad`
- `autorizaciones`

## 9.3. Modulo Parametros

Archivo principal: `application/controllers/Parametros.php`

### Responsabilidad

- catalogo de tipos de insumo
- unidades de medida
- grupos
- subgrupos
- porcentajes de calculo
- variantes por entidad o programa (`upre`, `fps`, `fndr`, `obras`, `proman`)

### Logica funcional

Este modulo define catalogos maestros que luego usan insumos, items y proyectos. Es una pieza base de parametrizacion.

## 9.4. Modulo Insumo

Archivo principal: `application/controllers/Insumo.php`

### Responsabilidad

- registrar insumos
- editar insumos
- eliminar o desactivar insumos
- gestionar solicitudes de insumo
- administrar cotizaciones e historicos
- generar listados y reportes PDF

### Flujo general

1. El usuario visualiza la lista de insumos
2. Crea o edita un insumo con validaciones server-side
3. El sistema puede registrar historico de cambios
4. Algunas acciones generan auditoria y/o reportes

### Tablas relacionadas observadas

- `insumo`
- `tipo_insumo`
- `unidad_medida`
- `solicitud_insumo`
- `cotizaciones`
- `historial_insumo`
- `log_insumo`

## 9.5. Modulo Items

Archivo principal: `application/controllers/Items.php`

### Responsabilidad

- registro y edicion de items
- asociacion de insumos a items
- carga de archivos PDF asociados
- recalculo de estructuras e incidencias
- variantes de calculo por programa (`fndr`, `fps`, `upre`, `obras`)

### Lo mas importante funcionalmente

Este es uno de los modulos mas grandes del sistema. Un item parece representar una unidad presupuestaria o tecnica compuesta por distintos insumos y costos asociados.

### Procesos relevantes

- alta y edicion de item
- asociacion `item_insumo`
- carga de especificaciones tecnicas y fichas tecnicas
- recalculos de analisis de precios y desgloses
- generacion de salidas imprimibles

### Archivos y uploads

Este modulo usa rutas dentro de `public/archivos/` para adjuntar PDFs de soporte.

## 9.6. Modulo Proyecto

Archivo principal: `application/controllers/Proyecto.php`

### Responsabilidad

- registro de proyectos
- asociacion de items a proyectos
- gestion de responsables y solicitantes
- calculos presupuestarios y desgloses
- resumenes de incidencia
- impresion de precios unitarios

### Flujo general

1. Se registra un proyecto
2. Se seleccionan solicitante, responsable, ubicacion y estado
3. Se agregan items al proyecto
4. Se recalcula presupuesto o desglose
5. Se generan vistas o salidas impresas

### Tablas relacionadas observadas

- `proyecto`
- `proyecto_item`
- `item`
- `usuario`

## 9.7. Modulo Perfil

Archivo principal: `application/controllers/Perfil.php`

### Responsabilidad

- cerrar sesion
- cambio de contrasena

## 9.8. Modulos de busqueda y servicios

Archivos destacados:

- `Search.php`
- `Search_items.php`
- `Search_insumos.php`
- `Search_funcion.php`
- `Servicio.php`
- `Servicio_eliminacion.php`
- `Servicio_proyecto_mapa.php`

### Responsabilidad

- endpoints auxiliares para busquedas dinamicas
- consultas AJAX
- apoyo a formularios complejos
- integracion de procesos parciales del sistema

## 9.9. Modulos de mapa y legacy especiales

Archivos destacados:

- `mapa.php`
- `get_inmuebles.php`
- `geticons.php`
- `application/models/ClaseBaseDatos.php`

### Observacion

Este conjunto parece provenir de una funcionalidad mas antigua o paralela relacionada con inmuebles/mapas. Usa conexiones PostgreSQL por `pg_*` y no sigue del todo el mismo patron del resto del proyecto.

## 10. Flujo funcional tipico de negocio

Un flujo muy probable dentro del sistema es el siguiente:

1. Un administrador crea usuarios, roles y permisos.
2. Se parametrizan tipos de insumo, unidades, grupos, subgrupos y porcentajes.
3. Se crean insumos y se registran cotizaciones o historicos.
4. Se crean items y se relacionan con insumos.
5. Se adjuntan PDFs tecnicos al item.
6. Se crean proyectos.
7. Se agregan items al proyecto.
8. El sistema recalcula incidencias, precios unitarios o desgloses.
9. Se generan impresiones o reportes PDF.
10. Todo queda auditado en la tabla `auditoria`.

## 11. Rutas funcionales importantes

Definidas en `application/config/routes.php`.

### Inicio y acceso

- `/` -> `welcome`
- `/no_autorizado`
- `/cerrar-sesion`
- `/cambiar-contrasena`

### Administracion

- `/administracion/usuarios`
- `/administracion/permisos-de-usuario`
- `/administracion/rol-de-usuario`
- `/administracion/departamentos`
- `/administracion/gestiones`
- `/administracion/autorizacion`

### Parametros

- `/tipo-insumo`
- `/unidad-de-medida`
- `/grupo`
- `/subgrupo`
- `/porcentaje-calculo`
- `/porcentaje-calculo-upre`
- `/porcentaje-calculo-fps`
- `/porcentaje-calculo-fndr`
- `/porcentaje-calculo-obras`
- `/porcentaje-calculo-proman`

### Insumos

- `/insumo`
- `/listar-insumos`
- `/solicitud-insumo`
- `/gestion-solicitud`
- `/cotizacion`

### Items

- `/item`
- `/item_search`
- `/fndr`
- `/fps`
- `/upre`
- `/recalcular-item`
- `/recalcular-item-upre`
- `/recalcular-item-fps`
- `/recalcular-item-fndr`
- `/recalcular-item-obras`

### Proyectos

- `/proyecto`
- `/nuevo-proyecto`
- `/item-proyecto`
- `/presupuesto-general`
- `/recalcular-proyecto`
- `/resumen-incidencia`
- `/p-precios-unitarios`

## 12. Convenciones funcionales del codigo

### Validacion

La mayoria de formularios usa `form_validation` con reglas como:

- `trim|required`
- `is_unique[...]`

### Estados de negocio

Aparecen repetidamente valores como:

- `AC` = activo
- `DC` = inactivo o desactivado
- `DP` = descartado / depurado / eliminado logico segun contexto
- `PD` = pendiente
- `RV` = revisado
- `AP` = aceptado

### Redirecciones

El patron mas comun es:

1. validar
2. insertar/actualizar/eliminar
3. registrar `audit()`
4. `set_flashdata()` si hace falta
5. `redirect(...)`

### Preparacion de datos

En varios modulos se usa:

```php
$data['dropdown_x'] = $this->main->dropdown(...);
```

Esto indica que muchas vistas esperan combos ya listos desde el controlador.

## 13. Base de datos y entidades clave

No existe documentacion ER formal en el repo, pero por el codigo y la restauracion del backup se identifican entidades principales:

- `usuario`
- `rol`
- `funcion`
- `permiso`
- `unidad`
- `auditoria`
- `insumo`
- `tipo_insumo`
- `unidad_medida`
- `solicitud_insumo`
- `cotizaciones`
- `historial_insumo`
- `item`
- `item_insumo`
- `item_grupo`
- `grupo`
- `sub_grupo`
- `proyecto`
- `proyecto_item`
- `porcentaje_calculo` y variantes

## 14. Reportes y PDFs

El proyecto tiene una libreria `pdf` autoloaded y multiples vistas con formato de impresion. Tambien existe `PDFMerger.php`. Esto indica que la generacion de documentos forma parte del flujo normal del sistema, especialmente en items, insumos y proyectos.

## 15. Como se ejecuta hoy en local

El proyecto ya esta preparado para correr con Docker en este repositorio.

### Servicios disponibles

- aplicacion web en Apache/PHP 7.4
- PostgreSQL 13
- restauracion automatica del backup `sipre-202604201330_pg_backup.dmp`

### Comandos principales

```bash
docker compose up -d
docker compose ps
docker compose logs -f postgres
docker compose logs -f app
```

### URLs y puertos

- Aplicacion: `http://localhost:8080`
- PostgreSQL para clientes externos: `localhost:5433`

### Notas Docker

- la app usa `CI_ENV=development`
- la configuracion de BD Docker vive en `application/config/development/database.php`
- la ruta de sesiones Docker se definio en `application/config/development/config.php`
- la restauracion del backup solo ocurre cuando el volumen de PostgreSQL esta vacio

## 16. Como reinicializar la base desde cero en Docker

```bash
docker compose down -v
docker compose up -d
```

Eso elimina el volumen de PostgreSQL y vuelve a restaurar el backup.

## 17. Riesgos y observaciones tecnicas

- la autenticacion usa MD5, que hoy se considera inseguro
- varios controladores son grandes y concentran demasiada logica
- hay mezcla de patrones legacy y ajustes mas recientes
- existe codigo paralelo o residual, como `application/views/index.php` con bootstrap Yii
- la auditoria por hooks esta configurada pero deshabilitada; la auditoria real depende de llamadas manuales

## 18. Recomendaciones para quien mantenga el sistema

1. No tocar `system/` salvo necesidad real.
2. Mantener cambios pequenos y por modulo.
3. Revisar permisos y auditoria cuando se agreguen acciones nuevas.
4. No romper los codigos de estado (`AC`, `DC`, `PD`, etc.).
5. Si se modifica login o usuarios, considerar que la contrasena se transforma a mayusculas antes del MD5.
6. Si se agrega funcionalidad en Docker, mantener compatibilidad con PHP 7.4 mientras no se planifique una migracion mayor.

## 19. Resumen ejecutivo

SIPRE es un sistema legacy de gestion tecnico-administrativa que combina:

- administracion de usuarios y permisos
- parametrizacion de catalogos y porcentajes
- gestion de insumos y solicitudes
- composicion de items con soporte documental
- armado y calculo de proyectos
- reportes y salidas PDF
- auditoria de acciones

La logica esta centralizada en controladores grandes apoyados por un modelo reusable (`Main_model`) y vistas server-rendered. Es un sistema orientado a procesos operativos, con fuerte dependencia de la base de datos y de sus tablas maestras.
