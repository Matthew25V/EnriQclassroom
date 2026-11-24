# AGENT.md — AI Agent & Engineering Operational Guide

This document defines the architecture, design system conventions, 3D WebGL simulation coordinate rules, security guardrails, and verification workflows for AI coding agents and engineers working on **EnriQclassroom**.

---

## 1. Project Identity & Core Credits

- **Platform Name**: **EnriQclassroom** — Senior High School (SHS) ICT Literacy, Automated Assessment & 3D PC Hardware Assembly Platform
- **Tagline**: *EnriQclassroom — Learn. Explore. Practice. Innovate.*
- **Main Developer**: **Kurt Matthew Mangaoang**
- **Project Group**: **Group 2** (Senior High School ICT Research Group)
- **Target Runtime**: Windows XAMPP (Apache 2.4 + Native PHP 8.2+ + MariaDB 10.4+)

> **Mandatory Credit Rule**: Never remove or alter the platform name (**EnriQclassroom**) or developer credits (**Kurt Matthew Mangaoang / Group 2**) in page footers, authentication split screens, `about.php`, or documentation.

---

## 2. Non-Negotiable Architecture & Security Guardrails

1. **Zero Regression on PHP Backend & Security Layer**:
   - **Database Access**: Always use the `EnriKlassroom\Config\Database::pdo()` Singleton with parameterized PDO prepared statements. Never interpolate raw variables into SQL queries.
   - **CSRF Enforcement**: Every state-mutating `POST` form must include `<?= CSRF::field() ?>` and validate tokens server-side via `CSRF::validateRequest()`.
   - **Rate Limiting**: Preserve `RateLimiter::enforce()` on authentication, registration, and contact endpoints.
   - **RBAC Isolation**: Preserve role checks across `shs_student`, `ict_teacher`, and `shs_admin` (`AuthMiddleware` and `RoleMiddleware`).
   - **Self-Locking Admin Setup**: `setup-admin.php` permanently returns `HTTP 403 Forbidden` once an administrator account exists (`User::hasAnyAdmin()`).
2. **BuildHub 3D Simulator Parity & Checksum Guard**:
   - `BuildHub.html` (root) and `simulation/BuildHub.html` must remain **100% identical**.
   - Both `tests/run_tests.php` and `tests/system_validator.php` verify the SHA-256 hash of `BuildHub.html` (`81032AD80D071D1E932B3D6E141994A0AAE36542E771A4A97228A089C38E8A39`).
   - Whenever `BuildHub.html` is updated, copy it to `simulation/BuildHub.html` and update the expected SHA-256 hash in `tests/run_tests.php` and `tests/system_validator.php`.
3. **Brand Palette & Design System v5.3**:
   - **Fire Orange (Primary Accent)**: `#f56642` (`--primary`), `#e04f2b` (`--primary-hover`), `#d94824` (`--primary-text`), `#ff7857` (`--primary-bright`)
   - **Royal Deep Blue (Structural Shell)**: `#0202a8` (`--royal`), `#060b28` (`--bg-dark`), `#04071c` (`--bg-darker`)
   - **Light Architectural Canvas**: `#f3f6fc` (`--bg-body`), `#ffffff` (`--surface`), `#dce4f2` (`--surface-border`)
   - **Typography Stack**: `Plus Jakarta Sans` (headings/display), `Inter` (body copy/controls), `JetBrains Mono` (badges, telemetry, POST codes).

---

## 3. Repository Structure & File Map

