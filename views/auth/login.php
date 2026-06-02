<!DOCTYPE html>
<html lang="es" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Citas Médicas - Iniciar Sesión</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/style.css?v=1.2">
    <script>
        // Aplicación inmediata del tema para evitar parpadeos (Skill 2)
        document.documentElement.setAttribute('data-theme', localStorage.getItem('theme') || 'dark');
    </script>
    <script src="/assets/js/theme.js?v=1.2" defer></script>
</head>
<body class="auth-wrapper">
    <div class="auth-card glass-card">
        <div class="auth-header-logo-container">
            <h1 class="logo-gradient" style="font-size: 2rem; margin-bottom: 0.15rem; line-height: 1.1;">Sistema de Citas Médicas</h1>
            <p style="color: rgba(208, 196, 223, 0.85); font-size: 0.82rem; display: inline-block; vertical-align: middle; margin: 0;">Gestión de Citas Médicas Pro</p>
            <button id="theme-toggle" class="glass-card" style="padding: 0.3rem; border-radius: 50%; width: 28px; height: 28px; display: inline-flex; align-items: center; justify-content: center; cursor: pointer; border: none; margin-left: 8px; background: rgba(255, 255, 255, 0.08) !important; color: #f5f3ff !important; border: 1px solid rgba(255, 255, 255, 0.15) !important; vertical-align: middle;">
                <!-- Carga dinámica -->
            </button>
        </div>

        <?php if (!empty($error)): ?>
            <div style="color: var(--accent-rose); background: rgba(244, 63, 94, 0.1); border: 1px solid rgba(244, 63, 94, 0.2); padding: 0.75rem; border-radius: 8px; margin-bottom: 1.5rem; text-align: center; font-size: 0.875rem;">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div style="color: var(--accent-emerald); background: rgba(16, 185, 129, 0.1); border: 1px solid rgba(16, 185, 129, 0.2); padding: 0.75rem; border-radius: 8px; margin-bottom: 1.5rem; text-align: center; font-size: 0.875rem;">
                <?php echo htmlspecialchars($success); ?>
            </div>
        <?php endif; ?>

        <form action="/login" method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token'] ?? ''; ?>">
            
            <div class="form-group">
                <label class="form-label">Usuario</label>
                <input type="text" name="username" class="form-input" required placeholder="Ingresa tu usuario">
            </div>

            <div class="form-group" style="margin-bottom: 2rem;">
                <label class="form-label">Contraseña</label>
                <div style="position: relative; display: flex; align-items: center; width: 100%;">
                    <input type="password" name="password" class="form-input" required placeholder="••••••••" style="padding-right: 40px; width: 100%;">
                    <button type="button" onclick="const input = this.previousElementSibling; const isPass = input.type === 'password'; input.type = isPass ? 'text' : 'password'; this.innerHTML = isPass ? '<svg width=\'20\' height=\'20\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'currentColor\' stroke-width=\'2\' stroke-linecap=\'round\' stroke-linejoin=\'round\'><path d=\'M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24\'></path><line x1=\'1\' y1=\'1\' x2=\'23\' y2=\'23\'></line></svg>' : '<svg width=\'20\' height=\'20\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'currentColor\' stroke-width=\'2\' stroke-linecap=\'round\' stroke-linejoin=\'round\'><path d=\'M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z\'></path><circle cx=\'12\' cy=\'12\' r=\'3\'></circle></svg>';" style="position: absolute; right: 12px; background: none; border: none; color: var(--text-muted); cursor: pointer; display: flex; align-items: center; justify-content: center; padding: 0; outline: none; z-index: 10;">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn-primary" style="width: 100%;">Acceder al Sistema</button>
        </form>

        <div style="margin-top: 1.5rem; text-align: center;">
            <a href="/recovery" style="color: var(--brand-color); text-decoration: none; font-size: 0.875rem;">¿Olvidaste tu contraseña?</a>
        </div>
    </div>
</body>
</html>
