<form class="booking-form" id="bookingForm">
    <div class="form-title-row">
        <h2>Solicita tu cita</h2><button type="button" id="closeBooking" aria-label="Cerrar"><i data-lucide="x"></i></button>
    </div>
    <div class="form-grid">
        <label>Nombre completo<input name="name" required placeholder="Tu nombre"></label>
        <label>Teléfono<input name="phone" type="tel" required placeholder="656 000 0000"></label>
        <label>Servicio<select name="service" required>
                <option value="">Selecciona</option>
                <option>Corte de cabello</option>
                <option>Peinados</option>
                <option>Coloración</option>
                <option>Barbería</option>
                <option>Tratamientos</option>
            </select></label>
        <label>Fecha<input id="bookingDate" name="date" type="date" required></label>
        <label>Horario<select name="time" required>
                <option value="">Selecciona horario</option>
                <option>10:00</option>
                <option>11:00</option>
                <option>12:00</option>
                <option>13:00</option>
                <option>15:00</option>
                <option>16:00</option>
                <option>17:00</option>
            </select></label>
    </div>
    <button class="button-primary" type="submit">Enviar solicitud <i data-lucide="arrow-right"></i></button>
    <p id="bookingMessage" role="status"></p>
</form>