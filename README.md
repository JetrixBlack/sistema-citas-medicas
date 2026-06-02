# Sistema de Citas Médicas - Sistema Clínico

Este proyecto es un sistema de gestión clínica (Triaje, Consultas Médicas y Recepción).

## Requisitos
- PHP 8.0 o superior
- PostgreSQL 12 o superior

## Instalación

1. **Base de Datos**: 
   Crea una base de datos vacía en PostgreSQL llamada `sistema_citas_medicas_db` usando pgAdmin o la terminal:
   ```sql
   CREATE DATABASE sistema_citas_medicas_db;
   ```

2. **Configurar Credenciales**:
   Abre el archivo `config/Database.php` y asegúrate de que la contraseña (línea 12) coincida con la de tu usuario `postgres` local.

3. **Ejecutar el Instalador Automático**:
   Abre tu terminal en la carpeta raíz del proyecto y ejecuta:
   ```bash
   php install.php
   ```
   *Esto creará todas las tablas automáticamente y generará los usuarios de prueba.*

4. **Levantar el Servidor Local**:
   En la misma terminal, inicia el servidor de desarrollo de PHP:
   ```bash
   php -S localhost:8000
   ```

5. **Iniciar Sesión**:
   Abre tu navegador en `http://localhost:8000` y utiliza una de las siguientes cuentas (todas tienen la contraseña **123456**):
   - `admin` (Administrador)
   - `reception` (Recepción)
   - `nurse` (Enfermería)
   - `doctor` (Médico)

## Notas de Seguridad
El sistema incluye protección contra fuerza bruta (bloqueo tras 5 intentos fallidos), protección contra Session Fixation, y escudos HTTP contra Clickjacking.
