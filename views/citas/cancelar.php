<div class="cancel-section">
    <div class="search-bar">
        <input type="number" id="inputCitaId" placeholder="Ingrese número de cita..." min="1">
        <button class="btn btn-secondary" id="btnVerificar">Verificar</button>
    </div>

    <div id="alertCancelar" class="alert hidden"></div>

    <div id="citaDetalle" class="cita-card hidden">
        <h3>Detalle de la Cita</h3>
        <div class="cita-info" id="citaInfo"></div>
        <div class="form-actions">
            <button class="btn btn-danger" id="btnCancelar">Confirmar Cancelación</button>
            <button class="btn btn-outline" id="btnLimpiar">Limpiar</button>
        </div>
    </div>
</div>
