<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . "/../config.php";
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>SERMESA HTA - Sistema web</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        .menu-card {
            transition: transform 0.2s, box-shadow 0.2s;
            border: none;
        }

        .menu-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1) !important;
        }
    </style>
</head>

<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4 shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="<?php echo BASE_URL; ?>/index.php">
                <i class="bi bi-heart-pulse-fill"></i> SERMESA HTA
            </a>

            <div class="ms-auto d-flex align-items-center">
                <?php if (!empty($_SESSION['usuario_nombre'])): ?>
                    <span class="navbar-text text-white me-3 d-none d-md-inline">
                        <i class="bi bi-person-circle"></i>
                        <?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?>
                    </span>
                    <a class="btn btn-outline-light btn-sm" href="<?php echo BASE_URL; ?>/logout.php">
                        <i class="bi bi-box-arrow-right"></i> Cerrar sesión
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </nav>