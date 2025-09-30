# Sistema RBAC con Autenticación OTP - Portal de Vacantes

## Descripción General

El portal ha sido migrado a un sistema de autenticación basado en roles (RBAC) con verificación por código OTP enviado por email. Este sistema elimina las contraseñas tradicionales y asigna roles automáticamente según el patrón del email.

## Roles del Sistema

### 🔴 ADMIN
- **Email:** `admin@cuautla.tecnm.mx` (exacto)
- **Permisos:**
  - Acceso completo al dashboard administrativo
  - Gestión de vacantes (aprobar, rechazar, editar)
  - Gestión de usuarios
  - Ver todas las postulaciones
  - Publicar vacantes

### 🔵 ALUMNO
- **Email:** `[números]@cuautla.tecnm.mx` (ej: `2021456789@cuautla.tecnm.mx`)
- **Permisos:**
  - Ver vacantes disponibles
  - Postularse a vacantes
  - **NO puede:** publicar vacantes, acceder al panel admin

### 🟢 EMPRESA
- **Email:** Cualquier dominio que NO sea `cuautla.tecnm.mx` (ej: `rrhh@empresa.com`)
- **Permisos:**
  - Ver vacantes disponibles
  - Publicar y gestionar sus propias vacantes
  - **NO puede:** postularse a vacantes, acceder al panel admin

## Flujo de Autenticación

### 1. Acceso Inicial
- Usuario visita `/vacantes` → Redirigido a `/login` si no está autenticado
- Todas las rutas del portal requieren autenticación

### 2. Proceso de Login
1. **Ingreso de Email:** Usuario ingresa su email
2. **Validación de Rol:** Sistema determina rol automáticamente por patrón
3. **Envío de OTP:** Código de 6 dígitos enviado al email (válido 10 minutos)
4. **Verificación:** Usuario ingresa el código
5. **Autenticación:** Sistema crea sesión y redirige según rol

### 3. Redirecciones Post-Login
- **ADMIN** → `/admin/dashboard`
- **EMPRESA** → `/vacantes` (con opciones de publicar)
- **ALUMNO** → `/vacantes` (con opciones de postularse)

## Configuración del Sistema

### Variables de Entorno Requeridas

```env
# Configuración de Email (para OTP)
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=tu-email@gmail.com
MAIL_PASSWORD=tu-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@cuautla.tecnm.mx"
MAIL_FROM_NAME="Portal de Vacantes"

# Para desarrollo (emails en logs)
MAIL_MAILER=log
```

### Configuración de Gmail API (Opcional)
Si prefieres usar Gmail API directamente:

1. Crear proyecto en Google Cloud Console
2. Habilitar Gmail API
3. Crear credenciales de servicio
4. Descargar `gmail-credentials.json` a `storage/app/`

## Usuarios de Prueba

El sistema incluye usuarios de prueba creados automáticamente:

```php
// Administrador
admin@cuautla.tecnm.mx

// Estudiante
2021456789@cuautla.tecnm.mx

// Empresas
rrhh@liddev.com
contacto@empresa.com.mx
```

## Seguridad Implementada

### Rate Limiting
- **Máximo 3 códigos OTP por hora** por email
- **Cooldown de 60 segundos** entre reenvíos
- **Máximo 5 intentos** de verificación por código

### Protección de Códigos
- Códigos hasheados en base de datos (no texto plano)
- Expiración automática (10 minutos)
- Eliminación después de uso exitoso
- Limpieza automática de tokens expirados

### Control de Acceso
- Middleware `require.auth` para forzar autenticación
- Middleware `role:ROLE1,ROLE2` para control granular
- Redirecciones inteligentes según permisos
- Validación de roles en controladores

## Estructura de Archivos Nuevos

```
app/
├── Http/
│   ├── Controllers/Auth/
│   │   └── OtpAuthController.php      # Controlador autenticación OTP
│   └── Middleware/
│       └── RequireAuth.php            # Middleware autenticación obligatoria
├── Models/
│   └── OtpToken.php                   # Modelo para tokens OTP
└── Services/
    ├── OtpService.php                 # Servicio gestión OTP
    └── GmailService.php               # Servicio Gmail API (opcional)

resources/views/
├── auth/
│   └── otp-login.blade.php           # Vista login con OTP
└── emails/
    └── otp.blade.php                 # Plantilla email OTP

database/migrations/
├── 2025_08_25_161619_create_otp_tokens_table.php
└── 2025_08_25_171536_update_users_table_for_rbac_roles.php
```

## Rutas del Sistema

### Autenticación
```php
GET  /login                    # Formulario de login
POST /auth/request-code        # Solicitar código OTP
POST /auth/verify-code         # Verificar código OTP
POST /logout                   # Cerrar sesión
GET  /me                       # Info usuario actual
```

### Portal (Requieren Autenticación)
```php
GET  /vacantes                 # Listado vacantes (todos)
GET  /vacantes/{id}            # Detalle vacante (todos)

# Solo EMPRESA y ADMIN
GET  /vacantes/publicar        # Formulario publicar
POST /vacantes                 # Crear vacante

# Solo ALUMNO
GET  /vacantes/{id}/postularse # Formulario postulación
POST /vacantes/{id}/postularse # Crear postulación
```

### Administración (Solo ADMIN)
```php
GET  /admin/dashboard          # Dashboard administrativo
GET  /admin/vacantes/*         # Gestión vacantes
GET  /admin/postulaciones      # Ver postulaciones
GET  /admin/usuarios/*         # Gestión usuarios
```

## Comandos de Mantenimiento

### Migrar Sistema Existente
```bash
php artisan migrate
php artisan db:seed --class=UserSeeder
```

### Limpiar Tokens Expirados
```bash
php artisan tinker
>>> App\Models\OtpToken::cleanExpired();
```

### Verificar Configuración
```bash
php artisan route:list | grep auth
php artisan config:show mail
```

## Troubleshooting

### Email no se envía
1. Verificar configuración SMTP en `.env`
2. Para Gmail: usar App Password, no contraseña normal
3. En desarrollo: usar `MAIL_MAILER=log` y revisar `storage/logs/laravel.log`

### Usuario no puede acceder
1. Verificar que el email coincida con el patrón del rol
2. Revisar que el middleware esté aplicado correctamente
3. Verificar que la migración de roles se ejecutó

### Códigos OTP no funcionan
1. Verificar que la tabla `otp_tokens` existe
2. Revisar rate limiting (máximo 3 por hora)
3. Verificar que el código no haya expirado (10 minutos)

## Próximas Mejoras

- [ ] Panel específico para empresas (`/empresa/dashboard`)
- [ ] Notificaciones en tiempo real
- [ ] Historial de accesos por usuario
- [ ] Integración con LDAP institucional
- [ ] API REST para aplicaciones móviles
- [ ] Autenticación de dos factores opcional

## Contacto y Soporte

Para dudas o problemas con el sistema RBAC, contactar al administrador del sistema.
