<!DOCTYPE html>
<html lang="es" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Citas Médicas - Registro Rápido de Paciente</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/style.css?v=1.3">
    <script>
        document.documentElement.setAttribute('data-theme', localStorage.getItem('theme') || 'dark');
    </script>
    <style>
        .fast-input {
            font-size: 1.5rem !important;
            padding: 1rem !important;
            text-align: center;
            letter-spacing: 2px;
        }
        .btn-xl {
            height: 80px;
            font-size: 1.25rem;
            font-weight: 700;
        }
        
        /* Estilos Cronograma Dinámico */
        .calendar-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(80px, 1fr));
            gap: 10px;
            margin-top: 10px;
        }
        .date-chip {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 10px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            user-select: none;
        }
        .date-chip:hover:not(.disabled) {
            background: rgba(139, 92, 246, 0.2);
            border-color: var(--brand-color);
        }
        .date-chip.selected {
            background: var(--brand-color);
            color: white;
            border-color: var(--brand-color);
            font-weight: 600;
        }
        .date-chip.disabled {
            opacity: 0.3;
            cursor: not-allowed;
            background: rgba(239, 68, 68, 0.1);
            border-color: rgba(239, 68, 68, 0.3);
        }
        .date-chip-day {
            font-size: 0.8rem;
            color: var(--text-muted);
            margin-bottom: 4px;
        }
        .date-chip-date {
            font-size: 1.2rem;
            font-weight: 600;
        }
        .date-chip.selected .date-chip-day {
            color: rgba(255,255,255,0.8);
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <?php include 'views/layout/sidebar.php'; ?>

        <main class="main-content">
            <header style="margin-bottom: 2rem;">
                <h1 style="font-size: 1.75rem;">Ingreso de Paciente</h1>
                <p style="color: var(--text-muted);">Escanea cédula o ingresa datos manualmente</p>
            </header>

            <form id="registerForm" action="/reception/register" method="POST">
                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                
                <?php if (!empty($error)): ?>
                    <div class="glass-card" style="margin-bottom: 2rem; border-color: var(--accent-rose); color: var(--accent-rose);">
                        <?php echo $error; ?>
                    </div>
                <?php endif; ?>

                <div style="max-width: 800px; margin: 0 auto; display: flex; flex-direction: column; gap: 2rem;">
                    
                    <!-- Etapa 1: Identificación -->
                    <div class="glass-card" style="border-left: 5px solid var(--brand-color);">
                        <label class="form-label">Número de Cédula / DNI</label>
                        <input type="text" name="dni" id="dni_input" class="form-input fast-input" placeholder="0000000000" required autofocus>
                    </div>

                    <!-- Etapa 2: Datos (Se pueden pre-llenar si ya existe) -->
                    <div class="glass-card">
                        <div style="display: grid; grid-template-columns: 2fr 1fr 1fr; gap: 1.5rem;">
                            <div class="form-group">
                                <label class="form-label">Nombre Completo</label>
                                <input type="text" name="full_name" class="form-input" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">F. Nacimiento</label>
                                <input type="date" name="birth_date" class="form-input" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Género</label>
                                <select name="gender" class="form-input" required>
                                    <option value="M">Masculino</option>
                                    <option value="F">Femenino</option>
                                    <option value="O">Otro</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Etapa 3: Asignación de Cita -->
                    <div class="glass-card" style="background: rgba(139, 92, 246, 0.05);">
                        <div style="margin-bottom: 1.5rem;">
                            <label class="form-label">Seleccionar Médico</label>
                            <select name="doctor_id" id="doctor_select" class="form-input" style="height: 50px;">
                                <option value="">-- No asignar cita aún --</option>
                                <?php foreach ($doctors as $d): ?>
                                    <option value="<?php echo $d['id']; ?>">
                                        Dr. <?php echo htmlspecialchars($d['full_name']); ?> (<?php echo htmlspecialchars($d['specialty']); ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div id="calendar_section" style="display: none;">
                            <label class="form-label">Cronograma de Atención (Límite: 10 pacientes por día)</label>
                            <p style="font-size: 0.8rem; color: var(--text-muted);">Selecciona un día disponible para agendar al paciente.</p>
                            
                            <div id="dynamic_calendar" class="calendar-grid">
                                <!-- JS generará los chips de fecha aquí -->
                            </div>
                            
                            <input type="hidden" name="appointment_date" id="appointment_date" required>
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 1.5rem;">
                        <a href="/reception/dashboard" class="btn-primary" style="background: transparent; border: 1px solid var(--border-color); text-align: center; line-height: 80px; text-decoration: none;">CANCELAR</a>
                        <button type="submit" class="btn-primary btn-xl">REGISTRAR E INICIAR ATENCIÓN (Enter)</button>
                    </div>

                </div>
            </form>
            <?php include 'views/layout/footer.php'; ?>
        </main>
    </div>

    <script>
        // Atajo de teclado: Enter para enviar si no está en un textarea
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' && e.target.tagName !== 'TEXTAREA') {
                // El formulario se envía naturalmente si los campos están completos
            }
        });

        // Simulación de búsqueda rápida si el DNI ya existe
        document.getElementById('dni_input').addEventListener('blur', function() {
            // Aquí iría una llamada AJAX para verificar si el paciente ya existe
            // y pre-llenar los campos de Nombre y Fecha de Nacimiento.
        });

        // Cronograma Dinámico
        const doctorSelect = document.getElementById('doctor_select');
        const calendarSection = document.getElementById('calendar_section');
        const dynamicCalendar = document.getElementById('dynamic_calendar');
        const appointmentDateInput = document.getElementById('appointment_date');
        const daysToGenerate = 14; // Mostrar las próximas 2 semanas

        const daysOfWeek = ['Dom', 'Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb'];

        function formatDate(date) {
            const d = new Date(date);
            let month = '' + (d.getMonth() + 1);
            let day = '' + d.getDate();
            const year = d.getFullYear();

            if (month.length < 2) month = '0' + month;
            if (day.length < 2) day = '0' + day;

            return [year, month, day].join('-');
        }

        function generateCalendar(fullDates) {
            dynamicCalendar.innerHTML = '';
            appointmentDateInput.value = '';
            
            let today = new Date();
            
            for (let i = 0; i < daysToGenerate; i++) {
                let currentDate = new Date(today);
                currentDate.setDate(today.getDate() + i);
                
                let dateStr = formatDate(currentDate);
                let dayName = daysOfWeek[currentDate.getDay()];
                let dayNum = currentDate.getDate();
                
                // Excluir domingos si la clínica no abre
                if (currentDate.getDay() === 0) continue;

                let isFull = fullDates.includes(dateStr);
                
                let chip = document.createElement('div');
                chip.className = `date-chip ${isFull ? 'disabled' : ''}`;
                chip.dataset.date = dateStr;
                
                let label = i === 0 ? 'Hoy' : (i === 1 ? 'Mañ' : dayName);
                
                chip.innerHTML = `
                    <div class="date-chip-day">${label}</div>
                    <div class="date-chip-date">${dayNum}</div>
                `;

                if (!isFull) {
                    chip.addEventListener('click', function() {
                        // Remover selección previa
                        document.querySelectorAll('.date-chip.selected').forEach(el => el.classList.remove('selected'));
                        
                        // Seleccionar actual
                        this.classList.add('selected');
                        appointmentDateInput.value = this.dataset.date;
                    });
                } else {
                    chip.title = "Límite de 10 pacientes alcanzado";
                }

                dynamicCalendar.appendChild(chip);
            }
        }

        doctorSelect.addEventListener('change', function() {
            const doctorId = this.value;
            
            if (doctorId) {
                calendarSection.style.display = 'block';
                appointmentDateInput.required = true;
                
                // Realizar petición AJAX para verificar disponibilidad
                fetch(`/api/doctor-availability?doctor_id=${doctorId}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.full_dates) {
                            generateCalendar(data.full_dates);
                        } else {
                            generateCalendar([]);
                        }
                    })
                    .catch(error => {
                        console.error("Error fetching availability:", error);
                        generateCalendar([]);
                    });
            } else {
                calendarSection.style.display = 'none';
                appointmentDateInput.required = false;
                appointmentDateInput.value = '';
            }
        });
        
        // Disparar si ya hay un doctor seleccionado (en caso de error postback)
        if (doctorSelect.value) {
            doctorSelect.dispatchEvent(new Event('change'));
        }
    </script>
</body>
</html>
