# EnriQclassroom — Learn. Explore. Practice. Innovate.

**EnriQclassroom** is a complete, production-ready, responsive, and automation-driven educational web platform engineered specifically for **Senior High School (SHS) ICT learners and educators**.

It serves as a centralized digital learning environment where students study structured ICT curriculum modules, take automated formative assessments, receive instant explanatory feedback and rule-based remedial recommendations, practice with interactive drills, and assemble a personal computer inside a standalone **WebGL 3D PC Hardware Assembly Simulator (`BuildHub.html`)**.

---

## 🎨 Design System v5.3 & Responsive Mobile Architecture

The platform interface is built on an **Architectural Bento & Royal Deep Blue / Fire Orange** educational SaaS design system (`public/assets/css/app.css?v=5.3`):

- **Brand Color Palette**:
  - **Fire Orange**: `#f56642` / `#e04f2b` / `#d94824` (Primary CTAs, active navigation pills, progress indicators, 3D telemetry highlights)
  - **Royal Deep Blue**: `#0202a8` / `#060b28` / `#04071c` (Command navbar, collapsible dashboard sidebar, hero stages, dark glass surfaces)
  - **Crisp White & Slate Grid**: `#ffffff` / `#f3f6fc` / `#dce4f2` (High-contrast reading cards, subtle 1px structural borders, dot-matrix canvas)
- **Typography Hierarchy**:
  - **Display & Headings**: `Plus Jakarta Sans` (`600–800` weights, tight tracking)
  - **UI & Long-Form Body**: `Inter` (`400–700` weights, comfortable reading measure)
  - **Technical & Telemetry**: `JetBrains Mono` (POST codes, wattage/thermal readouts, keyboard shortcuts, badges)
- **Sticky Mobile & Multi-Device Responsiveness (`320px` to `1536px+`)**:
  - **Permanently Pinned Sticky Top Bar (`< 1024px`)**: Fixed top navigation bar (`.navbar`, `.dash-topbar`, `.site-header`) with an animated hamburger-to-close toggle button that stays pinned while scrolling.
  - **Sticky 2-Column Bento Pop-Out Feature Menu (`< 1024px`)**: Tapping the mobile menu toggle pops out a 2-column Bento grid containing all 9 platform features (**Home**, **Learning**, **Sheets**, **Activities**, **Hardware 3D**, **Knowledge**, **Assistant**, **About**, **Contact**) plus **Sign In / Register / Dashboard** actions without clipping.
  - **Sticky Mobile Bottom Quick-Navigation Bar (`< 1024px`)**: App-style bottom tab bar (`.mobile-sticky-bar`) offering 1-tap thumb access to **Home / Dashboard**, **Learning**, **3D Lab**, **Assistant**, and **Menu**.
  - **Desktop Floating Pill-Dock & Collapsible Sidebar (`>= 1024px`)**: Full horizontal pill navigation bar on public pages and a persistent collapsible sidebar rail (`#dashCollapseBtn` with `localStorage` state persistence) on role dashboards.

---

## 🚀 Key Platform Features

1. **Structured Learning Hub & Curriculum Modules (`learning-hub.php`, `learning-module.php`)**
   - 8 SHS ICT curriculum categories: *Computer Fundamentals*, *Computer Hardware and Software*, *Operating Systems*, *Internet Literacy*, *Digital Productivity*, *Digital Citizenship*, *Basic Troubleshooting*, and *Introduction to Programming*.
   - Server-side Markdown rendering engine with XSS protection, learning objectives callouts, and direct links to module assessments.
2. **Complete Module CRUD & Lifecycle Management (`teacher-dashboard.php`, `admin-dashboard.php`, `learning-hub.php`)**
   - **Create**: Author new educational modules with automated slug collision prevention, markdown syntax support, duration, and difficulty ratings.
   - **Read**: Dedicated management tables displaying all published, draft, and archived modules for faculty and administrators.
   - **Update / Edit**: In-place editing via `?edit_module={id}` loading content directly into the authoring studio.
   - **Delete / Remove**: Confirmation-guarded module deletion with CSRF token verification, transactional database integrity, and automated security audit logging (`MODULE_DELETED`).
