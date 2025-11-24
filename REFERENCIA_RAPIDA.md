# 🎯 REFERENCIA RÁPIDA

## 📱 URLs Principales

```
Inicio          → http://localhost/PROYECTO_FINALGABI/Inicio.html
Login           → http://localhost/PROYECTO_FINALGABI/Ingresar.html
Crear Historia  → http://localhost/PROYECTO_FINALGABI/bienvenido.html
Mis Historias   → http://localhost/PROYECTO_FINALGABI/mis_historias.html
Exámenes        → http://localhost/PROYECTO_FINALGABI/Examenes.html
Test BD         → http://localhost/PROYECTO_FINALGABI/php/test_db.php
```

---

## 🔌 APIs / Endpoints

### Verificar Sesión
```
GET php/check_session.php
```
**Respuesta:**
```json
{
  "authenticated": true,
  "nombre": "Juan Pérez",
  "user_id": 1
}
```

### Cerrar Sesión
```
GET php/logout.php
```

### Guardar Historia
```
POST php/guardar_historia.php
Datos: identificacion, nombre_completo, edad, sexo, telefono, 
       direccion, fecha_nacimiento, motivo, enfermedad_actual
```

### Obtener Historias
```
GET php/obtener_historias.php
```
**Respuesta:**
```json
{
  "success": true,
  "historias": [...],
  "total": 5
}
```

### Gestionar Historia (Editar/Eliminar)
```
POST php/gestionar_historias.php
Datos: action (editar|eliminar), historia_id, [motivo, antecedentes, diagnostico, tratamiento]
```

### Buscar Examen
```
GET php/buscar_examenes.php?q=tipo&fecha=YYYY-MM-DD&documento=xxxxx
```
**Respuesta:**
```json
{
  "success": true,
  "examenes": [...],
  "total": 3,
  "message": "Exámenes encontrados"
}
```

---

## 🗂️ Estructura de Carpetas

```
PROYECTO_FINALGABI/
├── Inicio.html                          ← Página principal
├── Ingresar.html                        ← Login
├── Crear cuenta.html                    ← Registro
├── bienvenido.html                      ← Crear historia clínica
├── Historia clinica.html                ← Crear historia (alternativa)
├── mis_historias.html                   ← Ver/editar/eliminar historias
├── Examenes.html                        ← Consultar exámenes
├── Examenes.html                        ← Mostrar exámenes
├── style.css                            ← Estilos principales
├── script.js                            ← JavaScript general
├── php/
│   ├── config.php                       ← Configuración
│   ├── connection.php                   ← Conexión BD
│   ├── check_session.php                ← Verificar sesión
│   ├── logout.php                       ← Cerrar sesión
│   ├── guardar_historia.php             ← Guardar historia
│   ├── obtener_historias.php            ← Obtener historias
│   ├── gestionar_historias.php          ← Editar/eliminar
│   ├── buscar_examenes.php              ← Buscar exámenes
│   ├── database.sql                     ← Base de datos
│   ├── alterar_tabla.sql                ← Campos adicionales
│   ├── test_db.php                      ← Test conexión
│   └── [otros archivos]
├── imagenes/
│   ├── imglodoodontologia.jfif
│   └── [otros logos]
├── DOCUMENTACION_COMPLETA.md            ← Documentación técnica
├── DOCUMENTACION_HISTORIA_CLINICA.md    ← Info de historias
├── RESUMEN_PROYECTO.md                  ← Resumen funcionalidades
├── GUIA_INSTALACION.md                  ← Guía de instalación
├── RESUMEN_EJECUTIVO.md                 ← Resumen ejecutivo
└── REFERENCIA_RAPIDA.md                 ← Este archivo
```

---

## 📊 Campos Formulario Historia Clínica

| Campo | Requerido | Tipo | ID HTML |
|-------|-----------|------|---------|
| Documento | ✓ | text | hc-identificacion |
| Nombre completo | ✓ | text | hc-nombre |
| Edad | ✗ | number | hc-edad |
| Sexo | ✗ | select | hc-sexo |
| Teléfono | ✗ | tel | hc-telefono |
| Dirección | ✗ | text | hc-direccion |
| Fecha nacimiento | ✗ | date | hc-fecha-nacimiento |
| Motivo consulta | ✓ | textarea | hc-motivo |
| Enfermedad actual | ✓ | textarea | hc-enfermedad_actual |

---

## 🎨 Colores y Estilos

