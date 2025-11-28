# Interesse Test

Sistema web para gestión de cargas masivas de datos poblacionales utilizando Laravel (Backend) y Vue.js (Frontend). El sistema permite la carga de archivos Excel, procesamiento mediante `LOAD DATA LOCAL INFILE` y Stored Procedures de MySQL, con visualización paginada de datos.

## 🚀 Características

- ✅ Autenticación OAuth2 con Laravel Passport
- ✅ Control de acceso basado en roles (Admin/Usuario)
- ✅ Carga masiva de datos desde archivos Excel
- ✅ Procesamiento eficiente con `LOAD DATA LOCAL INFILE` y Stored Procedures
- ✅ Interfaz moderna con Vue.js 3 y Bootstrap 5 (tema oscuro)
- ✅ Paginación de resultados (100 registros por página)
- ✅ Vista detallada de personas con teléfonos y direcciones

## 📋 Requisitos Previos

- PHP >= 8.1
- Composer
- Node.js >= 16.x y npm
- MySQL >= 8.0
- Extensión PHP: `pdo_mysql`
- Git

## 🛠️ Instalación

### 1. Clonar el Repositorio

```bash
git clone <URL_DEL_REPOSITORIO>
cd cargas-masivas
```

### 2. Instalar Dependencias de PHP

```bash
composer install
```

### 3. Instalar Dependencias de Node.js

```bash
npm install
```

### 4. Configurar Variables de Entorno

Copiar el archivo de ejemplo y configurar:

```bash
cp .env.example .env
```

Editar el archivo `.env` con tus credenciales de MySQL:

```env
APP_NAME="Interesse Test"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=cargas_masivas
DB_USERNAME=root
DB_PASSWORD=tu_password_mysql
```

### 5. Generar Key de la Aplicación

```bash
php artisan key:generate
```

### 6. Crear la Base de Datos

Conectarse a MySQL y crear la base de datos:

```sql
CREATE DATABASE cargas_masivas CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 7. Habilitar `local_infile` en MySQL

Conectarse a MySQL y ejecutar:

```sql
SET GLOBAL local_infile = 1;
```

También agregar en tu archivo de configuración de MySQL (`my.cnf` o `my.ini`):

```ini
[mysqld]
local_infile=1

[mysql]
local_infile=1
```

Reiniciar MySQL después de este cambio.

### 8. Ejecutar Migraciones

```bash
php artisan migrate
```

### 9. Configurar Laravel Passport

Instalar Passport (seleccionar opción `0` para provider `users`):

```bash
php artisan passport:install
```

Crear el cliente de acceso personal:

```bash
php artisan passport:client --personal --name="Interesse Test Personal Access Client" --provider="users"
```

Esto generará un Client ID y Secret. Copiar estos valores y agregarlos al archivo `.env`:

```env
PASSPORT_PERSONAL_ACCESS_CLIENT_ID="<CLIENT_ID_GENERADO>"
PASSPORT_PERSONAL_ACCESS_CLIENT_SECRET="<CLIENT_SECRET_GENERADO>"
```

### 10. Crear Usuarios de Prueba

```bash
php artisan db:seed --class=UserSeeder
```

Esto creará dos usuarios:
- **Admin**: `admin@example.com` / `password`
- **Usuario**: `user@example.com` / `password`

### 11. Limpiar Caché de Configuración

```bash
php artisan config:clear
```

## 🚀 Ejecución

### Iniciar el Servidor Backend

```bash
php artisan serve
```

El backend estará disponible en: `http://localhost:8000`

### Iniciar el Servidor Frontend (Desarrollo)

En otra terminal:

```bash
npm run dev
```

### Acceder a la Aplicación

Abrir el navegador en: `http://localhost:8000`

## 👥 Usuarios de Prueba

| Rol | Email | Contraseña |
|-----|-------|------------|
| Admin | admin@example.com | password |
| Usuario | user@example.com | password |

## 📊 Formato del Archivo Excel

El archivo Excel debe contener las siguientes columnas (en este orden):

1. **nombre** - Nombre de la persona
2. **paterno** - Apellido paterno
3. **materno** - Apellido materno
4. **telefono** - Número de teléfono
5. **calle** - Nombre de la calle
6. **numero_exterior** - Número exterior
7. **numero_interior** - Número interior (opcional)
8. **colonia** - Nombre de la colonia
9. **cp** - Código postal

**Nota**: La primera fila (encabezados) se omite automáticamente durante la importación.

## 🔧 Funcionalidades

### Para Administradores
- Cargar archivos Excel mediante drag & drop o selección manual
- Ver el listado completo de personas
- Ver detalles de cada persona (teléfonos y direcciones)

### Para Usuarios Regulares
- Ver el listado completo de personas
- Ver detalles de cada persona (teléfonos y direcciones)

## 🗄️ Estructura de la Base de Datos

### Tablas Principales

- **users** - Usuarios del sistema (con campo `type`: admin/user)
- **people** - Información de personas
- **phones** - Teléfonos asociados a personas
- **addresses** - Direcciones asociadas a personas

### Stored Procedures

- **sp_process_massive_load()** - Procesa datos de la tabla temporal a las tablas finales
- **sp_get_people(limit, offset)** - Obtiene personas con paginación

## 🔐 API Endpoints

### Autenticación
- `POST /api/login` - Iniciar sesión
- `POST /api/logout` - Cerrar sesión (requiere autenticación)
- `GET /api/me` - Obtener usuario actual (requiere autenticación)

### Importación (Solo Admin)
- `POST /api/import` - Cargar archivo Excel (requiere autenticación y rol admin)

### Consulta de Personas
- `GET /api/people?page={page}` - Listar personas con paginación (requiere autenticación)
- `GET /api/people/{id}` - Obtener detalles de una persona (requiere autenticación)

## 🐛 Solución de Problemas

### Error: "Personal access client not found"

Ejecutar:
```bash
php artisan passport:client --personal --name="Interesse Test" --provider="users"
```

Luego agregar el Client ID y Secret al archivo `.env`.

### Error: "LOAD DATA LOCAL INFILE command denied"

Verificar que `local_infile` esté habilitado en MySQL:
```sql
SHOW VARIABLES LIKE 'local_infile';
```

Si está en `OFF`, ejecutar:
```sql
SET GLOBAL local_infile = 1;
```

### Error de Colación (Collation)

Si aparece un error de colación mixta, verificar que todas las tablas usen `utf8mb4_unicode_ci`.

## 📝 Tecnologías Utilizadas

### Backend
- Laravel 11.x
- Laravel Passport (OAuth2)
- MySQL 8.x
- PhpSpreadsheet (procesamiento de Excel)

### Frontend
- Vue.js 3
- Vue Router 4
- Bootstrap 5
- Axios

## 📄 Licencia

Este proyecto es de código abierto y está disponible bajo la licencia MIT.

## 👨‍💻 Autor

Desarrollado para la gestión eficiente de cargas masivas de datos poblacionales.
