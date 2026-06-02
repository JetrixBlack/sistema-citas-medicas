# Guía de Pruebas de Aceptación de Usuario (UAT) - Sistema de Citas Médicas

Esta guía interactiva está diseñada para acompañarte a ti y a tu equipo durante el proceso de pruebas piloto de **Sistema de Citas Médicas**. Aquí encontrarás la ruta paso a paso para validar el flujo clínico, la experiencia de usuario y las capas de seguridad activa de la aplicación en un entorno realista.

---

## 🚀 Credenciales de Acceso Rápido
Todas las cuentas de prueba comparten la contraseña por defecto: `123456`.

| Rol Clínico | Usuario | Propósito en el Flujo |
|-------------|---------|-----------------------|
| **Administrador** | `admin` | Configuración global, reportes y bitácora de actividad. |
| **Recepción** | `reception` | Registro de nuevos pacientes, asignación de citas y Check-in inicial. |
| **Enfermería** | `nurse` | Toma de triaje (signos vitales y síntomas) y aplicación de tratamientos médicos. |
| **Médico** | `doctor` | Consulta clínica, revisión de signos de triaje, diagnóstico e indicaciones. |

---

## 📊 Datos de Ejemplo Pre-Cargados (Tu Ruta de Pruebas)
Para que puedas ver y validar el funcionamiento de Sistema de Citas Médicas de inmediato sin tener que registrar todo desde cero, hemos pre-poblado la base de datos con un flujo de pacientes realistas en cada uno de los estados del ciclo clínico:

```mermaid
graph TD
    A[Scheduled: Carlos Pérez] -->|Recepción hace Check-In| B[Triage: María González]
    B -->|Enfermería toma Signos Vitales| C[Consultation: Juan Rodríguez]
    C -->|Médico indica Tratamiento| D[Treatment: Ana Martínez]
    D -->|Enfermería aplica Tratamiento| E[Completed: Cita Finalizada]
```

### 📍 Paso a Paso para la Prueba del Piloto:

#### 1️⃣ Fase de Recepción (`reception`)
* **Paciente Pre-Cargado**: **Carlos Pérez** (DNI: `V-12345678`) tiene una cita agendada para hoy en estado **Agendada** (*Scheduled*).
* **Acción de Prueba**: 
  1. Inicia sesión con el usuario `reception`.
  2. En el panel principal, busca la tarjeta de **Carlos Pérez** y presiona **"Check-in"**.
  3. Observa cómo aparece un mensaje de éxito (*Toast*) flotante y la cita desaparece del panel de recepción para pasar al área de triaje de enfermería.

#### 2️⃣ Fase de Triaje de Enfermería (`nurse`)
* **Paciente Pre-Cargado**: **María González** (DNI: `V-87654321`) se encuentra esperando en el estado **En Triaje** (*Triage*).
* **Acción de Prueba**:
  1. Inicia sesión con el usuario `nurse`.
  2. En la lista de espera verás la tarjeta de **María González**. Presiona el botón **"Iniciar Triaje"**.
  3. Completa el formulario seleccionando sus síntomas, ingresando su Presión Arterial (`120/80`), Temperatura (`38.2°C`), Peso, y nivel de urgencia por color.
  4. Presiona **"Guardar Triaje"** y observa la confirmación visual de que la paciente ha sido enviada al consultorio médico.

#### 3️⃣ Fase de Consulta Médica (`doctor`)
* **Paciente Pre-Cargado**: **Juan Rodríguez** (DNI: `V-11223344`) ya tiene su triaje realizado y se encuentra esperando en estado **Consulta** (*Consultation*).
* **Acción de Prueba**:
  1. Inicia sesión con el usuario `doctor`.
  2. En tu panel verás la tarjeta de **Juan Rodríguez**. Presiona **"Atender"**.
  3. Observa el **Monitor Ejecutivo de Signos Vitales**: los datos recopilados por la enfermera se muestran en tarjetas interactivas de alta legibilidad (temperatura, presión, dolor y criticidad).
  4. Escribe el diagnóstico (ej. *Amigdalitis*) y las indicaciones.
  5. Presiona **"Finalizar Consulta"** para concluir su ficha médica.

#### 4️⃣ Fase de Tratamiento y Alta (`nurse`)
* **Paciente Pre-Cargado**: **Ana Martínez** (DNI: `V-55667788`) es una paciente pediátrica que el médico atendió y dejó con indicaciones de tratamiento (estado *Treatment*).
* **Acción de Prueba**:
  1. Inicia sesión nuevamente con el usuario `nurse`.
  2. Verás en el bloque de tratamientos pendientes a **Ana Martínez** con el diagnóstico y las indicaciones precisas del doctor.
  3. Presiona **"Aplicar Tratamiento"**, ingresa los comentarios de la enfermera y presiona **"Guardar"**.
  4. La cita se marcará como **Completada** de manera exitosa y saldrá del flujo activo.

---

## 🔒 Pruebas de Seguridad y Resiliencia Activa
Puedes comprobar de primera mano las capas de protección que cuidan los datos médicos y la estabilidad del sistema:

| Escenario de Validación | Qué Hacer | Resultado Esperado |
|-------------------------|-----------|--------------------|
| **Protección contra Fuerza Bruta** | Intenta iniciar sesión con claves incorrectas 5 veces seguidas. | El sistema bloqueará la cuenta por 15 minutos para evitar accesos no autorizados. |
| **Seguridad de Sesiones** | Inicia sesión y observa las cookies en las herramientas de desarrollador (`F12`). | La cookie de sesión tiene un nombre único (`SISTEMA_CITAS_MEDICAS_SESSID`) y banderas `HttpOnly` y `SameSite=Lax` activadas para evitar hackeos de navegador. |
| **Escudo contra Clickjacking** | Intenta cargar el sistema dentro de una etiqueta `<iframe>` externa. | El navegador denegará la acción gracias al encabezado de seguridad `X-Frame-Options: DENY`. |

---

## ⭐ Conclusión
El sistema **Sistema de Citas Médicas** ha sido pulido para ofrecer una experiencia fluida, libre de errores y altamente segura. Las alertas emergentes dinámicas (*Toasts*) mantienen al personal informado sobre el estado de cada acción de forma premium y profesional.

¡Disfruta de las pruebas piloto! Si tienes alguna duda o sugerencia, no dudes en reportarla.

