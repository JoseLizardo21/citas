<?php $current = isset($_GET['page']) ? $_GET['page'] : 'home'; ?>
<aside class="sidebar">
    <div class="sidebar-brand">
        <span class="brand-icon">🦷</span>
        <span class="brand-name">Clínica Dental</span>
    </div>
    <nav class="sidebar-nav">
        <ul>
            <li class="<?php echo $current === 'home' ? 'active' : ''; ?>">
                <a href="/citas/?page=home">
                    <span class="nav-icon">🏠</span>
                    <span class="nav-label">Inicio</span>
                </a>
            </li>
            <li class="<?php echo $current === 'asignar' ? 'active' : ''; ?>">
                <a href="/citas/?page=asignar">
                    <span class="nav-icon">📅</span>
                    <span class="nav-label">Asignar Cita</span>
                </a>
            </li>
            <li class="<?php echo $current === 'consultar' ? 'active' : ''; ?>">
                <a href="/citas/?page=consultar">
                    <span class="nav-icon">🔍</span>
                    <span class="nav-label">Consultar Cita</span>
                </a>
            </li>
            <li class="<?php echo $current === 'cancelar' ? 'active' : ''; ?>">
                <a href="/citas/?page=cancelar">
                    <span class="nav-icon">❌</span>
                    <span class="nav-label">Cancelar Cita</span>
                </a>
            </li>
        </ul>
    </nav>
</aside>
