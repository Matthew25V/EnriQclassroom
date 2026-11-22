# EnriKlassroom — Database Architecture & Entity Specifications

EnriKlassroom utilizes **MySQL 8.0+ / MariaDB 10.4+** provided by the standard XAMPP stack, interfaced strictly through **PDO with prepared statements** and a centralized Singleton connection class (`config/Database.php`).

---

## 1. Entity-Relationship Overview

```mermaid
erDiagram
    roles ||--o{ users : "defines role"
    users ||--o{ learning_modules : "authors"
    users ||--o{ learning_sheets : "uploads"
    users ||--o{ quizzes : "creates"
    users ||--o{ quiz_attempts : "takes"
    users ||--o{ assessment_results : "achieves"
    users ||--o{ learning_recommendations : "receives"
    users ||--o{ audit_logs : "triggers"
    learning_categories ||--o{ learning_modules : "categorizes"
    learning_categories ||--o{ learning_sheets : "groups"
    learning_categories ||--o{ quizzes : "organizes"
    learning_categories ||--o{ learning_recommendations : "scopes"
    quizzes ||--o{ quiz_questions : "contains"
    quizzes ||--o{ quiz_attempts : "attempted_by"
    quiz_attempts ||--o{ quiz_answers : "records"
    quiz_attempts ||--|| assessment_results : "yields"
```

---

## 2. Table Catalog

| Table | Purpose | Primary Key | Foreign Keys |
|---|---|---|---|
| `roles` | RBAC role definitions (`shs_student`, `ict_teacher`, `shs_admin`) | `role_id` | None |
| `users` | Accounts, credentials, grade, section, status | `user_id` | `role_id` &rarr; `roles(role_id)` |
| `rate_limits` | Atomic request counting per IP and endpoint window | `limit_id` | None (Unique: IP + endpoint + window) |
| `learning_categories` | 8 foundational ICT curriculum subjects | `category_id` | None |
| `learning_modules` | Structured educational lessons and objectives | `module_id` | `category_id`, `created_by_user_id` |
| `learning_sheets` | Digital worksheets and protected document metadata | `sheet_id` | `category_id`, `uploaded_by_user_id` |
| `hardware_components` | PC component specifications and anatomy data | `component_id` | None |
| `simulation_sessions` | Independent 3D assembly activity records | `session_id` | `user_id` |
| `quizzes` | Assessment metadata, passing benchmark, time limits | `quiz_id` | `category_id`, `module_id`, `created_by_user_id` |
| `quiz_questions` | Multiple-choice & identification items with answer keys | `question_id` | `quiz_id` |
| `quiz_attempts` | Student test submissions and scores | `attempt_id` | `user_id`, `quiz_id` |
| `quiz_answers` | Evaluated answers, awarded points, correctness | `answer_id` | `attempt_id`, `question_id` |
| `assessment_results` | Consolidated assessment performance records | `result_id` | `attempt_id`, `user_id`, `quiz_id` |
| `learning_recommendations` | Automated remedial actions for scores < 70% | `rec_id` | `user_id`, `category_id`, `module_id` |
| `knowledge_library` | Encyclopedia articles, cheat sheets, terminal guides | `resource_id` | None |
| `contact_inquiries` | External and student messages to faculty | `inquiry_id` | None |
| `audit_logs` | Comprehensive security, auth, and action trail | `log_id` | `user_id` |

---

## 3. Database Security & Integrity Guarantees

1. **Prepared Statements Exclusively**: All queries passing variables use parameterized statements (`$stmt->prepare()` and `$stmt->execute()`). String concatenation is strictly prohibited.
2. **Database Transactions**: Quiz grading (`QuizGradingService.php`) executes inside an atomic PDO transaction (`beginTransaction()`, `commit()`, `rollBack()`) ensuring attempt creation, answer scoring, result aggregation, and recommendation generation are all persisted together or cleanly aborted on error.
3. **Cascading Safety**: Deleting a quiz removes its associated questions, attempts, and answers automatically via foreign key constraints (`ON DELETE CASCADE`), preventing orphaned records.
4. **UTF-8 Character Set**: Schema and tables utilize `utf8mb4` with `utf8mb4_unicode_ci` to guarantee support for all international and technical characters.

