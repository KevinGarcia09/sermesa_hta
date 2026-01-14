<?php

// ===============================
// Configuración BD (MySQL)
// ===============================
$host = 'localhost';
$dbname = 'sermesa_hta';
$username = 'root';
$password = 'Admin123';

// ===============================
// BASE_URL dinámico (evita rutas rotas)
// Funciona si el proyecto está dentro de htdocs (XAMPP) o DOCUMENT_ROOT.
// Ej: http://localhost/sermesa_web
// ===============================
if (!defined('BASE_URL')) {
    $projectRoot = realpath(__DIR__);
    $docRoot = realpath($_SERVER['DOCUMENT_ROOT'] ?? '');

    $baseUrl = '';
    if ($projectRoot && $docRoot && str_starts_with($projectRoot, $docRoot)) {
        $baseUrl = str_replace('\\', '/', substr($projectRoot, strlen($docRoot)));
    }

    $baseUrl = rtrim($baseUrl, '/');
    define('BASE_URL', $baseUrl); // '' o '/sermesa_web'
}

// ===============================
// Conexión PDO
// ===============================
try {
    $pdo = new PDO(
        "mysql:host={$host};dbname={$dbname};charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}
