<?php
session_start();

// Si ya inició sesión, enviar al panel correspondiente
if (!empty($_SESSION['usuario_id']) && !empty($_SESSION['usuario_rol'])) {
    if ($_SESSION['usuario_rol'] === 'ADMIN') {
        header('Location: admin/dashboard.php');
        exit;
    }
    if ($_SESSION['usuario_rol'] === 'MEDICO') {
        header('Location: doctor/dashboard.php');
        exit;
    }
    if ($_SESSION['usuario_rol'] === 'PACIENTE') {
        header('Location: paciente/paciente_dashboard.php');
        exit;
    }
}

require_once 'config.php';
include 'partials/header.php';
?>

<div class="row justify-content-center">
  <div class="col-12 col-lg-9">
    <div class="menu-card p-4 p-md-5">
      <h3 class="mb-2"><i class="bi bi-hospital"></i> Hospital SERMESA</h3>
      <p class="text-muted mb-4">
        Bienvenido al sistema web de monitoreo de hipertensión arterial (HTA). Este portal permite registrar y dar
        seguimiento organizado a las mediciones de presión arterial de pacientes adultos mayores, facilitando la
        continuidad del control clínico.
      </p>

      <div class="row g-3">
        <div class="col-md-4">
          <div class="p-3 border rounded-3 h-100">
            <h6 class="mb-1"><i class="bi bi-person-heart"></i> Pacientes</h6>
            <div class="text-muted small">Registro de presión arterial y acceso a su próxima cita.</div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="p-3 border rounded-3 h-100">
            <h6 class="mb-1"><i class="bi bi-clipboard2-pulse"></i> Médicos</h6>
            <div class="text-muted small">Revisión de historial, tendencias y seguimiento de pacientes asignados.</div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="p-3 border rounded-3 h-100">
            <h6 class="mb-1"><i class="bi bi-shield-lock"></i> Administración</h6>
            <div class="text-muted small">Gestión de cuentas y control de accesos por rol.</div>
          </div>
        </div>
      </div>

      <div class="d-flex gap-2 mt-4">
        <a href="login.php" class="btn btn-primary">
          <i class="bi bi-box-arrow-in-right"></i> Iniciar sesión
        </a>
      </div>
    </div>
  </div>
</div>

<?php include 'partials/footer.php'; ?>
