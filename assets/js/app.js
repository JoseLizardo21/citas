/* ── Helpers ── */
function showAlert(el, msg, type) {
    el.className = 'alert ' + type;
    el.textContent = msg;
    el.classList.remove('hidden');
    setTimeout(() => el.classList.add('hidden'), 5000);
}

function badgeEstado(estado) {
    const map = {
        'Solicitada': 'badge-solicitada',
        'Cancelada':  'badge-cancelada',
        'Completada': 'badge-completada',
    };
    const cls = map[estado] || 'badge-otro';
    return `<span class="badge ${cls}">${estado}</span>`;
}

/* ── Asignar Cita ── */
const formAsignar = document.getElementById('formAsignar');
if (formAsignar) {
    formAsignar.addEventListener('submit', function (e) {
        e.preventDefault();
        const btn   = document.getElementById('btnAsignar');
        const alert = document.getElementById('alertAsignar');
        btn.disabled = true;
        btn.textContent = 'Guardando...';

        const fd = new FormData(formAsignar);
        fetch('/citas/ajax/asignar_cita.php', { method: 'POST', body: fd })
            .then(r => r.json())
            .then(data => {
                showAlert(alert, data.msg, data.ok ? 'success' : 'error');
                if (data.ok) formAsignar.reset();
            })
            .catch(() => showAlert(alert, 'Error de conexión.', 'error'))
            .finally(() => {
                btn.disabled = false;
                btn.textContent = 'Asignar Cita';
            });
    });
}

/* ── Consultar Cita ── */
const btnBuscar = document.getElementById('btnBuscar');
if (btnBuscar) {
    function buscarCitas() {
        const id    = document.getElementById('inputPaciente').value.trim();
        const alert = document.getElementById('alertConsultar');
        const tabla = document.getElementById('tablaCitas');

        if (!id) { showAlert(alert, 'Ingrese el ID del paciente.', 'error'); return; }

        btnBuscar.disabled = true;
        btnBuscar.textContent = 'Buscando...';
        tabla.classList.add('hidden');

        fetch('/citas/ajax/consultar_cita.php?paciente=' + encodeURIComponent(id))
            .then(r => r.json())
            .then(data => {
                if (!data.ok) { showAlert(alert, data.msg, 'error'); return; }
                alert.classList.add('hidden');
                document.getElementById('tituloCitas').textContent =
                    'Citas de: ' + data.paciente + ' (' + data.citas.length + ')';
                const tbody = document.getElementById('bodyCitas');
                if (data.citas.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="9" style="text-align:center;color:#64748b;padding:24px">Sin citas registradas.</td></tr>';
                } else {
                    tbody.innerHTML = data.citas.map(c => `
                        <tr>
                            <td>${c.CitNumero}</td>
                            <td>${c.CitFecha}</td>
                            <td>${c.CitHora}</td>
                            <td>${c.medico}</td>
                            <td>${c.MedEspecialidad ?? '—'}</td>
                            <td>${c.consultorio}</td>
                            <td>${c.tratamiento ?? '—'}</td>
                            <td>${badgeEstado(c.CitEstado)}</td>
                            <td>${c.CitObservaciones ?? '—'}</td>
                        </tr>`).join('');
                }
                tabla.classList.remove('hidden');
            })
            .catch(() => showAlert(alert, 'Error de conexión.', 'error'))
            .finally(() => {
                btnBuscar.disabled = false;
                btnBuscar.textContent = 'Buscar';
            });
    }

    btnBuscar.addEventListener('click', buscarCitas);
    document.getElementById('inputPaciente').addEventListener('keydown', e => {
        if (e.key === 'Enter') buscarCitas();
    });
}

/* ── Cancelar Cita ── */
const btnVerificar = document.getElementById('btnVerificar');
if (btnVerificar) {
    let citaIdActual = null;

    btnVerificar.addEventListener('click', () => {
        const id    = document.getElementById('inputCitaId').value.trim();
        const alert = document.getElementById('alertCancelar');
        const detalle = document.getElementById('citaDetalle');

        if (!id || id <= 0) { showAlert(alert, 'Ingrese un número de cita válido.', 'error'); return; }

        btnVerificar.disabled = true;
        btnVerificar.textContent = 'Verificando...';
        detalle.classList.add('hidden');

        fetch('/citas/ajax/cancelar_cita.php?accion=verificar&id=' + encodeURIComponent(id))
            .then(r => r.json())
            .then(data => {
                if (!data.ok) { showAlert(alert, data.msg, 'error'); return; }
                alert.classList.add('hidden');
                citaIdActual = data.cita.CitNumero;
                const c = data.cita;
                document.getElementById('citaInfo').innerHTML = `
                    <div class="field"><span class="field-label">N° Cita</span><span class="field-value">${c.CitNumero}</span></div>
                    <div class="field"><span class="field-label">Paciente</span><span class="field-value">${c.paciente}</span></div>
                    <div class="field"><span class="field-label">Fecha</span><span class="field-value">${c.CitFecha}</span></div>
                    <div class="field"><span class="field-label">Hora</span><span class="field-value">${c.CitHora}</span></div>
                    <div class="field"><span class="field-label">Estado</span><span class="field-value">${badgeEstado(c.CitEstado)}</span></div>
                    <div class="field"><span class="field-label">Observaciones</span><span class="field-value">${c.CitObservaciones ?? '—'}</span></div>
                `;
                detalle.classList.remove('hidden');
            })
            .catch(() => showAlert(alert, 'Error de conexión.', 'error'))
            .finally(() => {
                btnVerificar.disabled = false;
                btnVerificar.textContent = 'Verificar';
            });
    });

    document.getElementById('btnCancelar').addEventListener('click', () => {
        if (!citaIdActual) return;
        const alert  = document.getElementById('alertCancelar');
        const detalle = document.getElementById('citaDetalle');
        const btn    = document.getElementById('btnCancelar');
        btn.disabled = true;
        btn.textContent = 'Cancelando...';

        const fd = new FormData();
        fd.append('accion', 'cancelar');
        fd.append('id', citaIdActual);

        fetch('/citas/ajax/cancelar_cita.php', { method: 'POST', body: fd })
            .then(r => r.json())
            .then(data => {
                showAlert(alert, data.msg, data.ok ? 'success' : 'error');
                if (data.ok) {
                    detalle.classList.add('hidden');
                    document.getElementById('inputCitaId').value = '';
                    citaIdActual = null;
                }
            })
            .catch(() => showAlert(alert, 'Error de conexión.', 'error'))
            .finally(() => {
                btn.disabled = false;
                btn.textContent = 'Confirmar Cancelación';
            });
    });

    document.getElementById('btnLimpiar').addEventListener('click', () => {
        document.getElementById('inputCitaId').value = '';
        document.getElementById('citaDetalle').classList.add('hidden');
        document.getElementById('alertCancelar').classList.add('hidden');
        citaIdActual = null;
    });
}
