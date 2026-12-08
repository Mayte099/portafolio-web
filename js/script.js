// Espera a que todo el HTML cargue antes de buscar elementos del menú
document.addEventListener('DOMContentLoaded', () => {
    const hamburguesa = document.getElementById('btn-hambur');
    const navmenu = document.querySelector('.navmenu');
    const navLinks = document.querySelectorAll('.navmenu a');

    // Solo ejecuta la lógica si existen el botón hamburguesa y el menú en la página
    if (hamburguesa && navmenu) {
        // Abre o cierra el menú al hacer clic en el botón hamburguesa
        hamburguesa.addEventListener('click', () => {
            hamburguesa.classList.toggle('active');
            navmenu.classList.toggle('active');
        });

        // Cierra el menú automáticamente al hacer clic en cualquiera de sus enlaces
        navLinks.forEach(link => {
            link.addEventListener('click', () => {
                hamburguesa.classList.remove('active');
                navmenu.classList.remove('active');
            });
        });

        // Cierra el menú si se hace clic fuera del botón y fuera del menú
        document.addEventListener('click', (e) => {
            if (!hamburguesa.contains(e.target) && !navmenu.contains(e.target)) {
                hamburguesa.classList.remove('active');
                navmenu.classList.remove('active');
            }
        });
    }
});

// Animación de aparición de habilidades al hacer scroll
document.addEventListener("DOMContentLoaded", () => {
    const seccionHabilidades = document.querySelector("#habilidades");
    const tarjetasHabilidades = document.querySelectorAll(".habilidades-card");

    // Si la página actual no tiene la sección #habilidades, termina aquí
    if (!seccionHabilidades) return;

    const verificarScroll = () => {
        // Obtiene la posición actual de la sección respecto a la ventana del navegador
        const posicionSeccion = seccionHabilidades.getBoundingClientRect();
        const alturaPantalla = window.innerHeight;

        // Si la sección está dentro del área visible de la pantalla, activa la animación
        if (posicionSeccion.top < alturaPantalla - 100 && posicionSeccion.bottom >= 0) {
            tarjetasHabilidades.forEach(card => {
                if (!card.classList.contains("animar")) {
                    card.classList.add("animar");
                }
            });
        } else {
            // Al salir de la sección, quita la clase para que pueda animarse de nuevo al regresar
            tarjetasHabilidades.forEach(card => {
                card.classList.remove("animar");
            });
        }
    };

    // Revisa la posición cada vez que el usuario hace scroll y también al cargar
    window.addEventListener("scroll", verificarScroll);
    verificarScroll();
});

// Limpieza automática del formulario de contacto
document.addEventListener("DOMContentLoaded", () => {
    const formulario = document.querySelector(".contacto-form");

    if (formulario) {
        formulario.addEventListener("submit", () => {
            // Espera medio segundo para que el envío salga y luego limpia los campos
            setTimeout(() => {
                formulario.reset();
            }, 500);
        });
    }
});

// Protección de descarga de archivos y CV si no hay sesión activa en PHP
document.addEventListener("click", (e) => {
    // Detecta si el clic ocurrió en un botón de descarga o en el CV (o dentro de ellos)
    const protegido = e.target.closest(".card-btn-descargar, .btn-cv-protegido");
    if (!protegido) return;

    // Comprueba si PHP dibujó el botón ".btn-cerrar" (señal de que hay sesión iniciada)
    const haySesionActivaPHP = document.querySelector(".btn-cerrar") !== null;

    if (!haySesionActivaPHP) {
        // Evita que se abra o descargue el archivo y detiene otros eventos
        e.preventDefault();
        e.stopPropagation();
        e.stopImmediatePropagation();

        // Muestra el modal de advertencia o redirige a login.php si no existe el modal
        const modalAdv = document.getElementById("modalAdvertencia");
        if (modalAdv) {
            modalAdv.classList.add("mostrar");
        } else {
            window.location.href = "login.php";
        }
    }
}, true); // "true" hace que se ejecute en fase de captura antes que otros clics

// Controles de la ventana modal de advertencia
document.addEventListener("DOMContentLoaded", () => {
    const modalAdv = document.getElementById("modalAdvertencia");
    const btnIrLogin = document.getElementById("btnIrLogin");
    const btnCerrarModal = document.getElementById("btnCerrarModal");

    // Botón para ir a iniciar sesión
    if (btnIrLogin) {
        btnIrLogin.addEventListener("click", () => {
            window.location.href = "login.php";
        });
    }

    // Botón para cerrar el modal
    if (btnCerrarModal) {
        btnCerrarModal.addEventListener("click", () => {
            if (modalAdv) modalAdv.classList.remove("mostrar");
        });
    }

    // Cierra el modal si se hace clic en el fondo oscuro fuera de la caja
    window.addEventListener("click", (e) => {
        if (modalAdv && e.target === modalAdv) {
            modalAdv.classList.remove("mostrar");
        }
    });
});

// Intento de cerrar sesión en el servidor al salir de la pestaña/página sin navegación interna
document.addEventListener("DOMContentLoaded", () => {
    // Solo aplica si el usuario tiene sesión activa (existe .btn-cerrar)
    if (document.querySelector(".btn-cerrar") === null) return;

    // Limpia la marca de navegación interna al cargar la página
    try { sessionStorage.removeItem("navInterna"); } catch (err) {}

    // Marca que el usuario está navegando dentro del sitio o recargando
    const marcarNavegacion = () => {
        try { sessionStorage.setItem("navInterna", "1"); } catch (err) {}
    };

    // Detecta clics en enlaces normales (ignora pestañas nuevas, anclas "#" y enlaces vacíos)
    document.addEventListener("click", (e) => {
        const enlace = e.target.closest("a");
        if (!enlace) return;
        const href = enlace.getAttribute("href") || "";
        if (enlace.target === "_blank" || href.startsWith("#") || href === "") return;
        marcarNavegacion();
    }, true);

    // Marca navegación al enviar formularios
    document.addEventListener("submit", marcarNavegacion, true);

    // Marca navegación al recargar con F5 o Ctrl/Cmd + R
    document.addEventListener("keydown", (e) => {
        if (e.key === "F5" || ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === "r")) {
            marcarNavegacion();
        }
    });

    // Al ocultar/cerrar la página, si no fue navegación interna, llama a destruirsesion.php
    window.addEventListener("pagehide", (e) => {
        if (e.persisted) return; // Ignora si la página quedó en caché (bfcache)
        let interna = null;
        try { interna = sessionStorage.getItem("navInterna"); } catch (err) {}
        if (!interna) {
            navigator.sendBeacon("destruirsesion.php");
        }
    });
});