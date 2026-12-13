<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Utils\ApiException;
use PDO;

final class EventRepository
{
    public function __construct(private readonly PDO $db) {}

    public function all(array $filters = []): array
    {
        $where = [];
        $params = [];
        if (($filters['buscar'] ?? '') !== '') {
            $where[] = '(e.nombre LIKE :buscar_nombre OR e.descripcion LIKE :buscar_descripcion OR e.organizador LIKE :buscar_organizador)';
            $buscar = '%' . trim((string) $filters['buscar']) . '%';
            $params['buscar_nombre'] = $buscar;
            $params['buscar_descripcion'] = $buscar;
            $params['buscar_organizador'] = $buscar;
        }
        foreach (['tipo_evento', 'estado', 'modalidad'] as $field) {
            if (($filters[$field] ?? '') !== '') {
                $where[] = "e.{$field} = :{$field}";
                $params[$field] = $filters[$field];
            }
        }
        if (($filters['desde'] ?? '') !== '') { $where[] = 'DATE(e.fecha_inicio) >= :desde'; $params['desde'] = $filters['desde']; }
        if (($filters['hasta'] ?? '') !== '') { $where[] = 'DATE(e.fecha_inicio) <= :hasta'; $params['hasta'] = $filters['hasta']; }
        $sql = $this->selectWithCounts() . ($where ? ' WHERE ' . implode(' AND ', $where) : '') . ' GROUP BY e.id_evento ORDER BY e.fecha_inicio ASC';
        $statement = $this->db->prepare($sql);
        $statement->execute($params);
        return $statement->fetchAll();
    }

    public function find(int $id): ?array
    {
        $statement = $this->db->prepare($this->selectWithCounts() . ' WHERE e.id_evento = :id GROUP BY e.id_evento');
        $statement->execute(['id' => $id]);
        return $statement->fetch() ?: null;
    }

    public function create(array $data): array
    {
        $statement = $this->db->prepare('INSERT INTO eventos (nombre, descripcion, tipo_evento, modalidad, fecha_inicio, fecha_fin, lugar, organizador, capacidad, estado) VALUES (:nombre, :descripcion, :tipo_evento, :modalidad, :fecha_inicio, :fecha_fin, :lugar, :organizador, :capacidad, :estado)');
        $statement->execute($data);
        return $this->find((int) $this->db->lastInsertId()) ?? throw new ApiException('No se pudo recuperar el evento creado.', 500);
    }

    public function update(int $id, array $data): array
    {
        $this->db->beginTransaction();
        try {
            $count = $this->inscriptionCount($id, true);
            if ($count === null) { throw new ApiException('El evento no existe.', 404); }
            if ($data['capacidad'] < $count) { throw new ApiException('La capacidad no puede ser menor que los inscritos actuales.', 409, ['inscritos' => $count]); }
            $data['id'] = $id;
            $statement = $this->db->prepare('UPDATE eventos SET nombre=:nombre, descripcion=:descripcion, tipo_evento=:tipo_evento, modalidad=:modalidad, fecha_inicio=:fecha_inicio, fecha_fin=:fecha_fin, lugar=:lugar, organizador=:organizador, capacidad=:capacidad, estado=:estado WHERE id_evento=:id');
            $statement->execute($data);
            $this->db->commit();
            return $this->find($id) ?? throw new ApiException('El evento no existe.', 404);
        } catch (\Throwable $error) {
            if ($this->db->inTransaction()) { $this->db->rollBack(); }
            throw $error;
        }
    }

    public function delete(int $id): void
    {
        $count = $this->inscriptionCount($id);
        if ($count === null) { throw new ApiException('El evento no existe.', 404); }
        if ($count > 0) { throw new ApiException('No se puede eliminar un evento con inscripciones existentes.', 409, ['inscritos' => $count]); }
        $statement = $this->db->prepare('DELETE FROM eventos WHERE id_evento = :id');
        $statement->execute(['id' => $id]);
    }

    private function inscriptionCount(int $id, bool $lock = false): ?int
    {
        $statement = $this->db->prepare('SELECT id_evento, (SELECT COUNT(*) FROM inscripciones WHERE id_evento = eventos.id_evento) AS inscritos FROM eventos WHERE id_evento = :id' . ($lock ? ' FOR UPDATE' : ''));
        $statement->execute(['id' => $id]);
        $row = $statement->fetch();
        return $row ? (int) $row['inscritos'] : null;
    }

    private function selectWithCounts(): string
    {
        return 'SELECT e.*, COUNT(i.id_inscripcion) AS inscritos, (e.capacidad - COUNT(i.id_inscripcion)) AS cupos_disponibles FROM eventos e LEFT JOIN inscripciones i ON i.id_evento = e.id_evento';
    }
}
