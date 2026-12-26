<!-- <link rel="stylesheet" href="/public/css/output.css"> -->
<!doctype html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0b0c0b">

    <title>Estilistas Asia | Estilo, cuidado y personalidad</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- <link rel="stylesheet" href="public/css/output.css"> -->
    <link rel="stylesheet" href="/public/css/output.css">

    <script src="/node_modules/lucide/dist/umd/lucide.js"></script>

    <script src="/views/modals/modal_error.js"></script>
    <script src="/views/modals/modal_success.js"></script>
    <script src="/views/modals/modal_confirmation.js"></script>
    <script src="/views/modals/modal_session_expired.js"></script>
</head>

<body class="m-0 bg-[#0b0c0b] text-[#f5f1e9] font-['DM_Sans'] transition-colors duration-300 light:bg-[#f5ead8] light:text-[#211b12]">

    <!-- HEADER -->
    <header class="relative z-30 h-28.5 border-b border-[#d9ad62]/15 bg-[#111312] light:bg-[#f5ead8] light:border-[#a97526]/30">

        <div class="mx-auto grid h-full max-w-362.5
                    grid-cols-[1fr_auto]
                    items-center gap-4 px-[5%]
                    md:grid-cols-[240px_5fr]">

            <!-- LOGOTIPO -->
            <a href="#inicio" aria-label="Estilistas Asia" class="w-fit text-[#d9ad62] no-underline">

                <span class="flex items-center justify-center gap-3 text-[10px] tracking-[5px]">
                    <i data-lucide="scissors" class="h-6.25 w-6.25"></i>
                    <span>ESTILISTAS</span>
                </span>

                <span class="block font-['Cormorant_Garamond'] text-[57px] font-medium leading-none tracking-[13px]">
                    ASIA
                </span>

            </a>

            <!-- BOTÓN MENÚ MÓVIL -->
            <!-- <button
                id="menuButton"
                aria-label="Abrir menú"
                aria-expanded="false"
                class="grid place-items-center border-0 bg-transparent text-[#e6bd72] md:hidden">

                <i data-lucide="menu" class="h-7 w-7"></i>
            </button> -->

            <!-- NAVEGACIÓN -->
            <!-- <nav
                id="mainNav"
                class="absolute left-0 right-0 top-[82px] hidden flex-col border-t border-[#d9ad62]/20 bg-[#111312] px-6 pb-5 pt-3 shadow-xl shadow-black/40 md:relative md:top-auto md:flex md:h-[52px] md:flex-row md:items-center md:justify-self-center md:gap-0 md:border-0 md:bg-transparent md:p-0 md:shadow-none">

                <a href="#inicio" class="relative flex h-11 items-center px-5 text-sm font-medium text-[#f3eee5] no-underline transition-colors hover:text-[#e5bd72] after:absolute after:bottom-0 after:left-5 after:h-[3px] after:w-10 after:bg-gradient-to-r after:from-[#075238] after:to-[#d9ad62] md:h-full md:px-[23px] md:text-base light:text-[#211b12]">
                    Inicio
                </a>

                <a href="#servicios" class="flex h-11 items-center px-5 text-sm font-medium text-[#f3eee5] no-underline transition-colors hover:text-[#e5bd72] md:h-full md:px-[23px] md:text-base light:text-[#211b12]">
                    Servicios
                </a>

                <a href="#reservar" class="flex h-11 items-center px-5 text-sm font-medium text-[#f3eee5] no-underline transition-colors hover:text-[#e5bd72] md:h-full md:px-[23px] md:text-base light:text-[#211b12]">
                    Reservar cita
                </a>

                <a href="#galeria" class="flex h-11 items-center px-5 text-sm font-medium text-[#f3eee5] no-underline transition-colors hover:text-[#e5bd72] md:h-full md:px-[23px] md:text-base light:text-[#211b12]">
                    Galería
                </a>

                <a href="#contacto" class="flex h-11 items-center px-5 text-sm font-medium text-[#f3eee5] no-underline transition-colors hover:text-[#e5bd72] md:h-full md:px-[23px] md:text-base light:text-[#211b12]">
                    Contacto
                </a>

            </nav> -->

            <!-- CAMBIAR TEMA -->
            <button
                id="themeToggle"
                type="button"
                aria-label="Cambiar a modo claro"
                title="Cambiar tema"
                class="justify-self-end relative flex h-[50px] w-[100px] justify-between items-center rounded-full border border-[#d9ad62] bg-[#211a0d] p-[3px] text-[#f0c875] transition-colors duration-300 light:border-[#b58a42] light:bg-[#eee2cc]">

                <!-- Indicador que se desplaza -->
                <span
                    id="themeIndicator"
                    class="absolute left-[3px] top-[3px] z-0 grid h-[42px] w-[42px] translate-x-0 place-items-center rounded-full bg-[#075238] text-[#f4d28d] shadow-md transition-transform duration-300 ease-in-out light:translate-x-[48px] light:bg-[#d9ad62] light:text-[#17130c]">
                </span>

                <!-- Icono luna -->
                <span class="relative z-10 grid h-[42px] w-[42px] place-items-center">
                    <i data-lucide="moon" class="h-5 w-5"></i>
                </span>

                <!-- Icono sol -->
                <span class="relative z-10 grid h-[42px] w-[42px] place-items-center">
                    <i data-lucide="sun" class="h-5 w-5"></i>
                </span>

            </button>

        </div>
    </header>


    <div id="renderPage">
    </div>

    <div class="modalError">
    </div>

    <div class="modalSuccess">
    </div>

    <div class="modalConfirmation">
    </div>

    <div class="modalSession">
    </div>


    <!-- FOOTER -->
    <footer id="contacto" class="border-t border-[#d9ad62]/25 bg-[#0b0c0b] px-4 py-[30px] text-center text-[13px] text-[#cfc5b3] light:bg-[#e8d5b7] light:text-[#514536]">

        <a href="#inicio" class="font-['Cormorant_Garamond'] text-[42px] tracking-[10px] text-[#d9ad62] no-underline">
            ASIA
        </a>

        <p class="my-1.25">Estilo, cuidado y personalidad.</p>

        <p class="my-1.25">Centro, Ciudad Juárez, Chihuahua</p>

        <small class="mt-4.5 block text-[#968b79]">
            © <span id="year"></span> Estilistas Asia
        </small>

    </footer>



</body>

</html>

<script src="/node_modules/jquery/dist/jquery.min.js"></script>
<script src="public/js/app.js"></script>

<script>
    function navigateTo(route) {

        history.pushState({}, '', route);

        renderPage(route);
    }


    // Renderizado
    function renderPage(route, updateUrl = true) {
        debugger;
        const routes = {
            '/': '/views/principal.php',
            '/login': '/views/login.php',
            '/list_customers': '/views/list_customers.php'
        };

        // Actualizar la URL sin recargar la página
        if (updateUrl && window.location.pathname !== route) {
            history.pushState({}, '', route);
        }

        const view = routes[route] ?? '/views/404.php';
        $.ajax({
            url: view,
            method: 'GET',
            dataType: 'html',

            success: function(response) {
                $('#renderPage').html(response);
                inicializarIconos();
            },

            error: function(xhr) {
                console.error(xhr.responseText);
            }
        });
    }


    // Atrás y adelante del navegador
    window.addEventListener('popstate', function() {
        renderPage(window.location.pathname, false);
    });


    // Carga inicial
    $(function() {
        renderPage(window.location.pathname, false);
    });
</script>