<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

$esAdmin = isset($_SESSION['usuario_id']) && (int)($_SESSION['id_rol'] ?? 2) === 1;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portafolio Web de Mayte</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="https://code.iconify.design/iconify-icon/2.1.0/iconify-icon.min.js"></script>
</head>
<body>
    
    <!-- CAPA DE EMOJIS FLOTANTES (CONEJITOS Y ZANAHORIAS) -->
    <div class="fondo-animado">
        <div class="elemento e1">🐰</div>
        <div class="elemento zanahoria e2">🥕</div>
        <div class="elemento e3">🐇</div>
        <div class="elemento zanahoria e4">🥕</div>
        <div class="elemento e5">🐰</div>
        <div class="elemento zanahoria e6">🥕</div>
        <div class="elemento e7">🐇</div>
        <div class="elemento zanahoria e8">🥕</div>
        <div class="elemento e9">🐰</div>
    </div>

   <header class="navbar">
        <a href="index.php" class="logo">GM<span>Mayte</span></a> 

        <ul class="navmenu" id="nav-menu">
            <li><a href="#inicio">Inicio</a></li>
            <li><a href="#sobremi">Sobre mí</a></li>
            <li><a href="#actividades">Proyectos</a></li>
            <li><a href="#habilidades">Habilidades</a></li>
            <li><a href="#contacto">Contacto</a></li>
            <!-- VERIFICACIÓN DINÁMICA DE SESIÓN -->
            <?php if (isset($_SESSION['usuario_id'])): ?>
                <?php if ($esAdmin): ?>
                    <li><a href="admin.php" class="btn-nav-panel">Panel</a></li>
                <?php endif; ?>
                <li class="nav-usuario-activo">
                    <span class="saludo-usuario">Hola, <?= htmlspecialchars($_SESSION['nombre_usuario'] ?? '', ENT_QUOTES, 'UTF-8'); ?> ✨</span>
                </li>
                <li><a href="destruirsesion.php" class="btn-nav-auth btn-cerrar">Cerrar sesión</a></li>
            <?php else: ?>
                <li><a href="login.php" class="btn-nav-auth">Iniciar Sesión / Registrarse</a></li>
            <?php endif; ?>
        </ul>

        <button class="hamburguesa" id="btn-hambur"></button>
    </header>

    <section id="inicio" class="inicio">
       <div class="inicio-contenido">
        <p class="inicio-etiqueta">Portafolio personal</p>
        <h1>Hola, Soy <span>Mayte</span></h1>
        <p class="inicio-texto">Soy estudiante de ingeniería en Tecnología de la información e innovación digital y me interesan las bases de datos, el desarrollo de aplicaciones webs y el diseño de páginas webs, en este espacio comparto mis proyectos, actividades y todo lo que voy aprendiendo en el camino</p>
      <div class="contenedor-acciones-inicio">
    <a href="actividades/Curriculum CV.pdf" target="_blank" class="btn-info btn-cv-protegido">CV</a>
    
    <div class="inicio-redes">
        <a href="https://www.facebook.com/mayte.gaxiola.75/" target="_blank" rel="noopener noreferrer"><iconify-icon icon="mdi:facebook"></iconify-icon></a>   
        <a href="https://www.tiktok.com/@wolverinagax?lang=es" target="_blank" rel="noopener noreferrer"><iconify-icon icon="ri:tiktok-fill"></iconify-icon></a> 
        <a href="https://www.instagram.com/gmayyms/" target="_blank" rel="noopener noreferrer"><iconify-icon icon="ri:instagram-fill"></iconify-icon></a>  
    </div>
        </div>
       </div>

       <div class="inicio-foto">
        <img src="imagenes/WhatsApp Image 2026-10-23 at 8.22.44 AM.jpeg" alt="">
       </div>
    </section>

    <section id="sobremi" class="sobremi">
        <div class="sobremi-contenedor">
            <div class="sobremi-titulo-box">
                <h2>Sobre <span>mí</span> </h2>
                <p class="sobremi-subtitulo">Un vistazo a mi mundo y mis metas</p>
            </div>
            
            <!-- Tarjeta principal -->
            <div class="card-sobremi">
                <p>
                    ¡Hola! Tengo 19 años y actualmente curso el <strong>cuarto cuatrimestre</strong> de la carrera de 
                    <strong>Ingeniería en Tecnologías de la Información e Innovación Digital</strong>. 
                    Me apasiona el desarrollo web, el manejo de bases de datos y la creación de interfaces estéticas. 
                    Mi gran meta es prepararme para trabajar como desarrolladora de software y seguir construyendo proyectos geniales. 
                </p>
            </div>

            <!-- Mini tarjetas de intereses / tecnologías -->
            <div class="sobremi-grid-mini">
                <div class="mini-card">
                    <span class="mini-icono"></span>
                    <h3>Bases de Datos</h3>
                    <p>Me interesa organizar, estructurar y consultar información de forma eficiente.</p>
                </div>

                <div class="mini-card">
                    <span class="mini-icono"></span>
                    <h3>Desarrollo Web</h3>
                    <p>Creando sitios funcionales y responsivos con HTML, CSS y JavaScript.</p>
                </div>

                <div class="mini-card">
                    <span class="mini-icono"></span>
                    <h3>Diseño UI / Estética</h3>
                    <p>Amante de los estilos limpios, coloridos y con un toque pastel.</p>
                </div>
            </div>
        </div>
    </section>
  <section id="actividades" class="actividades">
        <div class="actividades-contenedor">
            <div class="actividades-titulo-box">
                <h2>Mis <span>Actividades</span> y Proyectos </h2>
                <p class="actividades-subtitulo">Trabajos destacados de la carrera</p>
            </div>

            <!-- Cuadrícula de 4 tarjetas -->
            <div class="actividades-grid">
                
                <!-- Tarjeta 1: Bases de Datos -->
                <div class="card-actividad">
                    <div class="card-inner">
                        <div class="card-front">
                            <img src="imagenes/base de datos.jpg" alt="Bases de Datos">
                            <h3>Bases de Datos</h3>
                        </div>
                        <div class="card-back">
                            <h3>Bases de Datos</h3>
                            <p>Estructuración de tablas relacionales en SQL Server para PennyRudder, aplicando consultas avanzadas, vistas e integridad referencial.</p>
                            <a href="actividades/Reporte_unidad4_equipopennyrudder (1).pdf" download="base de datos" target="_blank" class="card-btn-descargar">Descargar PDF 📥</a>
                        </div>
                    </div>
                </div>

                <!-- Tarjeta 2: Programación Orientada a Objetos -->
                <div class="card-actividad">
                    <div class="card-inner">
                        <div class="card-front">
                            <img src="imagenes/poo.webp" alt="Prog. Orientada a Objetos">
                            <h3>Prog. Orientada a Objetos</h3>
                        </div>
                        <div class="card-back">
                            <h3>Prog. Orientada a Objetos</h3>
                            <p>Desarrollo de PennyRudder en Java y Java Swing, aplicando clases, métodos, encapsulamiento y el patrón MVC para la gestión de usuarios, finanzas, metas y reportes en PDF.</p>
                            <a href="actividades/Reporte_unidad4_equipopennyrudder (1).pdf" download="poo" target="_blank" class="card-btn-descargar btn-preguntar-ruta">Descargar PDF 📥</a>
                        </div>
                    </div>
                </div>

                <!-- Tarjeta 3: Proyecto Integrador -->
                <div class="card-actividad">
                    <div class="card-inner">
                        <div class="card-front">
                            <img src="imagenes/proyecto integrador.jpg" alt="Proyecto Integrador">
                            <h3>Proyecto Integrador</h3>
                        </div>
                        <div class="card-back">
                            <h3>Proyecto Integrador</h3>
                            <p>Creación de PennyRudder: sistema integral de finanzas personales que une bases de datos, lógica en Java y control de módulos.</p>
                            <a href="actividades/EP2. Portafolio de cierre del proyecto (1) (1).pdf" download="proyecto_integrador" target="_blank" class="card-btn-descargar">Descargar PDF 📥</a>
                        </div>
                    </div>
                </div>

                <!-- Tarjeta 4: Sistemas Operativos -->
                <div class="card-actividad">
                    <div class="card-inner">
                        <div class="card-front">
                            <img src="imagenes/so.webp" alt="Sistemas Operativos">
                            <h3>Sistemas Operativos</h3>
                        </div>
                        <div class="card-back">
                            <h3>Sistemas Operativos</h3>
                            <p>Configuración del Subsistema de Windows para Linux (WSL2 con Ubuntu) y administración de procesos y entornos.</p>
                            <a href="actividades/practicawsllucina (1).pdf" download="practicawsllucina" target="_blank" class="card-btn-descargar">Descargar PDF 📥</a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>


