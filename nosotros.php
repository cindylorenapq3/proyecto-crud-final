<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sobre Nosotros - PsicoSalud</title>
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

        /* Header */
        .about-header {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.95), rgba(118, 75, 162, 0.95)),
                        url('https://images.unsplash.com/photo-1497366754035-f200968a6e72?w=1200');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 6rem 2rem 4rem;
            text-align: center;
        }

        .about-header h1 {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            animation: fadeInDown 1s ease-out;
        }

        .about-header p {
            font-size: 1.3rem;
            max-width: 800px;
            margin: 0 auto;
        }

        /* Sección Nuestra Historia */
        .history-section {
            max-width: 1200px;
            margin: 4rem auto;
            padding: 2rem;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            align-items: center;
        }

        .history-content h2 {
            font-size: 2.5rem;
            color: #333;
            margin-bottom: 1.5rem;
        }

        .history-content p {
            color: #666;
            line-height: 1.8;
            font-size: 1.1rem;
            margin-bottom: 1.5rem;
        }

        .history-image {
            width: 100%;
            height: 400px;
            background: url('https://images.unsplash.com/photo-1521737711867-e3b97375f902?w=800');
            background-size: cover;
            background-position: center;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        /* Sección de Misión y Visión */
        .mission-vision {
            background: #f8f9fa;
            padding: 4rem 2rem;
        }

        .mv-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
        }

        .mv-card {
            background: white;
            padding: 3rem;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .mv-card h2 {
            font-size: 2rem;
            color: #667eea;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .mv-card .icon {
            font-size: 2.5rem;
        }

        .mv-card p {
            color: #666;
            line-height: 1.8;
            font-size: 1.1rem;
        }

        /* Video Section */
        .video-section {
            max-width: 1200px;
            margin: 4rem auto;
            padding: 2rem;
        }

        .video-section h2 {
            text-align: center;
            font-size: 2.5rem;
            color: #333;
            margin-bottom: 2rem;
        }

        .video-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin-top: 2rem;
        }

        .video-wrapper {
            position: relative;
            padding-bottom: 56.25%;
            height: 0;
            overflow: hidden;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .video-wrapper iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }

        .video-description {
            margin-top: 1rem;
            text-align: center;
        }

        .video-description h3 {
            color: #667eea;
            margin-bottom: 0.5rem;
        }

        .video-description p {
            color: #666;
        }

        /* Equipo */
        .team-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 4rem 2rem;
        }

        .team-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .team-container h2 {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 3rem;
        }

        .team-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
        }

        .team-member {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            transition: transform 0.3s;
            color: #333;
        }

        .team-member:hover {
            transform: translateY(-10px);
        }

        .member-photo {
            width: 100%;
            height: 300px;
            background-size: cover;
            background-position: center;
        }

        .member-info {
            padding: 1.5rem;
            text-align: center;
        }

        .member-info h3 {
            color: #667eea;
            margin-bottom: 0.5rem;
        }

        .member-info .role {
            color: #999;
            font-style: italic;
            margin-bottom: 1rem;
        }

        .member-info p {
            color: #666;
            font-size: 0.95rem;
            line-height: 1.6;
        }

        /* Valores */
        .values-section {
            max-width: 1200px;
            margin: 4rem auto;
            padding: 2rem;
        }

        .values-section h2 {
            text-align: center;
            font-size: 2.5rem;
            color: #333;
            margin-bottom: 3rem;
        }

        .values-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }

        .value-card {
            text-align: center;
            padding: 2rem;
            background: #f8f9fa;
            border-radius: 10px;
            transition: all 0.3s;
        }

        .value-card:hover {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            transform: scale(1.05);
        }

        .value-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }

        .value-card h3 {
            margin-bottom: 1rem;
            font-size: 1.3rem;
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
            .about-header h1 {
                font-size: 2rem;
            }

            .history-section {
                grid-template-columns: 1fr;
            }

            .mv-container {
                grid-template-columns: 1fr;
            }

            .video-grid {
                grid-template-columns: 1fr;
            }

            .team-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <?php include 'includes/navbar.php'; ?>

    <!-- Header -->
    <section class="about-header">
        <h1>Sobre Nosotros</h1>
        <p>Conoce nuestra historia, misión y el equipo de profesionales comprometidos con tu bienestar</p>
    </section>

    <!-- Historia -->
    <section class="history-section">
        <div class="history-content">
            <h2>Nuestra Historia</h2>
            <p>
                PsicoSalud nace en 2014 con la visión de crear un espacio seguro y profesional donde las personas
                pudieran recibir atención psicológica de calidad. Fundada por un grupo de psicólogos apasionados
                por el bienestar mental, nuestra institución ha crecido hasta convertirse en un referente en
                atención psicológica integral.
            </p>
            <p>
                Con más de 10 años de experiencia, hemos atendido a más de 500 personas, ayudándolas a superar
                desafíos emocionales, desarrollar habilidades para la vida y alcanzar su máximo potencial.
                Nuestro enfoque se basa en la evidencia científica más actual, combinada con un trato humano
                y empático.
            </p>
            <p>
                Hoy contamos con un equipo multidisciplinario de 15 profesionales especializados en diferentes
                áreas de la psicología, todos comprometidos con la excelencia en la atención y el desarrollo
                continuo de sus competencias profesionales.
            </p>
        </div>
        <div class="history-image"></div>
    </section>

    <!-- Misión y Visión -->
    <section class="mission-vision">
        <div class="mv-container">
            <div class="mv-card">
                <h2><span class="icon">🎯</span> Misión</h2>
                <p>
                    Proporcionar servicios de atención psicológica de la más alta calidad, basados en evidencia
                    científica y orientados al bienestar integral de nuestros pacientes. Nos comprometemos a crear
                    un espacio seguro, confidencial y empático donde cada persona pueda encontrar el apoyo necesario
                    para superar sus desafíos emocionales y alcanzar su máximo potencial.
                </p>
            </div>
            <div class="mv-card">
                <h2><span class="icon">🔭</span> Visión</h2>
                <p>
                    Ser el centro de atención psicológica líder en la región, reconocido por nuestra excelencia
                    profesional, innovación en tratamientos y compromiso con el bienestar de la comunidad.
                    Aspiramos a contribuir significativamente a la desestigmatización de la salud mental y
                    promover una cultura de autocuidado emocional.
                </p>
            </div>
        </div>
    </section>

    <!-- Videos Educativos -->
    <section class="video-section">
        <h2>Contenido Educativo</h2>
        <p style="text-align: center; color: #666; margin-bottom: 2rem; max-width: 800px; margin: 0 auto 2rem;">
            Explora nuestros videos educativos sobre salud mental y bienestar psicológico
        </p>
        <div class="video-grid">
            <div>
                <div class="video-wrapper">
                    <iframe
                        src="https://www.youtube.com/embed/A2sS00egAzg"
                        frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen>
                    </iframe>
                </div>
                <div class="video-description">
                    <h3>¿Qué es la Salud Mental?</h3>
                    <p>Introducción a los conceptos básicos de salud mental y bienestar emocional</p>
                </div>
            </div>
            <div>
                <div class="video-wrapper">
                    <iframe
                        src="https://www.youtube.com/embed/i_sheOHT-TQ"
                        frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen>
                    </iframe>
                </div>
                <div class="video-description">
                    <h3>Manejo del Estrés y Ansiedad</h3>
                    <p>Técnicas efectivas para reducir el estrés en la vida diaria</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Equipo -->
    <section class="team-section">
        <div class="team-container">
            <h2>Nuestro Equipo Profesional</h2>
            <div class="team-grid">
                <div class="team-member">
                    <div class="member-photo" style="background-image: url('https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=400');"></div>
                    <div class="member-info">
                        <h3>Dra. María González</h3>
                        <p class="role">Directora y Psicóloga Clínica</p>
                        <p>Especialista en terapia cognitivo-conductual con 15 años de experiencia. Máster en Psicología Clínica.</p>
                    </div>
                </div>
                <div class="team-member">
                    <div class="member-photo" style="background-image: url('https://images.unsplash.com/photo-1560250097-0b93528c311a?w=400');"></div>
                    <div class="member-info">
                        <h3>Dr. Carlos Ramírez</h3>
                        <p class="role">Psicólogo Organizacional</p>
                        <p>Experto en salud mental laboral y desarrollo organizacional. PhD en Psicología del Trabajo.</p>
                    </div>
                </div>
                <div class="team-member">
                    <div class="member-photo" style="background-image: url('https://images.unsplash.com/photo-1594744803329-e58b31de8bf5?w=400');"></div>
                    <div class="member-info">
                        <h3>Dra. Laura Martínez</h3>
                        <p class="role">Psicóloga Infantil</p>
                        <p>Especializada en desarrollo infantil y adolescente. Certificada en terapia de juego.</p>
                    </div>
                </div>
                <div class="team-member">
                    <div class="member-photo" style="background-image: url('https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=400');"></div>
                    <div class="member-info">
                        <h3>Dr. Andrés Silva</h3>
                        <p class="role">Psicólogo de Pareja</p>
                        <p>Terapeuta sistémico especializado en relaciones de pareja. Certificación internacional en terapia de pareja.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Valores -->
    <section class="values-section">
        <h2>Nuestros Valores</h2>
        <div class="values-grid">
            <div class="value-card">
                <div class="value-icon">💙</div>
                <h3>Empatía</h3>
                <p>Comprendemos y nos conectamos genuinamente con cada persona</p>
            </div>
            <div class="value-card">
                <div class="value-icon">🎓</div>
                <h3>Profesionalismo</h3>
                <p>Excelencia académica y actualización constante</p>
            </div>
            <div class="value-card">
                <div class="value-icon">🔒</div>
                <h3>Confidencialidad</h3>
                <p>Respeto absoluto por tu privacidad</p>
            </div>
            <div class="value-card">
                <div class="value-icon">🤝</div>
                <h3>Respeto</h3>
                <p>Valoramos la dignidad de cada individuo</p>
            </div>
            <div class="value-card">
                <div class="value-icon">🌟</div>
                <h3>Compromiso</h3>
                <p>Dedicados al bienestar de nuestros pacientes</p>
            </div>
            <div class="value-card">
                <div class="value-icon">🔬</div>
                <h3>Evidencia Científica</h3>
                <p>Tratamientos basados en investigación</p>
            </div>
        </div>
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

        document.querySelectorAll('.team-member, .value-card, .mv-card').forEach(element => {
            observer.observe(element);
        });
    </script>
</body>
</html>
