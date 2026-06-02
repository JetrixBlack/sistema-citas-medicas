<!DOCTYPE html>
<html lang="es" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Citas Médicas - Editar Cita</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/style.css?v=1.3">
    <script>
        document.documentElement.setAttribute('data-theme', localStorage.getItem('theme') || 'dark');
    </script>
    <style>
        /* Estilos Cronograma Dinámico (Reutilizado) */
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
        .date-chip-day { font-size: 0.8rem; color: var(--text-muted); margin-bottom: 4px; }
        .date-chip-date { font-size: 1.2rem; font-weight: 600; }
        .date-chip.selected .date-chip-day { color: rgba(255,255,255,0.8); }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <?php include 'views/layout/sidebar.php'; ?>

        <main class="main-content">
            <header style="margin-bottom: 2rem;">
                <h1 style="font-size: 1.75rem;">Editar Cita</h1>
                <p style="color: var(--text-muted);">Paciente: <strong><?php echo htmlspecialchars($appointment['patient_name']); ?></strong> (DNI: <?php echo htmlspecialchars($appointment['patient_dni']); ?>)</p>
            </header>

            <form action="/reception/appointment/edit/<?php echo $appointment['id']; ?>" method="POST">
                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                
                <?php if (!empty($error)): ?>
                    <div class="glass-card" style="margin-bottom: 2rem; border-color: var(--accent-rose); color: var(--accent-rose);">
                        <?php echo $error; ?>
                    </div>
                <?php endif; ?>

                <div style="max-width: 800px; margin: 0 auto; display: flex; flex-direction: column; gap: 2rem;">
                    
                    <div class="glass-card">
                        <div style="margin-bottom: 1.5rem;">
                            <label class="form-label">Estado de la Cita</label>
                            <select name="status" class="form-input" style="height: 50px;">
                                <?php 
                                $statuses = ['scheduled' => 'Agendado', 'triage' => 'En Triaje', 'consultation' => 'En Consulta', 'treatment' => 'Tratamiento', 'completed' => 'Finalizado', 'cancelled' => 'Cancelado'];
                                foreach ($statuses as $val => $label): 
                                ?>
                                    <option value="<?php echo $val; ?>" <?php echo $appointment['status'] === $val ? 'selected' : ''; ?>>
                                        <?php echo $label; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <p style="font-size: 0.8rem; color: var(--text-muted); margin-top: 5px;">Selecciona "Cancelado" para anular esta cita sin borrar el historial.</p>
                        </div>
                    </div>

                    <div class="glass-card" style="background: rgba(139, 92, 246, 0.05);">
                        <div style="margin-bottom: 1.5rem;">
                            <label class="form-label">Médico Asignado</label>
                            <select name="doctor_id" id="doctor_select" class="form-input" style="height: 50px;" required>
                                <?php foreach ($doctors as $d): ?>
                                    <option value="<?php echo $d['id']; ?>" <?php echo $appointment['doctor_id'] == $d['id'] ? 'selected' : ''; ?>>
                                        Dr. <?php echo htmlspecialchars($d['full_name']); ?> (<?php echo htmlspecialchars($d['specialty']); ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div id="calendar_section">
                            <label class="form-label">Reprogramar (Fecha actual: <?php echo date('d/m/Y', strtotime($appointment['appointment_date'])); ?>)</label>
                            <p style="font-size: 0.8rem; color: var(--text-muted);">Selecciona la nueva fecha. Límite de 10 pacientes por día se aplica automáticamente.</p>
                            
                            <div id="dynamic_calendar" class="calendar-grid">
                                <!-- JS generará los chips -->
                            </div>
                            
                            <!-- El valor por defecto es la fecha actual de la cita -->
                            <input type="hidden" name="appointment_date" id="appointment_date" value="<?php echo substr($appointment['appointment_date'], 0, 10); ?>" required>
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 1.5rem;">
                        <a href="/reception/appointments" class="btn-primary" style="background: transparent; border: 1px solid var(--border-color); text-align: center; text-decoration: none; padding: 1.5rem;">CANCELAR</a>
                        <button type="submit" class="btn-primary" style="padding: 1.5rem; font-size: 1.25rem;">GUARDAR CAMBIOS</button>
                    </div>

                </div>
            </form>
            <?php include 'views/layout/footer.php'; ?>
        </main>
    </div>

    <script>
        const doctorSelect = document.getElementById('doctor_select');
        const dynamicCalendar = document.getElementById('dynamic_calendar');
        const appointmentDateInput = document.getElementById('appointment_date');
        const originalDate = "<?php echo substr($appointment['appointment_date'], 0, 10); ?>";
        const originalDoctor = "<?php echo $appointment['doctor_id']; ?>";
        const daysToGenerate = 14; 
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

        function generateCalendar(fullDates, currentDoctor) {
            dynamicCalendar.innerHTML = '';
            let today = new Date();
            
            // Asegurarnos de que si la cita actual es "hoy", se mantenga seleccionada por defecto si no ha cambiado el médico
            let selectedDateStr = appointmentDateInput.value;
            
            for (let i = 0; i < daysToGenerate; i++) {
                let currentDate = new Date(today);
                currentDate.setDate(today.getDate() + i);
                
                let dateStr = formatDate(currentDate);
                let dayName = daysOfWeek[currentDate.getDay()];
                let dayNum = currentDate.getDate();
                
                if (currentDate.getDay() === 0) continue;

                // Si es la fecha original de esta cita y el médico no ha cambiado, no la consideramos "llena" para nosotros mismos.
                let isFull = fullDates.includes(dateStr);
                if (dateStr === originalDate && currentDoctor === originalDoctor) {
                    isFull = false;
                }
                
                let isSelected = (dateStr === selectedDateStr);
                
                let chip = document.createElement('div');
                chip.className = `date-chip ${isFull ? 'disabled' : ''} ${isSelected ? 'selected' : ''}`;
                chip.dataset.date = dateStr;
                
                let label = i === 0 ? 'Hoy' : (i === 1 ? 'Mañ' : dayName);
                
                chip.innerHTML = `
                    <div class="date-chip-day">${label}</div>
                    <div class="date-chip-date">${dayNum}</div>
                `;

                if (!isFull) {
                    chip.addEventListener('click', function() {
                        document.querySelectorAll('.date-chip.selected').forEach(el => el.classList.remove('selected'));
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
            
            // Si cambia el doctor, reseteamos la fecha a hoy (si está disponible) o borramos
            if (doctorId !== originalDoctor && appointmentDateInput.value === originalDate) {
               // Dejamos que el usuario seleccione una nueva
               appointmentDateInput.value = '';
            }

            fetch(`/api/doctor-availability?doctor_id=${doctorId}`)
                .then(response => response.json())
                .then(data => {
                    generateCalendar(data.full_dates || [], doctorId);
                })
                .catch(error => {
                    console.error("Error:", error);
                    generateCalendar([], doctorId);
                });
        });
        
        doctorSelect.dispatchEvent(new Event('change'));
    </script>
</body>
</html>