<section id="habilidades" class="habilidades">
    <div class="habilidades-contenedor">
        <div class="habilidades-titulo-box">
            <h2>Mis <span>Habilidades</span></h2>
            <p class="habilidades-subtitulo">Tecnologías y herramientas que domino en mi formación</p>
        </div>

        <div class="habilidades-grid-3">
            
            <!-- Tarjeta 1: Desarrollo Web -->
            <div class="habilidades-card">
                <h3>Desarrollo Web</h3>
                
                <div class="barra-skill">
                    <div class="info-skill">
                        <span>HTML</span>
                        <span>60%</span>
                    </div>
                    <div class="progreso-linea">
                        <div class="progreso-nivel" style="--ancho-final: 60%;"></div>
                    </div>
                </div>

                <div class="barra-skill">
                    <div class="info-skill">
                        <span>CSS</span>
                        <span>70%</span>
                    </div>
                    <div class="progreso-linea">
                        <div class="progreso-nivel" style="--ancho-final: 70%;"></div>
                    </div>
                </div>

                <div class="barra-skill">
                    <div class="info-skill">
                        <span>JavaScript</span>
                        <span>50%</span>
                    </div>
                    <div class="progreso-linea">
                        <div class="progreso-nivel" style="--ancho-final: 50%;"></div>
                    </div>
                </div>
            </div>

            <!-- Tarjeta 2: Bases de Datos -->
            <div class="habilidades-card">
                <h3>Bases de Datos</h3>
                
                <div class="barra-skill">
                    <div class="info-skill">
                        <span>SQL Server</span>
                        <span>78%</span>
                    </div>
                    <div class="progreso-linea">
                        <div class="progreso-nivel" style="--ancho-final: 78%;"></div>
                    </div>
                </div>

                <div class="barra-skill">
                    <div class="info-skill">
                        <span>Modelado Relacional</span>
                        <span>60%</span>
                    </div>
                    <div class="progreso-linea">
                        <div class="progreso-nivel" style="--ancho-final: 60%;"></div>
                    </div>
                </div>

                <div class="barra-skill">
                    <div class="info-skill">
                        <span>Consultas Avanzadas & Vistas</span>
                        <span>85%</span>
                    </div>
                    <div class="progreso-linea">
                        <div class="progreso-nivel" style="--ancho-final: 85%;"></div>
                    </div>
                </div>
            </div>

            <!-- Tarjeta 3: Habilidades Blandas (Con iconos acordes y animación de entrada) -->
            <div class="habilidades-card">
                <h3>Habilidades Blandas</h3>
                
                <ul class="lista-blandas">
                    <li>
                        <div class="icono-blanda">
                            <iconify-icon icon="lucide:users"></iconify-icon>
                        </div>
                        <div>
                            <strong>Trabajo en equipo</strong>
                            <p>Colaboración estrecha en proyectos universitarios.</p>
                        </div>
                    </li>
                    <li>
                        <div class="icono-blanda">
                            <iconify-icon icon="lucide:lightbulb"></iconify-icon>
                        </div>
                        <div>
                            <strong>Resolución de problemas</strong>
                            <p>Enfoque analítico para depurar y optimizar código.</p>
                        </div>
                    </li>
                    <li>
                        <div class="icono-blanda">
                            <iconify-icon icon="lucide:refresh-cw"></iconify-icon>
                        </div>
                        <div>
                            <strong>Adaptabilidad</strong>
                            <p>Facilidad para aprender nuevas tecnologías.</p>
                        </div>
                    </li>
                    <li>
                        <div class="icono-blanda">
                            <iconify-icon icon="lucide:clock"></iconify-icon>
                        </div>
                        <div>
                            <strong>Gestión del tiempo</strong>
                            <p>Organización eficiente de tareas y entregas.</p>
                        </div>
                    </li>
                </ul>
            </div>

        </div>
    </div>
