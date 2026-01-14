<?php
session_start();
require_once __DIR__ . '/../config.php';

// Evitar cache para que no permita volver con "atrás" tras cerrar sesión
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

// Acceso solo para rol ADMIN
if (empty($_SESSION['usuario_id']) || ($_SESSION['usuario_rol'] ?? '') !== 'ADMIN') {
    header('Location: ' . BASE_URL . '/login.php');
    exit;
}

include __DIR__ . '/../partials/header.php';

$mensaje = '';
$tipo = $_POST['tipo'] ?? '';

// Lista de médicos (para asignar paciente)
$stmtMed = $pdo->query("
    SELECT m.id AS medico_id, u.nombre_completo, u.correo, m.especialidad
    FROM medicos m
    INNER JOIN usuarios u ON u.id = m.id_usuario
    ORDER BY u.nombre_completo ASC
");
$medicos = $stmtMed->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tipo = $_POST['tipo'] ?? '';
    $nombre = trim($_POST['nombre_completo'] ?? '');
    $correo = trim($_POST['correo'] ?? '');
    $password = $_POST['password'] ?? '';

    // Extras
    $especialidad = trim($_POST['especialidad'] ?? 'Medicina interna');
    $telefono = trim($_POST['telefono'] ?? '');
    $fecha_nacimiento = $_POST['fecha_nacimiento'] ?? null;
    $sexo = $_POST['sexo'] ?? null;
    $direccion = trim($_POST['direccion'] ?? '');

    // Asignación paciente -> médico (opcional)
    $medico_asignado = $_POST['medico_asignado'] ?? '';

    if ($tipo === '' || $nombre === '' || $correo === '' || $password === '') {
        $mensaje = 'Complete todos los campos obligatorios.';
    } else {
        // Obtener id_rol por nombre
        $stmtRol = $pdo->prepare("SELECT id FROM roles WHERE nombre = :n LIMIT 1");
        $stmtRol->execute([':n' => $tipo]);
        $rol = $stmtRol->fetch(PDO::FETCH_ASSOC);

        if (!$rol) {
            $mensaje = 'Rol inválido.';
        } else {
            try {
                $pdo->beginTransaction();

                // Guardar contraseña como hash (más correcto para login)
                $hash = password_hash($password, PASSWORD_DEFAULT);

                $stmtU = $pdo->prepare("
                    INSERT INTO usuarios (id_rol, nombre_completo, correo, password_hash)
                    VALUES (:id_rol, :nom, :cor, :pass)
                ");
                $stmtU->execute([
                    ':id_rol' => (int)$rol['id'],
                    ':nom'    => $nombre,
                    ':cor'    => $correo,
                    ':pass'   => $hash
                ]);
                $usuarioId = (int)$pdo->lastInsertId();

                if ($tipo === 'MEDICO') {
                    $stmtM = $pdo->prepare("
                        INSERT INTO medicos (id_usuario, especialidad, telefono)
                        VALUES (:uid, :esp, :tel)
                    ");
                    $stmtM->execute([
                        ':uid' => $usuarioId,
                        ':esp' => ($especialidad !== '' ? $especialidad : 'Medicina interna'),
                        ':tel' => $telefono
                    ]);
                }

                if ($tipo === 'PACIENTE') {
                    $stmtP = $pdo->prepare("
                        INSERT INTO pacientes (id_usuario, fecha_nacimiento, sexo, telefono, direccion)
                        VALUES (:uid, :fn, :sx, :tel, :dir)
                    ");
                    $stmtP->execute([
                        ':uid' => $usuarioId,
                        ':fn'  => ($fecha_nacimiento ?: null),
                        ':sx'  => ($sexo ?: null),
                        ':tel' => $telefono,
                        ':dir' => $direccion
                    ]);
                    $pacienteId = (int)$pdo->lastInsertId();

                    // Asignar paciente a médico si seleccionó uno
                    if ($medico_asignado !== '') {
                        $stmtMP = $pdo->prepare("
                            INSERT INTO medico_paciente (id_medico, id_paciente, fecha_inicio, estado)
                            VALUES (:mid, :pid, CURDATE(), 'ACTIVO')
                        ");
                        $stmtMP->execute([
                            ':mid' => (int)$medico_asignado,
                            ':pid' => $pacienteId
                        ]);
                    }
                }

                $pdo->commit();
                header('Location: ' . BASE_URL . '/admin/dashboard.php');
                exit;

            } catch (Exception $e) {
                if ($pdo->inTransaction()) $pdo->rollBack();
                $mensaje = 'Error: ' . $e->getMessage();
            }
        }
    }
}
?>

<div class="row justify-content-center">
  <div class="col-12 col-lg-8">
    <div class="menu-card p-4">
      <div class="d-flex align-items-center justify-content-between mb-3">
        <h4 class="mb-0"><i class="bi bi-person-plus"></i> Crear usuario</h4>
        <a class="btn btn-outline-secondary btn-sm" href="<?php echo BASE_URL; ?>/admin/dashboard.php">
          <i class="bi bi-arrow-left"></i> Volver
        </a>
      </div>

      <?php if ($mensaje !== ''): ?>
        <div class="alert alert-warning"><?php echo htmlspecialchars($mensaje); ?></div>
      <?php endif; ?>

      <form method="post">
        <div class="row g-3">
          <div class="col-md-4">
            <label class="form-label">Tipo de cuenta *</label>
            <select class="form-select" name="tipo" id="tipoCuenta" required>
              <option value="" <?php echo ($tipo===''?'selected':''); ?>>Seleccione...</option>
              <option value="MEDICO" <?php echo ($tipo==='MEDICO'?'selected':''); ?>>MÉDICO</option>
              <option value="PACIENTE" <?php echo ($tipo==='PACIENTE'?'selected':''); ?>>PACIENTE</option>
            </select>
          </div>

          <div class="col-md-8">
            <label class="form-label">Nombre completo *</label>
            <input class="form-control" name="nombre_completo" required>
          </div>

          <div class="col-md-6">
            <label class="form-label">Correo *</label>
            <input class="form-control" type="email" name="correo" required>
          </div>

          <div class="col-md-6">
            <label class="form-label">Contraseña *</label>
            <input class="form-control" type="password" name="password" required>
          </div>

          <div class="col-12">
            <hr>
            <p class="text-muted mb-2">Datos adicionales (según el tipo de cuenta).</p>
          </div>

          <!-- MEDICO -->
          <div class="col-md-6 extra-medico">
            <label class="form-label">Especialidad (Médico)</label>
            <input class="form-control" name="especialidad" placeholder="Ej: Cardiología">
          </div>

          <!-- Compartido -->
          <div class="col-md-6">
            <label class="form-label">Teléfono</label>
            <input class="form-control" name="telefono" placeholder="+505 ...">
          </div>

          <!-- PACIENTE -->
          <div class="col-md-4 extra-paciente">
            <label class="form-label">Fecha nacimiento (Paciente)</label>
            <input class="form-control" type="date" name="fecha_nacimiento">
          </div>

          <div class="col-md-4 extra-paciente">
            <label class="form-label">Sexo (Paciente)</label>
            <select class="form-select" name="sexo">
              <option value="">Seleccione...</option>
              <option value="M">M</option>
              <option value="F">F</option>
            </select>
          </div>

          <div class="col-md-4 extra-paciente">
            <label class="form-label">Dirección (Paciente)</label>
            <input class="form-control" name="direccion">
          </div>

          <!-- Asignación paciente -> médico -->
          <div class="col-12 extra-paciente">
            <hr>
            <h6 class="mb-2"><i class="bi bi-link-45deg"></i> Asignar paciente a médico (opcional)</h6>

            <div class="row g-3">
              <div class="col-md-5">
                <label class="form-label">Buscar médico</label>
                <input class="form-control" id="buscarMedico" placeholder="Nombre, correo o especialidad...">
              </div>

              <div class="col-md-7">
                <label class="form-label">Seleccionar médico</label>
                <select class="form-select" name="medico_asignado" id="selectMedico">
                  <option value="">Sin asignar</option>
                  <?php foreach($medicos as $m): ?>
                    <option value="<?php echo (int)$m['medico_id']; ?>"
                      data-text="<?php echo htmlspecialchars(strtolower($m['nombre_completo'].' '.$m['correo'].' '.$m['especialidad'])); ?>">
                      <?php echo htmlspecialchars($m['nombre_completo'].' - '.$m['especialidad'].' ('.$m['correo'].')'); ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>
          </div>

          <div class="col-12 d-grid">
            <button class="btn btn-primary" type="submit">
              <i class="bi bi-check2-circle"></i> Guardar
            </button>
          </div>
        </div>
      </form>

      <div class="mt-3">
        <a class="btn btn-outline-primary btn-sm" href="<?php echo BASE_URL; ?>/admin/asignar_paciente.php">
          <i class="bi bi-person-lines-fill"></i> Asignar paciente existente a médico
        </a>
      </div>

    </div>
  </div>
</div>

<script>
  function toggleExtras() {
    const t = document.getElementById('tipoCuenta').value;
    document.querySelectorAll('.extra-medico').forEach(el => el.style.display = (t === 'MEDICO') ? '' : 'none');
    document.querySelectorAll('.extra-paciente').forEach(el => el.style.display = (t === 'PACIENTE') ? '' : 'none');
  }
  document.getElementById('tipoCuenta').addEventListener('change', toggleExtras);
  toggleExtras();

  const buscar = document.getElementById('buscarMedico');
  const select = document.getElementById('selectMedico');

  if (buscar && select) {
    buscar.addEventListener('input', function() {
      const q = this.value.trim().toLowerCase();
      Array.from(select.options).forEach(opt => {
        if (!opt.value) return;
        const text = opt.getAttribute('data-text') || '';
        opt.hidden = q ? !text.includes(q) : false;
      });
    });
  }
</script>

<?php include __DIR__ . '/../partials/footer.php'; ?>
