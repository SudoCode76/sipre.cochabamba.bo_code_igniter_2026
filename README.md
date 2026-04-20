# 🚀 Proyecto CodeIgniter (Setup Rápido)

Este proyecto está desarrollado con **CodeIgniter 3** y listo para ejecutarse en un entorno local o servidor.

---

## 📦 1. Clonar el repositorio

```bash
git clone git@github.com:alcaldiacochabamba/sipre.cochabamba.bo_code_igniter_2026.git
cd sipre.cochabamba.bo_code_igniter_2026
```

---

## ⚙️ 2. Configurar entorno

### 🔹 Permisos (Linux / servidor)

```bash
sudo chown -R www-data:www-data .
sudo find . -type d -exec chmod 755 {} \;
sudo find . -type f -exec chmod 644 {} \;
sudo chmod -R 775 application/cache application/logs img/uploads public/uploads public/files
```

---

## 🗄️ 3. Configurar base de datos

Editar el archivo:

```
application/config/database.php
```

Ejemplo:

```php
$db['default'] = array(
    'hostname' => 'localhost',
    'username' => 'tu_usuario',
    'password' => 'tu_password',
    'database' => 'tu_base_de_datos',
    'dbdriver' => 'mysqli',
);
```

---

## 🌐 4. Configurar URL base

Editar:

```
application/config/config.php
```

Buscar:

```php
$config['base_url'] = 'http://localhost/proyecto/';
```

---

## ▶️ 5. Ejecutar el proyecto

### Opción A: PHP встро (rápido para pruebas)

```bash
php -S localhost:8000
```

Luego abrir:

👉 http://localhost:8000

---

### Opción B: Apache / Nginx

Apuntar el DocumentRoot a la carpeta del proyecto.

Ejemplo Apache:

```apache
DocumentRoot /var/www/html/proyecto
```

Reiniciar:

```bash
sudo systemctl restart apache2
```

---

## 📁 Estructura del proyecto

```
application/   → lógica del sistema
system/        → core de CodeIgniter
public/        → archivos públicos
img/           → recursos
index.php      → punto de entrada
```

---

## ⚠️ Notas importantes

* No borrar la carpeta `system/` (es el núcleo del framework)
* No subir credenciales reales al repositorio
* Las carpetas `logs`, `cache` y `uploads` requieren permisos de escritura

---

## 🧪 6. Verificación rápida

Si todo está bien, deberías ver:

✔ Página principal cargando
✔ Sin errores 500
✔ Conexión a base de datos OK

---

## 🛠️ Opcional (si usas Node)

```bash
npm install
```

---

## 👨‍💻 Soporte

Si algo falla:

* Revisar logs en: `application/logs/`
* Verificar permisos
* Confirmar conexión a base de datos

---

## 🔥 Recomendado (producción)

* Usar Nginx + PHP-FPM
* Configurar HTTPS (Cloudflare o Let's Encrypt)
* Implementar backups de DB
* Integrar CI/CD (Jenkins, Docker)

---