</section>


   <section id="contacto" class="contacto">
    <div class="contacto-contenedor">
        <div class="contacto-titulo-box">
            <h2>Contáctame <span></span></h2>
            <p class="contacto-subtitulo">¿Tienes un proyecto en mente o quieres saludar? ¡Escríbeme!</p>
        </div>

        <div class="contacto-grid">
            <!-- Columna 1: Información y Redes Sociales -->
            <div class="contacto-info">
                <h3>Ubicación</h3>
                
                <div class="info-item">
                    <div class="info-icono">
                        <iconify-icon icon="lucide:map-pin"></iconify-icon>
                    </div>
                    <p>Venustiano Carranza #26, Angostura, Sinaloa, México</p>
                </div>

                <div class="info-item">
                    <div class="info-icono">
                        <iconify-icon icon="lucide:mail"></iconify-icon>
                    </div>
                    <p>gaxiolaalondramayte7@gmail.com</p>
                </div>

                <div class="info-item">
                    <div class="info-icono">
                        <iconify-icon icon="lucide:phone"></iconify-icon>
                    </div>
                    <p>+52 (667) 691 7565</p>
                </div>

                <!-- Redes Sociales -->
                <div class="redes-sociales">
                    <a href="https://www.facebook.com/mayte.gaxiola.75/" target="_blank" rel="noopener noreferrer">
                        <iconify-icon icon="mdi:facebook"></iconify-icon>
                    </a>   
                    <a href="https://www.tiktok.com/@wolverinagax?lang=es" target="_blank" rel="noopener noreferrer">
                        <iconify-icon icon="ri:tiktok-fill"></iconify-icon>
                    </a> 
                    <a href="https://www.instagram.com/gmayyms/" target="_blank" rel="noopener noreferrer">
                        <iconify-icon icon="ri:instagram-fill"></iconify-icon>
                    </a>  
                </div>
            </div>

            <!-- Columna 2: Formulario conectado a tu Formspree -->
            <form class="contacto-form" action="https://formspree.io/f/moeebgre" method="POST">

                <div class="form-grupo">
                    <label for="nombre">Nombre</label>
                    <input type="text" id="nombre" name="nombre" placeholder="Tu nombre..." required>
                </div>

                <div class="form-grupo">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="tucorreo@email.com" required>
                </div>

                <div class="form-grupo">
                    <label for="asunto">Asunto</label>
                    <input type="text" id="asunto" name="asunto" placeholder="¿De qué trata tu mensaje?" required>
                </div>

                <div class="form-grupo">
                    <label for="mensaje">Mensaje</label>
                    <textarea id="mensaje" name="mensaje" rows="4" placeholder="Escribe tu mensaje aquí..." required></textarea>
                </div>

                <button type="submit" class="btn-enviar">Enviar</button>
            </form>
        </div>
    </div>
