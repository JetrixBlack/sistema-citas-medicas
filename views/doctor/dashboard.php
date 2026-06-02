<!DOCTYPE html>
<html lang="es" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Citas Médicas - Consultorio Médico</title>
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
                    <h1 style="font-size: 1.5rem;">Pacientes en Espera</h1>
                    <p style="color: var(--text-muted);">Citas con triaje completado y listas para consulta</p>
                </div>
                <button id="theme-toggle" class="glass-card" style="padding: 0.5rem; border-radius: 50%; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; cursor: pointer;">
                    <!-- Carga dinámica -->
                </button>
            </header>

            <!-- Pacientes en espera -->
            <section>
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                    <h3 style="margin: 0;">Cola de Consulta Activa</h3>
                    <span style="background: rgba(16, 185, 129, 0.2); color: var(--accent-emerald); padding: 0.25rem 1rem; border-radius: 20px; font-weight: 600; font-size: 0.875rem;">
                        <?php echo count($appointments); ?> Pacientes Esperando
                    </span>
                </div>

                <?php if (empty($appointments)): ?>
                    <div class="glass-card" style="text-align: center; padding: 4rem; color: var(--text-muted);">
                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin: 0 auto 1rem; opacity: 0.5;"><path d="M18 8h1a4 4 0 0 1 0 8h-1"></path><path d="M2 8h16v9a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4V8z"></path><line x1="6" y1="1" x2="6" y2="4"></line><line x1="10" y1="1" x2="10" y2="4"></line><line x1="14" y1="1" x2="14" y2="4"></line></svg>
                        <h3 style="font-size: 1.25rem;">No hay pacientes listos para consulta</h3>
                        <p>Aprovecha para descansar o revisar historias clínicas pasadas.</p>
                    </div>
                <?php else: ?>
                    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 1.5rem;">
                        <?php foreach ($appointments as $a): ?>
                            <div class="glass-card" style="display: flex; flex-direction: column; justify-content: space-between; border-top: 4px solid var(--accent-emerald); transition: transform 0.2s, box-shadow 0.2s;">
                                
                                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1.5rem;">
                                    <div>
                                        <div style="font-size: 1.35rem; font-weight: 600; color: var(--text-main); margin-bottom: 0.25rem;">
                                            <?php echo htmlspecialchars($a['patient_name']); ?>
                                        </div>
                                    <div style="font-size: 0.875rem; color: var(--text-muted); display: flex; align-items: center; gap: 0.5rem;">
                                        <span style="opacity: 0.7; display: inline-flex; align-items: center; gap: 4px;">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                                            Tiempo en sala:
                                        </span>
                                        <strong style="color: var(--text-main); font-family: monospace; font-size: 1rem;">
                                            <?php echo !empty($a['check_in_time']) ? date('H:i', strtotime($a['check_in_time'])) : '--:--'; ?>
                                        </strong>
                                    </div>
                                </div>
                                <div style="background: rgba(16, 185, 129, 0.1); padding: 0.5rem 0.8rem; border-radius: 10px; text-align: center; border: 1px solid rgba(16, 185, 129, 0.2);">
                                    <div style="font-size: 0.7rem; color: var(--text-muted); text-transform: uppercase; letter-spacing: 1px;">Estado</div>
                                    <div style="font-weight: 600; font-size: 0.875rem; color: var(--accent-emerald);">Triaje OK</div>
                                </div>
                            </div>

                            <a href="/doctor/consultation/<?php echo $a['id']; ?>" class="btn-primary" style="display: flex; align-items: center; justify-content: center; gap: 8px; text-align: center; text-decoration: none; background: transparent; border: 2px solid var(--accent-emerald); color: var(--accent-emerald); font-size: 1.1rem; padding: 1rem; border-radius: 12px; font-weight: 600; transition: all 0.3s;" onmouseover="this.style.background='var(--accent-emerald)'; this.style.color='white'; this.style.boxShadow='0 4px 15px rgba(16,185,129,0.4)';" onmouseout="this.style.background='transparent'; this.style.color='var(--accent-emerald)'; this.style.boxShadow='none';">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><polyline points="16 11 18 13 22 9"></polyline></svg>
                                <span>ATENDER PACIENTE</span>
                            </a>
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
