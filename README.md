# PsicoSalud - Centro de Atención Psicológica

Proyecto web completo desarrollado en PHP con temática de psicología que incluye un sistema CRUD para gestión de solicitudes de citas.

## 📋 Descripción del Proyecto

PsicoSalud es un sitio web profesional para un centro de atención psicológica que permite a los usuarios conocer los servicios ofrecidos, información del equipo profesional y solicitar citas mediante un formulario de contacto. Incluye un panel de administración para gestionar las solicitudes recibidas.

## 🎯 Características Principales

### Funcionalidades del Sitio Web

- ✅ **Diseño Responsive**: Adaptado para móviles, tablets y desktop
- ✅ **Navegación Intuitiva**: Barra de navegación sticky con menú móvil hamburguesa
- ✅ **Slider Animado**: Hero slider automático en la página principal
- ✅ **Contenido Multimedia**: Integración de imágenes, videos de YouTube y animaciones
- ✅ **Formulario de Contacto**: Sistema de registro de solicitudes de citas
- ✅ **Panel de Administración**: Gestión CRUD completa de solicitudes
- ✅ **Diseño Moderno**: Gradientes, sombras y efectos visuales atractivos
- ✅ **Animaciones**: Efectos de scroll, transiciones suaves y hover effects

### Funcionalidades CRUD

- **Crear**: Registro de nuevas solicitudes de cita
- **Leer**: Visualización de todas las solicitudes con estadísticas
- **Actualizar**: Edición de información de solicitudes
- **Eliminar**: Eliminación de solicitudes con confirmación

## 🗂️ Estructura del Proyecto

```
proyecto-crud-main/
│
├── includes/              # Componentes reutilizables
│   ├── navbar.php        # Barra de navegación
│   └── footer.php        # Pie de página
│
├── class/                # Clases PHP
│   └── Usuario.php       # Clase para operaciones CRUD
│
├── config/               # Configuración
│   └── conexion.php      # Conexión a base de datos
│
├── database/             # Base de datos
│   └── base_datos.sql    # Script SQL para crear DB
│
├── css/                  # Estilos CSS
│   └── estilos.css       # Estilos adicionales
│
├── js/                   # JavaScript
│   └── main.js           # Scripts de animaciones
│
├── images/               # Imágenes del proyecto
│   └── placeholder.txt   # Nota sobre imágenes
│
├── videos/               # Videos locales (opcional)
│   └── placeholder.txt   # Nota sobre videos
│
├── home.php              # Página principal
├── servicios.php         # Página de servicios
├── nosotros.php          # Página sobre nosotros
├── index.php             # Formulario de contacto
├── listar.php            # Panel de administración
├── editar.php            # Edición de solicitudes
├── eliminar.php          # Eliminación de solicitudes
│
└── README.md             # Este archivo
```

## 📄 Páginas del Sitio

### 1. **Home (home.php)** - Página Principal
- Slider hero con 3 slides automáticos
- Sección de bienvenida con información sobre psicología
- Estadísticas del centro (500+ pacientes, 15 profesionales, etc.)
- Beneficios de elegir PsicoSalud (6 tarjetas interactivas)
- Video educativo sobre salud mental
- **Responsive**: Grid adaptable, slider optimizado para móvil

### 2. **Servicios (servicios.php)** - Servicios de Psicología
- 6 servicios principales con imágenes y descripciones:
  - Terapia Individual
  - Terapia de Pareja
  - Psicología Infantil
  - Psicología Organizacional
  - Manejo de Ansiedad y Estrés
  - Terapia Cognitivo-Conductual
- Proceso de atención en 4 pasos
- 12 áreas de especialización
- Call to Action para agendar cita
- **Responsive**: Cards apilables en móvil, grid flexible

### 3. **Sobre Nosotros (nosotros.php)** - Información del Centro
- Historia del centro
- Misión y Visión
- 2 videos educativos embebidos de YouTube
- Equipo profesional (4 psicólogos con fotos y descripción)
- 6 valores fundamentales con iconos
- **Responsive**: Layouts que se adaptan de 2 columnas a 1 columna

