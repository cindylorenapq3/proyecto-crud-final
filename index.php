<?php
// index.php
// Formulario de contacto para agendar citas

require_once 'class/Usuario.php';

// Procesar el formulario cuando se envía
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = new Usuario();

    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $email = $_POST['email'];
    $telefono = $_POST['telefono'];

    if ($usuario->insertar($nombre, $apellido, $email, $telefono)) {
        $mensaje = "¡Gracias por contactarnos! Nos pondremos en contacto contigo pronto para agendar tu cita.";
        $tipo_mensaje = "success";
    } else {
        $mensaje = "Lo sentimos, hubo un error. Por favor intenta nuevamente.";
        $tipo_mensaje = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contacto - PsicoSalud</title>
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

        /* Header de Contacto */
        .contact-header {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.95), rgba(118, 75, 162, 0.95)),
                        url('https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=1200');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 5rem 2rem 3rem;
            text-align: center;
        }

        .contact-header h1 {
            font-size: 3rem;
            margin-bottom: 1rem;
            animation: fadeInDown 1s ease-out;
        }

        .contact-header p {
            font-size: 1.3rem;
            max-width: 800px;
            margin: 0 auto;
        }

        /* Main Container */
        .main-content {
            max-width: 1200px;
            margin: -3rem auto 4rem;
            padding: 2rem;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            position: relative;
            z-index: 1;
        }

        /* Formulario de Contacto */
        .contact-form-container {
            background: white;
            padding: 3rem;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.15);
        }

        .contact-form-container h2 {
            color: #667eea;
            font-size: 2rem;
            margin-bottom: 1.5rem;
        }

        .form-description {
            color: #666;
            margin-bottom: 2rem;
            line-height: 1.6;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        label {
            display: block;
            margin-bottom: 0.5rem;
            color: #333;
            font-weight: 600;
        }

        input[type="text"],
        input[type="email"],
        input[type="tel"] {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s;
            font-family: inherit;
        }

        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="tel"]:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        button {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 1rem;
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }

        .mensaje {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
            font-weight: 500;
            animation: slideDown 0.5s ease-out;
        }

        .success {
            background: #d4edda;
            color: #155724;
            border: 2px solid #c3e6cb;
        }

        .error {
            background: #f8d7da;
            color: #721c24;
            border: 2px solid #f5c6cb;
        }

        /* Info de Contacto */
        .contact-info {
            background: white;
            padding: 3rem;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.15);
        }

        .contact-info h2 {
            color: #667eea;
            font-size: 2rem;
            margin-bottom: 2rem;
        }

        .info-item {
            display: flex;
            align-items: start;
            margin-bottom: 2rem;
            padding: 1.5rem;
            background: #f8f9fa;
            border-radius: 10px;
            transition: all 0.3s;
        }

        .info-item:hover {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1), rgba(118, 75, 162, 0.1));
            transform: translateX(5px);
        }

        .info-icon {
            font-size: 2rem;
            margin-right: 1rem;
            flex-shrink: 0;
        }

        .info-content h3 {
            color: #333;
            margin-bottom: 0.5rem;
        }

        .info-content p {
            color: #666;
            line-height: 1.6;
        }

        /* Sección de Beneficios */
        .benefits-contact {
            max-width: 1200px;
            margin: 2rem auto 4rem;
            padding: 2rem;
        }

        .benefits-contact h2 {
            text-align: center;
            font-size: 2rem;
            color: #333;
            margin-bottom: 2rem;
        }

        .benefits-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }

        .benefit-item {
            text-align: center;
            padding: 2rem;
            background: white;
            border-radius: 10px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.1);
        }

        .benefit-item .icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }

        .benefit-item h3 {
            color: #667eea;
            margin-bottom: 0.5rem;
        }

        .benefit-item p {
            color: #666;
            font-size: 0.95rem;
        }

        /* Animaciones */
        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .contact-header h1 {
                font-size: 2rem;
            }

            .main-content {
                grid-template-columns: 1fr;
                margin-top: -2rem;
            }

            .contact-form-container,
            .contact-info {
                padding: 2rem;
            }
        }
    </style>
