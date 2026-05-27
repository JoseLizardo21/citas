<div class="search-bar">
    <input type="text" id="inputPaciente" placeholder="Ingrese ID del paciente..." autocomplete="off">
    <button class="btn btn-primary" id="btnBuscar">Buscar</button>
</div>

<div id="alertConsultar" class="alert hidden"></div>

<div id="tablaCitas" class="hidden">
    <h3 id="tituloCitas"></h3>
    <div class="table-wrapper">
        <table class="data-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Fecha</th>
                    <th>Hora</th>
                    <th>Médico</th>
                    <th>Especialidad</th>
                    <th>Consultorio</th>
                    <th>Tratamiento</th>
                    <th>Estado</th>
                    <th>Observaciones</th>
                </tr>
            </thead>
            <tbody id="bodyCitas"></tbody>
        </table>
    </div>
</div>
