<?php
session_start();
require 'conexion.php';

// Si ya hay sesión activa, redirigir al panel principal
if (isset($_SESSION['usuario_id'])) {
    header("Location: dashboard.php");
    exit();
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $conn->real_escape_string(trim($_POST['email']));
    $password = $_POST['password'];

    // Consulta uniendo usuarios con sus respectivos roles
    $sql = "SELECT u.id, u.nombre, u.contraseña, u.rol_id, r.rol_nombre 
            FROM usuarios u 
            INNER JOIN roles r ON u.rol_id = r.rol_id 
            WHERE u.email = '$email'";
            
    $resultado = $conn->query($sql);

    if ($resultado && $resultado->num_rows > 0) {
        $usuario = $resultado->fetch_assoc();
        
        // Verificación: Acepta el Hash seguro O el texto plano temporal
        if (password_verify($password, $usuario['contraseña']) || $password === $usuario['contraseña']) {
            
            // Si la clave ingresada coincide exactamente con la plana de la BD, la encriptamos para el futuro
            if ($password === $usuario['contraseña']) {
                $nuevo_hash = password_hash($password, PASSWORD_BCRYPT);
                $conn->query("UPDATE usuarios SET contraseña = '$nuevo_hash' WHERE id = " . $usuario['id']);
            }
            
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['nombre'] = $usuario['nombre'];
            $_SESSION['rol_id'] = $usuario['rol_id'];
            $_SESSION['rol_nombre'] = $usuario['rol_nombre'];

            header("Location: dashboard.php");
            exit();
        } else {
            $error = "La contraseña ingresada es incorrecta.";
        }
    } else {
        $error = "El correo electrónico no está registrado.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso al Sistema - Gestión Corporativa</title>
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
        .login-card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 12px 30px rgba(0,0,0,0.08);
            background: #ffffff;
        }
        .form-control:focus {
            border-color: #4a90e2;
            box-shadow: 0 0 0 4px rgba(74, 144, 226, 0.15);
        }
        .btn-primary-custom {
            background-color: #2c3e50;
            border: none;
            font-weight: 600;
            padding: 12px;
            transition: all 0.2s;
        }
        .btn-primary-custom:hover {
            background-color: #1a252f;
            transform: translateY(-1px);
        }
        .badge-role {
            font-size: 0.75rem;
            padding: 4px 8px;
            border-radius: 6px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-10 col-sm-8 col-md-6 col-lg-4">
            <div class="card login-card p-4 p-sm-5">
                
                <div class="text-center mb-4">
                    <div class="d-inline-block bg-light p-3 rounded-circle mb-3 shadow-sm text-secondary font-weight-bold" style="font-size: 1.5rem;">📁</div>
                    <h3 class="fw-bold text-dark mb-1">E-Task Manager</h3>
                    <p class="text-muted small">Ingresa tus credenciales organizacionales</p>
                </div>

                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger d-flex align-items-center small py-2 border-0 border-start border-danger border-4" role="alert">
                        <div>⚠️ <?php echo $error; ?></div>
                    </div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="mb-3">
                        <label for="email" class="form-label small fw-medium text-secondary">Correo Electrónico</label>
                        <input type="email" class="form-control form-control-lg fs-6" id="email" name="email" placeholder="ejemplo@sistema.com" required autocomplete="email">
                    </div>
                    
                    <div class="mb-4">
                        <label for="password" class="form-label small fw-medium text-secondary">Contraseña</label>
                        <input type="password" class="form-control form-control-lg fs-6" id="password" name="password" placeholder="••••••••" required>
                    </div>

                    <button type="submit" class="btn btn-primary-custom btn-lg w-100 text-white fs-6 mb-3">Iniciar Sesión</button>
                </form>

                <div class="mt-3 pt-3 border-top border-light text-center">
                    <p class="text-muted mb-3" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">Cuentas de Desarrollo:</p>
                    <div class="d-flex flex-column gap-2 text-start px-2 small text-secondary" style="font-size: 0.8rem;">
                        <div class="d-flex justify-content-between border-bottom pb-1">
                            <span><span class="badge bg-danger badge-role">Admin</span> <code>admin@sistema.com</code></span>
                            <strong>admin123</strong>
                        </div>
                        <div class="d-flex justify-content-between border-bottom pb-1">
                            <span><span class="badge bg-warning text-dark badge-role">Gerente</span> <code>gerente@sistema.com</code></span>
                            <strong>gerente123</strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span><span class="badge bg-success badge-role">Miembro</span> <code>miembro@sistema.com</code></span>
                            <strong>miembro123</strong>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>