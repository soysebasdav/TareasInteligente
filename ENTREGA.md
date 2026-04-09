# ENTREGA - Checklist de evaluación

## Prioridad 1: Obligatorio del PDF
- [x] Login
- [x] Logout
- [x] Manejo de sesiones
- [x] Validación de credenciales contra base de datos
- [x] CRUD de tareas
- [x] Validación básica de datos
- [x] Sanitización básica explícita
- [x] Persistencia correcta en MySQL

## Prioridad 2: Seguridad básica y claridad de entrega
- [x] `public/` aislado como web root recomendado
- [x] `.htaccess` de endurecimiento básico
- [x] Entrega enfocada: primero obligatorio, luego extras
- [x] README con explicación directa del flujo de login contra BD

## Prioridad 3: Valor agregado
- [x] Roles `admin` y `user`
- [x] Agenda mensual
- [x] Notificaciones
- [x] Perfil propio editable
- [x] Cambio de contraseña propia
- [x] Edición administrativa de otros usuarios
- [x] Cambio de contraseña de otros usuarios por admin
- [x] Estado `Retraso` en rojo para tareas vencidas no completadas

## Restricciones respetadas
- El usuario normal no crea usuarios.
- El usuario normal no modifica roles.
- El administrador conserva el control de usuarios y roles.
- Se protege el sistema para no quedar sin administradores.

## Qué revisar rápidamente al probar
1. Iniciar sesión con usuario demo.
2. Crear una tarea.
3. Editarla y cambiar estado.
4. Poner una fecha pasada en una tarea no completada y verificar `Retraso` en:
   - listado de tareas
   - agenda mensual
5. Entrar con admin y:
   - crear usuario
   - editar correo/nombre de otro usuario
   - cambiar contraseña de otro usuario
   - editar su propio perfil
6. Entrar con usuario normal y:
   - editar solo su propio perfil
   - confirmar que no ve administración de usuarios
