# TaskFlow Pro - Entrega enfocada a la prueba técnica

Proyecto PHP + MySQL en PHP puro, organizado por capas ligeras y ajustado para cubrir primero lo obligatorio de la prueba y luego los diferenciales.

## 1) Cobertura frente al PDF

### Obligatorio
- Login / logout
- Manejo de sesiones
- Validación de credenciales contra base de datos (`users`)
- CRUD de tareas
- Validación básica de datos
- Sanitización básica explícita de entradas
- Persistencia correcta en MySQL

### Valor agregado incluido
- Roles `admin` y `user`
- Agenda mensual
- Notificaciones
- Gestión de usuarios
- Edición de perfil propio
- Cambio de contraseña para perfil propio
- Edición administrativa de otros usuarios
- Configuración de cierre por inactividad
- Aislamiento de `public/` y endurecimiento básico por `.htaccess`
- Estado visual `Retraso` para tareas vencidas no completadas

## 2) Cambios clave pedidos en esta iteración

- Se hizo explícita la sanitización de entrada con helpers centralizados.
- El login ahora queda mejor documentado y visible como validación real contra base de datos.
- Se separó claramente lo obligatorio de lo adicional para que la entrega no se diluya.
- Se reforzó el uso recomendado de `public/` como web root.
- El administrador puede:
  - editar información de cualquier usuario
  - cambiar contraseña de otros usuarios
  - editar su propio usuario administrador
  - seguir modificando roles
- El usuario normal puede editar su propia información y cambiar su contraseña.
- En tareas y agenda, si la fecha límite ya pasó y la tarea no está completada, se muestra como `Retraso` en rojo.

## 3) Estructura principal

```text
app/
  Config/
  Controllers/
  Core/
  Middleware/
  Policies/
  Repositories/
  Services/
  Support/
  Views/
config/
public/
  assets/
sql/
ENTREGA.md
README.md
```

## 4) Requisitos

- PHP 8.1 o superior
- MySQL 8 o MariaDB compatible
- Laragon / XAMPP / Apache local

## 5) Instalación recomendada en Laragon

### Opción recomendada (más segura)
Configura el sitio para que el document root apunte a la carpeta `public/`.

Ejemplo:
- carpeta del proyecto: `C:\laragon\www\taskflow-pro`
- web root recomendado: `C:\laragon\www\taskflow-pro\public`

Con esto:
- solo `public/` queda expuesto por web
- `app/`, `config/`, `sql/` y `.env` quedan fuera del alcance directo del navegador

### Opción compatible rápida
Si lo abres como carpeta tradicional en `localhost`, el proyecto también incluye:
- `index.php` raíz compatible
- `.htaccess` para endurecimiento básico
- `public/.htaccess` para servir la app desde `public/`

## 6) Pasos de arranque

1. Copia la carpeta del proyecto dentro de `C:\laragon\www\`.
2. Crea tu archivo `.env` copiando `.env.example`.
3. Ajusta los datos de conexión en `.env`.
4. Crea una base de datos vacía en MySQL con el mismo nombre configurado en `DB_NAME`.
5. Importa `sql/schema.sql`.
6. Abre una de estas rutas:
   - Recomendado: sitio apuntando a `public/`
   - Compatible: `http://localhost/taskflow-pro/`
   - Compatible directa: `http://localhost/taskflow-pro/public/`

## 7) Cómo se demuestra que el login valida contra base de datos

El acceso **no está hardcodeado**.

Flujo real:
1. El formulario envía correo y contraseña.
2. `AuthController` sanitiza el correo recibido.
3. `AuthService` consulta la tabla `users` con PDO preparado.
4. El sistema compara la contraseña enviada contra `users.password_hash` usando `password_verify()`.
5. Solo si coincide, crea la sesión.

Para comprobarlo rápido:
- cambia el `password_hash` de un usuario en MySQL y verás que la contraseña anterior deja de funcionar
- crea un usuario desde el módulo de usuarios y podrás entrar con ese nuevo registro

## 8) Credenciales demo

- Administrador
  - `admin@test.com`
  - `Admin123*`
- Usuario
  - `user@test.com`
  - `User123*`

## 9) Rutas principales

- `?route=login`
- `?route=dashboard`
- `?route=tasks`
- `?route=agenda`
- `?route=notifications`
- `?route=profile`
- `?route=users`
- `?route=settings`

## 10) Notas técnicas

- Se usa PHP puro para respetar la prueba.
- Consultas SQL con PDO preparado.
- CSRF en formularios POST.
- Cierre de sesión por inactividad configurable.
- Se evita dejar el sistema sin administradores.
- El estado `Retraso` es derivado visualmente; no altera el ENUM original de la base de datos.
