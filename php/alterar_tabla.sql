-- Consultas SQL para expandir la tabla historias_clinicas con más campos

-- Agregar columnas adicionales si no existen (ejecutar en MySQL)
ALTER TABLE historias_clinicas ADD COLUMN IF NOT EXISTS antecedentes_medicos TEXT AFTER antecedentes;
ALTER TABLE historias_clinicas ADD COLUMN IF NOT EXISTS alergias TEXT AFTER antecedentes_medicos;
ALTER TABLE historias_clinicas ADD COLUMN IF NOT EXISTS medicamentos_actuales TEXT AFTER alergias;
ALTER TABLE historias_clinicas ADD COLUMN IF NOT EXISTS observaciones TEXT AFTER tratamiento;

-- Si las columnas ya existen, esto no tendrá efecto pero la tabla seguirá siendo válida
