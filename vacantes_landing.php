<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vacantes - Muebleideas</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="shortcut icon" href="../../assets/favicon.png" type="image/x-icon">
    <link rel="stylesheet" href="../../css/vacantes_landing.css">
   
</head>
<body>
    <header class="main-header">
        <nav class="navbar">
            <div class="logo">
                <img src="../../assets/img/logo-muebleideas.png" alt="Muebleideas Logo">
            </div>
            <div class="nav-links">
                <a href="#vacantes"><i class="fas fa-briefcase"></i> Vacantes</a>
                <a href="../../index.php"><i class="fas fa-home"></i> Inicio</a>
            </div>
        </nav>
    </header>

    <div class="hero-section">
        <div class="hero-content">
            <h1>Únete a Nuestro Equipo</h1>
            <p>En Muebleideas valoramos el talento y la pasión por el diseño de muebles arquitectónico. Encuentra aquí tu próxima oportunidad profesional.</p>
        </div>
    </div>

    <div class="main-container">
       
        <div class="contact-sidebar">
            <div class="contact-card" id="contacto">
                <div class="contact-header">
                    <h3><i class="fas fa-paper-plane" style="color: var(--primary-red); margin-right: 0.5rem;"></i>¿¿No encuentras una vacante que se ajuste a tu perfil?</h3>
                    <p>Déjanos tu información y nos pondremos en contacto contigo cuando surja una oportunidad ideal para ti..</p> 
                </div>
                
                <form id="contactForm" class="contact-form" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="nombre"><i class="fas fa-user"></i> Nombre Completo</label>
                        <input type="text" id="nombre" name="nombre" required placeholder="Tu nombre completo">
                    </div>

                    <div class="form-group">
                        <label for="tipo_documento"><i class="fas fa-id-card"></i> Tipo de Documento</label>
                        <select id="tipo_documento" name="tipo_documento" required>
                            <option value="">Seleccione tipo de documento</option>
                            <option value="CC">Cédula de Ciudadanía</option>
                            <option value="CE">Cédula de Extranjería</option>
                            <option value="PPT">Permiso por Protección Temporal</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="numero_documento"><i class="fas fa-passport"></i> Número de Documento</label>
                        <input type="text" id="numero_documento" name="numero_documento" required placeholder="Número de documento">
                    </div>

                    <div class="form-group">
                        <label for="edad"><i class="fas fa-birthday-cake"></i> Edad</label>
                        <input type="number" id="edad" name="edad" required min="18" max="100" placeholder="Tu edad">
                    </div>

                    <div class="form-group">
                        <label for="fecha_nacimiento"><i class="fas fa-calendar"></i> Fecha de Nacimiento</label>
                        <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" required>
                    </div>

                    <div class="form-group">
                        <label for="ultimo_estudio"><i class="fas fa-graduation-cap"></i> Último Estudio Finalizado</label>
                        <select id="ultimo_estudio" name="ultimo_estudio" required>
                            <option value="">Seleccione nivel de estudio</option>
                            <option value="Bachiller">Bachiller</option>
                            <option value="Técnico">Técnico</option>
                            <option value="Tecnólogo">Tecnólogo</option>
                            <option value="Profesional">Profesional</option>
                            <option value="Postgrado">Postgrado</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="ciudad_residencia"><i class="fas fa-map-marker-alt"></i> Ciudad de Residencia</label>
                        <input type="text" id="ciudad_residencia" name="ciudad_residencia" required placeholder="Tu ciudad de residencia">
                    </div>
                    
                    <div class="form-group">
                        <label for="email"><i class="fas fa-envelope"></i> Email</label>
                        <input type="email" id="email" name="email" required placeholder="tu@email.com">
                    </div>
                    
                    <div class="form-group">
                        <label for="telefono"><i class="fas fa-phone"></i> Teléfono</label>
                        <input type="tel" id="telefono" name="telefono" required placeholder="3001234567" pattern="[0-9]{10}" title="Por favor ingrese un número de teléfono válido de 10 dígitos">
                    </div>
                    
                    <div class="form-group">
                        <label for="area_interes"><i class="fas fa-briefcase"></i> Área de Interés</label>
                        <select id="area_interes" name="area_interes" required>
                            <option value="">Selecciona un área</option>
                            <option value="Mantenimiento">Mantenimiento</option>
                            <option value="Pintura">Pulida y Pintura</option>
                            <option value="Ensamble">Ensamble</option>
                            <option value="Almacen">Almacen</option>
                            <option value="Empaque">Empaque</option>
                            <option value="Maquinas">Maquinas</option>
                            <option value="Enchape">Enchape</option>
                            <option value="Cerrajeria">Cerrajeria</option>
                            <option value="Instalacion">Instalacion</option>
                            <option value="administraticion">Administracion</option>
                            <option value="Diseño">Diseño</option>
                            <option value="SST">SST</option>
                            <option value="Gestion">Gestion Humana</option>
                            <option value="otra">Otra</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="cv"><i class="fas fa-file-pdf"></i> CV (PDF)</label>
                        <input type="file" id="cv" name="cv" accept=".pdf" required>
                    </div>
                    
                    <button type="submit" class="submit-btn">
                        <i class="fas fa-paper-plane"></i> Enviar Solicitud
                    </button>
                </form>
            </div>
        </div>
    
        <div class="vacantes-section">
    <h1 style="display: flex; justify-content: center;">
    ¿Por qué trabajar con nosotros?
    </h1>
    <strong><p>Somos una compañía rentable que diseña ambientes modernos, innovadores y funcionales para espacios corporativos, comerciales y residenciales.
        Generamos valor para nuestros empleados y clientes, a quienes reconocemos como nuestros activos más valiosos.</p></strong>
            <div class="section-header" id="header-ext">
                <h2>Vacantes Externas</h2>
                <p>Si aún no formas parte de nuestro equipo, descubre las oportunidades laborales disponibles para ti.</p>
            </div>
            <div id="vacantes" class="vacantes-grid">
            </div>
             

            <!-- Mensaje cuando no hay vacantes -->
            <div id="no-vacantes" class="no-vacantes" style="display: none;">
                <i class="fas fa-search" style="font-size: 3rem; color: var(--gray-400); margin-bottom: 1rem;"></i>
                <h3>No hay vacantes disponibles</h3>
                <p>No hay vacantes disponibles en este momento. Vuelve pronto para ver nuevas oportunidades o déjanos tu información en el formulario.</p>
            </div>

            <div id="vacantes-grid" class="vacantes-ext">
                <!-- Aquí se cargarán las vacantes dinámicamente -->
            </div>



    <!--esto era de las vacantes internas pero se quito -->
    <!--
