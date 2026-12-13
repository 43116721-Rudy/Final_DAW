<?php
declare(strict_types=1);

namespace App\Validators;

use App\Utils\ApiException;
use DateTimeImmutable;

final class Validator
{
    public const EVENT_TYPES = ['Conferencia', 'Taller', 'Seminario', 'Congreso', 'Simposio', 'Jornada académica', 'Curso', 'Otros'];
    public const MODALITIES = ['Presencial', 'Virtual', 'Semipresencial'];
    public const STATUSES = ['Programado', 'En curso', 'Finalizado', 'Cancelado'];

    public static function event(array $input): array
    {
        $required = ['nombre', 'descripcion', 'tipo_evento', 'modalidad', 'fecha_inicio', 'fecha_fin', 'lugar', 'organizador', 'capacidad', 'estado'];
        self::required($input, $required);
        $start = self::date($input['fecha_inicio'], 'fecha_inicio');
        $end = self::date($input['fecha_fin'], 'fecha_fin');
        $capacity = filter_var($input['capacidad'], FILTER_VALIDATE_INT);
        if ($capacity === false || $capacity < 1) {
            throw new ApiException('La capacidad debe ser un entero positivo.', 400);
        }
        if ($end <= $start) {
            throw new ApiException('La fecha de finalización debe ser posterior al inicio.', 400);
        }
        if (!in_array($input['tipo_evento'], self::EVENT_TYPES, true) || !in_array($input['modalidad'], self::MODALITIES, true) || !in_array($input['estado'], self::STATUSES, true)) {
            throw new ApiException('Tipo, modalidad o estado no válidos.', 400);
        }
        return [
            'nombre' => trim((string) $input['nombre']),
            'descripcion' => trim((string) $input['descripcion']),
            'tipo_evento' => $input['tipo_evento'],
            'modalidad' => $input['modalidad'],
            'fecha_inicio' => $start->format('Y-m-d H:i:s'),
            'fecha_fin' => $end->format('Y-m-d H:i:s'),
            'lugar' => trim((string) $input['lugar']),
            'organizador' => trim((string) $input['organizador']),
            'capacidad' => $capacity,
            'estado' => $input['estado'],
        ];
    }

    public static function participant(array $input): array
    {
        self::required($input, ['dni', 'nombres', 'apellidos', 'correo', 'telefono', 'tipo_participante', 'programa_dependencia']);
        $dni = trim((string) $input['dni']);
        if (!preg_match('/^\d{8}$/', $dni)) {
            throw new ApiException('El DNI debe contener exactamente ocho dígitos.', 400);
        }
        if (!filter_var($input['correo'], FILTER_VALIDATE_EMAIL)) {
            throw new ApiException('Ingresa un correo electrónico válido.', 400);
        }
        if (!in_array($input['tipo_participante'], ['Estudiante', 'Docente'], true)) {
            throw new ApiException('El tipo de participante no es válido.', 400);
        }
        return [
            'dni' => $dni,
            'nombres' => trim((string) $input['nombres']),
            'apellidos' => trim((string) $input['apellidos']),
            'correo' => trim((string) $input['correo']),
            'telefono' => trim((string) $input['telefono']),
            'tipo_participante' => $input['tipo_participante'],
            'programa_dependencia' => trim((string) $input['programa_dependencia']),
        ];
    }

    private static function required(array $input, array $fields): void
    {
        $missing = array_values(array_filter($fields, static fn(string $field): bool => !isset($input[$field]) || trim((string) $input[$field]) === ''));
        if ($missing !== []) {
            throw new ApiException('Completa los campos obligatorios.', 400, ['campos' => $missing]);
        }
    }

    private static function date(mixed $value, string $field): DateTimeImmutable
    {
        try {
            return new DateTimeImmutable((string) $value);
        } catch (\Throwable) {
            throw new ApiException("La fecha {$field} no es válida.", 400);
        }
    }
}