3. **Automated Assessment & Transactional Grading Engine (`take-quiz.php`, `process-quiz.php`, `quiz-review.php`)**
   - Live client-side completion progress bar paired with authoritative server-side PDO transactional grading.
   - Instant score calculation, pass/fail status against curriculum benchmarks, and per-question explanatory review.
4. **Automated Pedagogical Remediation (`services/RecommendationService.php`)**
   - Automatically generates targeted review recommendations whenever a learner scores below the 70% proficiency threshold.
5. **Remodeled WebGL 3D PC Hardware Assembly Simulator (`BuildHub.html`, `simulation.php`)**
   - Standalone Three.js v0.166.1 3D laboratory with PBR materials, procedural honeycomb mesh textures, `UnrealBloomPass` lighting, programmatic `CameraChoreographer`, holographic `GhostManager`, and WebAudio tactile synthesis:
     - **Station 01 · Motherboard Bench**: ESD anti-static workbench with X870 ATX motherboard, AM5 LGA1718 socket (144 gold contact pads, open-window hinged load plate, articulated lever), AMD Ryzen 7 9800X3D processor, 2TB PCIe 5.0 NVMe M.2 SSD (15° angled insertion, standoff screw, finned thermal shield), 32GB DDR5-6400 dual-channel RAM (A2/B2 slots with animated clips), thermal paste application, and Dual-Tower 6-Heatpipe CPU Air Cooler with dual spinning 120mm push-pull fans.
     - **Station 02 · Authentic ATX Mid-Tower Chassis & Power**: Real-world mid-tower case with machined feet, 9 brass motherboard standoffs, open Rear I/O shield aperture, cable management concealment bar & rubber grommets, bottom PSU basement shroud with showcase window, 1000W 80+ Gold Modular PSU, horizontal Triple-Fan PCIe 5.0 Graphics Card (with auto-opening dual-slot rear PCIe covers), braided 24-Pin ATX / 8-Pin EPS / 16-Pin 12VHPWR cables with molded plugs and combs, 6 spinning ARGB case fans, and framed tempered glass side panel.
     - **15-Step Guided & Assessment Modes + UEFI BIOS POST Diagnostics**: Precision Assembly Toolkit (hotkeys `1–6`), Auto-Build / Teardown routines, Exploded X-Ray inspection view, live wattage & thermal gauges, and an interactive UEFI BIOS POST modal with JSON telemetry export.
6. **Interactive ICT Practice Activities (`interactive-activities.php`)**
   - *Hardware Architecture Match*, *Keyboard Shortcut Blitz Trainer*, and *System Triage Diagnostic Scenarios*.
7. **Rule-Based AI Learning Assistant (`ai-assistant.php`)**
   - Deterministic keyword-scoring ICT tutor answering questions on RAM, CPU, motherboards, DNS, operating systems, and troubleshooting with clickable follow-up chips and module links.
8. **Role-Based Dashboards & Quiz Studio (`student-dashboard.php`, `teacher-dashboard.php`, `admin-dashboard.php`, `quiz-management.php`)**
   - Dedicated workspaces for **SHS Learners** (`shs_student`), **ICT Educators** (`ict_teacher`), and **Administrators** (`shs_admin`).

---

## 🛠️ Technology Stack

