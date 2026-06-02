<?php
/**
 * Sistema de Citas Médicas - Reusable Sidebar Fragment
 */
$request = $_SERVER['REQUEST_URI'];
$script_name = dirname($_SERVER['SCRIPT_NAME']);
$current_path = str_replace($script_name, '', $request);
$current_path = parse_url($current_path, PHP_URL_PATH);
$current_path = trim($current_path, '/');
$user_role = Session::get('user_role');
$full_name = Session::get('full_name') ?? 'Usuario Sistema de Citas Médicas';
?>
<aside class="sidebar" id="main-sidebar">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h2 class="logo-gradient sidebar-title" style="margin: 0;">Sistema de Citas Médicas</h2>
        <button id="sidebar-toggle" class="btn-primary" style="padding: 0.5rem; background: transparent; color: var(--text-muted); border: 1px solid var(--border-color); border-radius: 8px; cursor: pointer; display: flex; align-items: center; justify-content: center;">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
        </button>
    </div>
    <nav style="display: flex; flex-direction: column; flex-grow: 1; height: 100%;">
        <?php
        $dashboard_url = '/dashboard';
        if ($user_role === 'admin') {
            $dashboard_url = '/admin/dashboard';
        } elseif ($user_role === 'receptionist') {
            $dashboard_url = '/reception/dashboard';
        } elseif ($user_role === 'nurse') {
            $dashboard_url = '/nurse/dashboard';
        } elseif ($user_role === 'doctor') {
            $dashboard_url = '/doctor/dashboard';
        }
        
        $is_dashboard_active = (
            $current_path === 'admin/dashboard' || 
            $current_path === 'reception/dashboard' || 
            $current_path === 'nurse/dashboard' || 
            $current_path === 'doctor/dashboard' || 
            $current_path === 'dashboard' ||
            strpos($current_path, 'nurse/triage') !== false ||
            strpos($current_path, 'nurse/treatment') !== false ||
            strpos($current_path, 'doctor/consultation') !== false ||
            strpos($current_path, 'reception/check-in') !== false ||
            strpos($current_path, 'reception/closing') !== false
        );
        ?>
        <a href="<?php echo $dashboard_url; ?>" class="sidebar-link <?php echo $is_dashboard_active ? 'active' : ''; ?>">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 10px; flex-shrink: 0;"><rect x="3" y="3" width="7" height="9"></rect><rect x="14" y="3" width="7" height="5"></rect><rect x="14" y="12" width="7" height="9"></rect><rect x="3" y="16" width="7" height="5"></rect></svg>
            <span class="link-text">Dashboard</span>
        </a>

        <?php if ($user_role === 'admin'): ?>
            <a href="/admin/users" class="sidebar-link <?php echo $current_path === 'admin/users' ? 'active' : ''; ?>">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 10px; flex-shrink: 0;"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                <span class="link-text">Gestión Usuarios</span>
            </a>
            <a href="/admin/specialties" class="sidebar-link <?php echo $current_path === 'admin/specialties' ? 'active' : ''; ?>">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 10px; flex-shrink: 0;"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline></svg>
                <span class="link-text">Especialidades</span>
            </a>
        <?php endif; ?>

        <?php if ($user_role === 'receptionist'): ?>
            <a href="/reception/appointments" class="sidebar-link <?php echo $current_path === 'reception/appointments' || $current_path === 'reception/register' || strpos($current_path, 'reception/appointment/edit') !== false ? 'active' : ''; ?>">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 10px; flex-shrink: 0;"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                <span class="link-text">Gestión de Citas</span>
            </a>
        <?php endif; ?>

        <?php if ($user_role === 'nurse'): ?>
            <!-- El enfermero usa el Dashboard principal de Triaje -->
        <?php endif; ?>

        <?php if ($user_role === 'doctor'): ?>
            <!-- El médico usa el Dashboard principal de Consulta -->
        <?php endif; ?>

        <a href="/profile" class="sidebar-link <?php echo $current_path === 'profile' ? 'active' : ''; ?>">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 10px; flex-shrink: 0;"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
            <span class="link-text">Mi Perfil</span>
        </a>
        
        <style>
            .logout-btn-premium {
                background: #4c0519 !important; /* Rojo borgoña extremadamente oscuro y elegante (no brillante) */
                color: white !important;
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
                box-shadow: 0 4px 12px rgba(76, 5, 25, 0.1) !important;
                border: 1px solid rgba(255, 255, 255, 0.05) !important;
            }
            .logout-btn-premium:hover {
                background: #31040d !important; /* Borgoña aún más profundo */
                color: white !important;
                transform: translateY(-2px);
                box-shadow: 0 6px 20px rgba(76, 5, 25, 0.25) !important;
                border-color: rgba(255, 255, 255, 0.1) !important;
            }
            .logout-btn-premium:active {
                transform: translateY(0);
            }
        </style>
        
        <div style="margin-top: auto; display: flex; flex-direction: column; gap: 1rem; width: 100%;">
            <!-- Indicador del Tipo de Usuario con el Nombre del Perfil -->
            <div class="sidebar-profile-card">
                <!-- Avatar en forma de círculo con las iniciales -->
                <div style="width: 38px; height: 38px; border-radius: 50%; background: linear-gradient(135deg, var(--brand-color) 0%, var(--brand-hover) 100%); display: flex; align-items: center; justify-content: center; color: white; font-weight: 600; flex-shrink: 0; font-size: 0.9rem; text-transform: uppercase; box-shadow: 0 4px 10px rgba(139, 92, 246, 0.25);">
                    <?php 
                    $words = explode(' ', $full_name);
                    $initials = '';
                    if (!empty($words[0])) $initials .= substr($words[0], 0, 1);
                    if (!empty($words[1])) $initials .= substr($words[1], 0, 1);
                    echo htmlspecialchars(empty($initials) ? 'U' : $initials);
                    ?>
                </div>
                <!-- Información detallada del Perfil -->
                <div class="link-text" style="display: flex; flex-direction: column; overflow: hidden; text-overflow: ellipsis;">
                    <span style="font-size: 0.85rem; font-weight: 600; color: #f5f3ff; overflow: hidden; text-overflow: ellipsis; max-width: 140px;" title="<?php echo htmlspecialchars($full_name); ?>">
                        <?php echo htmlspecialchars($full_name); ?>
                    </span>
                    <span style="font-size: 0.7rem; color: #a78bfa; text-transform: uppercase; letter-spacing: 0.8px; font-weight: 600; margin-top: 2px;">
                        <?php 
                        $role_map = ['admin' => 'Administrador', 'doctor' => 'Médico', 'receptionist' => 'Recepcionista', 'nurse' => 'Enfermería'];
                        echo htmlspecialchars($role_map[$user_role] ?? $user_role); 
                        ?>
                    </span>
                </div>
            </div>

            <!-- Botón de Cerrar Sesión -->
            <a href="/logout" class="sidebar-link logout-btn-premium" style="margin-top: 0;">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 10px; flex-shrink: 0;"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                <span class="link-text" style="color: white !important;">Cerrar Sesión</span>
            </a>
        </div>
    </nav>
