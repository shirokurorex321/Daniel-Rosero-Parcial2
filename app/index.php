<?php
// index.php: maneja la API (GET/POST) y, si la petición viene de un navegador
// (Accept incluye text/html), muestra la interfaz `ui.php`.
require_once 'users.php';

$users = new Users();

// Detectar si la petición debe servir la interfaz o la API
$accept = isset($_SERVER['HTTP_ACCEPT']) ? strtolower($_SERVER['HTTP_ACCEPT']) : '';
// Si la petición solicita explícitamente JSON, tratamos como API.
// También tratamos como API las peticiones POST (creación).
$isJsonReq = (strpos($accept, 'application/json') !== false)
    || (isset($_SERVER['CONTENT_TYPE']) && strpos(strtolower($_SERVER['CONTENT_TYPE']), 'application/json') !== false)
    || ($_SERVER['REQUEST_METHOD'] === 'POST');
// Si es GET y no es petición JSON, servir la interfaz UI.
if ($_SERVER['REQUEST_METHOD'] === 'GET' && !$isJsonReq) {
    include 'ui.php';
    exit;
}

// API JSON para GET/POST
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Listar usuarios
    $usersList = $users->getUsers();
    header('Content-Type: application/json');
    echo json_encode($usersList);
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Agregar nuevo usuario
    $data = json_decode(file_get_contents('php://input'), true);

    if (!isset($data['nombre']) || !isset($data['email'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Se requieren los campos nombre y email']);
        exit;
    }

    $result = $users->addUser($data['nombre'], $data['email']);

    if ($result) {
        http_response_code(201);
        echo json_encode(['message' => 'Usuario creado correctamente']);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Error al crear el usuario']);
    }
}