<?php
session_start();
require_once __DIR__ . '/../config.php';

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

// Acceso solo para rol MEDICO
if (empty($_SESSION['usuario_id']) || ($_SESSION['usuario_rol'] ?? '') !== 'MEDICO') {
    header('Location: ' . BASE_URL . '/login.php');
    exit;
}

include __DIR__ . '/../partials/header.php';

$medicoUsuarioId = (int)$_SESSION['usuario_id'];

// Obtener el ID del médico asociado al usuario
$stmtMedico = $pdo->prepare("SELECT m.id FROM medicos m WHERE m.id_usuario = :uid LIMIT 1");
$stmtMedico->execute([':uid' => $medicoUsuarioId]);
$medicoRow = $stmtMedico->fetch(PDO::FETCH_ASSOC);
$medicoId = $medicoRow['id'] ?? null;

$pacientes = [];
$citas = [];

if ($medicoId) {
    $sqlPac = "
        SELECT p.id, u.nombre_completo
        FROM medico_paciente mp
        JOIN pacientes p ON p.id = mp.id_paciente
        JOIN usuarios u ON u.id = p.id_usuario
        WHERE mp.id_medico = :mid AND mp.estado = 'ACTIVO'
    ";
    $stmtPac = $pdo->prepare($sqlPac);
    $stmtPac->execute([':mid' => $medicoId]);
    $pacientes = $stmtPac->fetchAll(PDO::FETCH_ASSOC);

    $sqlCitas = "
        SELECT c.id, c.fecha_hora, c.motivo, u.nombre_completo AS paciente_nombre
        FROM citas c
        JOIN pacientes p ON p.id = c.id_paciente
        JOIN usuarios u ON u.id = p.id_usuario
        WHERE c.id_medico = :mid AND c.estado = 'PROGRAMADA'
        ORDER BY c.fecha_hora ASC
    ";
    $stmtCitas = $pdo->prepare($sqlCitas);
    $stmtCitas->execute([':mid' => $medicoId]);
    $citas = $stmtCitas->fetchAll(PDO::FETCH_ASSOC);
}
?>

<h3 class="mb-3">Panel del médico</h3>
<p class="text-muted">Resumen de pacientes hipertensos a cargo y próximas citas.</p>

<div class="row">
    <div class="col-md-6">
        <div class="card mb-3">
            <div class="card-header">Pacientes a cargo</div>
            <div class="card-body">
                <?php if (empty($pacientes)): ?>
                    <p class="text-muted">No hay pacientes asignados aún.</p>
                <?php else: ?>
                    <ul class="list-group">
                        <?php foreach ($pacientes as $p): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <?php echo htmlspecialchars($p['nombre_completo']); ?>
                                <a href="detalle.php?id=<?php echo (int)$p['id']; ?>" class="btn btn-sm btn-outline-primary">Ver detalle</a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card mb-3">
            <div class="card-header">Próximas citas (demo)</div>
            <div class="card-body">
                <?php if (empty($citas)): ?>
                    <p class="text-muted">No hay citas asignadas aún.</p>
                <?php else: ?>
                    <ul class="list-group">
                        <?php foreach ($citas as $c): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="fw-bold"><?php echo htmlspecialchars($c['paciente_nombre']); ?></div>
                                    <small class="text-muted">Motivo: <?php echo htmlspecialchars($c['motivo']); ?></small>
                                </div>
                                <a href="cita_detalle.php?id=<?php echo (int)$c['id']; ?>" class="btn btn-sm btn-outline-primary">Ver detalle</a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>
