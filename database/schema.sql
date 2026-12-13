SET NAMES utf8mb4;
CREATE DATABASE IF NOT EXISTS final_daw CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE final_daw;

CREATE TABLE IF NOT EXISTS eventos (
    id_evento INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(180) NOT NULL,
    descripcion TEXT NOT NULL,
    tipo_evento VARCHAR(40) NOT NULL,
    modalidad VARCHAR(30) NOT NULL,
    fecha_inicio DATETIME NOT NULL,
    fecha_fin DATETIME NOT NULL,
    lugar VARCHAR(180) NOT NULL,
    organizador VARCHAR(150) NOT NULL,
    capacidad INT UNSIGNED NOT NULL,
    estado VARCHAR(20) NOT NULL DEFAULT 'Programado',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT chk_evento_capacidad CHECK (capacidad > 0),
    CONSTRAINT chk_evento_fechas CHECK (fecha_fin > fecha_inicio),
    CONSTRAINT chk_evento_tipo CHECK (tipo_evento IN ('Conferencia','Taller','Seminario','Congreso','Simposio','Jornada académica','Curso','Otros')),
    CONSTRAINT chk_evento_modalidad CHECK (modalidad IN ('Presencial','Virtual','Semipresencial')),
    CONSTRAINT chk_evento_estado CHECK (estado IN ('Programado','En curso','Finalizado','Cancelado')),
    INDEX idx_eventos_inicio (fecha_inicio),
    INDEX idx_eventos_filtros (tipo_evento, modalidad, estado)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS participantes (
    id_participante INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    dni CHAR(8) NOT NULL UNIQUE,
    nombres VARCHAR(100) NOT NULL,
    apellidos VARCHAR(140) NOT NULL,
    correo VARCHAR(180) NOT NULL,
    telefono VARCHAR(20) NOT NULL,
    tipo_participante VARCHAR(20) NOT NULL,
    programa_dependencia VARCHAR(180) NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT chk_participante_dni CHECK (dni REGEXP '^[0-9]{8}$'),
    CONSTRAINT chk_participante_tipo CHECK (tipo_participante IN ('Estudiante','Docente')),
    INDEX idx_participantes_nombre (apellidos, nombres),
    INDEX idx_participantes_tipo (tipo_participante)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS inscripciones (
    id_inscripcion INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_evento INT UNSIGNED NOT NULL,
    id_participante INT UNSIGNED NOT NULL,
    fecha_inscripcion DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_inscripcion_evento FOREIGN KEY (id_evento) REFERENCES eventos(id_evento) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_inscripcion_participante FOREIGN KEY (id_participante) REFERENCES participantes(id_participante) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT uq_inscripcion_evento_participante UNIQUE (id_evento, id_participante),
    INDEX idx_inscripciones_participante (id_participante),
    INDEX idx_inscripciones_fecha (fecha_inscripcion)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
