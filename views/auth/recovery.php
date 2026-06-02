<!DOCTYPE html>
<html lang="es" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Citas Médicas - Recuperar Contraseña</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/style.css?v=1.2">
    <script>
        document.documentElement.setAttribute('data-theme', localStorage.getItem('theme') || 'dark');
    </script>
    <style>
        /* Estilos Premium para el Wizard de Recuperación */
        .wizard-steps {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2.5rem;
            position: relative;
            padding: 0 10px;
        }
        
        .wizard-steps::before {
            content: '';
            position: absolute;
            top: 18px;
            left: 0;
            right: 0;
            height: 2px;
            background: rgba(255, 255, 255, 0.08);
            z-index: 1;
        }

        .wizard-progress-bar {
            position: absolute;
            top: 18px;
            left: 0;
            height: 2px;
            background: linear-gradient(90deg, var(--brand-color, #0d9488), #06b6d4);
            width: 0%;
            z-index: 1;
            transition: width 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .step-node {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #1e293b;
            border: 2px solid rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 0.95rem;
            color: var(--text-muted, #94a3b8);
            z-index: 2;
            transition: all 0.3s ease;
            position: relative;
        }

        .step-node.active {
            border-color: var(--brand-color, #0d9488);
            color: #ffffff;
            background: var(--brand-color, #0d9488);
            box-shadow: 0 0 15px rgba(13, 148, 136, 0.4);
        }

        .step-node.completed {
            border-color: #10b981;
            color: #ffffff;
            background: #10b981;
            box-shadow: 0 0 15px rgba(16, 185, 129, 0.3);
        }

        .step-label {
            position: absolute;
            top: 45px;
            font-size: 0.72rem;
            font-weight: 500;
            white-space: nowrap;
            color: var(--text-muted, #94a3b8);
            transition: color 0.3s;
        }

        .step-node.active .step-label {
            color: #ffffff;
            font-weight: 600;
        }

        .step-node.completed .step-label {
            color: #10b981;
        }

        .wizard-pane {
            display: none;
            animation: slideIn 0.4s cubic-bezier(0.4, 0, 0.2, 1) forwards;
        }

        .wizard-pane.active {
            display: block;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .success-checkmark {
            width: 72px;
            height: 72px;
            margin: 0 auto 1.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(16, 185, 129, 0.1);
            border: 2px solid #10b981;
            border-radius: 50%;
            color: #10b981;
            font-size: 2.2rem;
            box-shadow: 0 0 20px rgba(16, 185, 129, 0.2);
            animation: scaleUp 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
        }

        @keyframes scaleUp {
            from {
                transform: scale(0.6);
                opacity: 0;
            }
            to {
                transform: scale(1);
                opacity: 1;
            }
        }

        .error-alert {
            display: none;
            color: var(--accent-rose, #f43f5e);
            background: rgba(244, 63, 94, 0.08);
            border: 1px solid rgba(244, 63, 94, 0.15);
            padding: 0.75rem 1rem;
            border-radius: 8px;
            font-size: 0.875rem;
            margin-bottom: 1.5rem;
            text-align: center;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
    </style>
</head>
<body class="auth-wrapper">
    <div class="auth-card glass-card" style="max-width: 440px; width: 100%;">
        <div class="auth-header-logo-container">
            <h1 class="logo-gradient" style="font-size: 2rem; margin-bottom: 0.15rem; font-weight: 600; line-height: 1.1;">Sistema de Citas Médicas</h1>
            <p style="color: rgba(208, 196, 223, 0.85); font-size: 0.85rem; margin: 0;">Recuperación de Contraseña</p>
        </div>

        <!-- Indicador de Pasos -->
        <div class="wizard-steps">
            <div class="wizard-progress-bar" id="progressBar"></div>
            <div class="step-node active" id="stepNode1">
                1
                <span class="step-label">Usuario</span>
            </div>
            <div class="step-node" id="stepNode2">
                2
                <span class="step-label">Seguridad</span>
            </div>
            <div class="step-node" id="stepNode3">
                3
                <span class="step-label">Contraseña</span>
            </div>
            <div class="step-node" id="stepNode4">
                ✓
                <span class="step-label">Listo</span>
            </div>
        </div>

        <!-- Mensaje de Error Dinámico -->
        <div class="error-alert" id="errorAlert"></div>

        <input type="hidden" id="csrfToken" value="<?php echo $_SESSION['csrf_token'] ?? ''; ?>">

        <!-- PASO 1: Ingreso de Usuario -->
        <div class="wizard-pane active" id="pane1">
            <form id="formStep1" onsubmit="submitStep1(event)">
                <div class="form-group" style="margin-bottom: 1.5rem;">
                    <label class="form-label">Usuario</label>
                    <input type="text" id="usernameInput" class="form-input" required placeholder="Ingresa tu nombre de usuario" autocomplete="username">
                </div>
                <button type="submit" class="btn-primary" style="width: 100%; display: flex; align-items: center; justify-content: center; gap: 8px;">
                    <span>Siguiente Paso</span>
                    <span>→</span>
                </button>
            </form>

        </div>

        <!-- PASO 2: Responder Pregunta de Seguridad -->
        <div class="wizard-pane" id="pane2">
            <div style="background: rgba(255, 255, 255, 0.03); border: 1px solid rgba(255, 255, 255, 0.05); padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem;">
                <p style="font-size: 0.8rem; text-transform: uppercase; color: var(--text-muted); margin-bottom: 0.25rem; font-weight: 600; letter-spacing: 0.05em;">Pregunta de Seguridad</p>
                <p id="securityQuestionDisplay" style="font-weight: 500; color: #ffffff; font-size: 1.05rem;"></p>
            </div>
            
            <form id="formStep2" onsubmit="submitStep2(event)">
                <div class="form-group" style="margin-bottom: 1.5rem;">
                    <label class="form-label">Tu Respuesta</label>
                    <input type="text" id="securityAnswerInput" class="form-input" required placeholder="Ingresa la respuesta de seguridad" autocomplete="off">
                </div>
                <button type="submit" class="btn-primary" style="width: 100%; display: flex; align-items: center; justify-content: center; gap: 8px;">
                    <span>Verificar Respuesta</span>
                    <span>→</span>
                </button>
            </form>
        </div>

        <!-- PASO 3: Nueva Contraseña -->
        <div class="wizard-pane" id="pane3">
            <form id="formStep3" onsubmit="submitStep3(event)">
                <div class="form-group" style="margin-bottom: 1rem;">
                    <label class="form-label">Nueva Contraseña</label>
                    <div style="position: relative; display: flex; align-items: center; width: 100%;">
                        <input type="password" id="newPasswordInput" class="form-input" required placeholder="Mínimo 6 caracteres" autocomplete="new-password" style="padding-right: 40px; width: 100%;">
                        <button type="button" onclick="const input = this.previousElementSibling; const isPass = input.type === 'password'; input.type = isPass ? 'text' : 'password'; this.innerHTML = isPass ? '<svg width=\'20\' height=\'20\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'currentColor\' stroke-width=\'2\' stroke-linecap=\'round\' stroke-linejoin=\'round\'><path d=\'M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24\'></path><line x1=\'1\' y1=\'1\' x2=\'23\' y2=\'23\'></line></svg>' : '<svg width=\'20\' height=\'20\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'currentColor\' stroke-width=\'2\' stroke-linecap=\'round\' stroke-linejoin=\'round\'><path d=\'M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z\'></path><circle cx=\'12\' cy=\'12\' r=\'3\'></circle></svg>';" style="position: absolute; right: 12px; background: none; border: none; color: var(--text-muted); cursor: pointer; display: flex; align-items: center; justify-content: center; padding: 0; outline: none; z-index: 10;">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                        </button>
                    </div>
                </div>
                <div class="form-group" style="margin-bottom: 1.5rem;">
                    <label class="form-label">Confirmar Contraseña</label>
                    <div style="position: relative; display: flex; align-items: center; width: 100%;">
                        <input type="password" id="confirmPasswordInput" class="form-input" required placeholder="Repite la contraseña" autocomplete="new-password" style="padding-right: 40px; width: 100%;">
                        <button type="button" onclick="const input = this.previousElementSibling; const isPass = input.type === 'password'; input.type = isPass ? 'text' : 'password'; this.innerHTML = isPass ? '<svg width=\'20\' height=\'20\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'currentColor\' stroke-width=\'2\' stroke-linecap=\'round\' stroke-linejoin=\'round\'><path d=\'M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24\'></path><line x1=\'1\' y1=\'1\' x2=\'23\' y2=\'23\'></line></svg>' : '<svg width=\'20\' height=\'20\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'currentColor\' stroke-width=\'2\' stroke-linecap=\'round\' stroke-linejoin=\'round\'><path d=\'M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z\'></path><circle cx=\'12\' cy=\'12\' r=\'3\'></circle></svg>';" style="position: absolute; right: 12px; background: none; border: none; color: var(--text-muted); cursor: pointer; display: flex; align-items: center; justify-content: center; padding: 0; outline: none; z-index: 10;">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                        </button>
                    </div>
                </div>
                <button type="submit" class="btn-primary" style="width: 100%; display: flex; align-items: center; justify-content: center; gap: 8px;">
                    <span>Restablecer Contraseña</span>
                    <span>✓</span>
                </button>
            </form>
        </div>

        <!-- PASO 4: Éxito total -->
        <div class="wizard-pane" id="pane4" style="text-align: center;">
            <div class="success-checkmark">✓</div>
            <h3 style="font-size: 1.4rem; margin-bottom: 0.5rem; font-weight: 600; color: #ffffff;">¡Excelente!</h3>
            <p style="color: var(--text-muted); margin-bottom: 2rem; font-size: 0.95rem; line-height: 1.5;">Contraseña modificada exitosamente. Ya puedes ingresar al portal clínico con tus nuevas credenciales.</p>
            
            <a href="/login" class="btn-primary" style="text-decoration: none; display: inline-flex; align-items: center; justify-content: center; width: 100%;">
                Acceder al Sistema
            </a>
        </div>
        
        <!-- Volver al login universal (se oculta en el paso 4) -->
        <div id="backToLoginContainer" style="margin-top: 1.5rem; text-align: center; border-top: 1px solid rgba(255, 255, 255, 0.05); padding-top: 1.25rem;">
            <a href="/login" style="color: var(--text-muted); text-decoration: none; font-size: 0.875rem; display: inline-flex; align-items: center; gap: 6px; transition: color 0.2s;" onmouseover="this.style.color='var(--brand-color)'" onmouseout="this.style.color='var(--text-muted)'">
                <span>← Volver al inicio de sesión</span>
            </a>
        </div>
    </div>

    <script>
        let currentStep = 1;
        const totalSteps = 4;
        
        const csrfToken = document.getElementById('csrfToken').value;
        const errorAlert = document.getElementById('errorAlert');

        function showError(msg) {
            errorAlert.textContent = msg;
            errorAlert.style.display = 'block';
        }

        function hideError() {
            errorAlert.style.display = 'none';
        }

        function setStep(step) {
            hideError();
            
            // Ocultar todos los paneles
            document.querySelectorAll('.wizard-pane').forEach((pane, idx) => {
                pane.classList.remove('active');
            });
            
            // Mostrar panel activo
            document.getElementById(`pane${step}`).classList.add('active');
            
            // Actualizar barra de progreso
            const progressPercent = ((step - 1) / (totalSteps - 1)) * 100;
            document.getElementById('progressBar').style.width = `${progressPercent}%`;

            // Actualizar nodos visuales
            for (let i = 1; i <= totalSteps; i++) {
                const node = document.getElementById(`stepNode${i}`);
                node.classList.remove('active', 'completed');
                
                if (i < step) {
                    node.classList.add('completed');
                } else if (i === step) {
                    node.classList.add('active');
                }
            }
            
            // Mostrar/Ocultar botón universal de volver al login
            const backBtn = document.getElementById('backToLoginContainer');
            if (backBtn) {
                backBtn.style.display = (step === 4) ? 'none' : 'block';
            }

            currentStep = step;
        }

        // PASO 1: Enviar usuario
        async function submitStep1(event) {
            event.preventDefault();
            hideError();
            
            const username = document.getElementById('usernameInput').value.trim();
            if (!username) return;

            const formData = new FormData();
            formData.append('csrf_token', csrfToken);
            formData.append('action', 'verify_user');
            formData.append('username', username);

            try {
                const response = await fetch('/recovery', {
                    method: 'POST',
                    body: formData
                });
                const data = await response.json();
                
                if (data.success) {
                    document.getElementById('securityQuestionDisplay').textContent = data.question;
                    setStep(2);
                } else {
                    showError(data.message || 'Error al verificar el usuario.');
                }
            } catch (err) {
                showError('Error en la comunicación con el servidor. Por favor intente más tarde.');
            }
        }

        // PASO 2: Enviar respuesta de seguridad
        async function submitStep2(event) {
            event.preventDefault();
            hideError();
            
            const answer = document.getElementById('securityAnswerInput').value.trim();
            if (!answer) return;

            const formData = new FormData();
            formData.append('csrf_token', csrfToken);
            formData.append('action', 'verify_answer');
            formData.append('security_answer', answer);

            try {
                const response = await fetch('/recovery', {
                    method: 'POST',
                    body: formData
                });
                const data = await response.json();
                
                if (data.success) {
                    setStep(3);
                } else {
                    showError(data.message || 'Respuesta incorrecta.');
                }
            } catch (err) {
                showError('Error en la comunicación con el servidor. Por favor intente más tarde.');
            }
        }

        // PASO 3: Enviar nueva contraseña
        async function submitStep3(event) {
            event.preventDefault();
            hideError();
            
            const newPassword = document.getElementById('newPasswordInput').value;
            const confirmPassword = document.getElementById('confirmPasswordInput').value;

            if (newPassword.length < 6) {
                showError('La contraseña debe tener al menos 6 caracteres.');
                return;
            }

            if (newPassword !== confirmPassword) {
                showError('Las contraseñas ingresadas no coinciden.');
                return;
            }

            const formData = new FormData();
            formData.append('csrf_token', csrfToken);
            formData.append('action', 'reset_password');
            formData.append('new_password', newPassword);

            try {
                const response = await fetch('/recovery', {
                    method: 'POST',
                    body: formData
                });
                const data = await response.json();
                
                if (data.success) {
                    setStep(4);
                } else {
                    showError(data.message || 'No se pudo restablecer la contraseña.');
                }
            } catch (err) {
                showError('Error en la comunicación con el servidor. Por favor intente más tarde.');
            }
        }
    </script>
</body>
</html>
