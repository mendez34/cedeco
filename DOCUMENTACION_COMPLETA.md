# 📋 DOCUMENTACIÓN COMPLETA - Sistema de Gestión de Historias Clínicas y Exámenes

## 🎯 Resumen General

Se ha implementado un sistema completo de gestión de historias clínicas y consultas de exámenes para la clínica odontológica "Odes Odontólogos". El sistema incluye:

✅ Guardado de historias clínicas  
✅ Visualización y edición de historias  
✅ Eliminación de historias  
✅ Búsqueda y filtrado de exámenes  
✅ Validación de sesión de usuario  
✅ Sistema de mensajes de confirmación  

---

## 📁 Estructura de Archivos Creados

### **Backend (PHP)**

#### `php/guardar_historia.php`
Procesa el envío del formulario y guarda historias clínicas.
- **Método:** POST
- **Valida:** Autenticación, campos requeridos
- **Inserta en:** `historias_clinicas`, `entradas_historia`
- **Redirige a:** `bienvenido.html` con mensajes de éxito/error

#### `php/obtener_historias.php`
Consulta todas las historias del usuario autenticado.
- **Método:** GET
- **Retorna:** JSON con lista de historias
- **Uso:** Carga dinámica en `mis_historias.html`

#### `php/gestionar_historias.php`
Permite editar y eliminar historias clínicas.
- **Acciones:** `editar`, `eliminar`
- **Valida:** Propiedad de la historia (paciente_id)
- **Seguridad:** Verifica que solo el propietario pueda modificar

#### `php/buscar_examenes.php`
Consulta exámenes del usuario con filtros.
- **Parámetros:** `q` (tipo), `fecha`, `documento`
- **Retorna:** JSON con exámenes encontrados
- **Filtros disponibles:** Nombre, fecha, documento

---

### **Frontend (HTML)**

#### `bienvenido.html`
Página para crear nuevas historias clínicas.
- Formulario completo de historia clínica
- Validación en tiempo real
- Mensajes de confirmación visual

#### `mis_historias.html`
Página para visualizar, editar y eliminar historias.
- Lista de todas las historias del usuario
- Modal para edición
- Confirmación antes de eliminar
- Carga dinámica con AJAX

#### `Examenes.html`
Página para consultar exámenes guardados.
- Búsqueda por nombre, fecha, documento
- Resultados en tiempo real
- Indicador de estado (Completado/Pendiente)
- Visualización de resultados adjuntos

---

## 📊 Base de Datos

### Tabla: `historias_clinicas`
```sql
CREATE TABLE historias_clinicas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    paciente_id INT,
    fecha DATE NOT NULL,
    motivo_consulta TEXT,
    antecedentes TEXT,
    diagnostico TEXT,
    tratamiento TEXT,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (paciente_id) REFERENCES usuarios(id)
);
```

### Tabla: `entradas_historia`
```sql
CREATE TABLE entradas_historia (
    id INT AUTO_INCREMENT PRIMARY KEY,
    historia_id INT,
    fecha DATE NOT NULL,
    notas TEXT,
    doctor_id INT,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (historia_id) REFERENCES historias_clinicas(id),
    FOREIGN KEY (doctor_id) REFERENCES doctores(id)
);
```

### Tabla: `examenes`
```sql
CREATE TABLE examenes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    paciente_id INT,
    doctor_id INT,
    tipo_examen VARCHAR(100) NOT NULL,
    fecha DATE NOT NULL,
    resultados TEXT,
    archivo_adjunto VARCHAR(255),
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (paciente_id) REFERENCES usuarios(id),
    FOREIGN KEY (doctor_id) REFERENCES doctores(id)
);
```

---

## 🔄 Flujos de Trabajo

### 1. Crear Historia Clínica
```
Usuario rellena formulario → bienvenido.html
    ↓
Valida campos requeridos (lado cliente)
    ↓
POST a php/guardar_historia.php
    ↓
Valida autenticación (lado servidor)
    ↓
Inserta en historias_clinicas y entradas_historia
    ↓
Redirige a bienvenido.html con success=historia_guardada
    ↓
Muestra mensaje verde de confirmación
```

### 2. Visualizar y Editar Historias
```
Usuario accede a mis_historias.html
    ↓
AJAX fetch a php/obtener_historias.php
    ↓
Carga JSON y renderiza lista de historias
    ↓
Usuario hace clic en "Editar"
    ↓
Se abre modal con datos de la historia
    ↓
Modifica campos y envía formulario
    ↓
POST a php/gestionar_historias.php (action=editar)
    ↓
Actualiza base de datos
    ↓
Recarga lista automáticamente
```

### 3. Buscar Exámenes
```
Usuario accede a Examenes.html
    ↓
Rellena filtros (nombre, fecha, documento)
    ↓
Envía formulario
    ↓
AJAX fetch a php/buscar_examenes.php con parámetros
    ↓
Valida autenticación y documento
    ↓
Consulta base de datos con filtros
    ↓
Retorna JSON con exámenes encontrados
    ↓
Renderiza tarjetas con información de exámenes
    ↓
Muestra mensaje de cantidad encontrada
```

---

## 🔐 Seguridad

✅ **Autenticación requerida:** Todas las operaciones requieren `$_SESSION['user_id']`  
✅ **Validación de proppiedad:** Solo el dueño puede editar/eliminar sus historias  
✅ **Prepared Statements:** Se usan para prevenir inyección SQL  
✅ **Validación de documentos:** Se verifica que coincidan con el usuario  
✅ **Manejo de errores seguro:** No expone información sensible  

---

## 📝 Campos del Formulario de Historia Clínica

