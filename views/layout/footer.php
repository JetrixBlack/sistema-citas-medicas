<?php
/**
 * Sistema de Citas Médicas - Reusable Footer Layout Fragment
 */
?>
<footer class="dashboard-footer" style="margin-top: auto; padding-top: 2.5rem; padding-bottom: 1rem; border-top: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center; font-size: 0.85rem; color: var(--text-muted); width: 100%; box-sizing: border-box;">
    <div>
        <span class="logo-gradient" style="font-weight: 600; font-size: 0.95rem;">Sistema de Citas Médicas</span> 
        <span style="margin: 0 6px; opacity: 0.5;">&copy;</span> 
        <span><?php echo date('Y'); ?> - Gestión Clínica Premium.</span>
    </div>
    <div style="display: flex; gap: 1.5rem; align-items: center;">
        <a href="mailto:soporte@sistema_citas_medicas.com" style="color: var(--brand-color); text-decoration: none; font-weight: 500; transition: color 0.2s;" onmouseover="this.style.color='var(--brand-hover)'" onmouseout="this.style.color='var(--brand-color)'">Soporte Técnico</a>
        <span style="opacity: 0.3;">|</span>
        <span style="font-family: monospace; font-size: 0.75rem; background: var(--bg-main); padding: 0.25rem 0.5rem; border-radius: 4px; border: 1px solid var(--border-color);">v2.4.0</span>
    </div>
</footer>
