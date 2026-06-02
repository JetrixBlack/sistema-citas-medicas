<?php
/**
 * Sistema de Citas Médicas - Generic Dashboard View
 */
$user_role = Session::get('user_role');
$full_name = Session::get('full_name');
?>
<!DOCTYPE html>
<html lang="es" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Citas Médicas - Dashboard (<?php echo ucfirst($user_role); ?>)</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/style.css?v=1.2">
    <script>
        document.documentElement.setAttribute('data-theme', localStorage.getItem('theme') || 'dark');
    </script>
    <script src="/assets/js/theme.js?v=1.2" defer></script>
</head>
<body>
    <div class="dashboard-container">
        <?php include 'views/layout/sidebar.php'; ?>

        <!-- Main Content -->
        <main class="main-content">
            <header style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                <div>
                    <h1 style="font-size: 1.5rem;">Bienvenido, <?php echo htmlspecialchars($full_name); ?></h1>
                    <p style="color: var(--text-muted);">
                        Panel de Control - 
                        <?php 
                        $role_map = ['admin' => 'Administrador', 'doctor' => 'Médico', 'receptionist' => 'Recepcionista', 'nurse' => 'Enfermería'];
                        echo $role_map[$user_role] ?? ucfirst($user_role); 
                        ?>
                    </p>
                </div>
                <div style="display: flex; gap: 1rem; align-items: center;">
                    <button id="theme-toggle" class="glass-card" style="padding: 0.5rem; border-radius: 50%; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; cursor: pointer;">
                        <!-- Carga dinámica -->
                    </button>
                    <div class="glass-card" style="padding: 0.5rem 1rem; border-radius: 50px;">
                        <span style="font-size: 0.875rem;"><?php echo date('d M, Y'); ?></span>
                    </div>
                </div>
            </header>

            <!-- Stats Grid -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem;">
                <div class="glass-card" style="border-left: 4px solid var(--brand-color);">
                    <h3 style="color: var(--text-muted); font-size: 0.875rem; margin-bottom: 0.5rem;">Citas de Hoy</h3>
                    <p style="font-size: 2rem; font-weight: 600;"><?php echo $stats['today_appointments'] ?? 0; ?></p>
                </div>
                <div class="glass-card" style="border-left: 4px solid var(--accent-emerald);">
                    <h3 style="color: var(--text-muted); font-size: 0.875rem; margin-bottom: 0.5rem;">Pacientes Registrados</h3>
                    <p style="font-size: 2rem; font-weight: 600;"><?php echo $stats['total_patients'] ?? 0; ?></p>
                </div>
                <div class="glass-card" style="border-left: 4px solid #3b82f6;">
                    <h3 style="color: var(--text-muted); font-size: 0.875rem; margin-bottom: 0.5rem;">Personal Médico</h3>
                    <p style="font-size: 2rem; font-weight: 600;"><?php echo $stats['active_doctors'] ?? 0; ?></p>
                </div>
                <div class="glass-card" style="border-left: 4px solid var(--accent-rose);">
                    <h3 style="color: var(--text-muted); font-size: 0.875rem; margin-bottom: 0.5rem;">Atenciones Finalizadas</h3>
                    <p style="font-size: 2rem; font-weight: 600;"><?php echo $stats['completed_today'] ?? 0; ?></p>
                </div>
            </div>

            <!-- Activity / Recent (Skill 1) -->
            <div class="glass-card" style="margin-top: 2rem;">
                <h3 style="margin-bottom: 1.5rem;">Actividad Reciente</h3>
                <p style="color: var(--text-muted); font-style: italic;">No hay actividad reciente para mostrar.</p>
            </div>
            <?php include 'views/layout/footer.php'; ?>
        </main>
    </div>
</body>
</html>
