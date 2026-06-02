<!DOCTYPE html>
<html lang="es" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Citas Médicas - Tratamiento Post-Consulta</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/style.css?v=1.2">
    <script>
        document.documentElement.setAttribute('data-theme', localStorage.getItem('theme') || 'dark');
    </script>
</head>
<body>
    <div class="dashboard-container">
        <?php include 'views/layout/sidebar.php'; ?>

        <main class="main-content">
            <header style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                <div>
                    <h1 style="font-size: 1.5rem;">Tratamiento: <?php echo htmlspecialchars($appointment['patient_name']); ?></h1>
                    <p style="color: var(--text-muted);">Ejecución de indicaciones médicas post-consulta</p>
                </div>
                <a href="/nurse/dashboard" style="color: var(--brand-color); text-decoration: none;">← Volver</a>
            </header>

            <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 2rem;">
                
                <!-- Columna 1: Instrucciones del Médico -->
                <div class="glass-card" style="position: relative; border-left: 5px solid var(--accent-emerald);">
                    <div style="position: absolute; top: 15px; right: 20px; color: var(--accent-emerald); opacity: 0.08;">
                        <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="display: block;"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline></svg>
                    </div>
                    <h3 style="font-size: 1.25rem; margin-bottom: 0.5rem; color: var(--accent-emerald);">Receta / Indicaciones Médicas</h3>
                    <p style="color: var(--text-muted); font-size: 0.875rem; margin-bottom: 1.5rem;">Prescritas por: <strong>Dr. <?php echo htmlspecialchars($appointment['doctor_name']); ?></strong></p>
                    
                    <div style="background: rgba(0, 0, 0, 0.2); padding: 2rem; border-radius: 8px; color: var(--text-main); line-height: 1.8; font-family: monospace; font-size: 1.1rem; border: 1px dashed var(--border-color);">
                        <?php echo nl2br(htmlspecialchars($appointment['doctor_indications'])); ?>
                    </div>
                </div>

                <!-- Columna 2: Registro de Aplicación -->
                <section class="glass-card" style="display: flex; flex-direction: column;">
                    <h3 style="margin-bottom: 1.5rem;">Registro de Procedimiento</h3>
                    <form action="/nurse/treatment/<?php echo $appointment['id']; ?>" method="POST" style="flex-grow: 1; display: flex; flex-direction: column; justify-content: space-between;">
                        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                        
                        <div class="form-group" style="flex-grow: 1;">
                            <label class="form-label" style="font-weight: 600;">Notas de Enfermería</label>
                            <textarea name="treatment_notes" class="form-input" style="height: 250px; background: rgba(0,0,0,0.2); font-size: 1.1rem; padding: 1.5rem;" required placeholder="Ej: Se administra inyección intramuscular de diclofenaco según indicación. Paciente no presenta reacciones adversas..."></textarea>
                        </div>

                        <button type="submit" class="btn-primary" style="width: 100%; height: 80px; font-size: 1.25rem; font-weight: 700; background: var(--accent-emerald); box-shadow: 0 4px 20px rgba(16, 185, 129, 0.4); text-transform: uppercase; letter-spacing: 1px; display: flex; align-items: center; justify-content: center; gap: 8px;">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink: 0;"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                            <span>Confirmar y Finalizar Cita</span>
                        </button>
                    </form>
                </section>

            </div>
            <?php include 'views/layout/footer.php'; ?>
        </main>
    </div>
</body>
</html>
