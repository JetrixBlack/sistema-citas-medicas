<!DOCTYPE html>
<html lang="es" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Citas Médicas - Gestión de Citas</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/style.css?v=1.3">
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
                    <h1 style="font-size: 1.5rem;">Gestión de Citas</h1>
                    <p style="color: var(--text-muted);">Administración, reprogramación y cancelación de turnos</p>
                </div>
                <div style="display: flex; gap: 1rem; align-items: center;">
                    <a href="/reception/register" class="btn-primary" style="text-decoration: none; background: var(--accent-emerald); font-size: 0.875rem;">+ Nueva Cita</a>
                    <button id="theme-toggle" class="glass-card" style="padding: 0.5rem; border-radius: 50%; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; cursor: pointer;">
                        <!-- Carga dinámica -->
                    </button>
                </div>
            </header>

            <?php if (isset($_GET['msg']) && $_GET['msg'] === 'updated'): ?>
                <div class="glass-card" style="margin-bottom: 2rem; border-color: var(--accent-emerald); color: var(--accent-emerald);">
                    Cita actualizada exitosamente.
                </div>
            <?php elseif (isset($_GET['msg']) && $_GET['msg'] === 'locked'): ?>
                <div class="glass-card" style="margin-bottom: 2rem; border-color: var(--accent-rose); color: var(--accent-rose);">
                    No se puede modificar la cita porque ya ha sido procesada por enfermería o finalizada.
                </div>
            <?php endif; ?>

            <section class="glass-card">
                <div style="overflow-x: auto;">
                    <table style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="border-bottom: 1px solid var(--border-color); color: var(--text-muted); font-size: 0.875rem; text-align: left;">
                                <th style="padding: 1rem;">Fecha</th>
                                <th style="padding: 1rem;">Paciente (DNI)</th>
                                <th style="padding: 1rem;">Médico Asignado</th>
                                <th style="padding: 1rem;">Estado</th>
                                <th style="padding: 1rem; text-align: right;">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($appointments as $a): ?>
                            <tr style="border-bottom: 1px solid var(--border-color);">
                                <td style="padding: 1rem; font-weight: 600;">
                                    <?php echo date('d/m/Y', strtotime($a['appointment_date'])); ?>
                                </td>
                                <td style="padding: 1rem;">
                                    <div style="font-weight: 600;"><?php echo htmlspecialchars($a['patient_name']); ?></div>
                                    <div style="font-size: 0.75rem; color: var(--text-muted);"><?php echo htmlspecialchars($a['patient_dni']); ?></div>
                                </td>
                                <td style="padding: 1rem;">
                                    <div>Dr. <?php echo htmlspecialchars($a['doctor_name']); ?></div>
                                    <div style="font-size: 0.75rem; color: var(--text-muted);"><?php echo htmlspecialchars($a['specialty_name']); ?></div>
                                </td>
                                <td style="padding: 1rem;">
                                    <span style="padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.75rem; 
                                        background: <?php 
                                            echo $a['status'] === 'scheduled' ? 'rgba(139, 92, 246, 0.1)' : 
                                                ($a['status'] === 'cancelled' ? 'rgba(239, 68, 68, 0.1)' : 'rgba(16, 185, 129, 0.1)'); 
                                        ?>; 
                                        color: <?php 
                                            echo $a['status'] === 'scheduled' ? 'var(--brand-color)' : 
                                                ($a['status'] === 'cancelled' ? 'var(--accent-rose)' : 'var(--accent-emerald)'); 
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
                                        <a href="/reception/appointment/edit/<?php echo $a['id']; ?>" class="btn-primary" style="padding: 0.4rem 0.8rem; font-size: 0.75rem; text-decoration: none; background: transparent; border: 1px solid var(--brand-color); color: var(--brand-color);">
                                            Editar
                                        </a>
                                    <?php else: ?>
                                        <span style="font-size: 0.75rem; color: var(--text-muted); font-style: italic;">Bloqueada</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($appointments)): ?>
                                <tr>
                                    <td colspan="5" style="padding: 2rem; text-align: center; color: var(--text-muted);">No hay citas registradas.</td>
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
