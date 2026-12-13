<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Utils\ApiException;
use PDO;

final class EnrollmentRepository
{
    public function __construct(private readonly PDO $db) {}

    public function create(int $eventId, int $participantId): array
    {
        $this->db->beginTransaction();
        try {
            $eventStatement = $this->db->prepare('SELECT e.*, COUNT(i.id_inscripcion) AS inscritos FROM eventos e LEFT JOIN inscripciones i ON i.id_evento = e.id_evento WHERE e.id_evento = :id GROUP BY e.id_evento FOR UPDATE');
            $eventStatement->execute(['id' => $eventId]);
            $event = $eventStatement->fetch();
            if (!$event) { throw new ApiException('El evento seleccionado no existe.', 404); }
            if (!in_array($event['estado'], ['Programado', 'En curso'], true)) { throw new ApiException('No se puede inscribir en un evento cancelado o finalizado.', 409); }
            if ((int) $event['inscritos'] >= (int) $event['capacidad']) { throw new ApiException('El evento no tiene cupos disponibles.', 409); }

            $participantStatement = $this->db->prepare('SELECT * FROM participantes WHERE id_participante = :id');
            $participantStatement->execute(['id' => $participantId]);
            if (!$participantStatement->fetch()) { throw new ApiException('El participante seleccionado no existe.', 404); }

            $duplicate = $this->db->prepare('SELECT id_inscripcion FROM inscripciones WHERE id_evento = :event AND id_participante = :participant');
            $duplicate->execute(['event' => $eventId, 'participant' => $participantId]);
            if ($duplicate->fetch()) { throw new ApiException('El participante ya está inscrito en este evento.', 409); }

            $insert = $this->db->prepare('INSERT INTO inscripciones (id_evento, id_participante) VALUES (:event, :participant)');
            $insert->execute(['event' => $eventId, 'participant' => $participantId]);
            $id = (int) $this->db->lastInsertId();
            $this->db->commit();
            return $this->find($id) ?? throw new ApiException('No se pudo recuperar la inscripción.', 500);
        } catch (\Throwable $error) {
            if ($this->db->inTransaction()) { $this->db->rollBack(); }
            if ($error instanceof \PDOException && (int) ($error->errorInfo[1] ?? 0) === 1062) { throw new ApiException('El participante ya está inscrito en este evento.', 409); }
            throw $error;
        }
    }

    public function all(?int $eventId = null): array
    {
        $where = $eventId ? ' WHERE i.id_evento = :event' : '';
        $statement = $this->db->prepare('SELECT i.*, e.nombre AS evento_nombre, p.dni, p.nombres, p.apellidos, p.correo, p.tipo_participante FROM inscripciones i INNER JOIN eventos e ON e.id_evento=i.id_evento INNER JOIN participantes p ON p.id_participante=i.id_participante' . $where . ' ORDER BY i.fecha_inscripcion DESC');
        if ($eventId) { $statement->execute(['event' => $eventId]); } else { $statement->execute(); }
        return $statement->fetchAll();
    }

    public function byEvent(int $eventId, string $search = ''): array
    {
        $params = ['event' => $eventId];
        $where = ' WHERE i.id_evento = :event';
        if ($search !== '') { $where .= ' AND (p.dni LIKE :search OR p.nombres LIKE :search OR p.apellidos LIKE :search)'; $params['search'] = '%' . $search . '%'; }
        $statement = $this->db->prepare('SELECT i.id_inscripcion, i.fecha_inscripcion, p.* FROM inscripciones i INNER JOIN participantes p ON p.id_participante=i.id_participante' . $where . ' ORDER BY p.apellidos, p.nombres');
        $statement->execute($params);
        return $statement->fetchAll();
    }

    private function find(int $id): ?array
    {
        $statement = $this->db->prepare('SELECT i.*, e.nombre AS evento_nombre, p.dni, p.nombres, p.apellidos FROM inscripciones i INNER JOIN eventos e ON e.id_evento=i.id_evento INNER JOIN participantes p ON p.id_participante=i.id_participante WHERE i.id_inscripcion=:id');
        $statement->execute(['id' => $id]);
        return $statement->fetch() ?: null;
    }
}
