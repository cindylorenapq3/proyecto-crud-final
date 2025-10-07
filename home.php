<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PsicoSalud - Centro de Atención Psicológica</title>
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

        /* Slider de Hero */
        .hero-slider {
            position: relative;
            height: 600px;
            overflow: hidden;
        }

        .slide {
            position: absolute;
            width: 100%;
            height: 100%;
            opacity: 0;
            transition: opacity 1s ease-in-out;
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .slide.active {
            opacity: 1;
        }

        .slide1 {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.9), rgba(118, 75, 162, 0.9)),
                        url('https://images.unsplash.com/photo-1573497019940-1c28c88b4f3e?w=1200');
        }

        .slide2 {
            background: linear-gradient(135deg, rgba(74, 144, 226, 0.9), rgba(80, 227, 194, 0.9)),
                        url('https://images.unsplash.com/photo-1527689368864-3a821dbccc34?w=1200');
        }

        .slide3 {
            background: linear-gradient(135deg, rgba(108, 99, 255, 0.9), rgba(72, 52, 212, 0.9)),
                        url('https://images.unsplash.com/photo-1544027993-37dbfe43562a?w=1200');
        }

        .slide-content {
            text-align: center;
            color: white;
            padding: 2rem;
            animation: fadeInUp 1s ease-out;
        }

        .slide-content h1 {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }

        .slide-content p {
            font-size: 1.5rem;
            margin-bottom: 2rem;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.3);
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

        .slider-dots {
            position: absolute;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 10px;
        }

        .dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: rgba(255,255,255,0.5);
            cursor: pointer;
            transition: all 0.3s;
        }

        .dot.active {
            background: white;
            width: 30px;
            border-radius: 6px;
        }

        /* Sección de Bienvenida */
        .welcome-section {
            max-width: 1200px;
            margin: 4rem auto;
            padding: 2rem;
            text-align: center;
        }

        .welcome-section h2 {
            font-size: 2.5rem;
            color: #333;
            margin-bottom: 1rem;
        }

        .welcome-section p {
            font-size: 1.2rem;
            color: #666;
            line-height: 1.8;
            max-width: 800px;
            margin: 0 auto 2rem;
        }

        /* Sección de Estadísticas */
        .stats-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 4rem 2rem;
            color: white;
        }

        .stats-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }

        .stat-card {
            text-align: center;
            padding: 2rem;
            background: rgba(255,255,255,0.1);
            border-radius: 10px;
            backdrop-filter: blur(10px);
            animation: fadeIn 1s ease-out;
        }

        .stat-number {
            font-size: 3rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }

        .stat-label {
            font-size: 1.2rem;
        }

        /* Sección de Beneficios */
        .benefits-section {
            max-width: 1200px;
            margin: 4rem auto;
            padding: 2rem;
        }

        .benefits-section h2 {
            font-size: 2.5rem;
            color: #333;
            text-align: center;
            margin-bottom: 3rem;
        }

        .benefits-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }

        .benefit-card {
            padding: 2rem;
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: all 0.3s;
            text-align: center;
        }

        .benefit-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .benefit-icon {
            font-size: 4rem;
            margin-bottom: 1rem;
        }

        .benefit-card h3 {
            color: #667eea;
            margin-bottom: 1rem;
            font-size: 1.5rem;
        }

        .benefit-card p {
            color: #666;
            line-height: 1.6;
        }

        /* Video Section */
        .video-section {
            background: #f8f9fa;
            padding: 4rem 2rem;
        }

        .video-container {
            max-width: 900px;
            margin: 0 auto;
            text-align: center;
        }

        .video-container h2 {
            font-size: 2.5rem;
            color: #333;
            margin-bottom: 2rem;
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

        /* Animaciones */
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

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero-slider {
                height: 400px;
            }

            .slide-content h1 {
                font-size: 2rem;
            }

            .slide-content p {
                font-size: 1.1rem;
            }

            .welcome-section h2,
            .benefits-section h2,
            .video-container h2 {
                font-size: 1.8rem;
            }

            .stat-number {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <?php include 'includes/navbar.php'; ?>

    <!-- Hero Slider -->
    <div class="hero-slider">
        <div class="slide slide1 active">
            <div class="slide-content">
                <h1>Bienvenido a PsicoSalud</h1>
                <p>Tu bienestar mental es nuestra prioridad</p>
                <a href="index.php" class="cta-button">Agenda tu Cita</a>
            </div>
        </div>
        <div class="slide slide2">
            <div class="slide-content">
                <h1>Terapia Profesional</h1>
                <p>Psicólogos especializados en diversas áreas</p>
                <a href="servicios.php" class="cta-button">Nuestros Servicios</a>
            </div>
        </div>
        <div class="slide slide3">
            <div class="slide-content">
                <h1>Atención Personalizada</h1>
                <p>Cada persona es única y merece atención especial</p>
                <a href="nosotros.php" class="cta-button">Conoce Más</a>
            </div>
        </div>

        <div class="slider-dots">
            <span class="dot active" onclick="currentSlide(0)"></span>
            <span class="dot" onclick="currentSlide(1)"></span>
            <span class="dot" onclick="currentSlide(2)"></span>
        </div>
    </div>

    <!-- Sección de Bienvenida -->
    <section class="welcome-section">
        <h2>¿Qué es la Psicología?</h2>
        <p>
            La psicología es la ciencia que estudia el comportamiento humano y los procesos mentales.
            En PsicoSalud, aplicamos los conocimientos científicos más actuales para ayudarte a comprender
            tus emociones, pensamientos y conductas, proporcionándote las herramientas necesarias para
            alcanzar tu bienestar emocional y mental.
        </p>
        <p>
            Nuestro equipo de profesionales está comprometido con tu desarrollo personal, ofreciendo
            un espacio seguro y confidencial donde puedas explorar tus inquietudes y encontrar soluciones
            efectivas a los desafíos de la vida.
        </p>
    </section>

    <!-- Estadísticas -->
    <section class="stats-section">
        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-number">500+</div>
                <div class="stat-label">Pacientes Atendidos</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">15</div>
                <div class="stat-label">Profesionales</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">10+</div>
                <div class="stat-label">Años de Experiencia</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">98%</div>
                <div class="stat-label">Satisfacción</div>
            </div>
        </div>
    </section>

    <!-- Beneficios -->
    <section class="benefits-section">
        <h2>¿Por Qué Elegir PsicoSalud?</h2>
        <div class="benefits-grid">
            <div class="benefit-card">
                <div class="benefit-icon">👨‍⚕️</div>
                <h3>Profesionales Certificados</h3>
                <p>Psicólogos con amplia experiencia y certificaciones nacionales e internacionales.</p>
            </div>
            <div class="benefit-card">
                <div class="benefit-icon">🔒</div>
                <h3>Confidencialidad</h3>
                <p>Tus sesiones son completamente privadas y confidenciales bajo estrictos códigos éticos.</p>
            </div>
            <div class="benefit-card">
                <div class="benefit-icon">💡</div>
                <h3>Enfoque Integral</h3>
                <p>Abordamos la salud mental desde múltiples perspectivas para resultados efectivos.</p>
            </div>
            <div class="benefit-card">
                <div class="benefit-icon">⏰</div>
                <h3>Horarios Flexibles</h3>
                <p>Sesiones adaptadas a tu disponibilidad, incluyendo fines de semana.</p>
            </div>
            <div class="benefit-card">
                <div class="benefit-icon">💻</div>
                <h3>Terapia Online</h3>
                <p>Consultas virtuales desde la comodidad de tu hogar con la misma calidad.</p>
            </div>
            <div class="benefit-card">
                <div class="benefit-icon">🎯</div>
                <h3>Resultados Medibles</h3>
                <p>Seguimiento constante de tu progreso con herramientas científicas validadas.</p>
            </div>
        </div>
    </section>

    <!-- Video Section -->
    <section class="video-section">
        <div class="video-container">
            <h2>Conoce Más Sobre Salud Mental</h2>
            <div class="video-wrapper">
                <iframe
                    src="https://www.youtube.com/embed/A2sS00egAzg"
                    frameborder="0"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                    allowfullscreen>
                </iframe>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

    <script>
        // Slider automático
        let slideIndex = 0;
        const slides = document.querySelectorAll('.slide');
        const dots = document.querySelectorAll('.dot');

        function showSlide(n) {
            slideIndex = n;
            if (slideIndex >= slides.length) slideIndex = 0;
            if (slideIndex < 0) slideIndex = slides.length - 1;

            slides.forEach(slide => slide.classList.remove('active'));
            dots.forEach(dot => dot.classList.remove('active'));

            slides[slideIndex].classList.add('active');
            dots[slideIndex].classList.add('active');
        }

        function currentSlide(n) {
            showSlide(n);
        }

        function nextSlide() {
            showSlide(slideIndex + 1);
        }

        // Cambio automático cada 5 segundos
        setInterval(nextSlide, 5000);

        // Animación al hacer scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -100px 0px'
        };

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.animation = 'fadeInUp 1s ease-out';
                }
            });
        }, observerOptions);

        document.querySelectorAll('.benefit-card, .stat-card').forEach(card => {
            observer.observe(card);
        });
    </script>
</body>
</html>
