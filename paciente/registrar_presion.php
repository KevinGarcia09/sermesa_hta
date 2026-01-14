<?php
session_start();
require_once __DIR__ . "/../config.php";
if (empty($_SESSION['usuario_id']) || $_SESSION['usuario_rol'] !== 'PACIENTE') {
    header('Location: ' . BASE_URL . '/login.php');
    exit;
}



include __DIR__ . '/../partials/header_pac.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sistolica  = (int)($_POST['sistolica'] ?? 0);
    $diastolica = (int)($_POST['diastolica'] ?? 0);
    $frecuencia = $_POST['frecuencia'] !== '' ? (int)$_POST['frecuencia'] : null;
    $nota       = trim($_POST['nota'] ?? '');

    // Obtener id de paciente desde usuario
    $usuarioId = $_SESSION['usuario_id'];
    $stmtPac = $pdo->prepare("SELECT p.id FROM pacientes p WHERE p.id_usuario = :uid LIMIT 1");
    $stmtPac->execute([':uid' => $usuarioId]);
    $pacRow = $stmtPac->fetch(PDO::FETCH_ASSOC);
    $pacienteId = $pacRow['id'] ?? null;

    if ($pacienteId && $sistolica > 0 && $diastolica > 0) {
        $stmt = $pdo->prepare("
            INSERT INTO registros_presion (id_paciente, fecha_hora, sistolica, diastolica, frecuencia_cardiaca, sintomas, nota_paciente)
            VALUES (:pid, NOW(), :sis, :dia, :freq, NULL, :nota)
        ");
        $stmt->execute([
            ':pid'  => $pacienteId,
            ':sis'  => $sistolica,
            ':dia'  => $diastolica,
            ':freq' => $frecuencia,
            ':nota' => $nota
        ]);
    }
}

header('Location: paciente_dashboard.php');
exit;
?>
