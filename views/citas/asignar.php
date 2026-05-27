<form id="formAsignar" novalidate>
    <div class="form-grid">
        <div class="form-group">
            <label for="paciente">Paciente <span class="required">*</span></label>
            <select id="paciente" name="paciente" required>
                <option value="">-- Seleccione --</option>
                <?php foreach ($pacientes as $p): ?>
                    <option value="<?= htmlspecialchars($p['PacIdentificacion']) ?>">
                        <?= htmlspecialchars($p['nombre']) ?> (<?= htmlspecialchars($p['PacIdentificacion']) ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="medico">Médico <span class="required">*</span></label>
            <select id="medico" name="medico" required>
                <option value="">-- Seleccione --</option>
                <?php foreach ($medicos as $m): ?>
                    <option value="<?= htmlspecialchars($m['MedIdentificacion']) ?>">
                        <?= htmlspecialchars($m['nombre']) ?> — <?= htmlspecialchars($m['MedEspecialidad']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="consultorio">Consultorio <span class="required">*</span></label>
            <select id="consultorio" name="consultorio" required>
                <option value="">-- Seleccione --</option>
                <?php foreach ($consultorios as $c): ?>
                    <option value="<?= htmlspecialchars($c['ConNumero']) ?>">
                        <?= htmlspecialchars($c['ConNombre']) ?> — <?= htmlspecialchars($c['ConUbicacion']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="tratamiento">Tratamiento</label>
            <select id="tratamiento" name="tratamiento">
                <option value="">-- Ninguno --</option>
                <?php foreach ($tratamientos as $t): ?>
                    <option value="<?= htmlspecialchars($t['TraNumero']) ?>">
                        <?= htmlspecialchars($t['TraNombre']) ?> — $<?= number_format($t['TraCosto'], 2) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="fecha">Fecha <span class="required">*</span></label>
            <input type="date" id="fecha" name="fecha" required min="<?= date('Y-m-d') ?>">
        </div>

        <div class="form-group">
            <label for="hora">Hora <span class="required">*</span></label>
            <input type="time" id="hora" name="hora" required min="08:00" max="18:00">
        </div>

        <div class="form-group full-width">
            <label for="observaciones">Observaciones</label>
            <textarea id="observaciones" name="observaciones" rows="3" placeholder="Notas adicionales..."></textarea>
        </div>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary" id="btnAsignar">Asignar Cita</button>
        <button type="reset" class="btn btn-outline">Limpiar</button>
    </div>
</form>

<div id="alertAsignar" class="alert hidden"></div>
