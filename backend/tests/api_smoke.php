<?php
declare(strict_types=1);

// Prueba HTTP no destructiva. Ejecutar con API_BASE_URL apuntando a una instancia de pruebas.
$base = rtrim(getenv('API_BASE_URL') ?: 'http://localhost/Final_DAW/api', '/');
$checks = [
    ['GET', '/health', 200],
    ['GET', '/eventos', 200],
    ['GET', '/eventos?buscar=Foro', 200],
    ['GET', '/participantes', 200],
    ['GET', '/participantes?buscar=Mar', 200],
    ['GET', '/dashboard', 200],
];
$failed = 0;
foreach ($checks as [$method, $path, $expected]) {
    $curl = curl_init($base . $path);
    curl_setopt_array($curl, [CURLOPT_RETURNTRANSFER => true, CURLOPT_CUSTOMREQUEST => $method, CURLOPT_TIMEOUT => 10]);
    $body = curl_exec($curl);
    $status = (int) curl_getinfo($curl, CURLINFO_HTTP_CODE);
    $error = curl_error($curl);
    curl_close($curl);
    $ok = $status === $expected && $error === '';
    echo ($ok ? 'APROBADO' : 'FALLIDO') . " {$method} {$path} esperado={$expected} obtenido={$status}" . ($error ? " error={$error}" : '') . PHP_EOL;
    if (!$ok) { $failed++; }
}
exit($failed ? 1 : 0);
