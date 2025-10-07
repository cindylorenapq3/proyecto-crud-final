<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Servicios - PsicoSalud</title>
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
        }

        /* Header de Servicios */
        .services-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 5rem 2rem 3rem;
            text-align: center;
        }

        .services-header h1 {
            font-size: 3rem;
            margin-bottom: 1rem;
            animation: fadeInDown 1s ease-out;
        }

        .services-header p {
            font-size: 1.3rem;
            max-width: 800px;
            margin: 0 auto;
            opacity: 0.95;
        }

        /* Servicios Principales */
        .main-services {
            max-width: 1200px;
            margin: 4rem auto;
            padding: 2rem;
        }

        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }

        .service-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: all 0.3s;
            cursor: pointer;
        }

        .service-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.2);
        }

        .service-image {
            width: 100%;
            height: 250px;
            background-size: cover;
            background-position: center;
            position: relative;
            overflow: hidden;
        }

        .service-image::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.7), rgba(118, 75, 162, 0.7));
            opacity: 0;
            transition: opacity 0.3s;
        }

        .service-card:hover .service-image::before {
            opacity: 1;
        }

        .service-icon {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 5rem;
            z-index: 1;
        }

        .service-content {
            padding: 2rem;
        }

        .service-content h3 {
            color: #667eea;
            font-size: 1.8rem;
            margin-bottom: 1rem;
        }

        .service-content p {
            color: #666;
            line-height: 1.8;
            margin-bottom: 1.5rem;
        }

        .service-features {
            list-style: none;
            padding: 0;
        }

        .service-features li {
            padding: 0.5rem 0;
            color: #555;
            display: flex;
            align-items: center;
        }

        .service-features li::before {
            content: '✓';
            color: #667eea;
            font-weight: bold;
            margin-right: 0.5rem;
            font-size: 1.2rem;
        }

        /* Sección de Proceso */
        .process-section {
            background: #f8f9fa;
            padding: 4rem 2rem;
        }

        .process-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .process-container h2 {
            text-align: center;
            font-size: 2.5rem;
            color: #333;
            margin-bottom: 3rem;
        }

        .process-steps {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }

        .process-step {
            text-align: center;
            padding: 2rem;
            background: white;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            position: relative;
            animation: fadeInUp 1s ease-out;
            animation-fill-mode: both;
        }

        .process-step:nth-child(1) { animation-delay: 0.1s; }
        .process-step:nth-child(2) { animation-delay: 0.2s; }
        .process-step:nth-child(3) { animation-delay: 0.3s; }
        .process-step:nth-child(4) { animation-delay: 0.4s; }

        .step-number {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            font-weight: bold;
            margin: 0 auto 1rem;
        }

        .process-step h3 {
            color: #333;
            margin-bottom: 1rem;
        }

        .process-step p {
            color: #666;
            line-height: 1.6;
        }

        /* Sección de Especialidades */
        .specialties-section {
            max-width: 1200px;
            margin: 4rem auto;
            padding: 2rem;
        }

        .specialties-section h2 {
            text-align: center;
            font-size: 2.5rem;
            color: #333;
            margin-bottom: 3rem;
        }

        .specialties-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 1.5rem;
        }

        .specialty-tag {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 1.5rem;
            border-radius: 10px;
            text-align: center;
            font-weight: 500;
            transition: all 0.3s;
            cursor: pointer;
        }

        .specialty-tag:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        /* Call to Action */
        .cta-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 4rem 2rem;
            text-align: center;
        }

        .cta-section h2 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }

        .cta-section p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            opacity: 0.95;
        }

        .cta-button {
            display: inline-block;
            padding: 1rem 3rem;
            background: white;
            color: #667eea;
            text-decoration: none;
            border-radius: 50px;
            font-weight: bold;
            font-size: 1.1rem;
            transition: all 0.3s;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .cta-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.3);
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

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .services-header h1 {
                font-size: 2rem;
            }

            .services-grid {
                grid-template-columns: 1fr;
            }

            .process-steps {
                grid-template-columns: 1fr;
            }

            .specialties-grid {
                grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            }
        }
    </style>