```text
EnriQlassroom/
├── AGENT.md                         # AI Agent & Engineering Operational Guide
├── README.md                        # Project overview, setup, and testing guide
├── .env / .env.example              # Environment configuration
├── BuildHub.html                    # Standalone WebGL 3D PC Hardware Simulator (Root)
├── simulation/BuildHub.html         # Synced copy of BuildHub.html
├── index.php                        # Public landing page (Bento hero, metrics, modules)
├── learning-hub.php                 # Filterable 8-category curriculum catalog
├── learning-module.php              # Markdown lesson viewer + linked formative quiz CTA
├── learning-sheets.php              # Downloadable worksheet catalog
├── interactive-activities.php       # 3 interactive JS trainers (Match, Shortcuts, Triage)
├── hardware-simulation-hub.php      # 3D Hardware Lab briefing & component specs
├── simulation.php                   # Full-viewport theater wrapper for BuildHub.html
├── knowledge-library.php            # Curated reference library & glossary
├── ai-assistant.php                 # Rule-based SHS ICT Learning Assistant
├── about.php / contact.php          # Platform documentation, team credits & inquiry form
├── login.php / register.php         # Split-screen authentication views
├── setup-admin.php                  # Self-locking initial administrator provisioning
├── student-dashboard.php            # Student progress, quiz telemetry & remedial advice
├── teacher-dashboard.php            # Educator curriculum studio & student analytics
├── admin-dashboard.php              # System governance, RBAC & audit log console
├── quiz-management.php              # Teacher quiz & question authoring studio
├── take-quiz.php / process-quiz.php # Interactive assessment runner & transactional grader
├── quiz-review.php                  # Detailed attempt breakdown & explanation review
├── config/                          # environment.php, Database.php (Singleton), app.php
├── core/                            # Auth.php, CSRF.php, Response.php, Session.php, Validator.php
├── middleware/                      # AuthMiddleware.php, RoleMiddleware.php, RateLimiter.php
├── controllers/                     # Auth, Learning, Quiz, Sheet, Assistant, Contact, Admin
├── models/                          # 13 PDO domain models
├── services/                        # QuizGrading, Recommendation, KnowledgeAssistant, Dashboard, FileUpload
├── views/layouts/                   # header.php, navigation.php, dashboard-sidebar.php, footer.php
├── public/assets/                   # css/app.css (v5.3), js/app.js, js/activities.js, js/assistant.js
└── tests/                           # run_tests.php, system_validator.php, comprehensive_e2e_audit.php
```

---

## 4. Responsive & Sticky Mobile Navigation Architecture (`< 1024px`)

To prevent mobile clipping and guarantee instant access to all platform features on phones and tablets (`320px – 1023px`):

1. **No `backdrop-filter` on Ancestor Header Containers**:
   - Do **not** apply `backdrop-filter` to `.navbar`, `.dash-topbar`, or `.site-header`. In CSS, `backdrop-filter` creates a new containing block for `position: fixed` children, which traps fixed mobile drawers inside the `76px` header height.
2. **Permanently Fixed Top Navigation Bar on Mobile (`< 1024px`)**:
   - `.navbar` and `.dash-topbar` use `position: fixed; top: 4px; left: 0; right: 0; width: 100%; z-index: 1000;` on mobile viewports, paired with `padding-top: calc(var(--nav-height) + 4px);` on `.site-wrapper` and `.dash-main`.
   - At `@media (min-width: 1024px)`, `.navbar` and `.dash-topbar` revert to `position: sticky; top: 4px;` with the horizontal pill-dock navigation bar.
3. **Sticky 2-Column Bento Pop-Out Feature Drawer (`#navLinks`)**:
   - Tapping `#mobileToggle` (or `[data-mobile-menu-trigger]`) toggles `.open` on `#navLinks` (`display: grid !important; grid-template-columns: repeat(2, minmax(0, 1fr)); position: fixed; top: calc(var(--nav-height) + 4px); z-index: 998;`), displaying all 9 platform links plus the auth action bar immediately below the sticky header.
4. **Sticky Mobile Bottom Quick-Navigation Bar (`.mobile-sticky-bar`)**:
   - Pinned to `position: fixed; bottom: 0; left: 0; right: 0; z-index: 995;` on viewports `< 1024px` (hidden on desktop `>= 1024px`), providing 1-tap thumb navigation to **Home / Dashboard**, **Learning**, **3D Lab**, **Assistant**, and **Menu**.

---

## 5. BuildHub 3D WebGL Simulator (`BuildHub.html`) Engineering Reference

`BuildHub.html` is a self-contained ES6 module application powered by **Three.js v0.166.1** (`OrbitControls`, `EffectComposer`, `UnrealBloomPass`) and a custom `SimpleTween` engine.