</section>
    <footer class="footer">
    <div class="footer-contenedor">
        
        <!-- Sección 1: Redes Sociales -->
        <div class="footer-columna footer-redes">
            <div class="footer-iconos-redes">
                <a href="https://www.facebook.com/mayte.gaxiola.75/" target="_blank" rel="noopener noreferrer">
                    <iconify-icon icon="mdi:facebook"></iconify-icon>
                </a>   
                <a href="https://www.tiktok.com/@wolverinagax?lang=es" target="_blank" rel="noopener noreferrer">
                    <iconify-icon icon="ri:tiktok-fill"></iconify-icon>
                </a> 
                <a href="https://www.instagram.com/gmayyms/" target="_blank" rel="noopener noreferrer">
                    <iconify-icon icon="ri:instagram-fill"></iconify-icon>
                </a>  
            </div>
        </div>

        <!-- Sección 2: Hecho por, Copyright y Año -->
        <div class="footer-columna footer-centro">
            <p class="footer-hecho">Hecho por Alondra Mayte</p>
            <p class="footer-copy">&copy; 2026 - Todos los derechos reservados</p>
        </div>

    
       <!-- Sección 3: Mini Mapa / Ubicación -->
        <div class="footer-columna footer-mapa">
            <h3>Ubicación</h3>
            <p>Venustiano Carranza #26, La Reforma, Angostura, Sinaloa</p>
            
            <!-- Mini mapa incrustado exacto de La Reforma, Angostura -->
            <div class="contenedor-mapa-mini">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3618.3562308182!2d-108.0463!3d25.3421!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x86bd7a048c9be735%3A0xfc41d325dd946765!2sVenustiano%20Carranza%2026%2C%2081680%20La%20Reforma%2C%20Sin.!5e0!3m2!1ses!2smx!4v1710000000000!5m2!1ses!2smx" 
                    width="100%" 
                    height="120" 
                    style="border:0; border-radius: 12px;" 
                    allowfullscreen="" 
                    loading="lazy" 
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
            
            <a href="https://maps.app.goo.gl/tziUzYtfEVe2jKnRA" target="_blank" class="link-mapa" style="margin-top: 8px; display: inline-block;">
                Ver en Google Maps
            </a>
        </div>

    </div>
</footer>

<!-- VENTANA FLOTANTE BONITA DE ADVERTENCIA -->
<div id="modalAdvertencia" class="modal-advertencia-overlay">
    <div class="modal-advertencia-contenido">
        <div class="icono-advertencia"></div>
        <h3>¡Acceso Restringido!</h3>
        <p>Debes iniciar sesión o registrarte para poder descargar este archivo y ver mis proyectos detallados.</p>
        <div class="modal-advertencia-botones">
            <button id="btnIrLogin" class="btn-modal-login">Iniciar Sesión</button>
            <button id="btnCerrarModal" class="btn-modal-cerrar">Cancelar</button>
        </div>
    </div>
</div>
            <script src="js/script.js"></script>
</body>
</html>