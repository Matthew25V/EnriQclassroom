# EnriKlassroom — XAMPP Local Development & Installation Guide

This document provides complete, beginner-friendly instructions for setting up and running **EnriKlassroom** locally on Windows using **XAMPP**.

---

## 1. System Requirements

- **Operating System**: Windows 10 or Windows 11 (64-bit)
- **Local Server Stack**: XAMPP for Windows (with PHP 8.2+ and MariaDB/MySQL)
- **Web Browser**: Modern browser with WebGL support (Google Chrome, Microsoft Edge, Mozilla Firefox, or Safari)
- **Code Editor (Optional)**: Visual Studio Code

---

## 2. Step-by-Step Installation

### Step 1: Install and Open XAMPP
1. Download and install XAMPP for Windows from [https://www.apachefriends.org/](https://www.apachefriends.org/).
2. Launch the **XAMPP Control Panel** (Run as Administrator if prompted).

### Step 2: Start Apache and MySQL
1. In the XAMPP Control Panel, locate **Apache** and click **Start**.
2. Locate **MySQL** and click **Start**.
3. Verify that both services show green status indicators and their respective port assignments (e.g., Apache on Port `80, 443`, MySQL on Port `3306`).

### Step 3: Project Location
Place the project inside the XAMPP web root directory:
```text
C:\xampp\htdocs\enriklassroom
```
*(Note: If your local folder is currently named `EnriQlassroom`, the application includes dynamic base URL detection that supports both `http://localhost/enriklassroom/` and `http://localhost/EnriQlassroom/` seamlessly).*

### Step 4: Access phpMyAdmin
Open your web browser and navigate to:
```text
http://localhost/phpmyadmin/
```

### Step 5: Create and Import the Database
1. In phpMyAdmin, click **New** on the left navigation panel.
2. Enter the Database name:
   ```text
   enriklassroom_db
   ```
3. Set the Collation dropdown to:
   ```text
   utf8mb4_unicode_ci
   ```
4. Click **Create**.
5. Select `enriklassroom_db` from the left sidebar, click the **Import** tab at the top.
6. Click **Choose File** and select:
   ```text
   C:\xampp\htdocs\enriklassroom\database\schema.sql
   ```
7. Click **Import** at the bottom of the page.
8. Next, repeat the import step for the seed data by choosing:
   ```text
   C:\xampp\htdocs\enriklassroom\database\seed.sql
   ```
9. Click **Import**. All 17 tables and foundational curriculum data are now initialized!

*CLI Alternative:* If you prefer running it from PowerShell:
```powershell
php database/init.php
```

### Step 6: Environment Configuration
1. Open the project root folder.
2. Verify that `.env` exists. If not, copy `.env.example` to `.env`:
   ```env
   APP_NAME=EnriKlassroom
   APP_ENV=development
   APP_DEBUG=true
   APP_URL=http://localhost/enriklassroom

   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_NAME=enriklassroom_db
   DB_USERNAME=root
   DB_PASSWORD=
   DB_CHARSET=utf8mb4
   RECOMMENDATION_THRESHOLD=70
   ```
3. These represent standard XAMPP defaults (root user with empty password).

### Step 7: Launch the Application
Open your browser and navigate to:
```text
http://localhost/enriklassroom/
```

### Step 8: Initial Administrator Provisioning
1. On fresh deployment, open:
   ```text
   http://localhost/enriklassroom/setup-admin.php
   ```
2. Enter the administrator's name, email, and password.
3. Once submitted, the master administrator account is provisioned, and `setup-admin.php` permanently self-locks to prevent unauthorized access!

### Step 9: Seed Credentials for Demonstration
If testing using pre-seeded faculty and student accounts:
- **Teacher Account**: `teacher@enriklassroom.local` / `Teacher@123`
- **Student Account**: `student@enriklassroom.local` / `Student@123`

---

## 3. Troubleshooting Common XAMPP Issues

### Apache Port 80 / 443 Conflicts
- **Symptom**: Apache fails to start with "Port 80 in use by PID..."
- **Fix**: Open XAMPP Control Panel &rarr; Click **Config** on Apache &rarr; `httpd.conf` &rarr; Change `Listen 80` to `Listen 8080`. Update `APP_URL` in `.env` to `http://localhost:8080/enriklassroom`.

### MySQL Service Fails to Start
- **Symptom**: MySQL stops unexpectedly or Port 3306 blocked.
- **Fix**: Check if a standalone MySQL or MariaDB service is already running under Windows Services (`services.msc`) and stop it.

### File Uploads Exceeding Size
- **Fix**: Check `C:\xampp\php\php.ini` and verify:
  ```ini
  upload_max_filesize = 20M
  post_max_size = 25M
  ```
  Restart Apache in XAMPP after modifying `php.ini`.

### Three.js 3D Simulation Won't Load in BuildHub.html
- **Fix**: Ensure your computer has active internet access when opening `BuildHub.html` so it can retrieve Three.js and OrbitControls from jsDelivr.

