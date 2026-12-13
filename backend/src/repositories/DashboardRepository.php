<?php
declare(strict_types=1);

namespace App\Repositories;

use PDO;

final class DashboardRepository
{
    public function __construct(private readonly PDO $db) {}

    public function summary(): array
    {
        $counts = $this->db->query('SELECT (SELECT COUNT(*) FROM eventos) AS eventos_registrados, (SELECT COUNT(*) FROM participantes) AS participantes_registrados, (SELECT COUNT(*) FROM inscripciones) AS inscripciones_realizadas, (SELECT COUNT(*) FROM eventos WHERE fecha_inicio >= NOW() AND estado = "Programado") AS proximos_eventos')->fetch();
        $participation = $this->db->query('SELECT p.tipo_participante AS tipo, COUNT(i.id_inscripcion) AS total FROM participantes p LEFT JOIN inscripciones i ON i.id_participante=p.id_participante GROUP BY p.tipo_participante')->fetchAll();
        $topEvents = $this->db->query('SELECT e.id_evento, e.nombre, e.capacidad, COUNT(i.id_inscripcion) AS inscritos, ROUND(COUNT(i.id_inscripcion) * 100 / NULLIF(e.capacidad, 0), 1) AS ocupacion FROM eventos e LEFT JOIN inscripciones i ON i.id_evento=e.id_evento GROUP BY e.id_evento ORDER BY inscritos DESC, e.fecha_inicio ASC LIMIT 5')->fetchAll();
        $recentEvents = $this->db->query('SELECT id_evento AS id, nombre AS titulo, created_at AS fecha, "Evento registrado" AS tipo FROM eventos ORDER BY created_at DESC LIMIT 4')->fetchAll();
        $recentParticipants = $this->db->query('SELECT id_participante AS id, CONCAT(nombres, " ", apellidos) AS titulo, created_at AS fecha, "Participante registrado" AS tipo FROM participantes ORDER BY created_at DESC LIMIT 4')->fetchAll();
        $recentEnrollments = $this->db->query('SELECT i.id_inscripcion AS id, CONCAT(p.nombres, " ", p.apellidos) AS titulo, i.fecha_inscripcion AS fecha, CONCAT("Inscripción en ", e.nombre) AS tipo FROM inscripciones i INNER JOIN participantes p ON p.id_participante=i.id_participante INNER JOIN eventos e ON e.id_evento=i.id_evento ORDER BY i.fecha_inscripcion DESC LIMIT 4')->fetchAll();
        $upcoming = $this->db->query('SELECT e.*, COUNT(i.id_inscripcion) AS inscritos, (e.capacidad - COUNT(i.id_inscripcion)) AS cupos_disponibles FROM eventos e LEFT JOIN inscripciones i ON i.id_evento=e.id_evento WHERE e.fecha_inicio >= NOW() AND e.estado <> "Cancelado" GROUP BY e.id_evento ORDER BY e.fecha_inicio ASC LIMIT 6')->fetchAll();
        return [
            'metricas' => array_map('intval', $counts),
            'participacion' => $participation,
            'eventos_destacados' => $topEvents,
            'actividad_reciente' => array_slice(array_merge($recentEvents, $recentParticipants, $recentEnrollments), 0, 8),
            'proximos_eventos' => $upcoming,
        ];
    }
}
