SET NAMES utf8mb4;
USE final_daw;

ALTER TABLE eventos DROP CONSTRAINT chk_evento_tipo;
UPDATE eventos SET tipo_evento = 'Jornada académica' WHERE id_evento = 4;
ALTER TABLE eventos ADD CONSTRAINT chk_evento_tipo CHECK (tipo_evento IN ('Conferencia','Taller','Seminario','Congreso','Simposio','Jornada académica','Curso','Otros'));

START TRANSACTION;

UPDATE eventos SET
    nombre = 'Foro de conocimiento y territorio',
    descripcion = 'Conversatorio sobre investigación universitaria, territorio y saberes del altiplano.',
    tipo_evento = 'Conferencia', modalidad = 'Presencial',
    lugar = 'Auditorio principal · Chucuito', organizador = 'Dirección de Investigación'
WHERE id_evento = 1;

UPDATE eventos SET
    nombre = 'Taller de comunicación científica',
    descripcion = 'Laboratorio práctico para convertir hallazgos en mensajes claros y verificables.',
    tipo_evento = 'Taller', modalidad = 'Semipresencial',
    lugar = 'Laboratorio 2 / Aula virtual UNALBE', organizador = 'Escuela de Ciencias Sociales'
WHERE id_evento = 2;

UPDATE eventos SET
    nombre = 'Seminario de innovación educativa',
    descripcion = 'Experiencias docentes que conectan tecnología, aprendizaje activo y evaluación formativa.',
    tipo_evento = 'Seminario', modalidad = 'Virtual',
    lugar = 'Sala virtual institucional', organizador = 'Vicerrectorado Académico'
WHERE id_evento = 3;

UPDATE eventos SET
    nombre = 'Jornada de patrimonio lacustre',
    descripcion = 'Encuentro académico para reconocer el patrimonio cultural y natural de Chucuito–Juli.',
    tipo_evento = 'Jornada académica', modalidad = 'Presencial',
    lugar = 'Centro Cultural UNALBE', organizador = 'Programa de Humanidades'
WHERE id_evento = 4;

UPDATE eventos SET
    nombre = 'Curso de herramientas para investigar',
    descripcion = 'Curso breve de diseño metodológico y organización de fuentes.',
    tipo_evento = 'Curso', modalidad = 'Virtual',
    lugar = 'Aula virtual UNALBE', organizador = 'Unidad de Formación Continua'
WHERE id_evento = 5;

UPDATE eventos SET
    nombre = 'Simposio de saberes andinos',
    descripcion = 'Mesa de diálogo interdisciplinaria sobre educación, memoria y comunidad.',
    tipo_evento = 'Simposio', modalidad = 'Presencial',
    lugar = 'Auditorio de Humanidades', organizador = 'Instituto de Estudios Andinos'
WHERE id_evento = 6;

UPDATE participantes SET nombres = 'María Fernanda', programa_dependencia = 'Educación Intercultural' WHERE id_participante = 1;
UPDATE participantes SET nombres = 'Luis Alberto', programa_dependencia = 'Ingeniería de Sistemas' WHERE id_participante = 2;
UPDATE participantes SET nombres = 'Ana Lucía', programa_dependencia = 'Facultad de Educación' WHERE id_participante = 3;
UPDATE participantes SET nombres = 'Diego Martín', programa_dependencia = 'Administración' WHERE id_participante = 4;
UPDATE participantes SET nombres = 'Rosa Elena', programa_dependencia = 'Facultad de Humanidades' WHERE id_participante = 5;
UPDATE participantes SET nombres = 'Jorge Iván', programa_dependencia = 'Derecho' WHERE id_participante = 6;

COMMIT;