</aside>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const toggleBtn = document.getElementById('sidebar-toggle');
        const container = document.querySelector('.dashboard-container');
        
        // Restore state
        if (localStorage.getItem('sidebar_collapsed') === 'true') {
            container.classList.add('sidebar-collapsed');
        }

        toggleBtn.addEventListener('click', function() {
            container.classList.toggle('sidebar-collapsed');
            localStorage.setItem('sidebar_collapsed', container.classList.contains('sidebar-collapsed'));
        });
    });
</script>

<!-- Toast Global (Skills Cerebro Premium UX) -->
<?php
$flash_success = Session::getFlash('success');
$flash_error = Session::getFlash('error');
if ($flash_success || $flash_error):
    $toast_type = $flash_success ? 'success' : 'error';
    $toast_msg = $flash_success ? $flash_success : $flash_error;
    $toast_bg = $flash_success ? 'rgba(16, 185, 129, 0.9)' : 'rgba(244, 63, 94, 0.9)';
    $toast_icon = $flash_success ? 
        '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>' : 
        '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>';
?>
<div id="global-toast" style="position: fixed; top: 20px; right: 20px; background: <?php echo $toast_bg; ?>; backdrop-filter: blur(10px); color: white; padding: 1rem 1.5rem; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.3); z-index: 9999; display: flex; align-items: center; gap: 0.75rem; transform: translateY(-50px); opacity: 0; transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); border: 1px solid rgba(255,255,255,0.1);">
    <span style="display: flex; align-items: center;"><?php echo $toast_icon; ?></span>
    <span style="font-weight: 500; font-size: 0.95rem;"><?php echo htmlspecialchars($toast_msg); ?></span>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const toast = document.getElementById('global-toast');
        if (toast) {
            setTimeout(() => {
                toast.style.transform = 'translateY(0)';
                toast.style.opacity = '1';
            }, 100);
            
            // Auto hide after 4 seconds
            setTimeout(() => {
                toast.style.transform = 'translateY(-50px)';
                toast.style.opacity = '0';
                setTimeout(() => toast.remove(), 400);
            }, 4000);
        }
    });
</script>
<?php endif; ?>

