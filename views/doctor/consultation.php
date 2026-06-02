<!DOCTYPE html>
<html lang="es" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Citas Médicas - Consulta Ejecutiva</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/style.css?v=1.3">
    <script>
        document.documentElement.setAttribute('data-theme', localStorage.getItem('theme') || 'dark');
    </script>
    <style>
        .executive-header {
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.05), rgba(0,0,0,0));
            border-left: 5px solid var(--accent-emerald);
            padding: 1.5rem;
            margin-bottom: 2rem;
            position: relative;
        }
        
        /* Monitor Style Vitals */
        .vitals-monitor {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
            gap: 1rem;
            background: rgba(0,0,0,0.3);
            padding: 1.5rem;
            border-radius: 12px;
            margin-top: 1.5rem;
            border: 1px solid rgba(255,255,255,0.05);
            box-shadow: inset 0 0 20px rgba(0,0,0,0.5);
        }
        .vital-item { 
            text-align: center; 
            padding: 0.5rem;
            background: rgba(255,255,255,0.02);
            border-radius: 8px;
            border: 1px solid rgba(255,255,255,0.02);
        }
        .vital-val { 
            font-size: 1.5rem; 
            font-weight: 700; 
            display: block; 
            color: var(--accent-emerald);
            font-family: 'Courier New', Courier, monospace;
            text-shadow: 0 0 10px rgba(16, 185, 129, 0.3);
        }
        .vital-label { 
            font-size: 0.7rem; 
            color: var(--text-muted); 
            text-transform: uppercase; 
            letter-spacing: 1px;
            margin-top: 5px;
            display: block;
        }
        .vital-label { font-size: 0.7rem; color: var(--text-muted); text-transform: uppercase; }

        /* Neon Pills */
        .quick-btn {
            background: rgba(139, 92, 246, 0.05);
            border: 1px solid rgba(139, 92, 246, 0.3);
            color: var(--text-main);
            padding: 0.75rem 1rem;
            border-radius: 20px;
            cursor: pointer;
            text-align: center;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            font-size: 0.875rem;
            position: relative;
            overflow: hidden;
        }
        .quick-btn:hover { 
            background: rgba(139, 92, 246, 0.2); 
            border-color: var(--brand-color);
            color: white; 
            transform: translateY(-2px); 
            box-shadow: 0 0 15px rgba(139, 92, 246, 0.4);
        }

        .btn-confirm {
            background: #10b981;
            color: white;
            border: none;
            padding: 1.5rem;
            border-radius: 15px;
            font-weight: 700;
            font-size: 1.1rem;
            cursor: pointer;
            width: 100%;
            margin-bottom: 1.5rem;
            box-shadow: 0 10px 20px rgba(16, 185, 129, 0.2);
            transition: all 0.2s;
        }
        .btn-confirm:hover { transform: scale(1.02); filter: brightness(1.1); }

        .mic-btn {
            background: rgba(244, 63, 94, 0.1);
            border: 1px solid var(--accent-rose);
            color: var(--accent-rose);
            width: 45px;
            height: 45px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s;
            font-size: 1.2rem;
        }
        .mic-btn:hover {
            background: var(--accent-rose);
            color: white;
            box-shadow: 0 0 15px rgba(244, 63, 94, 0.5);
        }
        .mic-btn.active { 
            background: var(--accent-rose);
            color: white;
            animation: pulse-mic 1.5s infinite; 
        }
        @keyframes pulse-mic { 
            0% { box-shadow: 0 0 0 0 rgba(244, 63, 94, 0.7); } 
            70% { box-shadow: 0 0 0 20px rgba(244, 63, 94, 0); } 
            100% { box-shadow: 0 0 0 0 rgba(244, 63, 94, 0); } 
        }
        
        .analysis-section {
            transition: all 0.5s ease;
        }
        .analysis-section.confirmed {
            background: rgba(16, 185, 129, 0.05);
            border-color: var(--accent-emerald);
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <?php include 'views/layout/sidebar.php'; ?>

        <main class="main-content">
            <!-- Header Resumen Ejecutivo -->
            <div class="glass-card executive-header">
                <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                    <div>
                        <h1 style="font-size: 1.75rem; margin-bottom: 0.5rem;"><?php echo htmlspecialchars($appointment['patient_name']); ?></h1>
                        <p style="color: var(--text-muted);">Cita Médica #<?php echo substr($appointment['id'], 0, 8); ?> | Especialidad: <?php echo htmlspecialchars($appointment['specialty_name'] ?? 'Medicina General'); ?></p>
                    </div>
                    <div style="text-align: right;">
                        <span style="padding: 0.5rem 1rem; border-radius: 20px; font-weight: 600; background: <?php echo ($vitals['urgency'] ?? 'green') === 'red' ? '#ef4444' : (($vitals['urgency'] ?? 'green') === 'yellow' ? '#f59e0b' : '#10b981'); ?>;">
                            Triage: <?php echo strtoupper($vitals['urgency'] ?? 'Routine'); ?>
                        </span>
                    </div>
                </div>

                <div class="vitals-monitor">
                    <div class="vital-item"><span class="vital-val"><?php echo $vitals['bp_sys'] ?? '--'; ?>/<?php echo $vitals['bp_dia'] ?? '--'; ?></span><span class="vital-label">mmHg (PA)</span></div>
                    <div class="vital-item"><span class="vital-val"><?php echo $vitals['hr'] ?? '--'; ?></span><span class="vital-label">lpm (FC)</span></div>
                    <div class="vital-item"><span class="vital-val"><?php echo $vitals['temp'] ?? '--'; ?>°</span><span class="vital-label">°C (TEMP)</span></div>
                    <div class="vital-item"><span class="vital-val" style="color: var(--text-main); text-shadow: none;"><?php echo $vitals['weight'] ?? '--'; ?>kg</span><span class="vital-label">PESO</span></div>
                    <div class="vital-item"><span class="vital-val" style="color: var(--text-main); text-shadow: none;"><?php 
                        if(isset($vitals['weight']) && isset($vitals['height'])) {
                            echo number_format($vitals['weight'] / ($vitals['height'] * $vitals['height']), 1);
                        } else echo '--';
                    ?></span><span class="vital-label">IMC</span></div>
                    <div class="vital-item" style="border-color: rgba(244, 63, 94, 0.2);"><span class="vital-val" style="color: var(--accent-rose); text-shadow: 0 0 10px rgba(244, 63, 94, 0.3);"><?php echo $vitals['pain'] ?? '0'; ?>/10</span><span class="vital-label" style="color: var(--accent-rose);">DOLOR</span></div>
                </div>
            </div>

            <form id="consultationForm" action="/doctor/consultation/<?php echo $appointment['id']; ?>" method="POST">
                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
                    
                    <!-- Columna IZQ: Lo que ya viene "cocinado" -->
                    <section style="display: flex; flex-direction: column; gap: 1.5rem;">
                        <div class="glass-card analysis-section" id="nurse-analysis-card">
                            <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 1rem;">
                                <h3 style="font-size: 0.9rem; color: var(--text-muted); margin: 0;">ANÁLISIS DE ENFERMERÍA</h3>
                                <span id="analysis-badge" style="display: none; background: var(--accent-emerald); color: white; padding: 0.1rem 0.5rem; border-radius: 10px; font-size: 0.7rem;">CONFIRMADO</span>
                            </div>
                            
                            <div style="background: rgba(255,255,255,0.05); padding: 1.5rem; border-radius: 10px; font-style: italic; border-left: 3px solid var(--accent-emerald);">
                                "<?php echo htmlspecialchars($appointment['nurse_pre_diagnosis']); ?>"
                            </div>
                            <div style="margin-top: 1.5rem; display: flex; flex-wrap: wrap; gap: 0.5rem;">
                                <?php foreach ($symptoms as $s): ?>
                                    <span style="background: rgba(139, 92, 246, 0.1); border: 1px solid rgba(139, 92, 246, 0.3); color: var(--brand-color); padding: 0.3rem 0.7rem; border-radius: 15px; font-size: 0.75rem; font-weight: 600;"># <?php echo $s; ?></span>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <button type="button" class="btn-confirm" id="btn-confirm-triage" onclick="confirmTriage()" style="background: transparent; border: 2px solid var(--accent-emerald); color: var(--accent-emerald);">
                            VALIDAR ANÁLISIS DE ENFERMERÍA
                        </button>
                    </section>

                    <!-- Columna DER: Acción Médica Rápida -->
                    <section style="display: flex; flex-direction: column; gap: 1.5rem;">
                        <div class="glass-card">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                                <h3 style="font-size: 1rem;">DIAGNÓSTICO FINAL</h3>
                                <button type="button" class="mic-btn" id="mic-diag" onclick="startDictation('doctor_diagnosis', this)" aria-label="Dictar diagnóstico">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display: block;"><path d="M12 1a3 3 0 0 0-3 3v8a3 3 0 0 0 6 0V4a3 3 0 0 0-3-3z"></path><path d="M19 10v1a7 7 0 0 1-14 0v-1"></path><line x1="12" y1="19" x2="12" y2="23"></line><line x1="8" y1="23" x2="16" y2="23"></line></svg>
                                </button>
                            </div>
                            <select class="form-input" style="margin-bottom: 1rem;" onchange="document.getElementById('doctor_diagnosis').value = this.value">
                                <option value="">Diagnósticos comunes...</option>
                                <option value="Cefalea tensional">Cefalea tensional</option>
                                <option value="Rinofaringitis aguda">Rinofaringitis aguda (Gripe)</option>
                                <option value="Hipertensión controlada">Hipertensión arterial controlada</option>
                                <option value="Infección vías urinarias">Infección de vías urinarias</option>
                            </select>
                            <textarea id="doctor_diagnosis" name="doctor_diagnosis" class="form-input" style="height: 80px;" required></textarea>
                        </div>

                        <div class="glass-card">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                                <h3 style="font-size: 1rem;">PLAN Y RECETA</h3>
                                <button type="button" class="mic-btn" id="mic-plan" onclick="startDictation('doctor_indications', this)" aria-label="Dictar plan y receta">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display: block;"><path d="M12 1a3 3 0 0 0-3 3v8a3 3 0 0 0 6 0V4a3 3 0 0 0-3-3z"></path><path d="M19 10v1a7 7 0 0 1-14 0v-1"></path><line x1="12" y1="19" x2="12" y2="23"></line><line x1="8" y1="23" x2="16" y2="23"></line></svg>
                                </button>
                            </div>
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.5rem; margin-bottom: 1rem;">
                                <button type="button" class="quick-btn" onclick="applyQuickPlan('Paracetamol 500mg cada 8h por 3 días. Reposo hidroaéreo.')">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display: inline-block; vertical-align: middle; margin-right: 6px;"><path d="m10.5 20.5 10-10a4.95 4.95 0 1 0-7-7l-10 10a4.95 4.95 0 1 0 7 7Z"></path><path d="m8.5 8.5 7 7"></path></svg>Paracetamol Std
                                </button>
                                <button type="button" class="quick-btn" onclick="applyQuickPlan('Ibuprofeno 400mg cada 8h por 5 días. Tomar con alimentos.')">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display: inline-block; vertical-align: middle; margin-right: 6px;"><path d="m10.5 20.5 10-10a4.95 4.95 0 1 0-7-7l-10 10a4.95 4.95 0 1 0 7 7Z"></path><path d="m8.5 8.5 7 7"></path></svg>Ibuprofeno Std
                                </button>
                                <button type="button" class="quick-btn" onclick="applyQuickPlan('Amoxicilina 500mg cada 8h por 7 días. Cumplir ciclo completo.')">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display: inline-block; vertical-align: middle; margin-right: 6px;"><path d="m10.5 20.5 10-10a4.95 4.95 0 1 0-7-7l-10 10a4.95 4.95 0 1 0 7 7Z"></path><path d="m8.5 8.5 7 7"></path></svg>Antibiótico Std
                                </button>
                                <button type="button" class="quick-btn" onclick="applyQuickPlan('Reposo absoluto por 48h. Abundantes líquidos.')">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display: inline-block; vertical-align: middle; margin-right: 6px;"><path d="M2 4v16"></path><path d="M2 8h18a2 2 0 0 1 2 2v10"></path><path d="M2 17h20"></path><circle cx="6" cy="12" r="2"></circle></svg>Reposo/Líquidos
                                </button>
                            </div>
                            <textarea id="doctor_indications" name="doctor_indications" class="form-input" style="height: 100px;" required></textarea>
                        </div>

                        <div style="display: flex; gap: 1rem;">
                            <label style="flex: 1; display: flex; align-items: center; gap: 0.5rem; background: rgba(255,255,255,0.05); padding: 1rem; border-radius: 10px; cursor: pointer;">
                                <input type="checkbox" name="require_treatment" style="width: 20px; height: 20px;">
                                <span style="font-size: 0.8rem;">Requiere Tratamiento Inmediato (Enfermería)</span>
                            </label>
                            <button type="submit" class="btn-primary" style="flex: 1; height: 60px; font-weight: 700; font-size: 1rem;">FINALIZAR CONSULTA</button>
                        </div>
                    </section>
                </div>
            </form>
            <?php include 'views/layout/footer.php'; ?>
        </main>
    </div>

    <script>
        const nursePreDiag = "<?php echo addslashes($appointment['nurse_pre_diagnosis']); ?>";

        function confirmTriage() {
            document.getElementById('doctor_diagnosis').value = "Se confirma análisis de enfermería: " + nursePreDiag;
            
            const btn = document.getElementById('btn-confirm-triage');
            btn.style.background = 'var(--accent-emerald)';
            btn.style.color = 'white';
            btn.innerHTML = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="display: inline-block; vertical-align: middle; margin-right: 6px;"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg> ANÁLISIS VALIDADO';
            
            document.getElementById('nurse-analysis-card').classList.add('confirmed');
            document.getElementById('analysis-badge').style.display = 'inline-block';
        }

        function applyQuickPlan(text) {
            const area = document.getElementById('doctor_indications');
            area.value = area.value ? area.value + "\n" + text : text;
        }

        function startDictation(targetId, btn) {
            if (!('webkitSpeechRecognition' in window)) {
                alert("Dictado no soportado en este navegador. Usa Chrome.");
                return;
            }

            const recognition = new webkitSpeechRecognition();
            recognition.lang = 'es-ES';
            recognition.interimResults = false;

            recognition.onstart = () => btn.classList.add('active');
            recognition.onend = () => btn.classList.remove('active');
            recognition.onerror = () => btn.classList.remove('active');

            recognition.onresult = (event) => {
                const text = event.results[0][0].transcript;
                const area = document.getElementById(targetId);
                area.value = area.value ? area.value + " " + text : text;
            };

            recognition.start();
        }

        // Atajos de teclado
        document.addEventListener('keydown', function(e) {
            if (e.ctrlKey && e.key === 'g') {
                e.preventDefault();
                document.getElementById('consultationForm').submit();
            }
        });
    </script>
</body>
</html>
