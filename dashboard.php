<?php
session_start();
require 'conexion.php';

// Validar que el usuario esté logueado
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}

$usuario_id = $_SESSION['usuario_id'];
$nombre = $_SESSION['nombre'];
$rol_id = $_SESSION['rol_id'];
$rol_nombre = $_SESSION['rol_nombre'];
$mensaje = "";

// ==========================================
// PROCESAMIENTO DE FORMULARIOS (CRUD)
// ==========================================
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 1. ADMIN: Crear Usuario
    if (isset($_POST['crear_usuario']) && $rol_id == 1) {
        $nuevo_nombre = $conn->real_escape_string($_POST['nombre']);
        $nuevo_email = $conn->real_escape_string($_POST['email']);
        $nuevo_rol = (int)$_POST['rol_id'];
        // Encriptar la contraseña segura
        $hash_pass = password_hash($_POST['password'], PASSWORD_BCRYPT);
        
        $sql = "INSERT INTO usuarios (nombre, email, contraseña, rol_id) VALUES ('$nuevo_nombre', '$nuevo_email', '$hash_pass', $nuevo_rol)";
        if ($conn->query($sql)) $mensaje = "<div class='alert alert-success'>Usuario creado exitosamente.</div>";
        else $mensaje = "<div class='alert alert-danger'>Error al crear usuario: " . $conn->error . "</div>";
    }
    
    // 2. ADMIN: Eliminar Usuario
    if (isset($_POST['eliminar_usuario']) && $rol_id == 1) {
        $id_eliminar = (int)$_POST['id_eliminar'];
        // Primero eliminar tareas asignadas para evitar error de llave foránea
        $conn->query("DELETE FROM tareas WHERE usuario_id = $id_eliminar");
        $sql = "DELETE FROM usuarios WHERE id = $id_eliminar";
        if ($conn->query($sql)) $mensaje = "<div class='alert alert-success'>Usuario eliminado.</div>";
    }

    // 3. GERENTE: Crear Tarea
    if (isset($_POST['crear_tarea']) && $rol_id == 2) {
        $titulo = $conn->real_escape_string($_POST['titulo']);
        $desc = $conn->real_escape_string($_POST['descripcion']);
        $asignado_a = (int)$_POST['usuario_id'];
        
        $sql = "INSERT INTO tareas (titulo, descripcion, usuario_id) VALUES ('$titulo', '$desc', $asignado_a)";
        if ($conn->query($sql)) $mensaje = "<div class='alert alert-success'>Tarea asignada exitosamente.</div>";
    }

    // 4. MIEMBRO / GERENTE: Actualizar Estado Tarea
    if (isset($_POST['actualizar_estado'])) {
        $id_tarea = (int)$_POST['id_tarea'];
        $nuevo_estado = $conn->real_escape_string($_POST['estado']);
        $sql = "UPDATE tareas SET estado = '$nuevo_estado' WHERE id = $id_tarea";
        if ($conn->query($sql)) $mensaje = "<div class='alert alert-success'>Estado actualizado.</div>";
    }
    
    // 5. GERENTE: Eliminar Tarea
    if (isset($_POST['eliminar_tarea']) && $rol_id == 2) {
        $id_tarea = (int)$_POST['id_tarea'];
        $sql = "DELETE FROM tareas WHERE id = $id_tarea";
        if ($conn->query($sql)) $mensaje = "<div class='alert alert-success'>Tarea eliminada.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Gestión de Tareas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8f9fa; }
        .navbar-custom { background-color: #2c3e50; }
        .card { border: none; box-shadow: 0 4px 6px rgba(0,0,0,0.05); border-radius: 10px; margin-bottom: 20px; }
        .badge-pendiente { background-color: #ffc107; color: #000; }
        .badge-proceso { background-color: #17a2b8; }
        .badge-completado { background-color: #28a745; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark navbar-custom mb-4 shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">📁 E-Task Manager</a>
        <div class="d-flex align-items-center">
            <span class="text-light me-3">Hola, <strong><?php echo $nombre; ?></strong> <span class="badge bg-secondary ms-1"><?php echo $rol_nombre; ?></span></span>
            <a href="logout.php" class="btn btn-outline-light btn-sm">Cerrar Sesión</a>
        </div>
    </div>
</nav>

<div class="container">
    <?php echo $mensaje; ?>

    <?php if ($rol_id == 1): ?>
        <div class="row">
            <div class="col-md-4">
                <div class="card p-3">
                    <h5 class="fw-bold mb-3">Crear Nuevo Usuario</h5>
                    <form method="POST">
                        <div class="mb-2"><input type="text" name="nombre" class="form-control" placeholder="Nombre completo" required></div>
                        <div class="mb-2"><input type="email" name="email" class="form-control" placeholder="Correo electrónico" required></div>
                        <div class="mb-2"><input type="password" name="password" class="form-control" placeholder="Contraseña" required></div>
                        <div class="mb-3">
                            <select name="rol_id" class="form-select" required>
                                <option value="">Asignar Rol...</option>
                                <?php
                                $roles = $conn->query("SELECT * FROM roles");
                                while ($r = $roles->fetch_assoc()) echo "<option value='".$r['rol_id']."'>".$r['rol_nombre']."</option>";
                                ?>
                            </select>
                        </div>
                        <button type="submit" name="crear_usuario" class="btn btn-primary w-100">Crear Usuario</button>
                    </form>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card p-3">
                    <h5 class="fw-bold mb-3">Usuarios del Sistema</h5>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light"><tr><th>Nombre</th><th>Email</th><th>Rol</th><th>Acción</th></tr></thead>
                            <tbody>
                                <?php
                                $users = $conn->query("SELECT u.id, u.nombre, u.email, r.rol_nombre FROM usuarios u JOIN roles r ON u.rol_id = r.rol_id");
                                while ($u = $users->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $u['nombre']; ?></td>
                                    <td><?php echo $u['email']; ?></td>
                                    <td><span class="badge bg-dark"><?php echo $u['rol_nombre']; ?></span></td>
                                    <td>
                                        <?php if($u['id'] != $usuario_id): ?>
                                        <form method="POST" style="display:inline;">
                                            <input type="hidden" name="id_eliminar" value="<?php echo $u['id']; ?>">
                                            <button type="submit" name="eliminar_usuario" class="btn btn-sm btn-danger" onclick="return confirm('¿Seguro que deseas eliminar este usuario?');">Eliminar</button>
                                        </form>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="card p-3">
            <h5 class="fw-bold mb-3">Vista Global de Tareas</h5>
            <div class="table-responsive">
                <table class="table table-sm">
                    <thead class="table-light"><tr><th>Tarea</th><th>Estado</th><th>Asignada a</th></tr></thead>
                    <tbody>
                        <?php
                        $tareas_admin = $conn->query("SELECT t.titulo, t.estado, u.nombre FROM tareas t JOIN usuarios u ON t.usuario_id = u.id");
                        while ($ta = $tareas_admin->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $ta['titulo']; ?></td>
                                <td><span class="badge bg-secondary"><?php echo $ta['estado']; ?></span></td>
                                <td><?php echo $ta['nombre']; ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>


    <?php if ($rol_id == 2): ?>
        <div class="row">
            <div class="col-md-4">
                <div class="card p-3">
                    <h5 class="fw-bold mb-3">Asignar Nueva Tarea</h5>
                    <form method="POST">
                        <div class="mb-2"><input type="text" name="titulo" class="form-control" placeholder="Título de la tarea" required></div>
                        <div class="mb-2"><textarea name="descripcion" class="form-control" placeholder="Descripción detallada" rows="3"></textarea></div>
                        <div class="mb-3">
                            <label class="form-label small text-muted">Asignar al miembro:</label>
                            <select name="usuario_id" class="form-select" required>
                                <option value="">Seleccionar miembro...</option>
                                <?php
                                $miembros = $conn->query("SELECT id, nombre FROM usuarios WHERE rol_id = 3");
                                while ($m = $miembros->fetch_assoc()) echo "<option value='".$m['id']."'>".$m['nombre']."</option>";
                                ?>
                            </select>
                        </div>
                        <button type="submit" name="crear_tarea" class="btn btn-primary w-100">Crear Tarea</button>
                    </form>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card p-3">
                    <h5 class="fw-bold mb-3">Control de Tareas del Equipo</h5>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light"><tr><th>Tarea</th><th>Asignada a</th><th>Estado</th><th>Acciones</th></tr></thead>
                            <tbody>
                                <?php
                                $tareas = $conn->query("SELECT t.id, t.titulo, t.descripcion, t.estado, u.nombre FROM tareas t JOIN usuarios u ON t.usuario_id = u.id");
                                while ($t = $tareas->fetch_assoc()): 
                                    $clase_badge = ($t['estado'] == 'Completado') ? 'badge-completado' : (($t['estado'] == 'En proceso') ? 'badge-proceso' : 'badge-pendiente');
                                ?>
                                <tr>
                                    <td><strong><?php echo $t['titulo']; ?></strong><br><small class="text-muted"><?php echo $t['descripcion']; ?></small></td>
                                    <td><?php echo $t['nombre']; ?></td>
                                    <td><span class="badge <?php echo $clase_badge; ?>"><?php echo $t['estado']; ?></span></td>
                                    <td>
                                        <form method="POST" class="d-flex gap-1">
                                            <input type="hidden" name="id_tarea" value="<?php echo $t['id']; ?>">
                                            <select name="estado" class="form-select form-select-sm" onchange="this.form.submit()">
                                                <option value="" disabled selected>Cambiar...</option>
                                                <option value="Pendiente">Pendiente</option>
                                                <option value="En proceso">En proceso</option>
                                                <option value="Completado">Completado</option>
                                            </select>
                                            <input type="hidden" name="actualizar_estado" value="1">
                                        </form>
                                        <form method="POST" class="mt-1">
                                            <input type="hidden" name="id_tarea" value="<?php echo $t['id']; ?>">
                                            <button type="submit" name="eliminar_tarea" class="btn btn-sm btn-outline-danger w-100" onclick="return confirm('¿Borrar tarea?');">Eliminar</button>
                                        </form>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>


    <?php if ($rol_id == 3): ?>
        <div class="card p-3">
            <h5 class="fw-bold mb-3">Mis Tareas Asignadas</h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light"><tr><th>Tarea</th><th>Descripción</th><th>Estado Actual</th><th>Actualizar Estado</th></tr></thead>
                    <tbody>
                        <?php
                        $mis_tareas = $conn->query("SELECT id, titulo, descripcion, estado FROM tareas WHERE usuario_id = $usuario_id");
                        if ($mis_tareas->num_rows > 0):
                            while ($mt = $mis_tareas->fetch_assoc()): 
                                $clase_badge = ($mt['estado'] == 'Completado') ? 'badge-completado' : (($mt['estado'] == 'En proceso') ? 'badge-proceso' : 'badge-pendiente');
                        ?>
                        <tr>
                            <td class="fw-bold"><?php echo $mt['titulo']; ?></td>
                            <td class="text-muted"><?php echo $mt['descripcion']; ?></td>
                            <td><span class="badge <?php echo $clase_badge; ?> fs-6"><?php echo $mt['estado']; ?></span></td>
                            <td style="width: 200px;">
                                <form method="POST" class="d-flex">
                                    <input type="hidden" name="id_tarea" value="<?php echo $mt['id']; ?>">
                                    <select name="estado" class="form-select form-select-sm me-2">
                                        <option value="Pendiente" <?php if($mt['estado']=='Pendiente') echo 'selected'; ?>>Pendiente</option>
                                        <option value="En proceso" <?php if($mt['estado']=='En proceso') echo 'selected'; ?>>En proceso</option>
                                        <option value="Completado" <?php if($mt['estado']=='Completado') echo 'selected'; ?>>Completado</option>
                                    </select>
                                    <button type="submit" name="actualizar_estado" class="btn btn-sm btn-primary">Guardar</button>
                                </form>
                            </td>
                        </tr>
                        <?php 
                            endwhile; 
                        else: 
                        ?>
                        <tr><td colspan="4" class="text-center py-4 text-muted">No tienes tareas asignadas por el momento.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>