/*
 * Script SQL para crear la base de datos mente_sana, sus tablas y datos iniciales.
 * Autora: Melissa Yaretzi Cruz Espinoza
 *
 * @param int $id_emocion Identificador único de cada registro emocional (emociones).
 * @param string $emocion Emoción registrada en el formulario (emociones).
 * @param int $intensidad Nivel de intensidad de la emoción del 1 al 5 (emociones).
 * @param timestamp $fecha Fecha y hora automática del registro (emociones).
 * @param int $id_consejo Identificador único de cada consejo (consejos).
 * @param string $titulo Título corto del consejo (consejos).
 * @param string $descripcion Texto descriptivo del consejo o recurso (consejos / recursos).
 * @param string $categoria Categoría temática del consejo (consejos).
 * @param int $id_recurso Identificador único de cada recurso de ayuda (recursos).
 * @param string $nombre Nombre del recurso o institución de apoyo (recursos).
 * @param string $contacto Medio de contacto o lugar de atención (recursos).
 */

-- Crea la base de datos si no existe y selecciona su uso
CREATE DATABASE IF NOT EXISTS mente_sana CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE mente_sana;

-- TABLA DE EMOCIONES
CREATE TABLE IF NOT EXISTS emociones (
    id_emocion INT AUTO_INCREMENT PRIMARY KEY,
    emocion VARCHAR(50) NOT NULL,
    intensidad INT NOT NULL,
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- TABLA DE CONSEJOS
CREATE TABLE IF NOT EXISTS consejos (
    id_consejo INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(100) NOT NULL,
    descripcion TEXT NOT NULL,
    categoria VARCHAR(50) NOT NULL
);

-- TABLA DE RECURSOS
CREATE TABLE IF NOT EXISTS recursos (
    id_recurso INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT NOT NULL,
    contacto VARCHAR(150)
);

-- INSERTAR CONSEJOS
INSERT INTO consejos (titulo, descripcion, categoria)
VALUES
    ('Descansa correctamente', 'Mantén horarios regulares de sueño y permite que tu cuerpo descanse.', 'Autocuidado'),
    ('Expresa tus emociones', 'Hablar con alguien de confianza puede ayudarte a expresar lo que sientes.', 'Emociones'),
    ('Realiza actividad física', 'Caminar o realizar movimiento diariamente puede favorecer tu bienestar.', 'Bienestar'),
    ('Tómate un descanso', 'Dedica algunos minutos a respirar tranquilamente y desconectarte de tus actividades.', 'Relajación');

-- INSERTAR RECURSOS
INSERT INTO recursos (nombre, descripcion, contacto)
VALUES
    ('Profesionales de psicología', 'Busca orientación con un profesional de salud mental.', 'Centro de salud o institución profesional'),
    ('Centros de salud', 'Puedes acudir a un centro de salud para solicitar orientación.', 'Servicios de salud de tu localidad'),
    ('Apoyo en emergencias', 'Si existe peligro inmediato, solicita ayuda de emergencia.', 'Servicio de emergencias de tu localidad');