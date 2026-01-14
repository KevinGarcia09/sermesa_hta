<?php
session_start();
require_once 'config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo = trim($_POST['correo'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($correo === '' || $password === '') {
        $error = 'Ingrese correo y contraseña.';
    } else {
        $stmt = $pdo->prepare("
            SELECT u.id, u.nombre_completo, u.password_hash, r.nombre AS rol
            FROM usuarios u
            JOIN roles r ON r.id = u.id_rol
            WHERE u.correo = :correo AND u.estado = 'ACTIVO'
            LIMIT 1
        ");
        $stmt->execute([':correo' => $correo]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && (password_verify($password, $user['password_hash']) || $password === $user['password_hash'])) {
            $_SESSION['usuario_id'] = $user['id'];
            $_SESSION['usuario_nombre'] = $user['nombre_completo'];
            $_SESSION['usuario_rol'] = $user['rol'];

            if ($user['rol'] === 'MEDICO') {
                header('Location: ' . BASE_URL . '/doctor/dashboard.php');
            } elseif ($user['rol'] === 'PACIENTE') {
                header('Location: ' . BASE_URL . '/paciente/paciente_dashboard.php');
            } else {
                header('Location: ' . BASE_URL . '/admin/dashboard.php');
            }
            exit;
        } else {
            $error = 'Correo o contraseña incorrectos.';
        }
    }
}
?>
<?php include 'partials/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <h4 class="card-title mb-3 text-center">Inicio de sesión</h4>

                <?php if ($error): ?>
                    <div class="alert alert-danger py-2"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <form method="post" action="login.php">
                    <div class="mb-3">
                        <label for="correo" class="form-label">Correo</label>
                        <input type="email" name="correo" id="correo" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Contraseña</label>
                        <input type="password" name="password" id="password" class="form-control" required>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">Entrar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'partials/footer.php'; ?>