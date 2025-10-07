<?php
// Muestra todos los usuarios registrados (solicitudes de citas)

require_once 'class/Usuario.php';

$usuario = new Usuario();
$usuarios = $usuario->listar();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración - PsicoSalud</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background: #f8f9fa;
        }

        /* Admin Header */
        .admin-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 3rem 2rem 2rem;
            text-align: center;
        }

        .admin-header h1 {
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
        }

        .admin-header p {
            font-size: 1.1rem;
            opacity: 0.95;
        }

        /* Main Container */
        .container {
            max-width: 1400px;
            margin: 2rem auto 4rem;
            padding: 2rem;
        }

        .admin-actions {
            background: white;
            padding: 1.5rem;
            border-radius: 10px;
            margin-bottom: 2rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .admin-actions h2 {
            color: #333;
            margin: 0;
        }

        .nav-links a {
            display: inline-block;
            color: white;
            background: linear-gradient(135deg, #667eea, #764ba2);
            text-decoration: none;
            padding: 12px 25px;
            border-radius: 8px;
            transition: all 0.3s;
            font-weight: 600;
        }

        .nav-links a:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        /* Tabla */
        .table-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #e0e0e0;
        }

        th {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.9rem;
            letter-spacing: 0.5px;
        }

        tbody tr {
            transition: background 0.2s;
        }

        tbody tr:hover {
            background: #f8f9fa;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            margin: 0 5px;
            transition: all 0.3s;
            font-weight: 500;
            font-size: 0.9rem;
        }

        .btn-editar {
            background: #28a745;
            color: white;
        }

        .btn-editar:hover {
            background: #218838;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(40, 167, 69, 0.3);
        }

        .btn-eliminar {
            background: #dc3545;
            color: white;
        }

        .btn-eliminar:hover {
            background: #c82333;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(220, 53, 69, 0.3);
        }

        .no-datos {
            text-align: center;
            padding: 4rem 2rem;
            color: #666;
        }

        .no-datos .icon {
            font-size: 5rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }

        .no-datos h3 {
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
            color: #333;
        }

        .no-datos p {
            font-size: 1.1rem;
        }

        /* Stats */
        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
        }

        .stat-card .icon {
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
        }

        .stat-card .number {
            font-size: 2rem;
            font-weight: bold;
            color: #667eea;
            margin-bottom: 0.25rem;
        }

        .stat-card .label {
            color: #666;
            font-size: 0.95rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .admin-header h1 {
                font-size: 1.8rem;
            }

            .table-container {
                overflow-x: auto;
            }

            table {
                min-width: 800px;
            }

            .admin-actions {
                flex-direction: column;
                align-items: flex-start;
            }

            .nav-links {
                width: 100%;
            }

            .nav-links a {
                display: block;
                text-align: center;
            }
        }
    </style>

    <script>
        function confirmarEliminacion(id, nombre) {
            if (confirm('¿Está seguro de eliminar la solicitud de ' + nombre + '?\n\nEsta acción no se puede deshacer.')) {
                window.location.href = 'eliminar.php?id=' + id;
            }
        }
    </script>
</head>
<body>
    <?php include 'includes/navbar.php'; ?>

    <!-- Header -->
    <section class="admin-header">
        <h1>Panel de Administración</h1>
        <p>Gestión de Solicitudes de Citas</p>
    </section>

    <!-- Main Container -->
    <div class="container">
        <!-- Estadísticas -->
        <div class="stats-container">
            <div class="stat-card">
                <div class="icon">📊</div>
                <div class="number"><?php echo count($usuarios); ?></div>
                <div class="label">Total Solicitudes</div>
            </div>
            <div class="stat-card">
                <div class="icon">📅</div>
                <div class="number"><?php echo count(array_filter($usuarios, function($u) {
                    return date('Y-m-d', strtotime($u['fecha_registro'])) == date('Y-m-d');
                })); ?></div>
                <div class="label">Hoy</div>
            </div>
            <div class="stat-card">
                <div class="icon">📈</div>
                <div class="number"><?php echo count(array_filter($usuarios, function($u) {
                    return strtotime($u['fecha_registro']) >= strtotime('-7 days');
                })); ?></div>
                <div class="label">Esta Semana</div>
            </div>
        </div>

        <!-- Acciones de Admin -->
        <div class="admin-actions">
            <h2>Solicitudes de Contacto</h2>
            <div class="nav-links">
                <a href="home.php">⬅ Volver al Sitio</a>
            </div>
        </div>

        <!-- Tabla de Usuarios -->
        <div class="table-container">
            <?php if (count($usuarios) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Apellido</th>
                            <th>Email</th>
                            <th>Teléfono</th>
                            <th>Fecha de Solicitud</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($usuarios as $user): ?>
                            <tr>
                                <td><strong>#<?php echo $user['id']; ?></strong></td>
                                <td><?php echo htmlspecialchars($user['nombre']); ?></td>
                                <td><?php echo htmlspecialchars($user['apellido']); ?></td>
                                <td><?php echo htmlspecialchars($user['email']); ?></td>
                                <td><?php echo htmlspecialchars($user['telefono']); ?></td>
                                <td><?php echo date('d/m/Y H:i', strtotime($user['fecha_registro'])); ?></td>
                                <td>
                                    <a href="editar.php?id=<?php echo $user['id']; ?>" class="btn btn-editar">
                                        ✏️ Editar
                                    </a>
                                    <button
                                        onclick="confirmarEliminacion(<?php echo $user['id']; ?>, '<?php echo htmlspecialchars($user['nombre']); ?>')"
                                        class="btn btn-eliminar">
                                        🗑️ Eliminar
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="no-datos">
                    <div class="icon">📭</div>
                    <h3>No hay solicitudes registradas</h3>
                    <p>Aún no has recibido solicitudes de contacto.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>
</body>
</html>
