<!DOCTYPE html>
<html lang="es" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Citas Médicas - Gestión de Especialidades</title>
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
                    <h1 style="font-size: 1.5rem;">Especialidades Médicas</h1>
                    <p style="color: var(--text-muted);">Gestiona las áreas de atención de la clínica</p>
                </div>
                <button id="theme-toggle" class="glass-card" style="padding: 0.5rem; border-radius: 50%; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; cursor: pointer;">
                    <!-- Carga dinámica -->
                </button>
            </header>

            <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 2rem;">
                
                <!-- Formulario de Creación -->
                <section class="glass-card">
                    <h3 style="margin-bottom: 1.5rem;">Nueva Especialidad</h3>
                    <form action="/admin/specialties" method="POST">
                        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                        
                        <div class="form-group">
                            <label class="form-label">Nombre</label>
                            <input type="text" name="name" class="form-input" required placeholder="Ej: Cardiología">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Descripción</label>
                            <textarea name="description" class="form-input" style="height: 100px;" placeholder="Descripción del área..."></textarea>
                        </div>

                        <button type="submit" name="create" class="btn-primary" style="width: 100%;">Registrar Área</button>
                    </form>
                </section>

                <!-- Listado de Especialidades -->
                <section class="glass-card">
                    <h3 style="margin-bottom: 1.5rem;">Áreas Registradas</h3>
                    <div style="overflow-x: auto;">
                        <table style="width: 100%; border-collapse: collapse; text-align: left;">
                            <thead>
                                <tr style="border-bottom: 1px solid var(--border-color); color: var(--text-muted); font-size: 0.875rem;">
                                    <th style="padding: 1rem;">Nombre</th>
                                    <th style="padding: 1rem;">Estado</th>
                                    <th style="padding: 1rem;">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($specialties as $s): ?>
                                <tr style="border-bottom: 1px solid var(--border-color);">
                                    <td style="padding: 1rem;"><?php echo htmlspecialchars($s['name']); ?></td>
                                    <td style="padding: 1rem;">
                                        <span style="color: <?php echo $s['active'] ? 'var(--accent-emerald)' : 'var(--accent-rose)'; ?>;">
                                            <?php echo $s['active'] ? 'Activa' : 'Inactiva'; ?>
                                        </span>
                                    </td>
                                    <td style="padding: 1rem;">
                                        <!-- Formulario rápido para alternar estado -->
                                        <form action="/admin/specialties" method="POST" style="display: inline;">
                                            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                                            <input type="hidden" name="id" value="<?php echo $s['id']; ?>">
                                            <input type="hidden" name="name" value="<?php echo $s['name']; ?>">
                                            <input type="hidden" name="description" value="<?php echo $s['description']; ?>">
                                            <?php if ($s['active']): ?>
                                                <button type="submit" name="update" style="background: none; border: none; color: var(--accent-rose); cursor: pointer;">Desactivar</button>
                                            <?php else: ?>
                                                <input type="hidden" name="active" value="on">
                                                <button type="submit" name="update" style="background: none; border: none; color: var(--accent-emerald); cursor: pointer;">Activar</button>
                                            <?php endif; ?>
                                        </form>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                <?php if (empty($specialties)): ?>
                                    <tr>
                                        <td colspan="3" style="padding: 2rem; text-align: center; color: var(--text-muted);">No hay especialidades registradas.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </section>

            </div>
            <?php include 'views/layout/footer.php'; ?>
        </main>
    </div>
</body>
</html>