```css
Color primario:    #0077d6
Color primario-700: #005fa3
Acento:            #00b4ff
Verde éxito:       #0f5132 (texto) / #d1e7dd (fondo)
Rojo error:        #721c24 (texto) / #f8d7da (fondo)
Gris muted:        #5f6b76
Blanco card:       rgba(255,255,255,0.98)
```

---

## 🔐 Variables de Sesión

```php
$_SESSION['user_id']      // ID del usuario
$_SESSION['nombre']       // Nombre del usuario
```

---

## 📝 Parámetros GET/POST

### Guardar Historia
```
POST: identificacion, nombre_completo, edad, sexo, telefono, 
      direccion, fecha_nacimiento, motivo, enfermedad_actual
```

### Gestionar Historia
```
POST: action (editar|eliminar), historia_id, 
      [motivo, antecedentes, diagnostico, tratamiento]
```

### Buscar Examen
```
GET: q (tipo examen), fecha (YYYY-MM-DD), documento
```

### Mensajes de Redireccionamiento
```
?success=historia_guardada
?success=historia_actualizada
?success=historia_eliminada
?error=campos_requeridos
?error=not_authenticated
?error=no_autorizado
```

---

## 🚀 Comandos Útiles

### Verificar BD
```bash
# En terminal MySQL
mysql -u root -p odes_db
SHOW TABLES;
DESCRIBE historias_clinicas;
```

### Limpiar Caché Navegador
```
Ctrl + Shift + Del  (Windows/Linux)
Cmd + Shift + Del   (Mac)
```

### Acceder Console Navegador
```
F12 → Pestaña Console
```

### Ver Network
```
F12 → Pestaña Network
```

---

## ⚡ Atajos Rápidos

| Función | Atajo |
|---------|-------|
| Crear historia | `bienvenido.html` |
| Ver mis historias | `mis_historias.html` |
| Buscar exámenes | `Examenes.html` |
| Cerrar sesión | Navbar → Cerrar sesión |
| Editar historia | mis_historias.html → Editar |
| Eliminar historia | mis_historias.html → Eliminar |
| Limpiar formulario | Botón "Limpiar" |

---

## 🐛 Debugging

### Ver Errores PHP
1. Abrir `php/test_db.php`
2. Revisar Network (F12)
3. Ver Response

### Ver Errores JavaScript
1. Abrir DevTools (F12)
2. Ir a Console
3. Buscar mensajes de error

### Verificar Sesión
```javascript
// En console del navegador
fetch('php/check_session.php')
  .then(r => r.json())
  .then(d => console.log(d))
```

---

## 📞 SOS Rápido

**Problema: No aparece nada**
→ Verificar que XAMPP está corriendo (Apache + MySQL)

**Problema: Error 404**
→ Verificar ruta correcta: `/PROYECTO_FINALGABI/`

**Problema: Error BD**
→ Ejecutar `php/test_db.php`

**Problema: No guarda**
→ Revisar console (F12) para errores

**Problema: Sesión perdida**
→ Hacer login nuevamente

---

## 📚 Documentación

| Archivo | Propósito |
|---------|-----------|
| DOCUMENTACION_COMPLETA.md | Técnica completa |
| DOCUMENTACION_HISTORIA_CLINICA.md | Info historias |
| RESUMEN_PROYECTO.md | Funcionalidades |
| GUIA_INSTALACION.md | Instalación y uso |
| RESUMEN_EJECUTIVO.md | Resumen general |
| REFERENCIA_RAPIDA.md | Este archivo |

---

## ✅ Checklist de Inicio

- [ ] XAMPP corriendo (Apache + MySQL)
- [ ] Base de datos creada (`odes_db`)
- [ ] Tablas importadas (`database.sql`)
- [ ] `php/config.php` configurado correctamente
- [ ] `php/test_db.php` funciona
- [ ] Acceso a `Inicio.html`
- [ ] Login funciona
- [ ] Modal de bienvenida aparece

---

## 🎓 Ejemplos de Uso

### Crear historia desde cero
1. Login en Ingresar.html
2. Ir a bienvenido.html
3. Rellenar campos
4. Clic "Guardar Historia"
5. Mensaje verde de confirmación

### Editar historia
1. Ir a mis_historias.html
2. Clic "Editar" en una historia
3. Modal se abre
4. Cambiar datos
5. Clic "Guardar cambios"
6. Lista se actualiza automáticamente

### Buscar examen
1. Ir a Examenes.html
2. Escribir tipo de examen
3. (Opcional) Seleccionar fecha
4. Clic "Buscar"
5. Ver resultados

---

**¡Lista completada! Ready to use! 🚀**