</head>
<body>
    <?php include 'includes/navbar.php'; ?>

    <!-- Header -->
    <section class="services-header">
        <h1>Nuestros Servicios de Psicología</h1>
        <p>Ofrecemos atención profesional especializada en diferentes áreas de la psicología para ayudarte a alcanzar tu bienestar emocional</p>
    </section>

    <!-- Servicios Principales -->
    <section class="main-services">
        <div class="services-grid">
            <div class="service-card">
                <div class="service-image" style="background-image: url('https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=600');">
                    <div class="service-icon">👤</div>
                </div>
                <div class="service-content">
                    <h3>Terapia Individual</h3>
                    <p>Sesiones personalizadas donde trabajamos juntos para abordar tus necesidades específicas, miedos, ansiedades y metas personales.</p>
                    <ul class="service-features">
                        <li>Evaluación psicológica completa</li>
                        <li>Plan de tratamiento personalizado</li>
                        <li>Seguimiento continuo</li>
                        <li>Confidencialidad garantizada</li>
                    </ul>
                </div>
            </div>

            <div class="service-card">
                <div class="service-image" style="background-image: url('https://images.unsplash.com/photo-1511632765486-a01980e01a18?w=600');">
                    <div class="service-icon">👨‍👩‍👧‍👦</div>
                </div>
                <div class="service-content">
                    <h3>Terapia de Pareja</h3>
                    <p>Ayudamos a las parejas a mejorar su comunicación, resolver conflictos y fortalecer su relación.</p>
                    <ul class="service-features">
                        <li>Mejora de comunicación</li>
                        <li>Resolución de conflictos</li>
                        <li>Fortalecimiento del vínculo</li>
                        <li>Técnicas prácticas</li>
                    </ul>
                </div>
            </div>

            <div class="service-card">
                <div class="service-image" style="background-image: url('https://images.unsplash.com/photo-1503676260728-1c00da094a0b?w=600');">
                    <div class="service-icon">👶</div>
                </div>
                <div class="service-content">
                    <h3>Psicología Infantil</h3>
                    <p>Especialistas en el desarrollo emocional y conductual de niños y adolescentes.</p>
                    <ul class="service-features">
                        <li>Evaluación del desarrollo</li>
                        <li>Problemas de conducta</li>
                        <li>Dificultades de aprendizaje</li>
                        <li>Orientación a padres</li>
                    </ul>
                </div>
            </div>

            <div class="service-card">
                <div class="service-image" style="background-image: url('https://images.unsplash.com/photo-1573497019940-1c28c88b4f3e?w=600');">
                    <div class="service-icon">💼</div>
                </div>
                <div class="service-content">
                    <h3>Psicología Organizacional</h3>
                    <p>Mejoramos el clima laboral y el desarrollo profesional en empresas y organizaciones.</p>
                    <ul class="service-features">
                        <li>Evaluación de clima laboral</li>
                        <li>Gestión del estrés</li>
                        <li>Desarrollo de liderazgo</li>
                        <li>Selección de personal</li>
                    </ul>
                </div>
            </div>

            <div class="service-card">
                <div class="service-image" style="background-image: url('https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?w=600');">
                    <div class="service-icon">🧘</div>
                </div>
                <div class="service-content">
                    <h3>Manejo de Ansiedad y Estrés</h3>
                    <p>Técnicas especializadas para aprender a manejar la ansiedad, el estrés y prevenir el burnout.</p>
                    <ul class="service-features">
                        <li>Técnicas de relajación</li>
                        <li>Mindfulness</li>
                        <li>Control de pensamientos</li>
                        <li>Estrategias de afrontamiento</li>
                    </ul>
                </div>
            </div>

            <div class="service-card">
                <div class="service-image" style="background-image: url('https://images.unsplash.com/photo-1527689368864-3a821dbccc34?w=600');">
                    <div class="service-icon">💭</div>
                </div>
                <div class="service-content">
                    <h3>Terapia Cognitivo-Conductual</h3>
                    <p>Enfoque científico para modificar patrones de pensamiento y comportamiento negativos.</p>
                    <ul class="service-features">
                        <li>Identificación de patrones</li>
                        <li>Reestructuración cognitiva</li>
                        <li>Cambio conductual</li>
                        <li>Ejercicios prácticos</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Proceso de Atención -->
    <section class="process-section">
        <div class="process-container">
            <h2>¿Cómo Funciona Nuestro Proceso?</h2>
            <div class="process-steps">
                <div class="process-step">
                    <div class="step-number">1</div>
                    <h3>Contacto Inicial</h3>
                    <p>Completa el formulario de contacto o llámanos para agendar tu primera cita.</p>
                </div>
                <div class="process-step">
                    <div class="step-number">2</div>
                    <h3>Primera Sesión</h3>
                    <p>Evaluación inicial donde conocemos tu situación y establecemos objetivos.</p>
                </div>
                <div class="process-step">
                    <div class="step-number">3</div>
                    <h3>Plan de Tratamiento</h3>
                    <p>Diseñamos un plan personalizado adaptado a tus necesidades específicas.</p>
                </div>
                <div class="process-step">
                    <div class="step-number">4</div>
                    <h3>Seguimiento</h3>
                    <p>Sesiones regulares con evaluación continua de tu progreso y ajustes necesarios.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Especialidades -->
    <section class="specialties-section">
        <h2>Áreas de Especialización</h2>
        <div class="specialties-grid">
            <div class="specialty-tag">Depresión</div>
            <div class="specialty-tag">Ansiedad</div>
            <div class="specialty-tag">Estrés Laboral</div>
            <div class="specialty-tag">Duelo</div>
            <div class="specialty-tag">Autoestima</div>
            <div class="specialty-tag">Adicciones</div>
            <div class="specialty-tag">Fobias</div>
            <div class="specialty-tag">TOC</div>
            <div class="specialty-tag">Trastornos del Sueño</div>
            <div class="specialty-tag">Trauma</div>
            <div class="specialty-tag">Trastornos Alimenticios</div>
            <div class="specialty-tag">Desarrollo Personal</div>
        </div>
    </section>

    <!-- CTA -->
    <section class="cta-section">
        <h2>¿Listo para Dar el Primer Paso?</h2>
        <p>Agenda tu primera cita y comienza tu camino hacia el bienestar</p>
        <a href="index.php" class="cta-button">Contactar Ahora</a>
    </section>

    <?php include 'includes/footer.php'; ?>

    <script>
        // Animación al hacer scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.animation = 'fadeInUp 0.8s ease-out';
                }
            });
        }, observerOptions);

        document.querySelectorAll('.service-card').forEach(card => {
            observer.observe(card);
        });
    </script>
</body>
</html>