</head>
<body>
    <?php include 'includes/navbar.php'; ?>

    <!-- Header -->
    <section class="contact-header">
        <h1>Agenda tu Cita</h1>
        <p>Estamos aquí para ayudarte. Completa el formulario y nos pondremos en contacto contigo</p>
    </section>

    <!-- Contenido Principal -->
    <div class="main-content">
        <!-- Formulario de Contacto -->
        <div class="contact-form-container">
            <h2>Solicita tu Consulta</h2>
            <p class="form-description">
                Completa el siguiente formulario para agendar tu primera consulta. Nuestro equipo se pondrá
                en contacto contigo en las próximas 24 horas para confirmar tu cita.
            </p>

            <?php if (isset($mensaje)): ?>
                <div class="mensaje <?php echo $tipo_mensaje; ?>">
                    <?php echo $mensaje; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label for="nombre">Nombre *</label>
                    <input type="text" id="nombre" name="nombre" placeholder="Tu nombre" required>
                </div>

                <div class="form-group">
                    <label for="apellido">Apellido *</label>
                    <input type="text" id="apellido" name="apellido" placeholder="Tu apellido" required>
                </div>

                <div class="form-group">
                    <label for="email">Correo Electrónico *</label>
                    <input type="email" id="email" name="email" placeholder="tu@email.com" required>
                </div>

                <div class="form-group">
                    <label for="telefono">Teléfono *</label>
                    <input type="tel" id="telefono" name="telefono" placeholder="+57 300 123 4567" required>
                </div>

                <button type="submit">Enviar Solicitud</button>
            </form>
        </div>

        <!-- Información de Contacto -->
        <div class="contact-info">
            <h2>Información de Contacto</h2>

            <div class="info-item">
                <div class="info-icon">📍</div>
                <div class="info-content">
                    <h3>Dirección</h3>
                    <p>Calle 123 #45-67<br>Bogotá, Colombia</p>
                </div>
            </div>

            <div class="info-item">
                <div class="info-icon">📞</div>
                <div class="info-content">
                    <h3>Teléfono</h3>
                    <p>+57 300 123 4567<br>Lunes a Viernes: 8:00 AM - 6:00 PM<br>Sábados: 9:00 AM - 2:00 PM</p>
                </div>
            </div>

            <div class="info-item">
                <div class="info-icon">📧</div>
                <div class="info-content">
                    <h3>Email</h3>
                    <p>info@psicosalud.com<br>Respuesta en 24 horas</p>
                </div>
            </div>

            <div class="info-item">
                <div class="info-icon">⏰</div>
                <div class="info-content">
                    <h3>Horario de Atención</h3>
                    <p>Lunes a Viernes: 8:00 AM - 8:00 PM<br>
                       Sábados: 9:00 AM - 5:00 PM<br>
                       Domingos: Cerrado</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Beneficios de Contactarnos -->
    <section class="benefits-contact">
        <h2>¿Por Qué Agendar tu Consulta?</h2>
        <div class="benefits-grid">
            <div class="benefit-item">
                <div class="icon">🎯</div>
                <h3>Primera Consulta</h3>
                <p>Evaluación inicial sin compromiso</p>
            </div>
            <div class="benefit-item">
                <div class="icon">💰</div>
                <h3>Precios Accesibles</h3>
                <p>Tarifas competitivas y planes de pago</p>
            </div>
            <div class="benefit-item">
                <div class="icon">🔒</div>
                <h3>Total Confidencialidad</h3>
                <p>Tu información está protegida</p>
            </div>
            <div class="benefit-item">
                <div class="icon">💻</div>
                <h3>Consulta Online</h3>
                <p>Opción de terapia virtual disponible</p>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>
</body>
</html>
