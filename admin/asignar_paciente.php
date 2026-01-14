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

$mensaje = '';
$q = trim($_GET['q'] ?? '');

$stmtMed = $pdo->query("
  SELECT m.id AS medico_id, u.nombre_completo, u.correo, m.especialidad
  FROM medicos m
  INNER JOIN usuarios u ON u.id = m.id_usuario
  ORDER BY u.nombre_completo ASC
");
$medicos = $stmtMed->fetchAll(PDO::FETCH_ASSOC);

$pacientes = [];
if ($q !== '') {
  $stmtP = $pdo->prepare("
    SELECT p.id AS paciente_id, u.nombre_completo, u.correo
    FROM pacientes p
    INNER JOIN usuarios u ON u.id = p.id_usuario
    WHERE u.nombre_completo LIKE :q OR u.correo LIKE :q
    ORDER BY u.nombre_completo ASC
    LIMIT 30
  ");
  $stmtP->execute([':q' => "%".$q."%"]);
  $pacientes = $stmtP->fetchAll(PDO::FETCH_ASSOC);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $paciente_id = (int)($_POST['paciente_id'] ?? 0);
  $medico_id = (int)($_POST['medico_id'] ?? 0);

  if ($paciente_id <= 0 || $medico_id <= 0) {
    $mensaje = "Selecciona un paciente y un médico.";
  } else {
    try {
      // Desactiva relaciones anteriores activas del paciente
      $pdo->prepare("UPDATE medico_paciente SET estado='INACTIVO' WHERE id_paciente=? AND estado='ACTIVO'")
          ->execute([$paciente_id]);

      // Crea relación nueva
      $pdo->prepare("INSERT INTO medico_paciente (id_medico, id_paciente, fecha_inicio, estado)
                     VALUES (?, ?, CURDATE(), 'ACTIVO')")
          ->execute([$medico_id, $paciente_id]);

      $mensaje = "✅ Asignación realizada correctamente.";
    } catch (Throwable $e) {
      $mensaje = "❌ Error: " . $e->getMessage();
    }
  }
}
?>

<div class="row justify-content-center">
  <div class="col-12 col-lg-8">
    <div class="menu-card p-4">
      <div class="d-flex align-items-center justify-content-between mb-3">
        <h4 class="mb-0"><i class="bi bi-person-lines-fill"></i> Asignar paciente a médico</h4>
        <a class="btn btn-outline-secondary btn-sm" href="<?php echo BASE_URL; ?>/admin/dashboard.php">
          <i class="bi bi-arrow-left"></i> Volver
        </a>
      </div>

      <?php if ($mensaje): ?>
        <div class="alert alert-info"><?php echo htmlspecialchars($mensaje); ?></div>
      <?php endif; ?>

      <form method="get" class="mb-3">
        <label class="form-label">Buscar paciente (nombre o correo)</label>
        <div class="input-group">
          <input class="form-control" name="q" value="<?php echo htmlspecialchars($q); ?>" placeholder="Ej: Kevin o kevin@...">
          <button class="btn btn-outline-primary" type="submit">Buscar</button>
        </div>
      </form>

      <?php if ($q !== ''): ?>
        <form method="post">
          <div class="row g-3">
            <div class="col-12">
              <label class="form-label">Paciente</label>
              <select class="form-select" name="paciente_id" required>
                <option value="">Seleccione...</option>
                <?php foreach ($pacientes as $p): ?>
                  <option value="<?php echo (int)$p['paciente_id']; ?>">
                    <?php echo htmlspecialchars($p['nombre_completo'] . " (" . $p['correo'] . ")"); ?>
                  </option>
                <?php endforeach; ?>
              </select>
              <?php if (count($pacientes) === 0): ?>
                <small class="text-muted">No hay coincidencias con esa búsqueda.</small>
              <?php endif; ?>
            </div>

            <div class="col-12">
              <label class="form-label">Médico</label>
              <select class="form-select" name="medico_id" required>
                <option value="">Seleccione...</option>
                <?php foreach ($medicos as $m): ?>
                  <option value="<?php echo (int)$m['medico_id']; ?>">
                    <?php echo htmlspecialchars($m['nombre_completo'].' - '.$m['especialidad'].' ('.$m['correo'].')'); ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="col-12 d-grid">
              <button class="btn btn-primary" type="submit">
                <i class="bi bi-link-45deg"></i> Asignar
              </button>
            </div>
          </div>
        </form>
      <?php endif; ?>

    </div>
  </div>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>
