<section class="relative min-h-screen flex items-center justify-center
    overflow-hidden px-5 py-12
    bg-[#0b0c0b] text-[#f5f1e9]
    transition-colors duration-300
    light:bg-[#f5ead8] light:text-[#211b12]">

    <!-- Selector de idioma -->
    <button type="button"
        class="absolute top-5 right-6 px-3 py-2
        border border-[#c9943f]/50
        text-[10px] tracking-widest
        text-[#d6aa5b] hover:bg-[#c9943f]/10
        transition-colors">
        ES <span class="text-[#006b48]">|</span> EN
    </button>

    <!-- Fondo decorativo -->
    <div class="absolute inset-0 pointer-events-none
        bg-[radial-gradient(ellipse_at_center,_#17130d_0%,_#0b0c0b_70%)]
        light:bg-[radial-gradient(ellipse_at_center,_#fff8ed_0%,_#f5ead8_70%)]">
    </div>

    <!-- Tarjeta -->
    <div class="relative z-10 w-full max-w-[390px]
        px-7 sm:px-9 py-9
        bg-[#121310]
        border border-[#c9943f]/40
        shadow-2xl shadow-black/60
        transition-colors duration-300
        light:bg-[#fff8ed]
        light:border-[#c9943f]/50
        light:shadow-[#8b7045]/15">

        <!-- Logotipo -->
        <div class="flex items-center justify-center gap-3 mb-9">

            <i data-lucide="scissors"
                class="w-8 h-8 text-[#d6aa5b]"></i>

            <div class="flex flex-col">
                <span class="text-[10px] tracking-[0.45em]
                    text-[#d6aa5b]">
                    ESTILISTAS
                </span>

                <span class="text-2xl tracking-[0.3em]
                    font-serif text-[#d6aa5b]">
                    ASIA
                </span>
            </div>
        </div>

        <!-- Encabezado -->
        <div class="text-center mb-8">
            <h1 class="font-serif text-2xl text-[#f5f1e9]
                light:text-[#211b12]">
                Bienvenido de nuevo
            </h1>

            <p class="text-xs mt-2 text-[#a9a195]
                light:text-[#766448]">
                Ingresa a tu espacio de trabajo
            </p>
        </div>

        <!-- Formulario -->
        <form id="loginForm" class="space-y-5">

            <!-- Usuario -->
            <div>
                <label for="username"
                    class="block text-[10px] font-semibold
                    tracking-[0.2em] text-[#d6aa5b] mb-2">
                    CORREO ELECTRÓNICO
                </label>

                <input type="text"
                    id="username"
                    name="username"
                    placeholder="correo@ejemplo.com"
                    required
                    class="w-full h-11 px-4
                    bg-[#080908]
                    border border-[#c9943f]/30
                    text-sm text-[#f5f1e9]
                    placeholder:text-[#77756e]
                    outline-none
                    focus:border-[#d6aa5b]
                    transition-colors
                    light:bg-[#fffaf1]
                    light:text-[#211b12]
                    light:placeholder:text-[#a69a85]
                    light:border-[#c9943f]/40">
            </div>

            <!-- Contraseña -->
            <div>
                <label for="password"
                    class="block text-[10px] font-semibold
                    tracking-[0.2em] text-[#d6aa5b] mb-2">
                    CONTRASEÑA
                </label>

                <div class="relative">
                    <input type="password"
                        id="password"
                        name="password"
                        placeholder="Tu contraseña"
                        required
                        class="w-full h-11 px-4 pr-11
                        bg-[#080908]
                        border border-[#c9943f]/30
                        text-sm text-[#f5f1e9]
                        placeholder:text-[#77756e]
                        outline-none
                        focus:border-[#d6aa5b]
                        transition-colors
                        light:bg-[#fffaf1]
                        light:text-[#211b12]
                        light:placeholder:text-[#a69a85]
                        light:border-[#c9943f]/40">

                    <button type="button"
                        id="togglePassword"
                        class="absolute right-3 top-1/2
                        -translate-y-1/2
                        text-[#006b48]
                        hover:text-[#d6aa5b]">

                        <i data-lucide="eye"
                            class="w-4 h-4"></i>
                    </button>
                </div>
            </div>

            <!-- Opciones -->
            <div class="flex items-center justify-between
                gap-2 text-[10px]">

                <label class="flex items-center gap-2
                    text-[#b8b0a3] cursor-pointer
                    light:text-[#766448]">

                    <input type="checkbox"
                        name="remember"
                        class="accent-[#006b48]">

                    Mantener sesión iniciada
                </label>

                <a href="#"
                    class="text-[#d6aa5b]
                    hover:text-[#f0c875] transition-colors">
                    ¿Olvidaste tu contraseña?
                </a>
            </div>

            <!-- Botón -->
            <button type="submit"
                class="w-full h-11 mt-2
                bg-[#d6aa5b]
                hover:bg-[#e5bd78]
                text-[#0b0c0b]
                text-xs font-semibold
                tracking-[0.2em]
                transition-all duration-300">
                INICIAR SESIÓN
            </button>

        </form>

        <!-- Registro -->
        <div class="text-center mt-6">
            <p class="text-[10px] text-[#a9a195]
                light:text-[#766448]">
                ¿Nuevo en Estilistas Asia?

                <a href="#"
                    class="text-[#d6aa5b]
                    hover:text-[#b17b29]">
                    Crear cuenta
                </a>
            </p>
        </div>

        <!-- Separador -->
        <div class="h-px bg-[#c9943f]/30 my-6"></div>

        <!-- Seguridad -->
        <div class="flex items-center justify-center gap-2
            text-center text-[9px] leading-relaxed
            text-[#77756e] light:text-[#8b7d66]">

            <i data-lucide="shield-check"
                class="w-3 h-3 shrink-0 text-[#006b48]"></i>

            <span>
                Tu información está protegida y se utiliza
                únicamente para gestionar tu acceso.
            </span>
        </div>

    </div>
</section>