<div class="section-header" id="header_int">

     <h2>Vacantes internas</h2>
        <p>Si ya formas parte de nuestro equipo, explora las oportunidades internas que tenemos para ti.</p>
    </div>
    <div class="vacantes-int vacantes-ext" id="vacantes-int">

    </div>
-->
    </div>
    </div>

    <!-- imagenes-->
    <div id="imageModal" class="modal">
        <span class="modal-close">&times;</span>
        <img class="modal-content" id="modalImage">
    </div>

    <footer class="main-footer">
        <div class="footer-content">
            <div class="footer-section">
                <img src="../../assets/img/logo-muebleideas.png" alt="Muebleideas Logo" class="footer-logo">
                <p>Creando oportunidades y diseñando futuros profesionales en el mundo del mobiliario.</p>
            </div>
            <div class="footer-section">
                <h3>Contacto</h3>
                <p><i class="fas fa-envelope"></i> recursoshumanos@muebleideas.com</p>
                <p><i class="fas fa-phone"></i> (311) 763 2969</p>
                <p><i class="fas fa-map-marker-alt"></i> Medellín, Colombia</p>
            </div>
            <div class="footer-section">
                <h3>Síguenos</h3>
                <div class="social-links">
                    <a href="https://www.instagram.com/muebleideas_/" aria-label="Facebook"><i class="fab fa-facebook"></i></a>
                    <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
    
        </div>
        <div class="footer-bottom">
            <p>&copy; 2025 Muebleideas. Todos los derechos reservados.</p>
        </div>



    </footer>
    <script src="../../js/vacantes_landing.js"></script>
    <script>
        // Modal functionality
        const modal = document.getElementById('imageModal');
        const modalImg = document.getElementById('modalImage');
        const closeModal = document.querySelector('.modal-close');

        // Add click event to all job images
        document.addEventListener('click', function(e) {
            if (e.target.matches('.vacante-imagen img')) {
                modal.style.display = 'flex';
                modalImg.src = e.target.src;
            }
        });

        // Close modal
        closeModal.addEventListener('click', function() {
            modal.style.display = 'none';
        });

        // Close modal when clicking outside
        modal.addEventListener('click', function(e) {
            if (e.target === modal) {
                modal.style.display = 'none';
            }
        });

        // Form submission
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Show success message
            const submitBtn = this.querySelector('.submit-btn');
            const originalText = submitBtn.innerHTML;
            
            submitBtn.innerHTML = '<i class="fas fa-check"></i> ¡Enviado!';
            submitBtn.style.background = 'linear-gradient(135deg, #10b981 25%, #059669 100%)';
            
            setTimeout(() => {
                submitBtn.innerHTML = originalText;
                submitBtn.style.background = 'linear-gradient(135deg, var(--primary-red) 0%, var(--wine-red) 100%)';
                this.reset();
            }, 3000);
        });

        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Add loading animation to job cards
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.vacante-card');
            cards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(30px)';
                
                setTimeout(() => {
                    card.style.transition = 'all 0.6s ease';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 150);
            });
        });
    </script>
    <a href="https://wa.me/573117632969" target="_blank" 
    style="position:fixed; 
    bottom:20px; right:20px; z-index:100;">
    <img src="/muebleideas/client/assets/public/uploads/QR/Contactanos.png" 
                        alt="WhatsApp" 
                        style="width:200px; 
                        height:100px;">
</a>
</body>
</html>