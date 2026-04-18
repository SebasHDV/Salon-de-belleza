# ✂️ AppSalon - Sistema de Gestión de Citas para Salón de Belleza

Sistema web full-stack desarrollado en PHP con arquitectura MVC personalizada, MySQL, Bootstrap 5, Chart.js y JavaScript.

## 📋 Características

- **Autenticación completa**: Registro, login, logout, confirmación de cuenta, recuperación de contraseña
- **Gestión de servicios**: CRUD completo (solo admin), listado público
- **Sistema de citas**: Reserva con selección múltiple de servicios, verificación de disponibilidad en tiempo real
- **Panel de administración**: Dashboard con métricas KPI, gráficas Chart.js, gestión de usuarios y citas
- **API REST**: Endpoints JSON para servicios y citas
- **Reportes**: Exportación a CSV y PDF, gráficas de ingresos y servicios populares
- **Seguridad**: Prepared statements PDO, CSRF tokens, XSS protection, password hashing, control de roles

## 🛠️ Stack Tecnológico

| Tecnología | Versión | Uso |
|---|---|---|
| PHP | 8.0+ | Backend MVC |
| MySQL | 5.7+ | Base de datos |
| Bootstrap | 5.3 | UI Framework (CDN) |
| Chart.js | 4.4 | Gráficas (CDN) |
| Bootstrap Icons | 1.11 | Íconos (CDN) |
| Inter Font | — | Tipografía (Google Fonts) |

## 📁 Estructura del Proyecto

```
appsalon/
├── config/
│   └── database.php          # Conexión PDO (Singleton)
├── controllers/
│   ├── AuthController.php     # Autenticación
│   ├── ServiceController.php  # CRUD servicios
│   ├── AppointmentController.php  # CRUD citas + API
│   └── AdminController.php    # Dashboard + Reportes
├── models/
│   ├── User.php               # Modelo usuarios
│   ├── Service.php            # Modelo servicios
│   ├── Appointment.php        # Modelo citas
│   └── AppointmentService.php # Modelo pivote
├── views/
│   ├── layout/                # Header y Footer
│   ├── auth/                  # Login, Register, etc.
│   ├── services/              # Listado y CRUD
│   ├── appointments/          # Reservas
│   └── admin/                 # Dashboard, Users, Reports
├── public/
│   ├── css/styles.css         # Estilos personalizados
│   ├── js/                    # JavaScript
│   ├── index.php              # Front Controller (Router)
│   └── .htaccess              # URL rewriting
├── includes/
│   ├── config.php             # Configuración general
│   └── functions.php          # Funciones helper
├── database.sql               # Script SQL completo
└── README.md                  # Este archivo
```

## 🚀 Instalación en XAMPP

### Requisitos previos
- XAMPP con PHP 8.0+ y MySQL/MariaDB
- Apache con `mod_rewrite` habilitado

### Paso 1: Copiar el proyecto
```bash
# Copiar la carpeta 'appsalon' a htdocs
xcopy /E /I appsalon C:\xampp\htdocs\appsalon
```

### Paso 2: Habilitar mod_rewrite (si no está habilitado)
1. Abrir `C:\xampp\apache\conf\httpd.conf`
2. Buscar la línea: `#LoadModule rewrite_module modules/mod_rewrite.so`
3. Quitar el `#` para descomentarla
4. Buscar `AllowOverride None` y cambiar a `AllowOverride All`
5. Reiniciar Apache

### Paso 3: Crear la base de datos
1. Iniciar **Apache** y **MySQL** desde el panel de control de XAMPP
2. Abrir **phpMyAdmin**: http://localhost/phpmyadmin
3. Ir a la pestaña **Importar**
4. Seleccionar el archivo `database.sql`
5. Clic en **Ejecutar**

### Paso 4: Verificar configuración
El archivo `config/database.php` ya está configurado para XAMPP por defecto:
```php
host: localhost
user: root
password: (vacío)
database: appsalon_mvc_php
```

### Paso 5: Acceder al sistema
Abrir en el navegador:
```
http://localhost/appsalon/public/
```

## 🔑 Credenciales de Prueba

| Rol | Email | Contraseña |
|---|---|---|
| **Administrador** | admin@appsalon.com | password123 |
| **Cliente** | cliente@appsalon.com | password123 |

> **Nota:** Las contraseñas están hasheadas con `password_hash()`. En el SQL de prueba se usa el hash de "password123".

## 📡 API REST - Endpoints

### Servicios
```
GET /appsalon/public/api/servicios
```

### Citas
```
GET  /appsalon/public/api/citas/usuario/{id}
POST /appsalon/public/api/citas
PUT  /appsalon/public/api/citas/{id}
```

### Ejemplo de uso con cURL
```bash
# Obtener servicios
curl http://localhost/appsalon/public/api/servicios

# Crear cita
curl -X POST http://localhost/appsalon/public/api/citas \
  -H "Content-Type: application/json" \
  -d '{
    "usuario_id": 2,
    "fecha": "2026-04-20",
    "hora": "10:00:00",
    "servicios": [1, 3],
    "notas": "Primera cita"
  }'

# Actualizar cita
curl -X PUT http://localhost/appsalon/public/api/citas/1 \
  -H "Content-Type: application/json" \
  -d '{
    "estado": "confirmada"
  }'
```

## 🔒 Seguridad Implementada

- ✅ **Prepared Statements** (PDO) - Prevención de SQL Injection
- ✅ **Password Hashing** - `password_hash()` con bcrypt
- ✅ **XSS Protection** - `htmlspecialchars()` en todas las salidas
- ✅ **CSRF Tokens** - Verificación en todos los formularios POST
- ✅ **Control de Roles** - Middleware manual admin/cliente
- ✅ **Sanitización de Inputs** - Función `sanitize()` personalizada
- ✅ **Validación Backend** - Validación completa de todos los datos

## 📊 Funcionalidades del Dashboard Admin

- Métricas KPI: Citas del día, ingresos totales, clientes, servicios
- Gráfica de ingresos mensuales (líneas)
- Gráfica de estados de citas (donut)
- Gráfica de servicios populares (barras horizontales)
- Lista de citas del día

## 📄 Exportación de Reportes

- **CSV**: Descarga directa con datos completos
- **PDF**: Vista HTML formateada para impresión/guardar como PDF

## 🔧 Solución de Problemas

### "La página no carga"
- Verificar que Apache y MySQL estén activos en XAMPP
- Verificar que `mod_rewrite` está habilitado

### "Error de base de datos"
- Verificar que la base de datos `appsalon_mvc_php` existe
- Verificar las credenciales en `config/database.php`

### "Las URLs no funcionan"
- Verificar que `.htaccess` está en la carpeta `public/`
- Verificar que `AllowOverride All` está configurado en Apache

### "No puedo iniciar sesión"
- Importar nuevamente el archivo `database.sql`
- Las contraseñas de prueba son: `password123`

## 📝 Notas

- Los emails se simulan localmente (se guardan en `logs/emails.log`)
- La confirmación de cuenta es automática en entorno local
- El sistema está optimizado para XAMPP en Windows

## 👨‍💻 Tecnologías Externas (CDN)

No requiere instalación de dependencias. Todo se carga desde CDN:
- Bootstrap 5.3.3
- Bootstrap Icons 1.11.3
- Chart.js 4.4.1
- Google Fonts (Inter)

---

**AppSalon v1.0.0** | Sistema de Gestión de Citas para Salón de Belleza