| Campo | HTML ID | Tipo | Requerido | Descripción |
|-------|---------|------|-----------|-------------|
| Documento | hc-identificacion | text | ✓ | Número de documento |
| Nombre completo | hc-nombre | text | ✓ | Nombre del paciente |
| Edad | hc-edad | number | ✗ | Edad en años |
| Sexo | hc-sexo | select | ✗ | Femenino/Masculino/Otro |
| Teléfono | hc-telefono | tel | ✗ | Celular de contacto |
| Dirección | hc-direccion | text | ✗ | Domicilio |
| Fecha de nacimiento | hc-fecha-nacimiento | date | ✗ | Formato YYYY-MM-DD |
| Motivo de consulta | hc-motivo | textarea | ✓ | Razón de la consulta |
| Enfermedad actual | hc-enfermedad_actual | textarea | ✓ | Descripción de síntomas |

---

## 🎨 Estilos y Mensajes

### Mensajes de Éxito
- **Color:** Verde (#0f5132)
- **Fondo:** Verde claro (#d1e7dd)
- **Ejemplos:**
  - "✓ Historia clínica guardada exitosamente."
  - "✓ Historia clínica actualizada exitosamente."
  - "✓ Se encontraron X examen(es)"

### Mensajes de Error
- **Color:** Rojo (#721c24)
- **Fondo:** Rojo claro (#f8d7da)
- **Ejemplos:**
  - "✗ Por favor completa los campos requeridos."
  - "✗ Debes iniciar sesión para guardar una historia clínica."
  - "✗ Error al buscar exámenes."

---

## 🚀 URLs y Rutas

| Archivo | URL | Tipo | Descripción |
|---------|-----|------|-------------|
| bienvenido.html | `/bienvenido.html` | HTML | Crear historia clínica |
| mis_historias.html | `/mis_historias.html` | HTML | Ver/editar historias |
| Examenes.html | `/Examenes.html` | HTML | Consultar exámenes |
| guardar_historia.php | `/php/guardar_historia.php` | POST | Guardar nueva historia |
| obtener_historias.php | `/php/obtener_historias.php` | GET | Obtener todas las historias |
| gestionar_historias.php | `/php/gestionar_historias.php` | POST | Editar/eliminar historia |
| buscar_examenes.php | `/php/buscar_examenes.php` | GET | Buscar exámenes |

---

## 📋 Parámetros de Búsqueda (Examenes)

### Query Parameters
- **`q`** - Búsqueda por tipo de examen (ej: `Hemograma`)
- **`fecha`** - Filtro por fecha (formato: `YYYY-MM-DD`)
- **`documento`** - Validación de documento del paciente

### Ejemplo:
```
php/buscar_examenes.php?q=Rx&fecha=2025-11-14&documento=1234567890
```

---

## ✨ Funcionalidades Implementadas

### ✅ Completadas

1. **Sistema de Bienvenida**
   - Modal de bienvenida con nombre del usuario
   - Mensaje en navbar
   - Botón de cerrar sesión

2. **Guardar Historias Clínicas**
   - Formulario completo
   - Validación de campos
   - Guardado en base de datos
   - Mensajes de confirmación

3. **Consulta de Exámenes**
   - Búsqueda con múltiples filtros
   - Validación de sesión
   - Visualización de resultados
   - Mostrar estado (Completado/Pendiente)

4. **Visualizar Historias**
   - Lista de todas las historias del usuario
   - Carga dinámica con AJAX
   - Información de fecha y contenido

5. **Editar Historias**
   - Modal de edición
   - Actualizar campos
   - Validación de propiedad
   - Confirmación de cambios

6. **Eliminar Historias**
   - Confirmación antes de eliminar
   - Validación de propiedad
   - Eliminación en cascada de entradas

---

## 🔮 Mejoras Futuras

1. **Exportar a PDF** - Generar PDF de historias clínicas
2. **Buscar en Historias** - Filtrado avanzado de historias
3. **Campos Adicionales** - Alergias, antecedentes médicos, medicamentos
4. **Notas de Doctor** - Agregar observaciones del médico
5. **Historial de Cambios** - Auditoría de modificaciones
6. **Impresión** - Opción para imprimir historias
7. **Compartir Archivos** - Adjuntar documentos médicos
8. **Alertas** - Notificaciones de nuevos exámenes
9. **Integración Calendario** - Agenda de citas
10. **Gráficos** - Estadísticas y análisis de salud

---

## 📞 Soporte Técnico

Para resolver problemas:

1. **Revisar logs de PHP** - Ubicación: `/php/`
2. **Validar conexión a BD** - Ejecutar `php/test_db.php`
3. **Limpiar caché del navegador** - Ctrl+Shift+Del
4. **Verificar permisos de carpetas** - `/php/` debe ser legible
5. **Comprobar sesiones PHP** - Verificar `session.save_path`

---

## 📚 Referencias Rápidas

### Agregar más campos al formulario:
1. Agregar `<input>` o `<textarea>` en HTML
2. Agregar captura en `guardar_historia.php` con `$_POST[]`
3. Agregar columna en base de datos si es necesario
4. Actualizar `gestionar_historias.php` para edición

### Añadir nuevo filtro de búsqueda:
1. Agregar campo de entrada en `Examenes.html`
2. Capturar valor en JavaScript
3. Agregar parámetro a URL de fetch
4. Procesar en `php/buscar_examenes.php`

### Cambiar mensajes:
- Editar strings en archivos PHP (después de `?error=` o `?success=`)
- Editar textos en JavaScript de archivos HTML
- Cambiar estilos CSS en las etiquetas `<style>`

---

**Versión:** 1.0  
**Última actualización:** 14 de noviembre de 2025  
**Estado:** ✅ Producción  

