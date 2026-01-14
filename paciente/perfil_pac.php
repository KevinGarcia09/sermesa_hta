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

$stmt = $pdo->prepare("
    SELECT u.nombre_completo, u.correo, p.* FROM usuarios u
    JOIN pacientes p ON u.id = p.id_usuario
    WHERE u.id = :uid
");
$stmt->execute([':uid' => $usuarioId]);
$perfil = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$perfil) {
    echo "<div class='alert alert-danger'>No se encontró información del perfil.</div>";
    include 'partials/footer.php';
    exit;
}

// Cálculo de edad
$cumpleanos = new DateTime($perfil['fecha_nacimiento']);
$hoy = new DateTime();
$edad = $hoy->diff($cumpleanos)->y;
?>

<div class="row justify-content-center">
    <div class="col-md-9">
        <div class="card shadow border-0">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center py-3">
                <h4 class="mb-0"><i class="bi bi-person-vcard"></i> Expediente Digital</h4>
                <span class="badge bg-light text-primary px-3 py-2">Paciente Activo</span>
            </div>
            <div class="card-body p-4">
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <h5 class="text-primary border-bottom pb-2 mb-3">Identificación</h5>
                        <p class="mb-2"><strong>Nombre:</strong>
                            <?php echo htmlspecialchars($perfil['nombre_completo']); ?></p>
                        <p class="mb-2"><strong>Edad:</strong> <?php echo $edad; ?> años
                        <p class="mb-2"><strong>Sexo:</strong>
                            <?php echo ($perfil['sexo'] == 'M') ? 'Masculino' : 'Femenino'; ?></p>
                        <p class="mb-2"><strong>Correo:</strong> <?php echo htmlspecialchars($perfil['correo']); ?></p>
                        <p class="mb-2"><strong>Teléfono:</strong>
                            <?php echo htmlspecialchars($perfil['telefono'] ?? 'No asignado'); ?></p>
                        <p class="mb-0"><strong>Dirección:</strong><br> <span
                                class="text-muted"><?php echo htmlspecialchars($perfil['direccion'] ?? 'Sin dirección'); ?></span>
                        </p>
                    </div>

                    <div class="col-md-6 mb-4">
                        <h5 class="text-danger border-bottom pb-2 mb-3">Estado Clínico</h5>
                        <div class="d-flex mb-3">
                            <div class="me-4 text-center">
                                <small class="text-muted d-block">Tipo Sangre</small>
                                <span
                                    class="badge bg-danger fs-6"><?php echo htmlspecialchars($perfil['tipo_sangre'] ?? 'N/A'); ?></span>
                            </div>
                            <div class="text-center">
                                <small class="text-muted d-block">Peso Actual</small>
                                <span
                                    class="badge bg-dark fs-6"><?php echo $perfil['peso'] ? $perfil['peso'] . ' kg' : '--'; ?></span>
                            </div>
                        </div>
                        <p class="mb-2"><strong>Fecha Diagnóstico HTA:</strong><br>
                            <span class="text-primary fw-bold">
                                 <?php echo date('d/m/Y', strtotime($perfil['fecha_diagnostico_hta'])); ?>
                            </span>
                        </p>
                        <p class="mb-0"><strong>Patologías / Antecedentes:</strong><br>
                            <span class="text-muted small">
                                 <?php echo !empty($perfil['patologias']) ? nl2br(htmlspecialchars($perfil['patologias'])) : 'Ninguna registrada'; ?>
                            </span>
                        </p>
                    </div>
                </div>

                <div class="alert alert-warning border-0 bg-opacity-10 mt-2">
                    <div class="d-flex">
                        <i class="bi bi-shield-lock-fill fs-4 me-3 text-warning"></i>
                        <div>
                            <strong>Privacidad de datos:</strong> Sus datos clínicos están protegidos por la Ley de
                            Protección de Datos Personales. Solo personal médico autorizado tiene acceso a ellos.
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-white border-top-0 d-flex justify-content-between py-3">
                <a href="paciente_dashboard.php" class="btn btn-light border">
                    <i class="bi bi-arrow-left"></i> Volver al Inicio
                </a>
                <button class="btn btn-primary" onclick="window.print()">
                    <i class="bi bi-printer"></i> Imprimir Ficha Médica
                </button>
            </div>
        </div>
    </div>
</div>

<?php include '../partials/footer.php'; ?>