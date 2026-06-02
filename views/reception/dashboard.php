<!DOCTYPE html>
<html lang="es" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Citas Médicas - Recepción</title>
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

        <main class="main-content">
            <header style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                <div>
                    <h1 style="font-size: 1.5rem;">Panel de Recepción</h1>
                    <p style="color: var(--text-muted);">Control de llegadas y flujo de pacientes</p>
                </div>
                <div style="display: flex; gap: 1rem; align-items: center;">
                    <a href="/reception/register" class="btn-primary" style="text-decoration: none; background: var(--accent-emerald); font-size: 0.875rem;">+ Nuevo Paciente</a>
                    <button id="theme-toggle" class="glass-card" style="padding: 0.5rem; border-radius: 50%; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; cursor: pointer;">
                        <!-- Carga dinámica -->
                    </button>
                </div>
            </header>

            <!-- Resumen de Flujo -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
                <div class="glass-card" style="border-left: 4px solid var(--brand-color);">
                    <h3 style="font-size: 0.875rem; color: var(--text-muted);">Citas Hoy</h3>
                    <p style="font-size: 1.5rem; font-weight: 600;"><?php echo count($appointments); ?></p>
                </div>
                <div class="glass-card" style="border-left: 4px solid var(--accent-emerald);">
                    <h3 style="font-size: 0.875rem; color: var(--text-muted);">En Triaje</h3>
                    <p style="font-size: 1.5rem; font-weight: 600;">
                        <?php echo count(array_filter($appointments, fn($a) => $a['status'] === 'triage')); ?>
                    </p>
                </div>
            </div>

            <!-- Listado de Citas del Día -->
            <section class="glass-card">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                    <h3>Pacientes del Día</h3>
                </div>

                <div style="overflow-x: auto;">
                    <table style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="border-bottom: 1px solid var(--border-color); color: var(--text-muted); font-size: 0.875rem; text-align: left;">
                                <th style="padding: 1rem;">Llegada</th>
                                <th style="padding: 1rem;">Paciente (DNI)</th>
                                <th style="padding: 1rem;">Médico / Especialidad</th>
                                <th style="padding: 1rem;">Estado</th>
                                <th style="padding: 1rem; text-align: right;">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($appointments as $a): ?>
                            <tr style="border-bottom: 1px solid var(--border-color);">
                                <td style="padding: 1rem; font-weight: 600; font-size: 0.85rem; color: var(--brand-color);">
                                    <?php echo !empty($a['check_in_time']) ? date('H:i', strtotime($a['check_in_time'])) : '--:--'; ?>
                                </td>
                                <td style="padding: 1rem;">
                                    <div style="font-weight: 600;"><?php echo htmlspecialchars($a['patient_name']); ?></div>
                                    <div style="font-size: 0.75rem; color: var(--text-muted);"><?php echo htmlspecialchars($a['patient_dni']); ?></div>
                                </td>
                                <td style="padding: 1rem;">
                                    <div><?php echo htmlspecialchars($a['doctor_name']); ?></div>
                                    <div style="font-size: 0.75rem; color: var(--text-muted);"><?php echo htmlspecialchars($a['specialty_name']); ?></div>
                                </td>
                                <td style="padding: 1rem;">
                                    <span style="padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.75rem; 
                                        background: <?php 
                                            echo $a['status'] === 'scheduled' ? 'rgba(139, 92, 246, 0.1)' : 
                                                ($a['status'] === 'triage' ? 'rgba(16, 185, 129, 0.1)' : 'rgba(255,255,255,0.05)'); 
                                        ?>; 
                                        color: <?php 
                                            echo $a['status'] === 'scheduled' ? 'var(--brand-color)' : 
                                                ($a['status'] === 'triage' ? 'var(--accent-emerald)' : 'var(--text-muted)'); 
                                        ?>;">
                                        <?php 
                                        $status_map = [
                                            'scheduled' => 'Agendado',
                                            'triage' => 'En Triaje',
                                            'consultation' => 'En Consulta',
                                            'treatment' => 'Tratamiento',
                                            'completed' => 'Finalizado',
                                            'cancelled' => 'Cancelado'
                                        ];
                                        echo $status_map[$a['status']] ?? ucfirst($a['status']); 
                                        ?>
                                    </span>
                                </td>
                                <td style="padding: 1rem; text-align: right;">
                                    <?php if ($a['status'] === 'scheduled'): ?>
                                        <a href="/reception/check-in/<?php echo $a['id']; ?>" class="btn-primary" style="padding: 0.4rem 0.8rem; font-size: 0.75rem; text-decoration: none;">
                                            Confirmar Llegada
                                        </a>
                                    <?php elseif ($a['status'] === 'completed'): ?>
                                        <a href="/reception/closing/<?php echo $a['id']; ?>" class="btn-primary" style="padding: 0.4rem 0.8rem; font-size: 0.75rem; text-decoration: none; background: var(--accent-emerald);">
                                            Cerrar Ciclo / Receta
                                        </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($appointments)): ?>
                                <tr>
                                    <td colspan="5" style="padding: 2rem; text-align: center; color: var(--text-muted);">No hay citas para hoy.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>
            <?php include 'views/layout/footer.php'; ?>
        </main>
    </div>
</body>
</html>