### 5.1 Coordinate Transform Between Station 01 & Station 02
- **Station 01 (`state.station === 0` — Motherboard Bench)**:
  - `assembly` sits horizontally at `(0, 0, 0)` with `scale = 1.0`.
  - Motherboard PCB dimensions: `width X = 4.88`, `thickness Y = 0.20`, `depth Z = 6.10`.
- **Station 02 (`state.station === 1` — ATX Mid-Tower Chassis)**:
  - Chassis dimensions: `Width X = 2.44 (-1.22..+1.22)`, `Height Y = 4.96 (0..4.96)`, `Depth Z = 5.20 (-2.60 Rear .. +2.60 Front)`.
  - When mounted (`state.installed.board === true`), `assembly` transforms via `boardMountPosition = (-0.75, 2.90, -1.174)`, `mountScale = 0.54`, and cyclic basis rotation `boardMountMatrix` (`local X -> Case +Z`, `local Y -> Case +X`, `local Z -> Case +Y`):
    $$\text{Case}(X, Y, Z) = (-0.75 + 0.54\,y,\; 2.90 + 0.54\,z,\; -1.174 + 0.54\,x)$$

### 5.2 15-Step Pedagogical Assembly Sequence (`stepPlan`)
1. `cpuLeverOpen` (`cpuLever`) — Release and raise the AM5 LGA1718 socket load lever and open-window load plate.
2. `install` (`cpu`) — Seat the AMD Ryzen 7 9800X3D processor into the socket pocket (`y = 0.285`).
3. `cpuLeverClose` (`cpuLever`) — Clamp the hollow hinged load plate over the CPU substrate shoulders.
4. `shieldOff` (`shield`) — Remove the M.2 aluminum thermal shield.
5. `install` (`ssd`) — Insert the 2TB PCIe 5.0 NVMe M.2 SSD at a 15° angle (`y = 0.315, rotation.z = 0.22`).
6. `ssdScrew` (`ssdScrew`) — Pivot the SSD flat (`y = 0.242, rotation.z = 0`) and fasten the M.2 standoff screw.
7. `shieldOn` (`shield`) — Reinstall the finned M.2 thermal armor (`y = 0.35`).
8. `install` (`ram`) — Seat the 32GB DDR5-6400 dual-channel kit into primary slots A2 & B2 and snap retention clips closed.
9. `pasteApply` (`paste`) — Dispense pea-sized thermal interface compound onto the CPU Nickel IHS.
10. `install` (`cooler`) — Mount the Dual-Tower 6-Heatpipe CPU Air Cooler (`y = 0.44`) aligned for front-to-rear airflow.
11. `install` (`board`) — Mount the assembled ATX motherboard onto the 9 hexagonal brass standoffs inside the chassis.
12. `install` (`psu`) — Slide the 1000W 80+ Gold Modular PSU into the bottom-rear shroud bay (`(0.18, 0.71, -1.72)`).
13. `connectCables` (`cables`) — Route braided 24-Pin ATX, 8-Pin EPS, and 16-Pin 12VHPWR power leads with molded plugs and combs.
14. `latchOpen` (`latch`) — Unlock the top PCIe 5.0 x16 quick-release retention latch.
15. `install` (`gpu`) — Seat the horizontal Triple-Fan PCIe 5.0 Graphics Card (`(-0.30, 2.554, -1.62)`), auto-opening the top 2 rear PCIe slot covers and locking the retention latch.

---

## 6. Verification & Automated Audit Workflow

Before completing any task, run the three automated verification suites from `c:\xampp\htdocs\EnriQlassroom`:

```powershell
# 1. Core Unit & Pedagogical Integration Tests (7 test suites)
c:\xampp\php\php.exe tests/run_tests.php

# 2. System Validator & HTTP Route Prober (80 PHP syntax checks + DB + 16 live routes)
c:\xampp\php\php.exe tests/system_validator.php

# 3. Comprehensive End-to-End Security, RBAC & Session Audit (43 deep checks)
c:\xampp\php\php.exe tests/comprehensive_e2e_audit.php
```

All three scripts must exit with code `0` (`100% PASS`).