| Layer | Technology |
| :--- | :--- |
| **Local Environment** | XAMPP for Windows 10/11 |
| **Web Server** | Apache HTTP Server 2.4 (`mod_rewrite` & `.htaccess` security headers) |
| **Backend** | Native PHP 8.2+ (Strict types, MVC-inspired layered architecture) |
| **Database** | MySQL / MariaDB 10.4+ (`utf8mb4_unicode_ci`, 14 relational tables) |
| **Database Layer** | PDO Singleton (`EnriKlassroom\Config\Database::pdo()`) with prepared statements & connection timeout resilience (`PDO::ATTR_TIMEOUT => 5`) |
| **Frontend Design** | Custom CSS3 Design System v5.3 (`public/assets/css/app.css`) & Vanilla ES6 JS |
| **3D WebGL Engine** | Three.js v0.166.1 (`OrbitControls`, `EffectComposer`, `UnrealBloomPass`) |
| **Security** | Session regeneration, `PASSWORD_BCRYPT`, CSRF tokens, atomic DB rate limiter, self-locking admin setup |

---

## ⚡ Quickstart & XAMPP Installation Guide

### 1. Start XAMPP Services
Open the **XAMPP Control Panel** and start **Apache** and **MySQL** (port `80` and port `3306`).

### 2. Project Directory
Place the project inside your XAMPP `htdocs` directory:
```text
C:\xampp\htdocs\EnriQlassroom
```

### 3. Initialize Database & Seed Curriculum Data
Run the automated database initializer in PowerShell/Command Prompt:
```powershell
c:\xampp\php\php.exe database/init.php
```
*(Or manually create `enriklassroom_db` in `http://localhost/phpmyadmin/` and import `database/schema.sql` followed by `database/seed.sql`).*

### 4. Verify `.env` Configuration
Ensure `.env` exists in the project root:
```env
APP_NAME=EnriQclassroom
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

### 5. Launch the Platform
Open your browser and visit:
- **Main Application**: `http://localhost/EnriQlassroom/`
- **3D Hardware Simulator**: `http://localhost/EnriQlassroom/simulation.php`

### 6. Demo & Test Credentials
| Role | Email / Login | Password | Access Level |
| :--- | :--- | :--- | :--- |
| **System Administrator (Test)** | `admin@test.com` *(or `admin@enriklassroom.local` or shorthand `admin`)* | `Admin@123` | Full governance, user status/role management, module CRUD, audit logs |
| **ICT Teacher / Educator** | `teacher@enriklassroom.local` | `Teacher@123` | Module authoring & removal (CRUD), quiz management studio, learning sheets |
| **SHS Student / Learner** | `student@enriklassroom.local` | `Student@123` | Interactive curriculum, formative assessments, remedial recommendations |

> **Tip**: The login screen (`login.php`) includes a **Quick Test Credentials** 1-click helper box that auto-fills email and password for Admin, Teacher, or Student with a single click.

*(Initial master administrator provisioning wizard is located at `/setup-admin.php` and automatically self-locks with `HTTP 403` once an active admin exists).*

---

## 🧪 Automated Verification & Audit Suites

EnriQclassroom includes three automated CLI verification and audit suites under `tests/`:

```powershell
# 1. Core Unit & Pedagogical Integration Suite (7 test suites, including Module CRUD)
c:\xampp\php\php.exe tests/run_tests.php

# 2. System Validator & HTTP Route Prober (80 PHP syntax checks + DB + 16 live routes)
c:\xampp\php\php.exe tests/system_validator.php

# 3. Comprehensive End-to-End Security, RBAC & Session Audit (44 deep checks)
c:\xampp\php\php.exe tests/comprehensive_e2e_audit.php
```

For AI agent engineering guidelines and 3D coordinate system documentation, see [AGENT.md](file:///c:/xampp/htdocs/EnriQlassroom/AGENT.md).

---

## 👥 Development Team & Credits

- **Platform Name**: EnriQclassroom (Senior High School ICT Learning Platform)
- **Main Developer**: Kurt Matthew Mangaoang
- **Project Group**: Group 2 (Senior High School ICT Research Group)
- **Curriculum Purpose**: Supplementary ICT Education, Automated Formative Assessments, Module Lifecycle Management & Interactive WebGL 3D Hardware Assembly

**EnriQclassroom — Learn. Explore. Practice. Innovate.**
