<form
    class="booking-form mx-auto w-full max-w-[720px] overflow-hidden rounded-[17px] border border-[#c9943f] bg-gradient-to-br from-[#17130d] to-[#121310] shadow-xl shadow-black/30 transition-colors duration-300 light:from-[#fff8ed] light:to-[#f5ead8]"
    id="bookingForm">

    <!-- ENCABEZADO -->
    <div class="flex items-center justify-between border-b border-[#d9ad62]/25 px-5 py-5 sm:px-7">

        <div>
            <p class="mb-1 text-[11px] font-semibold tracking-[4px] text-[#e5bd72] light:text-[#93651e]">
                ESTILISTAS ASIA ·
            </p>

            <h2 class="m-0 font-['Cormorant_Garamond'] text-[30px] font-semibold leading-tight text-[#f6f1e8] sm:text-[36px] light:text-[#211b12]">
                Solicita tu cita
            </h2>

            <p class="mt-1 text-xs text-[#cfc5b3] light:text-[#74634c]">
                Completa los siguientes datos para reservar.
            </p>
        </div>

        <button
            type="button"
            id="closeBooking"
            aria-label="Cerrar"
            class="grid h-10 w-10 shrink-0 place-items-center rounded-full border border-[#d9ad62]/40 bg-[#d9ad62]/5 text-[#d9ad62] transition duration-300 hover:border-[#d9ad62] hover:bg-[#d9ad62]/15 hover:text-[#f0c875] light:text-[#93651e] light:hover:bg-[#d9ad62]/20">
            <i data-lucide="x" class="h-5 w-5"></i>
        </button>

    </div>


    <!-- CONTENIDO DEL FORMULARIO -->
    <div class="grid grid-cols-1 gap-x-5 gap-y-5 p-5 sm:grid-cols-2 sm:p-7">

        <!-- NOMBRE COMPLETO -->
        <label class="flex flex-col gap-2 sm:col-span-2">

            <span class="text-[13px] font-semibold text-[#e8d8bb] light:text-[#514536]">
                Nombre completo
            </span>

            <input
                name="name"
                type="text"
                required
                placeholder="Escribe tu nombre completo"
                class="h-[47px] w-full rounded-lg border border-[#d9ad62]/25 bg-[#0b0c0b]/60 px-4 text-sm text-[#f5f1e9] placeholder:text-[#817968] outline-none transition duration-300 hover:border-[#d9ad62]/50 focus:border-[#d9ad62] focus:ring-2 focus:ring-[#d9ad62]/15 light:border-[#a97526]/30 light:bg-[#fffaf1] light:text-[#211b12] light:placeholder:text-[#a39784] light:hover:border-[#a97526]/60 light:focus:border-[#a97526]">

        </label>


        <!-- TELÉFONO -->
        <label class="flex flex-col gap-2">

            <span class="text-[13px] font-semibold text-[#e8d8bb] light:text-[#514536]">
                Teléfono
            </span>

            <input
                name="phone"
                type="tel"
                required
                placeholder="656 000 0000"
                class="h-[47px] w-full rounded-lg border border-[#d9ad62]/25 bg-[#0b0c0b]/60 px-4 text-sm text-[#f5f1e9] placeholder:text-[#817968] outline-none transition duration-300 hover:border-[#d9ad62]/50 focus:border-[#d9ad62] focus:ring-2 focus:ring-[#d9ad62]/15 light:border-[#a97526]/30 light:bg-[#fffaf1] light:text-[#211b12] light:placeholder:text-[#a39784] light:hover:border-[#a97526]/60 light:focus:border-[#a97526]">

        </label>


        <!-- SERVICIO -->
        <label class="flex flex-col gap-2">

            <span class="text-[13px] font-semibold text-[#e8d8bb] light:text-[#514536]">
                Servicio
            </span>

            <select
                name="service"
                required
                class="h-[47px] w-full rounded-lg border border-[#d9ad62]/25 bg-[#0b0c0b] px-4 text-sm text-[#f5f1e9] outline-none transition duration-300 hover:border-[#d9ad62]/50 focus:border-[#d9ad62] focus:ring-2 focus:ring-[#d9ad62]/15 light:border-[#a97526]/30 light:bg-[#fffaf1] light:text-[#211b12] light:hover:border-[#a97526]/60 light:focus:border-[#a97526]">
                <option value="">Selecciona un servicio</option>
                <option value="Corte de cabello">Corte de cabello</option>
                <option value="Peinados">Peinados</option>
                <option value="Coloración">Coloración</option>
                <option value="Barbería">Barbería</option>
                <option value="Tratamientos">Tratamientos</option>
            </select>

        </label>


        <!-- FECHA -->
        <label class="flex flex-col gap-2">

            <span class="text-[13px] font-semibold text-[#e8d8bb] light:text-[#514536]">
                Fecha
            </span>

            <input
                id="bookingDate"
                name="date"
                type="date"
                required
                class="h-[47px] w-full rounded-lg border border-[#d9ad62]/25 bg-[#0b0c0b]/60 px-4 text-sm text-[#f5f1e9] outline-none transition duration-300 hover:border-[#d9ad62]/50 focus:border-[#d9ad62] focus:ring-2 focus:ring-[#d9ad62]/15 light:border-[#a97526]/30 light:bg-[#fffaf1] light:text-[#211b12] light:hover:border-[#a97526]/60 light:focus:border-[#a97526]">

        </label>


        <!-- HORARIO -->
        <label class="flex flex-col gap-2">

            <span class="text-[13px] font-semibold text-[#e8d8bb] light:text-[#514536]">
                Horario
            </span>

            <select
                name="time"
                required
                class="h-[47px] w-full rounded-lg border border-[#d9ad62]/25 bg-[#0b0c0b] px-4 text-sm text-[#f5f1e9] outline-none transition duration-300 hover:border-[#d9ad62]/50 focus:border-[#d9ad62] focus:ring-2 focus:ring-[#d9ad62]/15 light:border-[#a97526]/30 light:bg-[#fffaf1] light:text-[#211b12] light:hover:border-[#a97526]/60 light:focus:border-[#a97526]">
                <option value="">Selecciona horario</option>
                <option value="10:00">10:00</option>
                <option value="11:00">11:00</option>
                <option value="12:00">12:00</option>
                <option value="13:00">13:00</option>
                <option value="15:00">15:00</option>
                <option value="16:00">16:00</option>
                <option value="17:00">17:00</option>
            </select>

        </label>

    </div>


    <!-- PIE DEL FORMULARIO -->
    <div class="border-t border-[#d9ad62]/20 px-5 pb-6 pt-5 sm:px-7">

        <button
            class="inline-flex h-[50px] w-full items-center justify-center gap-3 rounded-xl border border-[#0a6845] bg-gradient-to-r from-[#075238] to-[#023a27] px-5 text-[14px] font-bold text-[#fff6df] transition duration-300 hover:-translate-y-0.5 hover:brightness-125 hover:shadow-lg hover:shadow-[#075238]/25 active:translate-y-0"
            type="submit">
            Enviar solicitud
            <i data-lucide="arrow-right" class="h-5 w-5"></i>
        </button>

        <p
            id="bookingMessage"
            role="status"
            class="mt-4 text-center text-sm text-[#e5bd72] light:text-[#075238]"></p>

    </div>

</form>