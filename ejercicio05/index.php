<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Módulo en Construcción - E-Task Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(145deg, #eef2f7 0%, #dcdde1 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .construction-card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 12px 30px rgba(0,0,0,0.08);
            background: #ffffff;
            max-width: 450px;
            width: 100%;
        }
        .btn-custom {
            background-color: #2c3e50;
            border: none;
            font-weight: 600;
            transition: all 0.2s;
        }
        .btn-custom:hover {
            background-color: #1a252f;
            transform: translateY(-1px);
        }
    </style>
</head>
<body>

<div class="container p-3">
    <div class="card construction-card text-center p-4 p-sm-5 mx-auto">
        <div class="mb-4 text-secondary" style="font-size: 3rem;">🛠️</div>
        <h3 class="fw-bold text-dark mb-2">Módulo en Construcción</h3>
        <p class="text-muted small mb-4">Esta sección está preparada a nivel de arquitectura y será implementada en la siguiente fase del desarrollo del sistema.</p>
        <a href="../login.php" class="btn btn-custom btn-lg text-white fs-6 w-100">Volver al Inicio</a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>