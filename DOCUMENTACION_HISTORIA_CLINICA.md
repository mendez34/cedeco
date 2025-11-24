# Documentación: Integración de Formularios de Historia Clínica con Base de Datos

## 📋 Resumen de Cambios

Se ha enlazado exitosamente los formularios de historia clínica (`bienvenido.html` y `Historia clinica.html`) con la base de datos `odes_db` para guardar y consultar historias clínicas de pacientes.

---

## 📁 Archivos Creados

### 1. `php/guardar_historia.php`
**Propósito:** Procesa el formulario de historia clínica y guarda los datos en la base de datos.

**Funcionalidades:**
- Valida que el usuario esté autenticado mediante sesión
- Recibe datos del formulario (documento, nombre, edad, sexo, etc.)
- Valida que los campos requeridos estén completos
- Inserta datos en la tabla `historias_clinicas`
- Crea entradas en la tabla `entradas_historia` con información adicional
- Redirige con mensaje de éxito o error

**Ruta de acción en formularios:** `php/guardar_historia.php`

---

### 2. `php/obtener_historias.php`
**Propósito:** Consulta todas las historias clínicas del usuario autenticado.

**Funcionalidades:**
- Verifica autenticación del usuario
- Obtiene todas las historias clínicas del paciente
- Devuelve datos en formato JSON
- Incluye contador de entradas por historia

**Respuesta JSON:**
```json
{
  "success": true,
  "historias": [
    {
      "id": 1,
      "fecha": "2025-11-14",
      "motivo_consulta": "Dolor de muela",
      "antecedentes": "Caries detectada",
      "diagnostico": "Pendiente de evaluación",
      "tratamiento": "Pendiente de evaluación",
      "fecha_creacion": "2025-11-14 14:30:00",
      "total_entradas": 1
    }
  ],
  "total": 1
}
```

---

## 📝 Archivos Modificados

### 1. `bienvenido.html`
**Cambios:**
- Corregido errores de sintaxis PHP al inicio del archivo
- Agregado `<div id="feedback">` para mostrar mensajes de confirmación
- Actualizada ruta del formulario: `action="php/guardar_historia.php"`
- Agregado script para mostrar mensajes de éxito/error
- Agregado link a `php/logout.php` para cerrar sesión

### 2. `Historia clinica.html`
**Cambios:**
- Agregado `<div id="feedback">` para mostrar mensajes de confirmación
- Actualizada ruta del formulario: `action="php/guardar_historia.php"`
- Agregado script para mostrar mensajes de éxito/error

---

## 🗄️ Estructura de Base de Datos Utilizada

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

---

## 🔄 Flujo de Datos

### Guardar Historia Clínica:
```
1. Usuario completa el formulario en bienvenido.html o Historia clinica.html
2. Formulario se envía a php/guardar_historia.php (POST)
3. Se valida autenticación del usuario
4. Se validan campos requeridos
5. Se inserta en tabla historias_clinicas
6. Se crea entrada en tabla entradas_historia
7. Se redirige con mensaje de éxito/error
```

### Consultar Historias:
```
1. Cliente hace petición a php/obtener_historias.php
2. Se verifica autenticación
3. Se consulta base de datos
4. Se devuelve JSON con historias del paciente
```

---

## ✅ Campos del Formulario

| Campo | Nombre en BD | Tipo | Requerido | Descripción |
|-------|-------------|------|-----------|-------------|
| Documento | identificacion | VARCHAR | ✓ | Número de documento del paciente |
| Nombre completo | nombre_completo | VARCHAR | ✓ | Nombre del paciente |
| Edad | edad | INT | ✗ | Edad del paciente |
| Sexo | sexo | VARCHAR | ✗ | Género (Femenino/Masculino/Otro) |
| Celular | telefono | VARCHAR | ✗ | Teléfono de contacto |
| Dirección | direccion | VARCHAR | ✗ | Dirección del paciente |
| Fecha nacimiento | fecha_nacimiento | DATE | ✗ | Fecha de nacimiento |
| Motivo de consulta | motivo | TEXT | ✓ | Razón de la consulta |
| Enfermedad actual | enfermedad_actual | TEXT | ✓ | Descripción de síntomas/enfermedad |

---

## 📊 Mensajes de Confirmación

### Éxito:
- **Mensaje:** "✓ Historia clínica guardada exitosamente."
- **Color:** Verde (#0f5132)
- **Fondo:** Verde claro (#d1e7dd)

### Error - Campos requeridos:
- **Mensaje:** "✗ Por favor completa los campos requeridos."
- **Color:** Rojo (#721c24)
- **Fondo:** Rojo claro (#f8d7da)

### Error - Usuario no autenticado:
- **Mensaje:** "✗ Debes iniciar sesión para guardar una historia clínica."
- **Color:** Rojo (#721c24)
- **Fondo:** Rojo claro (#f8d7da)

---

## 🔐 Seguridad

- **Autenticación requerida:** Solo usuarios con sesión activa pueden guardar historias
- **Validación de datos:** Se validan campos requeridos del lado del servidor
- **Preparadas statements:** Se usan para prevenir inyección SQL
- **Manejo de errores:** Los errores se manejan de forma segura sin exponer información sensible

---

## 🚀 Próximas Mejoras (Opcionales)

1. Agregar validación de email en el formulario
2. Implementar edición de historias existentes
3. Agregar vista de historial de consultas
4. Implementar exportación a PDF
5. Agregar búsqueda y filtrado de historias
6. Implementar roles de doctor para agregar notas

---

## 📞 Soporte

Para consultas sobre la implementación, revisa los archivos PHP en la carpeta `/php/`:
- `guardar_historia.php` - Guardar historias
- `obtener_historias.php` - Consultar historias
- `config.php` - Configuración de base de datos
- `check_session.php` - Verificación de sesión

