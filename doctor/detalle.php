<?php
session_start();
require_once __DIR__ . '/../config.php';

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

if (empty($_SESSION['usuario_id']) || ($_SESSION['usuario_rol'] ?? '') !== 'MEDICO') {
    header('Location: ' . BASE_URL . '/login.php');
    exit;
}

// Header una sola vez (evita includes duplicados y errores de parseo)
include __DIR__ . '/../partials/header.php';

// Validar que el ID del paciente llegue por la URL
$pacienteId = $_GET['id'] ?? null;

if (!$pacienteId) {
    header('Location: dashboard.php');
    exit;
}

// Consultar datos del paciente uniendo con la tabla usuarios
$stmt = $pdo->prepare("
    SELECT u.nombre_completo, u.correo, p.* FROM pacientes p
    JOIN usuarios u ON u.id = p.id_usuario
    WHERE p.id = :id
");
$stmt->execute([':id' => $pacienteId]);
$paciente = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$paciente) {
    die("Paciente no encontrado.");
}
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Detalle del Paciente</h2>
        <a href="dashboard.php" class="btn btn-secondary btn-sm">Volver al Panel</a>
    </div>

    <div class="row">
        <div class="col-md-5">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <i class="bi bi-person-fill"></i> Datos Personales
                </div>
                <div class="card-body">
                    <p><strong>Nombre:</strong> <?php echo htmlspecialchars($paciente['nombre_completo']); ?></p>
                    <p><strong>Correo:</strong> <?php echo htmlspecialchars($paciente['correo']); ?></p>
                    <p><strong>Teléfono:</strong> <?php echo htmlspecialchars($paciente['telefono'] ?? 'No registrado'); ?></p>
                    <p><strong>Sexo:</strong> <?php echo ($paciente['sexo'] == 'M') ? 'Masculino' : 'Femenino'; ?></p>
                    <p><strong>Dirección:</strong> <?php echo htmlspecialchars($paciente['direccion'] ?? 'N/A'); ?></p>
                </div>
            </div>
        </div>

        <div class="col-md-7">
            <div class="card shadow-sm border-danger">
                <div class="card-header bg-danger text-white">
                    <i class="bi bi-heart-pulse-fill"></i> Información HTA
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-6">
                            <h6 class="text-muted">Fecha Nacimiento</h6>
                            <p class="h5"><?php echo date('d/m/Y', strtotime($paciente['fecha_nacimiento'])); ?></p>
                        </div>
                        <div class="col-6 border-start">
                            <h6 class="text-muted">Diagnóstico HTA</h6>
                            <p class="h5 text-danger">
                                <?php echo $paciente['fecha_diagnostico_hta'] ? date('d/m/Y', strtotime($paciente['fecha_diagnostico_hta'])) : 'Pendiente'; ?>
                            </p>
                        </div>
                    </div>
                    <hr>
                    <div class="alert alert-info py-2 mt-2">
                        <small><strong>Nota:</strong> Estos datos son informativos para el seguimiento del paciente hipertenso.</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>