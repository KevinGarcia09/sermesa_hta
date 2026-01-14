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

$citaId = $_GET['id'] ?? null;

if (!$citaId) {
    header('Location: dashboard.php');
    exit;
}

// Consultar la cita con los datos del paciente
$sql = "
    SELECT c.*, u.nombre_completo AS paciente_nombre, u.correo AS paciente_correo, p.telefono
    FROM citas c
    JOIN pacientes p ON p.id = c.id_paciente
    JOIN usuarios u ON u.id = p.id_usuario
    WHERE c.id = :id
";
$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $citaId]);
$cita = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$cita) {
    die("Cita no encontrada.");
}
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Detalle de la Cita</h2>
        <a href="dashboard.php" class="btn btn-secondary btn-sm">Volver al Panel</a>
    </div>

    <div class="row">
        <div class="col-md-7">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-dark text-white">
                    <i class="bi bi-calendar-check"></i> Datos de la Agenda
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted">Estado:</div>
                        <div class="col-sm-8">
                            <?php 
                                $color = $cita['estado'] === 'PROGRAMADA' ? 'primary' : ($cita['estado'] === 'REALIZADA' ? 'success' : 'danger');
                            ?>
                            <span class="badge bg-<?php echo $color; ?>"><?php echo $cita['estado']; ?></span>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted">Fecha y Hora:</div>
                        <div class="col-sm-8 fw-bold">
                            <?php echo date('d/m/Y - h:i A', strtotime($cita['fecha_hora'])); ?>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted">Motivo:</div>
                        <div class="col-sm-8"><?php echo htmlspecialchars($cita['motivo']); ?></div>
                    </div>
                    <hr>
                    <div class="mb-3">
                        <label class="form-label text-muted">Observaciones Médicas:</label>
                        <div class="p-3 bg-light border rounded">
                            <?php echo nl2br(htmlspecialchars($cita['observaciones'] ?? 'Sin observaciones registradas.')); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-5">
            <div class="card shadow-sm">
                <div class="card-header bg-info text-white">
                    <i class="bi bi-person"></i> Paciente
                </div>
                <div class="card-body">
                    <h5 class="card-title"><?php echo htmlspecialchars($cita['paciente_nombre']); ?></h5>
                    <p class="card-text text-muted small"><?php echo htmlspecialchars($cita['paciente_correo']); ?></p>
                    <p class="mb-1"><strong>Teléfono:</strong> <?php echo htmlspecialchars($cita['telefono'] ?? 'N/A'); ?></p>
                    
                    <div class="d-grid mt-3">
                        <a href="detalle.php?id=<?php echo $cita['id_paciente']; ?>" class="btn btn-outline-info btn-sm">
                            Ver historial clínico completo
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="card mt-3 shadow-sm">
                <div class="card-body text-center">
                    <button class="btn btn-success btn-sm w-100 mb-2">Marcar como Realizada</button>
                    <button class="btn btn-outline-danger btn-sm w-100">Cancelar Cita</button>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>