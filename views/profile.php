<?php
/**
 * Sistema de Citas Médicas - User Profile View
 */
$user_role = Session::get('user_role');
?>
<!DOCTYPE html>
<html lang="es" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Citas Médicas - Mi Perfil</title>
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
                    <h1 style="font-size: 1.5rem;">Configuración de Perfil</h1>
                    <p style="color: var(--text-muted);">Gestiona tu información personal y seguridad</p>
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

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 2rem;">
                
                <!-- Datos Personales (Con restricción de 14 días) -->
                <section class="glass-card">
                    <h3 style="margin-bottom: 1.5rem;">Datos Personales</h3>
                    <form action="/profile" method="POST">
                        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                        
                        <div class="form-group">
                            <label class="form-label">Nombre Completo</label>
                            <input type="text" name="full_name" class="form-input" value="<?php echo htmlspecialchars($user['full_name']); ?>" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Nombre de Usuario</label>
                            <input type="text" name="username" class="form-input" value="<?php echo htmlspecialchars($user['username']); ?>" required>
                        </div>

                        <p style="font-size: 0.75rem; color: var(--text-muted); margin-bottom: 1.5rem; display: flex; align-items: center; gap: 6px;">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink: 0; color: var(--accent-rose);"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
                            <span>Nota: Solo puedes modificar estos datos una vez cada 14 días.</span>
                        </p>

                        <button type="submit" name="update_profile" class="btn-primary">Actualizar Perfil</button>
                    </form>
                </section>

                <!-- Seguridad (Preguntas de Recuperación) -->
                <section class="glass-card">
                    <h3 style="margin-bottom: 1.5rem;">Pregunta de Seguridad</h3>
                    <p style="font-size: 0.875rem; color: var(--text-muted); margin-bottom: 1.5rem;">
                        Configura una pregunta para recuperar tu cuenta sin necesidad de correo electrónico.
                    </p>
                    <form action="/profile" method="POST">
                        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                        
                        <div class="form-group">
                            <label class="form-label">Pregunta de Seguridad</label>
                            <select name="security_question" class="form-input" style="background: var(--bg-card);">
                                <option value="¿Nombre de tu primera mascota?" <?php echo $user['security_question'] === '¿Nombre de tu primera mascota?' ? 'selected' : ''; ?>>¿Nombre de tu primera mascota?</option>
                                <option value="¿Ciudad donde naciste?" <?php echo $user['security_question'] === '¿Ciudad donde naciste?' ? 'selected' : ''; ?>>¿Ciudad donde naciste?</option>
                                <option value="¿Nombre de tu escuela primaria?" <?php echo $user['security_question'] === '¿Nombre de tu escuela primaria?' ? 'selected' : ''; ?>>¿Nombre de tu escuela primaria?</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Respuesta</label>
                            <div style="position: relative; display: flex; align-items: center; width: 100%;">
                                <input type="password" name="security_answer" class="form-input" placeholder="Tu respuesta secreta" required style="padding-right: 40px; width: 100%;">
                                <button type="button" onclick="const input = this.previousElementSibling; const isPass = input.type === 'password'; input.type = isPass ? 'text' : 'password'; this.innerHTML = isPass ? '<svg width=\'20\' height=\'20\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'currentColor\' stroke-width=\'2\' stroke-linecap=\'round\' stroke-linejoin=\'round\'><path d=\'M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24\'></path><line x1=\'1\' y1=\'1\' x2=\'23\' y2=\'23\'></line></svg>' : '<svg width=\'20\' height=\'20\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'currentColor\' stroke-width=\'2\' stroke-linecap=\'round\' stroke-linejoin=\'round\'><path d=\'M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z\'></path><circle cx=\'12\' cy=\'12\' r=\'3\'></circle></svg>';" style="position: absolute; right: 12px; background: none; border: none; color: var(--text-muted); cursor: pointer; display: flex; align-items: center; justify-content: center; padding: 0; outline: none; z-index: 10;">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                </button>
                            </div>
                        </div>

                        <button type="submit" name="update_security" class="btn-primary">Guardar Pregunta</button>
                    </form>
                </section>

            </div>
            <?php include 'views/layout/footer.php'; ?>
        </main>
    </div>
</body>
</html>
