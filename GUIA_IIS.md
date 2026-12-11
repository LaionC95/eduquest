# 🚀 Guía de Instalación de EduQuest en IIS (Windows Server)

## Paso 1: Instalar el módulo URL Rewrite de IIS

Este módulo es **OBLIGATORIO**. Sin él, IIS no puede redirigir las URLs a `index.php` y todo dará error 404.

### Descargar e instalar:

1. Ir a: **https://www.iis.net/downloads/microsoft/url-rewrite**
2. Descargar **URL Rewrite 2.1** (x64 para Windows Server)
3. Ejecutar el instalador `.msi`
4. Reiniciar IIS después de instalar

### Verificar que quedó instalado:

1. Abrir **Administrador de IIS** (inetmgr)
2. Seleccionar tu sitio web
3. En el panel central debe aparecer el ícono **"Reescritura de URL"** (URL Rewrite)
4. Si NO aparece, el módulo no se instaló correctamente

---

## Paso 2: Verificar que PHP está configurado en IIS

1. En el **Administrador de IIS**, seleccionar el servidor
2. Abrir **"Asignaciones de controlador"** (Handler Mappings)
3. Verificar que exista una entrada para `*.php` apuntando a `php-cgi.exe`
4. Si no existe, agregar:
   - Ruta de solicitud: `*.php`
   - Ejecutable: `C:\php\php-cgi.exe` (ajustar a tu ruta de PHP)
   - Nombre: `PHP_via_FastCGI`

---

## Paso 3: Copiar archivos

### Opción A — En la raíz de wwwroot:
Copiar **el contenido** de la carpeta `eduquest` directamente en:
```
C:\inetpub\wwwroot\
```
De modo que quede:
```
C:\inetpub\wwwroot\index.php
C:\inetpub\wwwroot\web.config
C:\inetpub\wwwroot\config\
C:\inetpub\wwwroot\controllers\
...etc
```
URL de acceso: `http://tu-servidor/`

### Opción B — En subcarpeta:
Copiar la carpeta `eduquest` completa dentro de wwwroot:
```
C:\inetpub\wwwroot\eduquest\
```
URL de acceso: `http://tu-servidor/eduquest/`

> El sistema detecta automáticamente en qué carpeta está instalado.

---

## Paso 4: Permisos de carpetas

Dar permisos de **escritura** al usuario `IIS_IUSRS` en estas carpetas:
```
wwwroot\logs\
wwwroot\public\uploads\
wwwroot\config\          (solo para el instalador, luego quitar)
```

Clic derecho → Propiedades → Seguridad → Editar → Agregar `IIS_IUSRS` → Marcar "Escritura"

---

## Paso 5: Ejecutar el instalador

1. Abrir en el navegador: `http://tu-servidor/install.php`
2. Ingresar datos de MariaDB/MySQL
3. Clic en **Instalar EduQuest**
4. Verificar que aparezcan todas las tablas creadas
5. **Eliminar `install.php`** después de instalar

---

## Paso 6: Probar

Ir a `http://tu-servidor/login` y probar con:
- Cédula: `0000000001` · Contraseña: `admin123`

---

## Solución de problemas comunes

### Error 404 en todas las páginas
→ El módulo **URL Rewrite** no está instalado. Seguir el Paso 1.

### Error 500.19 o error de configuración
→ El `web.config` tiene un error o URL Rewrite no está instalado.

### Error 500 al acceder a PHP
→ PHP no está configurado como handler en IIS. Seguir el Paso 2.

### Página en blanco
→ Habilitar errores de PHP en `php.ini`:
```ini
display_errors = On
error_reporting = E_ALL
```

### No carga CSS ni JS
→ Verificar que IIS sirve archivos estáticos. En "Tipos MIME" del sitio,
   verificar que existan `.css` (text/css) y `.js` (application/javascript).
