SET NAMES utf8mb4;
USE final_daw;
SET FOREIGN_KEY_CHECKS = 0;
TRUNCATE TABLE inscripciones;
TRUNCATE TABLE participantes;
TRUNCATE TABLE eventos;
SET FOREIGN_KEY_CHECKS = 1;

INSERT INTO eventos (nombre, descripcion, tipo_evento, modalidad, fecha_inicio, fecha_fin, lugar, organizador, capacidad, estado) VALUES
('Foro de conocimiento y territorio', 'Conversatorio sobre investigación universitaria, territorio y saberes del altiplano.', 'Conferencia', 'Presencial', DATE_ADD(CURRENT_DATE, INTERVAL 8 DAY) + INTERVAL 9 HOUR, DATE_ADD(CURRENT_DATE, INTERVAL 8 DAY) + INTERVAL 12 HOUR, 'Auditorio principal · Chucuito', 'Dirección de Investigación', 120, 'Programado'),
('Taller de comunicación científica', 'Laboratorio práctico para convertir hallazgos en mensajes claros y verificables.', 'Taller', 'Semipresencial', DATE_ADD(CURRENT_DATE, INTERVAL 15 DAY) + INTERVAL 14 HOUR, DATE_ADD(CURRENT_DATE, INTERVAL 15 DAY) + INTERVAL 17 HOUR, 'Laboratorio 2 / Aula virtual UNALBE', 'Escuela de Ciencias Sociales', 45, 'Programado'),
('Seminario de innovación educativa', 'Experiencias docentes que conectan tecnología, aprendizaje activo y evaluación formativa.', 'Seminario', 'Virtual', DATE_ADD(CURRENT_DATE, INTERVAL 22 DAY) + INTERVAL 18 HOUR, DATE_ADD(CURRENT_DATE, INTERVAL 22 DAY) + INTERVAL 20 HOUR, 'Sala virtual institucional', 'Vicerrectorado Académico', 80, 'Programado'),
('Jornada de patrimonio lacustre', 'Encuentro académico para reconocer el patrimonio cultural y natural de Chucuito–Juli.', 'Jornada académica', 'Presencial', DATE_SUB(CURRENT_DATE, INTERVAL 5 DAY) + INTERVAL 9 HOUR, DATE_SUB(CURRENT_DATE, INTERVAL 5 DAY) + INTERVAL 16 HOUR, 'Centro Cultural UNALBE', 'Programa de Humanidades', 60, 'Finalizado'),
('Curso de herramientas para investigar', 'Curso breve de diseño metodológico y organización de fuentes.', 'Curso', 'Virtual', DATE_ADD(CURRENT_DATE, INTERVAL 32 DAY) + INTERVAL 16 HOUR, DATE_ADD(CURRENT_DATE, INTERVAL 32 DAY) + INTERVAL 19 HOUR, 'Aula virtual UNALBE', 'Unidad de Formación Continua', 35, 'Programado'),
('Simposio de saberes andinos', 'Mesa de diálogo interdisciplinaria sobre educación, memoria y comunidad.', 'Simposio', 'Presencial', DATE_ADD(CURRENT_DATE, INTERVAL 45 DAY) + INTERVAL 10 HOUR, DATE_ADD(CURRENT_DATE, INTERVAL 45 DAY) + INTERVAL 15 HOUR, 'Auditorio de Humanidades', 'Instituto de Estudios Andinos', 100, 'Programado');

INSERT INTO participantes (dni, nombres, apellidos, correo, telefono, tipo_participante, programa_dependencia) VALUES
('70000001', 'María Fernanda', 'Quispe Cahuana', 'maria.quispe@example.test', '900000001', 'Estudiante', 'Educación Intercultural'),
('70000002', 'Luis Alberto', 'Condori Apaza', 'luis.condori@example.test', '900000002', 'Estudiante', 'Ingeniería de Sistemas'),
('70000003', 'Ana Lucía', 'Mamani Flores', 'ana.mamani@example.test', '900000003', 'Docente', 'Facultad de Educación'),
('70000004', 'Diego Martín', 'Paredes Sucari', 'diego.paredes@example.test', '900000004', 'Estudiante', 'Administración'),
('70000005', 'Rosa Elena', 'Choque Huanca', 'rosa.choque@example.test', '900000005', 'Docente', 'Facultad de Humanidades'),
('70000006', 'Jorge Iván', 'Ccalla Yupanqui', 'jorge.ccalla@example.test', '900000006', 'Estudiante', 'Derecho');

INSERT INTO inscripciones (id_evento, id_participante) VALUES
(1, 1), (1, 2), (1, 3), (2, 1), (2, 4), (3, 3), (4, 5), (4, 6);
