<!DOCTYPE html>
<html lang="es" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Citas Médicas - Cierre de Ciclo</title>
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
                    <h1 style="font-size: 1.5rem;">Cierre de Ciclo: <?php echo htmlspecialchars($appointment['patient_name']); ?></h1>
                    <p style="color: var(--text-muted);">Entrega de receta y agendamiento de próxima cita</p>
                </div>
                <a href="/reception/dashboard" style="color: var(--brand-color); text-decoration: none;">← Volver</a>
            </header>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
                
                <!-- Receta Digital -->
                <div class="glass-card" style="background: white; color: #1e293b; padding: 2rem; border-radius: 4px; box-shadow: 0 10px 25px rgba(0,0,0,0.5);">
                    <div style="display: flex; justify-content: space-between; border-bottom: 2px solid #e2e8f0; padding-bottom: 1rem; margin-bottom: 1.5rem;">
                        <div>
                            <h2 style="color: var(--brand-color); font-size: 1.25rem;">Sistema de Citas Médicas Clinic</h2>
                            <p style="font-size: 0.75rem;">Centro de Especialidades Médicas</p>
                        </div>
                        <div style="text-align: right;">
                            <p style="font-size: 0.875rem; font-weight: 600;">RECETA MÉDICA</p>
                            <p style="font-size: 0.75rem;"><?php echo date('d/m/Y'); ?></p>
                        </div>
                    </div>

                    <div style="margin-bottom: 1.5rem;">
                        <p style="font-size: 0.875rem;"><span style="font-weight: 600;">Paciente:</span> <?php echo htmlspecialchars($appointment['patient_name']); ?></p>
                        <p style="font-size: 0.875rem;"><span style="font-weight: 600;">Médico:</span> Dr. <?php echo htmlspecialchars($appointment['doctor_name']); ?></p>
                    </div>

                    <div style="min-height: 200px; padding: 1rem; border: 1px dashed #cbd5e1; border-radius: 4px; margin-bottom: 1.5rem;">
                        <p style="font-weight: 600; margin-bottom: 0.5rem; font-size: 0.875rem;">Indicaciones:</p>
                        <p style="font-size: 0.95rem; line-height: 1.6;">
                            <?php echo nl2br(htmlspecialchars($appointment['doctor_indications'])); ?>
                        </p>
                    </div>

                    <div style="display: flex; justify-content: space-between; align-items: flex-end;">
                        <div style="font-size: 0.65rem; color: #64748b;">
                            * Documento generado digitalmente por Sistema de Citas Médicas.
                        </div>
                        <div style="text-align: center; width: 150px; border-top: 1px solid #1e293b; font-size: 0.75rem; padding-top: 0.5rem;">
                            Firma Digital Médica
                        </div>
                    </div>
                </div>

                <!-- Acciones de Recepción -->
                <div style="display: flex; flex-direction: column; gap: 2rem;">
                    <div class="glass-card">
                        <h3 style="margin-bottom: 1.5rem;">Acciones de Cierre</h3>
                        <div style="display: flex; flex-direction: column; gap: 1rem;">
                            <button class="btn-primary" onclick="window.print()" style="background: var(--accent-emerald);">Imprimir Receta / Instrucciones</button>
                            <button class="btn-primary" style="background: var(--brand-color);">Agendar Próxima Cita</button>
                            <button class="btn-primary" style="background: transparent; border: 1px solid var(--border-color); color: var(--text-main);">Enviar por Email / WhatsApp</button>
                        </div>
                    </div>

                    <div class="glass-card" style="background: rgba(16, 185, 129, 0.05);">
                        <h3 style="margin-bottom: 1rem; color: var(--accent-emerald);">Ciclo Completado</h3>
                        <p style="font-size: 0.875rem; color: var(--text-muted); margin-bottom: 1.5rem;">El paciente ha pasado por todas las etapas satisfactoriamente.</p>
                        <a href="/reception/dashboard" class="btn-primary" style="display: block; text-align: center; text-decoration: none;">Volver al Panel</a>
                    </div>
                </div>

            </div>
            <?php include 'views/layout/footer.php'; ?>
        </main>
    </div>
</body>
</html>
