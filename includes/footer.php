<footer class="footer">
    <div class="footer-container">
        <div class="footer-section">
            <h3>🧠 PsicoSalud</h3>
            <p>Centro de atención psicológica dedicado a tu bienestar emocional y mental.</p>
        </div>

        <div class="footer-section">
            <h4>Enlaces Rápidos</h4>
            <ul>
                <li><a href="home.php">Inicio</a></li>
                <li><a href="servicios.php">Servicios</a></li>
                <li><a href="nosotros.php">Sobre Nosotros</a></li>
                <li><a href="index.php">Contacto</a></li>
            </ul>
        </div>

        <div class="footer-section">
            <h4>Contacto</h4>
            <ul>
                <li>📧 info@psicosalud.com</li>
                <li>📞 +57 300 123 4567</li>
                <li>📍 Calle 123 #45-67, Bogotá</li>
            </ul>
        </div>

        <div class="footer-section">
            <h4>Síguenos</h4>
            <div class="social-links">
                <a href="#" title="Facebook">📘</a>
                <a href="#" title="Instagram">📷</a>
                <a href="#" title="Twitter">🐦</a>
                <a href="#" title="LinkedIn">💼</a>
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <p>&copy; <?php echo date('Y'); ?> PsicoSalud - Todos los derechos reservados</p>
    </div>
</footer>

<style>
    .footer {
        background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
        color: white;
        padding: 3rem 2rem 1rem;
        margin-top: auto;
    }

    .footer-container {
        max-width: 1200px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 2rem;
        margin-bottom: 2rem;
    }

    .footer-section h3,
    .footer-section h4 {
        margin-bottom: 1rem;
        color: #fff;
    }

    .footer-section ul {
        list-style: none;
        padding: 0;
    }

    .footer-section ul li {
        margin-bottom: 0.5rem;
    }

    .footer-section a {
        color: #ecf0f1;
        text-decoration: none;
        transition: color 0.3s;
    }

    .footer-section a:hover {
        color: #667eea;
    }

    .social-links {
        display: flex;
        gap: 1rem;
        font-size: 1.5rem;
    }

    .social-links a {
        transition: transform 0.3s;
    }

    .social-links a:hover {
        transform: scale(1.2);
    }

    .footer-bottom {
        text-align: center;
        padding-top: 2rem;
        border-top: 1px solid rgba(255,255,255,0.1);
        color: #bdc3c7;
    }

    @media (max-width: 768px) {
        .footer-container {
            grid-template-columns: 1fr;
            text-align: center;
        }

        .social-links {
            justify-content: center;
        }
    }
</style>
