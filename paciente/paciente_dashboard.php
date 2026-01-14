<?php
session_start();
require_once __DIR__ . '/../config.php';

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

if (empty($_SESSION['usuario_id']) || ($_SESSION['usuario_rol'] ?? '') !== 'PACIENTE') {
    header('Location: ' . BASE_URL . '/login.php');
    exit;
}



include __DIR__ . '/../partials/header_pac.php';
$usuarioId = $_SESSION['usuario_id'];

$stmtPac = $pdo->prepare("SELECT p.id FROM pacientes p WHERE p.id_usuario = :uid LIMIT 1");
$stmtPac->execute([':uid' => $usuarioId]);
$pacRow = $stmtPac->fetch(PDO::FETCH_ASSOC);
$pacienteId = $pacRow['id'] ?? null;

$registros = [];
if ($pacienteId) {
    $stmtReg = $pdo->prepare("
        SELECT fecha_hora, sistolica, diastolica, frecuencia_cardiaca
        FROM registros_presion
        WHERE id_paciente = :pid
        ORDER BY fecha_hora DESC
        LIMIT 10
    ");
    $stmtReg->execute([':pid' => $pacienteId]);
    $registros = $stmtReg->fetchAll(PDO::FETCH_ASSOC);
}
?>

<div class="container py-2">
    <div class="d-flex align-items-center mb-4 border-bottom pb-3">
        <i class="bi bi-calendar-check text-primary fs-2 me-3"></i>
        <div>
            <h3 class="mb-0 fw-bold">Panel de Registro Diario</h3>
            <p class="text-muted mb-0">Desde aquí podrá registrar los datos relacionados a su presión arterial.</p>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header">Registrar nueva medición</div>
        <div class="card-body">
            <form method="post" action="registrar_presion.php" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Sistólica (mmHg)</label>
                    <input type="number" name="sistolica" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Diastólica (mmHg)</label>
                    <input type="number" name="diastolica" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Frecuencia Cardiaca (opcional)</label>
                    <input type="number" name="frecuencia" class="form-control">
                </div>
                <div class="col-12">
                    <label class="form-label">Síntomas / Nota del Paciente (opcional)</label>
                    <input type="text" name="nota" class="form-control">
                </div>
                <div class="col-12 d-grid">
                    <button type="submit" class="btn btn-success">Guardar medición</button>
                </div>
            </form>
        </div>
    </div>

    <?php include '../partials/footer.php'; ?>