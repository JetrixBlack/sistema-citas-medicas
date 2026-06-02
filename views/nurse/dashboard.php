<!DOCTYPE html>
<html lang="es" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Citas Médicas - Enfermería (Triaje)</title>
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
                    <h1 style="font-size: 1.5rem;">Sala de Triaje</h1>
                    <p style="color: var(--text-muted);">Pacientes en espera de toma de signos vitales</p>
                </div>
                <button id="theme-toggle" class="glass-card" style="padding: 0.5rem; border-radius: 50%; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; cursor: pointer;">
                    <!-- Carga dinámica -->
                </button>
            </header>

            <!-- Pacientes en espera -->
            <section>
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                    <h3 style="margin: 0;">Lista de Espera Activa</h3>
                    <span style="background: rgba(139, 92, 246, 0.2); color: var(--brand-color); padding: 0.25rem 1rem; border-radius: 20px; font-weight: 600; font-size: 0.875rem;">
                        <?php echo count($appointments); ?> Pacientes
                    </span>
                </div>

                <?php if (empty($appointments)): ?>
                    <div class="glass-card" style="text-align: center; padding: 3rem; color: var(--text-muted);">
                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin: 0 auto 1rem; opacity: 0.5; color: var(--accent-emerald);"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                        <h3>No hay pacientes en espera</h3>
                        <p>El área de triaje está despejada.</p>
                    </div>
                <?php else: ?>
                    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1.5rem;">
                        <?php foreach ($appointments as $a): ?>
                            <div class="glass-card" style="position: relative; display: flex; flex-direction: column; justify-content: space-between; border-top: 4px solid <?php echo $a['status'] === 'triage' ? 'var(--accent-emerald)' : 'var(--brand-color)'; ?>;">
                                
                                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1rem;">
                                    <div>
                                        <div style="font-size: 1.25rem; font-weight: 600; color: var(--text-main); margin-bottom: 0.25rem;">
                                            <?php echo htmlspecialchars($a['patient_name']); ?>
                                        </div>
                                        <div style="font-size: 0.875rem; color: var(--text-muted); display: flex; align-items: center; gap: 0.5rem;">
                                            <span style="display: inline-flex; align-items: center; gap: 4px;">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                                                Llegada:
                                            </span>
                                            <strong style="color: var(--text-main);"><?php echo !empty($a['check_in_time']) ? date('H:i', strtotime($a['check_in_time'])) : '--:--'; ?></strong>
                                        </div>
                                    </div>
                                    <div style="background: rgba(255, 255, 255, 0.05); padding: 0.5rem; border-radius: 8px; text-align: center;">
                                        <div style="font-size: 0.75rem; color: var(--text-muted); margin-bottom: 2px;">DESTINO</div>
                                        <div style="font-weight: 600; font-size: 0.875rem; color: var(--brand-color);">Dr. <?php echo htmlspecialchars(explode(' ', $a['doctor_name'])[0]); ?></div>
                                    </div>
                                </div>

                                <div style="margin-bottom: 1.5rem; font-size: 0.875rem;">
                                    <span style="display: inline-block; padding: 0.25rem 0.75rem; border-radius: 20px; background: rgba(255,255,255,0.05); border: 1px solid var(--border-color);">
                                        <?php echo htmlspecialchars($a['specialty_name']); ?>
                                    </span>
                                </div>

                                <div>
                                    <?php if ($a['status'] === 'triage'): ?>
                                        <a href="/nurse/triage/<?php echo $a['id']; ?>" class="btn-primary" style="display: block; text-align: center; text-decoration: none; background: var(--accent-emerald); font-size: 1.1rem; padding: 1rem; box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);">
                                            INICIAR TRIAJE
                                        </a>
                                    <?php else: ?>
                                        <a href="/nurse/treatment/<?php echo $a['id']; ?>" class="btn-primary" style="display: block; text-align: center; text-decoration: none; background: var(--brand-color); font-size: 1.1rem; padding: 1rem; box-shadow: 0 4px 15px rgba(139, 92, 246, 0.3);">
                                            APLICAR TRATAMIENTO
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>
            <?php include 'views/layout/footer.php'; ?>
        </main>
    </div>
</body>
</html>
