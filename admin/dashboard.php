<?php
session_start();
require_once __DIR__ . '/../config.php';

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

if (empty($_SESSION['usuario_id']) || ($_SESSION['usuario_rol'] ?? '') !== 'ADMIN') {
    header('Location: ' . BASE_URL . '/login.php');
    exit;
}

include __DIR__ . '/../partials/header.php';

// Listado simple de usuarios
$stmt = $pdo->query("
    SELECT u.id, u.nombre_completo, u.correo, r.nombre AS rol, u.estado, u.fecha_creacion
    FROM usuarios u
    JOIN roles r ON r.id = u.id_rol
    ORDER BY u.id DESC
");
$usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="row g-3">
  <div class="col-12">
    <div class="menu-card p-4">
      <h4 class="mb-1"><i class="bi bi-shield-lock"></i> Panel Administrador</h4>
      <p class="text-muted mb-3">Gestión de cuentas del sistema (médicos y pacientes).</p>

      <div class="d-flex flex-wrap gap-2">
        <a class="btn btn-primary" href="<?php echo BASE_URL; ?>/admin/usuarios_crear.php">
          <i class="bi bi-person-plus"></i> Crear usuario
        </a>

        <a class="btn btn-outline-primary" href="<?php echo BASE_URL; ?>/admin/asignar_paciente.php">
          <i class="bi bi-person-lines-fill"></i> Asignar paciente a médico
        </a>
      </div>
    </div>
  </div>

  <div class="col-12">
    <div class="menu-card p-4">
      <h5 class="mb-3"><i class="bi bi-people"></i> Usuarios registrados</h5>

      <div class="table-responsive">
        <table class="table table-sm align-middle">
          <thead>
            <tr>
              <th>ID</th>
              <th>Nombre</th>
              <th>Correo</th>
              <th>Rol</th>
              <th>Estado</th>
              <th>Creación</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($usuarios as $u): ?>
              <tr>
                <td><?php echo (int)$u['id']; ?></td>
                <td><?php echo htmlspecialchars($u['nombre_completo']); ?></td>
                <td><?php echo htmlspecialchars($u['correo']); ?></td>
                <td><span class="badge text-bg-secondary"><?php echo htmlspecialchars($u['rol']); ?></span></td>
                <td><?php echo htmlspecialchars($u['estado']); ?></td>
                <td><?php echo htmlspecialchars($u['fecha_creacion']); ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <p class="text-muted small mb-0">
        Nota: las contraseñas nuevas se guardan con hash. Si existían usuarios antiguos con contraseña en texto plano, aún podrán iniciar sesión.
      </p>
    </div>
  </div>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>
