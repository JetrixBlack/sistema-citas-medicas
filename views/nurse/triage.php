<!DOCTYPE html>
<html lang="es" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Citas Médicas - Triaje de Alto Rendimiento</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/style.css?v=1.3">
    <script>
        document.documentElement.setAttribute('data-theme', localStorage.getItem('theme') || 'dark');
    </script>
    <style>
        .urgency-btn {
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.2s;
            opacity: 0.5;
        }
        .urgency-btn.active { opacity: 1; transform: scale(1.1); }
        .urgency-red { background: #ef4444; color: white; box-shadow: 0 0 15px rgba(239, 68, 68, 0.4); }
        .urgency-yellow { background: #f59e0b; color: white; box-shadow: 0 0 15px rgba(245, 158, 11, 0.4); }
        .urgency-green { background: #10b981; color: white; box-shadow: 0 0 15px rgba(16, 185, 129, 0.4); }

        .chip {
            background: rgba(255,255,255,0.05);
            border: 1px solid var(--border-color);
            padding: 0.5rem 1rem;
            border-radius: 50px;
            cursor: pointer;
            transition: all 0.2s;
            user-select: none;
            font-size: 0.875rem;
        }
        .chip.active {
            background: var(--brand-color);
            border-color: var(--brand-color);
            color: white;
        }

        .pain-btn {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 1px solid var(--border-color);
            background: rgba(255,255,255,0.05);
            color: var(--text-main);
            cursor: pointer;
            transition: all 0.2s;
        }
        .pain-btn.active {
            background: var(--brand-color);
            color: white;
            border-color: var(--brand-color);
        }

        .input-compact {
            background: rgba(0,0,0,0.2);
            border: 1px solid var(--border-color);
            color: white;
            padding: 0.75rem;
            border-radius: 8px;
            width: 90px;
            text-align: center;
            font-size: 1.25rem;
            font-weight: 600;
        }

        .category-select {
            background: rgba(139, 92, 246, 0.1);
            border: 1px solid var(--brand-color);
            color: white;
            padding: 0.75rem 1rem;
            border-radius: 8px;
            width: 100%;
            font-size: 1rem;
            margin-bottom: 1rem;
            outline: none;
            cursor: pointer;
        }
        .category-select option {
            background: var(--bg-main);
            color: white;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <?php include 'views/layout/sidebar.php'; ?>

        <main class="main-content">
            <!-- Header Compacto -->
            <header class="glass-card" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; padding: 1rem 2rem;">
                <div>
                    <h2 style="margin: 0; font-size: 1.25rem;">
                        PACIENTE: <span style="color: var(--brand-color);"><?php echo htmlspecialchars($appointment['patient_name']); ?></span>
                        <span style="color: var(--text-muted); font-weight: 300; margin-left: 1rem;">EDAD: 34</span>
                    </h2>
                    <p style="margin: 0; font-size: 0.875rem; color: var(--text-muted);">ESPECIALIDAD: <?php echo htmlspecialchars($appointment['specialty_name'] ?? 'Medicina General'); ?></p>
                </div>
                
                <div style="display: flex; gap: 1rem; align-items: center;">
                    <span style="font-size: 0.75rem; color: var(--text-muted);">URGENCIA:</span>
                    <button type="button" class="urgency-btn urgency-red" onclick="setUrgency('red', this)">ROJO</button>
                    <button type="button" class="urgency-btn urgency-yellow" onclick="setUrgency('yellow', this)">AMARILLO</button>
                    <button type="button" class="urgency-btn urgency-green active" onclick="setUrgency('green', this)">VERDE</button>
                </div>
            </header>

            <form id="triageForm" action="/nurse/triage/<?php echo $appointment['id']; ?>" method="POST">
                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                <input type="hidden" name="urgency_level" id="urgency_level" value="green">
                <input type="hidden" name="pain_level" id="pain_level" value="0">

                <div style="display: grid; grid-template-columns: 1.2fr 2fr; gap: 1.5rem;">
                    
                    <!-- Columna 1: Vitales y Dolor -->
                    <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                        <section class="glass-card">
                            <h3 style="font-size: 1rem; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.5rem;">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink: 0; color: var(--accent-rose);"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline></svg>
                                <span>SIGNOS VITALES</span>
                            </h3>
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                                <div class="form-group">
                                    <label class="form-label" style="font-size: 0.75rem;">PA (Presión)</label>
                                    <div style="display: flex; align-items: center; gap: 0.3rem;">
                                        <input type="number" name="bp_sys" class="input-compact" placeholder="120" required>
                                        <span>/</span>
                                        <input type="number" name="bp_dia" class="input-compact" placeholder="80" required>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="form-label" style="font-size: 0.75rem;">FC (Pulso)</label>
                                    <input type="number" name="hr" class="input-compact" style="width: 100%;" placeholder="72" required>
                                </div>
                                <div class="form-group">
                                    <label class="form-label" style="font-size: 0.75rem;">Temp (°C)</label>
                                    <input type="number" step="0.1" name="temp" class="input-compact" style="width: 100%;" placeholder="36.5" required>
                                </div>
                                <div class="form-group">
                                    <label class="form-label" style="font-size: 0.75rem;">Peso (kg)</label>
                                    <input type="number" step="0.1" id="weight" name="weight" class="input-compact" style="width: 100%;" placeholder="70" oninput="calcIMC()" required>
                                </div>
                                <div class="form-group">
                                    <label class="form-label" style="font-size: 0.75rem;">Talla (m)</label>
                                    <input type="number" step="0.01" id="height" name="height" class="input-compact" style="width: 100%;" placeholder="1.70" oninput="calcIMC()" required>
                                </div>
                                <div class="form-group">
                                    <label class="form-label" style="font-size: 0.75rem;">IMC</label>
                                    <div id="imc_display" style="font-size: 1.5rem; font-weight: 600; color: var(--brand-color);">--</div>
                                </div>
                            </div>
                        </section>

                        <section class="glass-card">
                            <h3 style="font-size: 1rem; margin-bottom: 1rem;">ESCALA DE DOLOR</h3>
                            <div style="display: grid; grid-template-columns: repeat(5, 1fr); gap: 0.5rem;">
                                <?php for($i=1; $i<=10; $i++): ?>
                                    <button type="button" class="pain-btn" onclick="setPain(<?php echo $i; ?>, this)"><?php echo $i; ?></button>
                                <?php endfor; ?>
                            </div>
                        </section>
                    </div>

                    <!-- Columna 2: Síntomas y Análisis -->
                    <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                        <section class="glass-card">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                                <h3 style="font-size: 1rem; margin: 0;">SÍNTOMAS (Toca los que apliquen)</h3>
                            </div>
                            
                            <!-- Selector Dinámico de Enfermedad -->
                            <select id="disease_category" class="category-select" onchange="updateSymptomsList()">
                                <option value="general">General / Frecuentes</option>
                                <option value="respiratorio">Cuadro Respiratorio / Gripal</option>
                                <option value="gastro">Gastrointestinal</option>
                                <option value="cardio">Cardiovascular</option>
                                <option value="neuro">Neurológico</option>
                            </select>

                            <div style="display: flex; flex-wrap: wrap; gap: 0.8rem;" id="symptoms-container">
                                <!-- JS generará los chips aquí -->
                            </div>
                            <input type="hidden" name="symptoms_json" id="symptoms_json" value="[]">
                        </section>

                        <section class="glass-card" style="flex-grow: 1;">
                            <h3 style="font-size: 1rem; margin-bottom: 1rem;">ANÁLISIS INICIAL</h3>
                            <div class="form-group">
                                <select class="form-input" style="background: rgba(255,255,255,0.05); margin-bottom: 1rem;" onchange="applyTemplate(this.value)">
                                    <option value="">▼ Seleccione plantilla...</option>
                                    <option value="gripal">Paciente con síntomas gripales</option>
                                    <option value="toracico">Dolor torácico no anginoso</option>
                                    <option value="cronico">Control de paciente crónico estable</option>
                                </select>
                            </div>
                            
                            <textarea id="pre_diagnosis" name="pre_diagnosis" class="form-input" style="height: 150px; background: rgba(0,0,0,0.2);" placeholder="Dicta o escribe el análisis final..." required></textarea>
                            
                            <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
                                <button type="submit" class="btn-primary" style="flex: 2; height: 50px; font-weight: 600;">GUARDAR Y ENVIAR A MÉDICO (Ctrl+G)</button>
                                <a href="/nurse/dashboard" class="btn-primary" style="flex: 1; background: transparent; border: 1px solid var(--border-color); text-align: center; line-height: 50px; text-decoration: none;">CANCELAR</a>
                            </div>
                        </section>
                    </div>

                </div>
            </form>
            <?php include 'views/layout/footer.php'; ?>
        </main>
    </div>

    <script>
        let selectedSymptoms = [];
        
        // Diccionario de síntomas por categoría
        const symptomCategories = {
            'general': ['Fiebre', 'Fatiga', 'Dolor muscular', 'Malestar general', 'Pérdida de apetito', 'Sudoración'],
            'respiratorio': ['Tos seca', 'Tos con flema', 'Dificultad respirar', 'Congestión nasal', 'Dolor de garganta', 'Pérdida de olfato'],
            'gastro': ['Náuseas', 'Vómitos', 'Diarrea', 'Dolor abdominal', 'Acidez', 'Distensión'],
            'cardio': ['Dolor de pecho', 'Palpitaciones', 'Mareo intenso', 'Falta de aire', 'Hinchazón en piernas'],
            'neuro': ['Dolor de cabeza', 'Mareo', 'Hormigueo', 'Pérdida de conocimiento', 'Visión borrosa', 'Confusión']
        };

        const templates = {
            'gripal': 'Paciente presenta cuadro febril leve, tos productiva y congestión nasal. Signos vitales estables. Se sospecha cuadro viral respiratorio.',
            'toracico': 'Paciente refiere dolor en región precordial de tipo punzante, no irradia a brazo ni mandíbula. Niega disnea. PA dentro de rangos.',
            'cronico': 'Paciente asiste a control rutinario. Refiere adherencia al tratamiento. Signos vitales normales. Sin descompensaciones recientes.'
        };

        function updateSymptomsList() {
            const category = document.getElementById('disease_category').value;
            const container = document.getElementById('symptoms-container');
            container.innerHTML = '';
            
            const symptoms = symptomCategories[category] || symptomCategories['general'];
            
            symptoms.forEach(s => {
                const isActive = selectedSymptoms.includes(s);
                const chip = document.createElement('div');
                chip.className = `chip ${isActive ? 'active' : ''}`;
                chip.innerText = s;
                chip.onclick = function() { toggleSymptom(s, this); };
                container.appendChild(chip);
            });
        }

        // Inicializar lista
        updateSymptomsList();

        function setUrgency(level, btn) {
            document.getElementById('urgency_level').value = level;
            document.querySelectorAll('.urgency-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
        }

        function setPain(level, btn) {
            document.getElementById('pain_level').value = level;
            
            // Gradiente de color para el dolor (1=verde oscuro, 10=rojo intenso)
            const r = Math.min(255, Math.floor((level * 255) / 10));
            const g = Math.min(255, Math.floor(((10 - level) * 255) / 10));
            const color = `rgb(${r}, ${g}, 0)`;

            document.querySelectorAll('.pain-btn').forEach(b => {
                b.classList.remove('active');
                b.style.backgroundColor = '';
                b.style.borderColor = '';
            });
            
            btn.classList.add('active');
            btn.style.backgroundColor = color;
            btn.style.borderColor = color;
        }

        function toggleSymptom(name, el) {
            if (selectedSymptoms.includes(name)) {
                selectedSymptoms = selectedSymptoms.filter(s => s !== name);
                el.classList.remove('active');
            } else {
                selectedSymptoms.push(name);
                el.classList.add('active');
            }
            document.getElementById('symptoms_json').value = JSON.stringify(selectedSymptoms);
        }

        function applyTemplate(val) {
            if (templates[val]) {
                document.getElementById('pre_diagnosis').value = templates[val];
            }
        }

        function calcIMC() {
            const w = parseFloat(document.getElementById('weight').value);
            const h = parseFloat(document.getElementById('height').value);
            if (w && h) {
                const imc = (w / (h * h)).toFixed(1);
                document.getElementById('imc_display').innerText = imc;
            }
        }

        // Atajos de teclado
        document.addEventListener('keydown', function(e) {
            if (e.ctrlKey && e.key === 'g') {
                e.preventDefault();
                document.getElementById('triageForm').submit();
            }
            if (e.key === 'Enter' && e.target.tagName !== 'TEXTAREA') {
                e.preventDefault();
                const form = e.target.form;
                const index = Array.prototype.indexOf.call(form, e.target);
                if (form.elements[index + 1]) form.elements[index + 1].focus();
            }
        });
    </script>
</body>
</html>