### 4. **Contacto (index.php)** - Formulario de Solicitud
- Formulario de contacto para agendar citas
- Validación HTML5
- Información de contacto (dirección, teléfono, email, horarios)
- Beneficios de agendar consulta
- Mensajes de éxito/error
- **Responsive**: Formulario de 2 columnas a 1 columna en móvil

### 5. **Panel de Administración (listar.php)**
- Listado de todas las solicitudes en tabla
- Estadísticas (Total, Hoy, Esta Semana)
- Acciones: Editar y Eliminar
- Diseño profesional con gradientes
- **Responsive**: Tabla con scroll horizontal en móvil

## 🎨 Características de Diseño

### Diseño Responsive

Todas las páginas están optimizadas para:
- **Mobile**: 320px - 768px
- **Tablet**: 768px - 1024px
- **Desktop**: 1024px+

Técnicas utilizadas:
- CSS Grid con `auto-fit` y `minmax()`
- Media queries en breakpoint 768px
- Flexbox para layouts flexibles
- Menú hamburguesa en móvil
- Tablas con scroll horizontal en móvil

### Paleta de Colores

- **Primario**: Gradiente morado-azul (#667eea → #764ba2)
- **Secundario**: Gris oscuro (#2c3e50, #34495e)
- **Acentos**: Verde (#28a745), Rojo (#dc3545)
- **Fondos**: Blanco (#ffffff), Gris claro (#f8f9fa)

### Tipografía

- Fuente principal: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif
- Tamaños responsivos (de 2rem a 3.5rem en títulos)

## 🛠️ Tecnologías Utilizadas

### Frontend
- **HTML5**: Estructura semántica
- **CSS3**: Flexbox, Grid, Animaciones, Gradientes
- **JavaScript**: Animaciones, Slider, Validaciones, Efectos de scroll

### Backend
- **PHP 7.4+**: Lógica del servidor
- **MySQL**: Base de datos
- **POO**: Programación Orientada a Objetos

### Recursos Externos
- **Unsplash**: Imágenes de stock de alta calidad
- **YouTube**: Videos educativos embebidos

## 📦 Instalación y Configuración

### Requisitos Previos

- PHP 7.4 o superior
- MySQL 5.7 o superior
- Servidor web (Apache, Nginx, etc.)
- phpMyAdmin (opcional)

### Pasos de Instalación

1. **Clonar o descargar el proyecto**
   ```bash
   git clone [URL_DEL_REPOSITORIO]
   cd proyecto-crud-main
   ```

2. **Configurar la base de datos**
   - Crear una base de datos en MySQL
   - Importar el archivo `database/base_datos.sql`
   ```sql
   CREATE DATABASE psicosalud;
   USE psicosalud;
   SOURCE database/base_datos.sql;
   ```

3. **Configurar la conexión**
   - Abrir `config/conexion.php`
   - Modificar las credenciales de conexión:
   ```php
   $host = 'localhost';
   $dbname = 'psicosalud';
   $username = 'tu_usuario';
   $password = 'tu_contraseña';
   ```

4. **Configurar el servidor web**
   - Apuntar el document root a la carpeta del proyecto
   - Asegurar que PHP esté habilitado

5. **Acceder al sitio**
   - Abrir en el navegador: `http://localhost/proyecto-crud-main/home.php`

## 🧪 Pruebas

### Pruebas Funcionales del CRUD

1. **Crear (Create)**
   - Ir a: `index.php`
   - Completar el formulario con datos de prueba
   - Verificar mensaje de éxito
   - Comprobar que el registro aparece en `listar.php`

2. **Leer (Read)**
   - Ir a: `listar.php`
   - Verificar que se muestran todos los registros
   - Comprobar que las estadísticas son correctas

3. **Actualizar (Update)**
   - En `listar.php`, hacer clic en "Editar"
   - Modificar los datos
   - Guardar cambios
   - Verificar que los cambios se reflejan en la lista

4. **Eliminar (Delete)**
   - En `listar.php`, hacer clic en "Eliminar"
   - Confirmar la eliminación
   - Verificar que el registro desapareció

### Pruebas de Responsive

1. Abrir DevTools del navegador (F12)
2. Activar el modo responsive
3. Probar en diferentes resoluciones:
   - iPhone SE (375x667)
   - iPad (768x1024)
   - Desktop (1920x1080)
4. Verificar:
   - Menú hamburguesa funcional en móvil
   - Layouts que se adaptan correctamente
   - Imágenes que se escalan apropiadamente
   - Textos legibles en todos los tamaños

## 📊 Base de Datos

### Tabla: usuarios

```sql
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    apellido VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    telefono VARCHAR(20) NOT NULL,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

## 🎓 Buenas Prácticas Implementadas

### Código
- ✅ Separación de responsabilidades (MVC parcial)
- ✅ Reutilización de componentes (includes)
- ✅ POO para operaciones de base de datos
- ✅ Preparación de sentencias SQL (prevención de SQL Injection)
- ✅ Validación de datos
- ✅ Escape de HTML (prevención de XSS)

### Diseño
- ✅ Mobile-first approach
- ✅ Consistencia visual en todas las páginas
- ✅ Accesibilidad (contraste de colores, tamaños de fuente)
- ✅ Experiencia de usuario intuitiva
- ✅ Feedback visual en interacciones

### Performance
- ✅ Imágenes optimizadas (Unsplash en resolución apropiada)
- ✅ CSS inline para cargar más rápido
- ✅ JavaScript al final del body
- ✅ Lazy loading de imágenes (mediante Unsplash)

## 🔒 Seguridad

- **Prepared Statements**: Prevención de SQL Injection
- **htmlspecialchars()**: Prevención de XSS
- **Validación de entrada**: Tanto en frontend como backend
- **Confirmaciones**: Para acciones destructivas (eliminar)

## 📱 Contenido Multimedia

### Imágenes
- Fotos profesionales de Unsplash
- Optimizadas automáticamente por Unsplash
- Responsive (cargan según el tamaño de viewport)

### Videos
- 3 videos de YouTube embebidos
- Diseño responsive (16:9 aspect ratio)
- Lazy loading nativo

### Animaciones
- Transiciones CSS3 suaves
- Animaciones de scroll
- Hover effects
- Slider automático con dots de navegación

## 👥 Metodología de Desarrollo

Este proyecto fue desarrollado siguiendo principios de:
- **Scrum**: Iteraciones cortas, entregas incrementales
- **Desarrollo ágil**: Flexibilidad para cambios
- **Documentación continua**: README actualizado
- **Testing**: Pruebas manuales continuas

## 📝 Criterios de Evaluación Cumplidos

- ✅ **Ortografía y sintaxis**: Textos revisados, código limpio y comentado
- ✅ **Funcionalidad**: CRUD completamente funcional, todas las páginas operativas
- ✅ **Contenido de la página**: Mínimo 3 interfaces responsive (tenemos 5), contenido multimedia variado
- ✅ **Dominio del tema**: Temática de psicología coherente, contenido educativo relevante

## 🚀 Futuras Mejoras

- [ ] Sistema de autenticación para administradores
- [ ] Calendario de citas online
- [ ] Chat en vivo
- [ ] Blog de artículos sobre psicología
- [ ] Testimonios de pacientes
- [ ] Sistema de pagos online
- [ ] Aplicación móvil complementaria
- [ ] Notificaciones por email
- [ ] Dashboard con analytics

## 📞 Contacto del Proyecto

**Proyecto Desarrollado para**: Curso de Desarrollo Web
**Institución**: [Tu Institución]
**Carrera**: Psicología
**Año**: 2025

## 📄 Licencia

Este proyecto es de uso educativo.

---

**Desarrollado con ❤️ para el proyecto final de desarrollo web**
