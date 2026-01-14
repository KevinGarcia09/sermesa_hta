<?php
session_start();
require_once __DIR__ . '/../config.php';

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
// Verificación de seguridad
if (empty($_SESSION['usuario_id']) || $_SESSION['usuario_rol'] !== 'PACIENTE') {
    header('Location: ' . BASE_URL . '/login.php');
    exit;}



include __DIR__ . '/../partials/header_pac.php';
$usuarioId = $_SESSION['usuario_id'];

$stmtPac = $pdo->prepare("SELECT id FROM pacientes WHERE id_usuario = :uid LIMIT 1");
$stmtPac->execute([':uid' => $usuarioId]);
$pacRow = $stmtPac->fetch(PDO::FETCH_ASSOC);
$pacienteId = $pacRow['id'] ?? null;

// Consultar las mediciones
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
            <h3 class="mb-0 fw-bold">Historial de Registros del Paciente</h3>
            <p class="text-muted mb-0">Aquí puede revisar sus últimas tomas de presión.</p>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-white fw-bold">
            <i class="bi bi-list-check text-primary"></i> Últimas mediciones registradas
        </div>
        <div class="card-body">
            <?php if (empty($registros)): ?>
                <div class="alert alert-info">
                    Aún no tienes registros de presión arterial.
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Fecha y hora</th>
                                <th>Sistólica (Max)</th>
                                <th>Diastólica (Min)</th>
                                <th>Frecuencia</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($registros as $r): ?>
                                <tr>
                                    <td><?php echo date('d/m/Y H:i', strtotime($r['fecha_hora'])); ?></td>
                                    <td><span class="fw-bold"><?php echo htmlspecialchars($r['sistolica']); ?></span> mmHg</td>
                                    <td><span class="fw-bold"><?php echo htmlspecialchars($r['diastolica']); ?></span> mmHg</td>
                                    <td><?php echo htmlspecialchars($r['frecuencia_cardiaca'] ?? '-'); ?> <small>lpm</small>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <div class="card-footer bg-white border-top-0 d-flex justify-content-between py-3">
                        <a href="paciente_dashboard.php" class="btn btn-light border">
                            <i class="bi bi-arrow-left"></i> Volver al Inicio
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <?php include '../partials/footer.php'; ?>