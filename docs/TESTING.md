# EnriKlassroom — Quality Assurance, Testing & Validation Protocols

This document outlines the testing procedures, security validation checks, automated assessment tests, and local smoke testing protocols for **EnriKlassroom**.

---

## 1. Test Matrix Overview

| Test Category | Target Feature | Validation Method | Expected Outcome |
|---|---|---|---|
| **Syntax** | All PHP files across project | `php -l <file>` | `No syntax errors detected` across all scripts |
| **Authentication** | Registration (`register.php`) | POST request | Automatic assignment of `shs_student`, password hashed |
| **Authentication** | Login (`login.php`) | POST valid / invalid | Valid yields session regeneration & redirect; invalid rejected |
| **Authorization** | Student accessing `teacher-dashboard.php` | Direct HTTP GET | Returns HTTP 403 Forbidden with audit log entry |
| **Authorization** | Teacher accessing `admin-dashboard.php` | Direct HTTP GET | Returns HTTP 403 Forbidden with audit log entry |
| **Security** | CSRF protection | POST missing token | Request rejected with security error flash |
| **Security** | Rate Limiting | Repeated submissions | Returns HTTP 429 after exceeding endpoint window limit |
| **Security** | File Uploads | Uploading executable (`.php`) | Rejected by extension and MIME inspection |
| **Grading Engine** | Multiple Choice Assessment | Server-side evaluation | Correct answers awarded points, incorrect marked 0 |
| **Grading Engine** | Identification Assessment | Normalized string match | Case-insensitive trimmed match correctly identified |
| **Grading Engine** | Recommendation Trigger | Score < 70% | Generates remedial recommendations for the student |
| **3D Simulation** | Immutability | File hash comparison | `BuildHub.html` unchanged from source |
| **Assistant** | Rule-Based Learning Assistant | Keyword query (e.g. "RAM") | Deterministic, curriculum-aligned response returned |

---

## 2. Executing PHP Syntax Validation Across Project

To verify that all PHP files are completely free of syntax errors, run the following PowerShell command from the project root:

```powershell
Get-ChildItem -Recurse -Filter *.php | ForEach-Object { php -l $_.FullName }
```

Expected result: Every file outputs `No syntax errors detected in <file>`.

---

## 3. Database Connection Smoke Test

To verify that the PDO singleton successfully connects to MySQL and that all tables exist:

```powershell
php -r "require 'config/Database.php'; \$pdo = EnriKlassroom\Config\Database::pdo(); echo 'Connected! Total tables: ' . count(\$pdo->query('SHOW TABLES')->fetchAll()) . PHP_EOL;"
```

---

## 4. Manual Verification Checklist

1. **Homepage Load**: Open `http://localhost/enriklassroom/` &rarr; Verify hero, highlights, category cards, and styling render properly.
2. **Registration Test**: Register a new student account (`teststudent@school.edu`) &rarr; Confirm redirection to `student-dashboard.php` and role is `shs_student`.
3. **Assessment Test**: Take the "Computer Fundamentals & IPOS Assessment" &rarr; Answer questions and submit &rarr; Verify instant score, breakdown, and explanations display on `quiz-review.php`.
4. **Recommendation Test**: Purposefully score 0% or under 70% &rarr; Confirm that a targeted remedial recommendation card is generated on the review page and appears on the student dashboard.
5. **Simulation Launch Test**: Click **Hardware 3D** &rarr; Click **Launch 3D Simulation** &rarr; Verify `BuildHub.html` opens in a new tab with 3D canvas and parts inventory intact.
6. **Learning Assistant Test**: Open `ai-assistant.php` &rarr; Click "What is RAM?" or type "how does dns work" &rarr; Confirm immediate response with related module link.
7. **Protected File Download**: Click **Digital Sheets** &rarr; Download a worksheet while logged in &rarr; Verify file downloads correctly.
8. **Faculty Dashboard**: Log in as `teacher@enriklassroom.local` (`Teacher@123`) &rarr; Confirm access to `teacher-dashboard.php` and `quiz-management.php`.
9. **Role Boundary Enforcement**: While logged in as a student, attempt to browse `http://localhost/enriklassroom/teacher-dashboard.php` &rarr; Verify HTTP 403 Forbidden is rendered.

