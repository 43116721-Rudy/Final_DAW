<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Utils\ApiException;
use PDO;

final class ParticipantRepository
{
    public function __construct(private readonly PDO $db) {}

    public function all(array $filters = []): array
    {
        $where = [];
        $params = [];
        if (($filters['buscar'] ?? '') !== '') {
            $where[] = '(p.dni LIKE :buscar_dni OR p.nombres LIKE :buscar_nombres OR p.apellidos LIKE :buscar_apellidos)';
            $buscar = '%' . trim((string) $filters['buscar']) . '%';
            $params['buscar_dni'] = $buscar;
            $params['buscar_nombres'] = $buscar;
            $params['buscar_apellidos'] = $buscar;
        }
        if (($filters['tipo_participante'] ?? '') !== '') { $where[] = 'p.tipo_participante = :tipo_participante'; $params['tipo_participante'] = $filters['tipo_participante']; }
        $sql = 'SELECT p.*, COUNT(i.id_inscripcion) AS total_inscripciones FROM participantes p LEFT JOIN inscripciones i ON i.id_participante = p.id_participante' . ($where ? ' WHERE ' . implode(' AND ', $where) : '') . ' GROUP BY p.id_participante ORDER BY p.apellidos, p.nombres';
        $statement = $this->db->prepare($sql);
        $statement->execute($params);
        return $statement->fetchAll();
    }

    public function find(int $id): ?array
    {
        $statement = $this->db->prepare('SELECT * FROM participantes WHERE id_participante = :id');
        $statement->execute(['id' => $id]);
        return $statement->fetch() ?: null;
    }

    public function create(array $data): array
    {
        try {
            $statement = $this->db->prepare('INSERT INTO participantes (dni, nombres, apellidos, correo, telefono, tipo_participante, programa_dependencia) VALUES (:dni, :nombres, :apellidos, :correo, :telefono, :tipo_participante, :programa_dependencia)');
            $statement->execute($data);
        } catch (\PDOException $error) {
            if ((int) ($error->errorInfo[1] ?? 0) === 1062) { throw new ApiException('El DNI ya está registrado.', 409); }
            throw $error;
        }
        return $this->find((int) $this->db->lastInsertId()) ?? throw new ApiException('No se pudo recuperar el participante creado.', 500);
    }

    public function enrollments(int $id): array
    {
        $statement = $this->db->prepare('SELECT e.*, i.fecha_inscripcion FROM inscripciones i INNER JOIN eventos e ON e.id_evento = i.id_evento WHERE i.id_participante = :id ORDER BY e.fecha_inicio DESC');
        $statement->execute(['id' => $id]);
        return $statement->fetchAll();
    }
}
