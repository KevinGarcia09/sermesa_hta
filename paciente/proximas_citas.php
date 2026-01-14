<?php
session_start();
require_once __DIR__ . '/../config.php';

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
if (empty($_SESSION['usuario_id']) || $_SESSION['usuario_rol'] !== 'PACIENTE') {
    header('Location: ' . BASE_URL . '/login.php');
    exit;}



include __DIR__ . '/../partials/header_pac.php';
$usuarioId = $_SESSION['usuario_id'];
$stmtPac = $pdo->prepare("SELECT id FROM pacientes WHERE id_usuario = :uid LIMIT 1");
$stmtPac->execute([':uid' => $usuarioId]);
$pacRow = $stmtPac->fetch(PDO::FETCH_ASSOC);
$pacienteId = $pacRow['id'] ?? null;

$citas = [];
if ($pacienteId) {
    $stmtCitas = $pdo->prepare("
        SELECT c.*, u.nombre_completo AS nombre_doctor, m.especialidad
        FROM citas c
        JOIN medicos m ON c.id_medico = m.id
        JOIN usuarios u ON m.id_usuario = u.id
        WHERE c.id_paciente = :pid AND c.estado = 'PROGRAMADA'
        ORDER BY c.fecha_hora ASC
    ");
    $stmtCitas->execute([':pid' => $pacienteId]);
    $citas = $stmtCitas->fetchAll(PDO::FETCH_ASSOC);
}
?>

<div class="container py-2">
    <div class="d-flex align-items-center mb-4 border-bottom pb-3">
        <i class="bi bi-calendar-check text-primary fs-2 me-3"></i>
        <div>
            <h3 class="mb-0 fw-bold">Mis Próximas Citas</h3>
            <p class="text-muted mb-0">Listado de sus próximas consultas programadas.</p>
        </div>
    </div>

    <?php if (empty($citas)): ?>
        <div class="alert alert-light border shadow-sm text-center py-5">
            <i class="bi bi-calendar-x text-muted fs-1"></i>
            <p class="mt-3 mb-0">No tiene citas programadas por el momento.</p>
        </div>
    <?php else: ?>
        <div class="row">
            <?php foreach ($citas as $c):
                $fecha = new DateTime($c['fecha_hora']);
                $modalId = "modalCita" . $c['id'];
                ?>
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-header bg-primary bg-opacity-10 border-0 py-3 text-center text-primary">
                            <span class="fw-bold fs-5">
                                <i class="bi bi-calendar-event me-2"></i>
                                <?php echo $fecha->format('d/m/Y'); ?>
                            </span>
                        </div>

                        <div class="card-body">
                            <div class="mb-3">
                                <label class="text-muted small text-uppercase fw-bold">Médico Asignado</label>
                                <div class="d-flex align-items-center mt-1">
                                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2"
                                        style="width: 35px; height: 35px;">
                                        <i class="bi bi-person-fill"></i>
                                    </div>
                                    <span class="fw-bold text-dark">Dr.
                                        <?php echo htmlspecialchars($c['nombre_doctor']); ?></span>
                                </div>
                                <small
                                    class="text-primary ms-5 d-block"><?php echo htmlspecialchars($c['especialidad']); ?></small>
                            </div>

                            <div class="row border-top pt-3">
                                <div class="col-6 border-end">
                                    <label class="text-muted small text-uppercase fw-bold d-block">Hora</label>
                                    <span class="text-dark fw-bold"><i class="bi bi-clock me-1"></i>
                                        <?php echo $fecha->format('h:i A'); ?></span>
                                </div>
                                <div class="col-6 ps-3">
                                    <label class="text-muted small text-uppercase fw-bold d-block">Estado</label>
                                    <span class="text-success fw-bold"><i class="bi bi-check2-circle me-1"></i>
                                        Confirmada</span>
                                </div>
                            </div>
                        </div>

                        <div class="card-footer bg-white border-top text-center py-2">
                            <button type="button" class="btn btn-link btn-sm text-decoration-none text-primary fw-bold"
                                data-bs-toggle="modal" data-bs-target="#<?php echo $modalId; ?>">
                                <i class="bi bi-info-circle"></i> Ver detalles
                            </button>
                        </div>
                    </div>
                </div>

                <div class="modal fade" id="<?php echo $modalId; ?>" tabindex="-1"
                    aria-labelledby="label<?php echo $modalId; ?>" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content border-0 shadow">
                            <div class="modal-header bg-primary text-white">
                                <h5 class="modal-title" id="label<?php echo $modalId; ?>">
                                    <i class="bi bi-journal-text me-2"></i>Detalles de la Cita
                                </h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body p-4">
                                <div class="row g-3">
                                    <div class="col-6">
                                        <label class="text-muted small fw-bold text-uppercase d-block">Fecha</label>
                                        <span class="fs-5 fw-bold"><?php echo $fecha->format('d/m/Y'); ?></span>
                                    </div>
                                    <div class="col-6">
                                        <label class="text-muted small fw-bold text-uppercase d-block">Hora</label>
                                        <span class="fs-5 fw-bold"><?php echo $fecha->format('h:i A'); ?></span>
                                    </div>
                                    <div class="col-12 border-top pt-2">
                                        <label class="text-muted small fw-bold text-uppercase d-block">Médico</label>
                                        <span class="text-dark">Dr. <?php echo htmlspecialchars($c['nombre_doctor']); ?></span>
                                        <br>
                                        <small
                                            class="badge bg-info text-dark fw-normal"><?php echo htmlspecialchars($c['especialidad']); ?></small>
                                    </div>
                                    <div class="col-12 border-top pt-2">
                                        <label class="text-muted small fw-bold text-uppercase d-block">Motivo de
                                            consulta</label>
                                        <p class="mb-0 text-dark"><?php echo htmlspecialchars($c['motivo']); ?></p>
                                    </div>
                                    <?php if (!empty($c['observaciones'])): ?>
                                        <div class="col-12 border-top pt-2">
                                            <label class="text-muted small fw-bold text-uppercase d-block text-danger">Notas del
                                                Médico</label>
                                            <p class="mb-0 small italic"><?php echo nl2br(htmlspecialchars($c['observaciones'])); ?>
                                            </p>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="modal-footer bg-light">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                                <button type="button" class="btn btn-primary" onclick="window.print()">
                                    <i class="bi bi-printer me-1"></i> Imprimir
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="mt-4 text-center p-3 border rounded bg-white shadow-sm">
        <p class="mb-0 text-muted small">
            <i class="bi bi-exclamation-triangle-fill text-warning me-2"></i>
            Si no puede asistir, por favor llame con 24 horas de anticipación al teléfono <strong>2268-1975</strong>.
        </p>
    </div>
</div>

<?php include '../partials/footer.php'; ?>