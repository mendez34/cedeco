# 🚀 GUÍA DE INSTALACIÓN Y USO

## 📋 Requisitos Previos

- XAMPP instalado (PHP, Apache, MySQL)
- Base de datos `odes_db` creada
- Tablas de base de datos generadas desde `database.sql`

---

## ⚙️ Pasos de Instalación

### 1. Verificar Estructura de Carpetas
```
c:\xampp\htdocs\PROYECTO_FINALGABI\
├── bienvenido.html
├── Historia clinica.html
├── Examenes.html
├── mis_historias.html
├── Inicio.html
├── style.css
├── script.js
├── php/
│   ├── check_session.php
│   ├── logout.php
│   ├── guardar_historia.php
│   ├── obtener_historias.php
│   ├── gestionar_historias.php
│   ├── buscar_examenes.php
│   ├── config.php
│   ├── connection.php
│   └── alterar_tabla.sql
└── imagenes/
    └── (logos y fotos)
```

### 2. Crear Tablas en Base de Datos

Ejecutar en phpMyAdmin o MySQL CLI:

```sql
-- Ejecutar database.sql primero
source php/database.sql;

-- Luego ejecutar para agregar campos adicionales (opcional)
source php/alterar_tabla.sql;
```

### 3. Verificar Configuración PHP

Editar `php/config.php` y verificar:
```php
$host = 'localhost';
$db = 'odes_db';
$user = 'root';
$pass = '';
```

### 4. Verificar Conexión

Acceder a: `http://localhost/PROYECTO_FINALGABI/php/test_db.php`

Debe mostrar "Conexión exitosa"

---

## 📖 Guía de Uso

### 1️⃣ Iniciar Sesión

1. Ir a `http://localhost/PROYECTO_FINALGABI/Ingresar.html`
2. Ingresar usuario y contraseña
3. Se mostrará modal de bienvenida

### 2️⃣ Crear Historia Clínica

**Opción A: Desde bienvenido.html**
1. Ir a `http://localhost/PROYECTO_FINALGABI/bienvenido.html`
2. Rellenar formulario completo
3. Hacer clic en "Guardar Historia"
4. Esperar mensaje de confirmación

**Opción B: Desde Historia clinica.html**
1. Ir a `http://localhost/PROYECTO_FINALGABI/Historia clinica.html`
2. Rellenar formulario
3. Hacer clic en "Guardar Historia"

### 3️⃣ Ver/Editar Historias

1. Ir a `http://localhost/PROYECTO_FINALGABI/mis_historias.html`
2. Se cargarán todas tus historias
3. Para editar: Clic en "Editar" → Completar modal → "Guardar cambios"
4. Para eliminar: Clic en "Eliminar" → Confirmar

### 4️⃣ Consultar Exámenes

1. Ir a `http://localhost/PROYECTO_FINALGABI/Examenes.html`
2. Rellenar filtros (opcional):
   - Nombre del examen (ej: "Hemograma")
   - Fecha
   - Documento
3. Clic en "Buscar"
4. Ver resultados con estado

### 5️⃣ Cerrar Sesión

1. Clic en "Cerrar sesión" (esquina superior derecha)
2. Será redirigido a página de login
3. Sesión completamente destruida

---

## 🧪 Pruebas Recomendadas

### Test 1: Login y Bienvenida
```
1. Acceder a Ingresar.html
2. Ingresar credenciales válidas
3. ✓ Debe aparecer modal de bienvenida
4. ✓ Debe mostrar nombre en navbar
```

### Test 2: Crear Historia
```
1. En bienvenido.html rellenar todos los campos
2. Clic en "Guardar Historia"
3. ✓ Debe aparecer mensaje verde
4. ✓ Formulario debe limpiarse
```

### Test 3: Ver Historia
```
1. Ir a mis_historias.html
2. ✓ Debe cargar automáticamente las historias
3. ✓ Debe mostrar fecha y contenido
```

### Test 4: Editar Historia
```
1. En mis_historias.html clic en "Editar"
2. ✓ Debe abrir modal
3. Cambiar un campo
4. Clic en "Guardar cambios"
5. ✓ Debe actualizar en lista
6. ✓ Mensaje de confirmación
```

### Test 5: Eliminar Historia
```
1. En mis_historias.html clic en "Eliminar"
2. ✓ Debe pedir confirmación
3. Confirmar
4. ✓ Debe desaparecer de lista
5. ✓ Mensaje de confirmación
```

### Test 6: Buscar Examen
```
1. Ir a Examenes.html
2. Ingresar criterios de búsqueda
3. Clic en "Buscar"
4. ✓ Debe mostrar resultados
5. ✓ Indicador de carga durante búsqueda
```

---

## 🐛 Solución de Problemas

### Problema: "Error de conexión a base de datos"
**Solución:**
1. Verificar que MySQL está corriendo en XAMPP
2. Revisar credenciales en `php/config.php`
3. Ejecutar `php/test_db.php`

### Problema: "No aparece el modal de bienvenida"
**Solución:**
1. Verificar que `check_session.php` se carga correctamente
2. Limpiar caché del navegador (Ctrl+Shift+Del)
3. Revisar consola del navegador (F12)

### Problema: "Formulario no se envía"
**Solución:**
1. Verificar que los campos requeridos estén completos
2. Revisar la consola del navegador para errores
3. Verificar que `php/guardar_historia.php` existe

### Problema: "No se cargan las historias en mis_historias.html"
**Solución:**
1. Verificar que `php/obtener_historias.php` retorna datos
2. Verificar sesión activa (check_session.php)
3. Revisar Network en DevTools (F12)

### Problema: "No aparecen exámenes en búsqueda"
**Solución:**
1. Verificar que existen registros en tabla `examenes`
2. Verificar documento coincide
3. Revisar Response en Network (F12)

---

## 🔐 Checklist de Seguridad

- [ ] XAMPP en ambiente local (no producción)
- [ ] Base de datos con respaldos regularmente
- [ ] Verificar permisos de carpetas
- [ ] No compartir `php/config.php`
- [ ] Revisar logs de errores regularmente
- [ ] Validar entrada de datos
- [ ] Usar HTTPS en producción

---

## 📚 Documentación Adicional

- `DOCUMENTACION_COMPLETA.md` - Documentación técnica completa
- `DOCUMENTACION_HISTORIA_CLINICA.md` - Detalles de historias clínicas
- `RESUMEN_PROYECTO.md` - Resumen de funcionalidades

---

## 🆘 Soporte

Si encuentras problemas:

1. Revisar la documentación en los archivos .md
2. Ejecutar `php/test_db.php` para validar conexión
3. Revisar console del navegador (F12)
4. Revisar Response en Network (F12)
5. Revisar logs de XAMPP en `xampp/logs/`

---

## 📊 URLs de Acceso

| Página | URL |
|--------|-----|
| Inicio | `http://localhost/PROYECTO_FINALGABI/Inicio.html` |
| Login | `http://localhost/PROYECTO_FINALGABI/Ingresar.html` |
| Crear Historia | `http://localhost/PROYECTO_FINALGABI/bienvenido.html` |
| Mis Historias | `http://localhost/PROYECTO_FINALGABI/mis_historias.html` |
| Exámenes | `http://localhost/PROYECTO_FINALGABI/Examenes.html` |
| Test BD | `http://localhost/PROYECTO_FINALGABI/php/test_db.php` |

---

**¡Listo para usar! 🎉**

Si todo está configurado correctamente, el sistema funcionará sin problemas.

