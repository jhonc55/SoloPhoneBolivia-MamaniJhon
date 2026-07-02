# 📱 SoloPhones Bolivia

Sistema web para la gestión de inventario, ventas y administración de una tienda de dispositivos móviles y accesorios.

## 👨‍💻 Autor

**Jhon Calixto Mamani Mamani**

Universidad Autónoma Tomás Frías (UATF)  
INF760 - Taller de Desarrollo de Software

---

# 🚀 Tecnologías Utilizadas

## Backend

- Laravel 13
- PHP 8.5
- PostgreSQL
- Laravel Sanctum
- Eloquent ORM

## Frontend

- Vue 3
- TypeScript
- Vite
- TailwindCSS
- Pinia
- Vue Router
- Chart.js

---

# 📋 Funcionalidades

## Gestión de Productos

- Registro de productos
- Edición de productos
- Eliminación de productos
- Control de stock
- Stock mínimo
- Categorías
- Marcas

## Gestión de Clientes

- Registro de clientes
- Consulta de clientes

## Gestión de Ventas

- Registro de ventas
- Selección de cliente
- Selección de productos
- Cálculo automático del total
- Descuento automático de stock

## Dashboard

- Total de productos
- Total de clientes
- Total de ventas
- Ingresos acumulados
- Productos con stock bajo

## Reportes

- Productos más vendidos
- Ventas por mes

## Seguridad

- Login con Laravel Sanctum
- Logout seguro
- Autenticación mediante tokens
- Protección de rutas frontend
- Protección de endpoints backend
- Roles de usuario

### Roles

#### Administrador

- Gestión de usuarios
- Gestión de roles
- Gestión de productos
- Gestión de ventas
- Acceso completo al sistema

#### Vendedor

- Gestión de productos
- Gestión de ventas
- Acceso limitado

---

# 🗄️ Base de Datos

Principales entidades:

- Users
- Roles
- Products
- Categories
- Brands
- Customers
- Sales
- Sale Details
- Personal Access Tokens

---

# ⚙️ Instalación

## 1. Clonar repositorio

```bash
git clone https://github.com/jhonc55/SoloPhoneBolivia-MamaniJhon.git
```

---

## Backend

### Ingresar al proyecto

```bash
cd backend
```

### Instalar dependencias

```bash
composer install
```

### Configurar variables de entorno

```bash
cp .env.example .env
```

Configurar:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=solophones
DB_USERNAME=postgres
DB_PASSWORD=tu_password
```

### Generar clave

```bash
php artisan key:generate
```

### Ejecutar migraciones y seeders

```bash
php artisan migrate:fresh --seed
```

### Ejecutar servidor

```bash
php artisan serve
```

Backend disponible en:

```text
http://127.0.0.1:8000
```

---

## Frontend

### Ingresar al proyecto

```bash
cd frontend
```

### Instalar dependencias

```bash
npm install
```

### Ejecutar servidor

```bash
npm run dev
```

Frontend disponible en:

```text
http://localhost:5173
```

---

# 🔑 Usuarios de Prueba

## Administrador

```text
Correo:
admin@solophones.com

Contraseña:
123456
```

## Vendedor

```text
Correo:
vendedor@solophones.com

Contraseña:
123456
```

---

# 📊 Características Destacadas

- Arquitectura Cliente-Servidor
- API RESTful
- Dashboard interactivo
- Gráficos estadísticos
- Control de acceso basado en roles
- Gestión de inventario
- Gestión de ventas
- Catálogo público con filtros por categorías y marcas
- Autenticación segura mediante Laravel Sanctum

---

# 📷 Capturas del Sistema

Agregar aquí:

- Pantalla Login
- Dashboard
- Productos
- Ventas
- Usuarios
- Reportes
- Catálogo Público

---

# 📄 Licencia

Proyecto académico desarrollado para la materia:

**INF760 - Taller de Desarrollo de Software**  
**Universidad Autónoma Tomás Frías**