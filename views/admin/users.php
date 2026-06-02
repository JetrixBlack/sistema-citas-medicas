<!DOCTYPE html>
<html lang="es" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Citas Médicas - Gestión de Usuarios</title>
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
                    <h1 style="font-size: 1.5rem;">Gestión de Usuarios</h1>
                    <p style="color: var(--text-muted);">Crea y administra cuentas del personal clínico</p>
                </div>
                <button id="theme-toggle" class="glass-card" style="padding: 0.5rem; border-radius: 50%; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; cursor: pointer;">
                    <!-- Carga dinámica -->
                </button>
            </header>

            <?php if (isset($message)): ?>
                <div class="glass-card" style="margin-bottom: 2rem; border-color: <?php echo $message['type'] === 'success' ? 'var(--accent-emerald)' : 'var(--accent-rose)'; ?>; color: <?php echo $message['type'] === 'success' ? 'var(--accent-emerald)' : 'var(--accent-rose)'; ?>;">
                    <?php echo $message['text']; ?>
                </div>
            <?php endif; ?>

            <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 2rem;">
                
                <!-- Formulario de Registro -->
                <section class="glass-card">
                    <h3 style="margin-bottom: 1.5rem;">Nuevo Usuario</h3>
                    <form action="/admin/users" method="POST">
                        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                        
                        <div class="form-group">
                            <label class="form-label">Nombre Completo</label>
                            <input type="text" name="full_name" class="form-input" required placeholder="Nombre del usuario">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Usuario (Username)</label>
                            <input type="text" name="username" class="form-input" required placeholder="Ej: jdoe">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Rol</label>
                            <select name="role_name" id="role_select" class="form-input" style="background: var(--bg-card);" onchange="toggleSpecialty(this.value)">
                                <?php 
                                $role_map = [
                                    'admin' => 'Administrador',
                                    'doctor' => 'Médico',
                                    'receptionist' => 'Recepcionista',
                                    'nurse' => 'Enfermería'
                                ];
                                foreach ($roles as $role): 
                                ?>
                                    <option value="<?php echo $role['name']; ?>"><?php echo $role_map[$role['name']] ?? ucfirst($role['name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div id="specialty_container" class="form-group" style="display: none;">
                            <label class="form-label">Asignar a Especialidad / Departamento</label>
                            <select name="specialty_id" class="form-input" style="background: var(--bg-card);">
                                <option value="">-- General / Sin Departamento --</option>
                                <?php foreach ($specialties as $spec): ?>
                                    <option value="<?php echo $spec['id']; ?>"><?php echo $spec['name']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Contraseña Temporal</label>
                            <div style="position: relative; display: flex; align-items: center; width: 100%;">
                                <input type="password" name="password" class="form-input" required placeholder="••••••••" style="padding-right: 40px; width: 100%;">
                                <button type="button" onclick="const input = this.previousElementSibling; const isPass = input.type === 'password'; input.type = isPass ? 'text' : 'password'; this.innerHTML = isPass ? '<svg width=\'20\' height=\'20\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'currentColor\' stroke-width=\'2\' stroke-linecap=\'round\' stroke-linejoin=\'round\'><path d=\'M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24\'></path><line x1=\'1\' y1=\'1\' x2=\'23\' y2=\'23\'></line></svg>' : '<svg width=\'20\' height=\'20\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'currentColor\' stroke-width=\'2\' stroke-linecap=\'round\' stroke-linejoin=\'round\'><path d=\'M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z\'></path><circle cx=\'12\' cy=\'12\' r=\'3\'></circle></svg>';" style="position: absolute; right: 12px; background: none; border: none; color: var(--text-muted); cursor: pointer; display: flex; align-items: center; justify-content: center; padding: 0; outline: none; z-index: 10;">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                </button>
                            </div>
                        </div>

                        <button type="submit" name="create_user" class="btn-primary" style="width: 100%;">Registrar Usuario</button>
                    </form>
                </section>

                <!-- Listado de Usuarios Categorizado -->
                <section style="display: flex; flex-direction: column; gap: 2rem;">
                    
                    <!-- PERSONAL CLÍNICO -->
                    <div class="glass-card">
                        <h3 style="margin-bottom: 1.5rem; color: var(--brand-color);">Personal Clínico / Staff</h3>
                        <div style="overflow-x: auto;">
                            <table style="width: 100%; border-collapse: collapse; text-align: left;">
                                <thead>
                                    <tr style="border-bottom: 1px solid var(--border-color); color: var(--text-muted); font-size: 0.875rem;">
                                        <th style="padding: 1rem;">Nombre</th>
                                        <th style="padding: 1rem;">Rol</th>
                                        <th style="padding: 1rem;">Departamento</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($users as $u): if($u['role_name'] !== 'patient'): ?>
                                    <tr style="border-bottom: 1px solid var(--border-color);">
                                        <td style="padding: 1rem;"><?php echo htmlspecialchars($u['full_name']); ?></td>
                                        <td style="padding: 1rem;">
                                            <span style="padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.75rem; background: rgba(139, 92, 246, 0.1); color: var(--brand-color);">
                                                <?php 
                                                $role_map = ['admin' => 'Administrador', 'doctor' => 'Médico', 'receptionist' => 'Recepcionista', 'nurse' => 'Enfermería'];
                                                echo $role_map[$u['role_name']] ?? ucfirst($u['role_name']); 
                                                ?>
                                            </span>
                                        </td>
                                        <td style="padding: 1rem; color: var(--text-muted);">
                                            <?php echo htmlspecialchars($u['specialty_name'] ?? 'General'); ?>
                                        </td>
                                    </tr>
                                    <?php endif; endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- PACIENTES -->
                    <div class="glass-card">
                        <h3 style="margin-bottom: 1.5rem; color: var(--accent-emerald);">Pacientes Registrados</h3>
                        <div style="overflow-x: auto;">
                            <table style="width: 100%; border-collapse: collapse; text-align: left;">
                                <thead>
                                    <tr style="border-bottom: 1px solid var(--border-color); color: var(--text-muted); font-size: 0.875rem;">
                                        <th style="padding: 1rem;">Nombre</th>
                                        <th style="padding: 1rem;">Usuario</th>
                                        <th style="padding: 1rem;">Registro</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($users as $u): if($u['role_name'] === 'patient'): ?>
                                    <tr style="border-bottom: 1px solid var(--border-color);">
                                        <td style="padding: 1rem;"><?php echo htmlspecialchars($u['full_name']); ?></td>
                                        <td style="padding: 1rem; color: var(--brand-color);"><?php echo htmlspecialchars($u['username']); ?></td>
                                        <td style="padding: 1rem; font-size: 0.875rem; color: var(--text-muted);">
                                            <?php echo date('d/m/Y', strtotime($u['created_at'])); ?>
                                        </td>
                                    </tr>
                                    <?php endif; endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                </section>

            </div>
            <?php include 'views/layout/footer.php'; ?>
        </main>
    </div>
    <script>
        function toggleSpecialty(role) {
            const container = document.getElementById('specialty_container');
            if (role === 'receptionist' || role === 'nurse' || role === 'doctor') {
                container.style.display = 'block';
            } else {
                container.style.display = 'none';
            }
        }
    </script>
</body>
</html>
