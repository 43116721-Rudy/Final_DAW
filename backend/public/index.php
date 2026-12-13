<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use App\Config\Database;
use App\Config\Env;
use App\Repositories\DashboardRepository;
use App\Repositories\EnrollmentRepository;
use App\Repositories\EventRepository;
use App\Repositories\ParticipantRepository;
use App\Utils\ApiException;
use App\Utils\Response;
use App\Validators\Validator;

Env::load(__DIR__ . '/../../.env');
date_default_timezone_set(Env::get('APP_TIMEZONE', 'America/Lima') ?? 'America/Lima');

$allowedOrigin = Env::get('ALLOWED_ORIGIN', '*');
header('Access-Control-Allow-Origin: ' . $allowedOrigin);
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, X-Requested-With');
header('Vary: Origin');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(204); exit; }

try {
    $db = Database::connection();
    $events = new EventRepository($db);
    $participants = new ParticipantRepository($db);
    $enrollments = new EnrollmentRepository($db);
    $dashboard = new DashboardRepository($db);
    $method = strtoupper($_SERVER['REQUEST_METHOD']);
    $route = trim((string) ($_GET['route'] ?? ''), '/');
    $body = json_decode(file_get_contents('php://input') ?: '{}', true);
    if (!is_array($body)) { throw new ApiException('El cuerpo de la solicitud debe ser JSON válido.', 400); }

    if ($method === 'GET' && $route === 'health') {
        Response::json(['status' => 'ok', 'service' => 'Sistema de Gestión de Eventos Académicos', 'database' => 'connected', 'timestamp' => date(DATE_ATOM)]);
    }
    if ($method === 'GET' && $route === 'dashboard') { Response::json($dashboard->summary()); }

    if (preg_match('#^eventos/(\d+)/inscritos$#', $route, $matches)) {
        $id = (int) $matches[1];
        if ($method !== 'GET') { throw new ApiException('Método no permitido.', 405); }
        $event = $events->find($id) ?? throw new ApiException('El evento no existe.', 404);
        Response::json(['evento' => $event, 'inscritos' => $enrollments->byEvent($id, trim((string) ($_GET['buscar'] ?? '')))]);
    }
    if (preg_match('#^eventos/(\d+)$#', $route, $matches)) {
        $id = (int) $matches[1];
        if ($method === 'GET') { Response::json($events->find($id) ?? throw new ApiException('El evento no existe.', 404)); }
        if ($method === 'PUT') { Response::json($events->update($id, Validator::event($body))); }
        if ($method === 'DELETE') { $events->delete($id); http_response_code(204); exit; }
        throw new ApiException('Método no permitido.', 405);
    }
    if ($route === 'eventos') {
        if ($method === 'GET') { Response::json($events->all($_GET)); }
        if ($method === 'POST') { Response::json($events->create(Validator::event($body)), 201); }
        throw new ApiException('Método no permitido.', 405);
    }

    if (preg_match('#^participantes/(\d+)/inscripciones$#', $route, $matches)) {
        if ($method !== 'GET') { throw new ApiException('Método no permitido.', 405); }
        $id = (int) $matches[1];
        if (!$participants->find($id)) { throw new ApiException('El participante no existe.', 404); }
        Response::json($participants->enrollments($id));
    }
    if (preg_match('#^participantes/(\d+)$#', $route, $matches)) {
        if ($method !== 'GET') { throw new ApiException('Método no permitido.', 405); }
        Response::json($participants->find((int) $matches[1]) ?? throw new ApiException('El participante no existe.', 404));
    }
    if ($route === 'participantes') {
        if ($method === 'GET') { Response::json($participants->all($_GET)); }
        if ($method === 'POST') { Response::json($participants->create(Validator::participant($body)), 201); }
        throw new ApiException('Método no permitido.', 405);
    }

    if ($route === 'inscripciones') {
        if ($method === 'GET') { Response::json($enrollments->all(isset($_GET['evento']) ? (int) $_GET['evento'] : null)); }
        if ($method === 'POST') {
            $eventId = filter_var($body['id_evento'] ?? null, FILTER_VALIDATE_INT);
            $participantId = filter_var($body['id_participante'] ?? null, FILTER_VALIDATE_INT);
            if (!$eventId || !$participantId) { throw new ApiException('Selecciona un evento y un participante.', 400); }
            Response::json($enrollments->create($eventId, $participantId), 201);
        }
        throw new ApiException('Método no permitido.', 405);
    }

    throw new ApiException('Recurso no encontrado.', 404);
} catch (ApiException $error) {
    Response::error($error->getMessage(), $error->status(), $error->details());
} catch (PDOException $error) {
    error_log($error->getMessage());
    Response::error('No se pudo completar la operación con la base de datos.', 500);
} catch (Throwable $error) {
    error_log($error->getMessage());
    Response::error('Ocurrió un error interno inesperado.', 500);
}
