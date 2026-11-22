# EnriKlassroom — System Architecture & Design Specification

This document details the architectural principles, layers, component separation, security model, and integration patterns underpinning **EnriKlassroom**.

---

## 1. Architectural Principles

EnriKlassroom is constructed as a **modular native PHP 8.2+ web application** adhering to separation of concerns:

- **Clean Layering**: Configuration, models, controllers, services, middleware, and views remain strictly decoupled. Individual PHP view templates focus purely on rendering presentation data rather than executing direct SQL queries.
- **Database Singleton**: Connection management is centralized in `config/Database.php` using a single PDO instance per request with exception-based error reporting.
- **Native PHP Sessions**: State management relies exclusively on hardened PHP sessions with `HttpOnly`, `SameSite=Lax`, and `Secure` cookie parameters; custom JWT implementations are purposefully avoided.
- **Strict Role-Based Access Control (RBAC)**: Exactly three roles exist: `shs_student`, `ict_teacher`, and `shs_admin`. Public registration is locked to `shs_student`.
- **Standalone Simulation Immutability**: The pre-existing 3D assembly simulation `BuildHub.html` is treated as immutable. It is linked as a standalone browser experience without injected session hacks or artificial database telemetry dependencies.

---

## 2. Directory Structure & Layer Mapping

```text
enriklassroom/
│
├── config/              # Central configuration & connection singleton
│   ├── Database.php     # Singleton PDO database connection manager
│   ├── app.php          # Main application settings, URLs, and rate limits
│   └── environment.php  # Safe .env key-value parser
│
├── core/                # Reusable foundational infrastructure
│   ├── Session.php      # Secure session lifecycle and flash messaging
│   ├── Auth.php         # Authentication state, login/logout, and role checks
│   ├── CSRF.php         # Cryptographic CSRF token generation and validation
│   ├── Validator.php    # Server-side input validation and error bag
│   └── Response.php     # HTTP redirects, JSON responses, base URL generators
│
├── middleware/          # Request interception and security enforcement
│   ├── AuthMiddleware.php # Requires active authenticated user
│   ├── RoleMiddleware.php # Enforces strict RBAC role permissions
│   └── RateLimiter.php  # Database-backed atomic request rate throttling
│
├── models/              # Active database data-access objects
│   ├── User.php
│   ├── LearningCategory.php
│   ├── LearningModule.php
│   ├── LearningSheet.php
│   ├── Quiz.php
│   ├── QuizQuestion.php
│   ├── QuizAttempt.php
│   ├── AssessmentResult.php
│   ├── LearningRecommendation.php
│   ├── KnowledgeResource.php
│   ├── ContactInquiry.php
│   ├── HardwareComponent.php
│   └── AuditLog.php
│
├── controllers/         # HTTP request orchestrators
│   ├── AuthController.php
│   ├── LearningController.php
│   ├── LearningSheetController.php
│   ├── QuizController.php
│   ├── AssessmentController.php
│   ├── RecommendationController.php
│   ├── ContactController.php
│   └── AdminController.php
│
├── services/            # Business logic and automated calculation engines
│   ├── QuizGradingService.php        # Server-side transactional assessment grading
│   ├── RecommendationService.php     # Rule-based remedial recommendation engine
│   ├── FileUploadService.php         # Protected MIME and extension upload validator
│   ├── KnowledgeAssistantService.php # Deterministic rule-based curriculum assistant
│   └── DashboardService.php          # Live database statistics aggregator
│
├── views/               # Presentation templates
│   ├── layouts/         # Shared header, navigation, and footer chrome
│   └── errors/          # 403, 404, 429, 500 error templates
│
├── storage/             # Protected filesystem storage
│   ├── learning-sheets/ # Uploaded worksheet documents (Deny from all via .htaccess)
│   └── logs/            # Application and security audit logs
│
├── simulation/          # Preserved copy of original BuildHub.html
└── docs/                # Comprehensive documentation
```

---

## 3. Automated Assessment & Recommendation Workflow

```mermaid
sequenceDiagram
    autonumber
    actor Student
    participant Runner as take-quiz.php
    participant Handler as process-quiz.php
    participant Grader as QuizGradingService
    participant Recommender as RecommendationService
    participant DB as MariaDB / MySQL
    participant Review as quiz-review.php

    Student->>Runner: Opens quiz page
    Runner->>DB: Loads questions (answer key omitted)
    Runner-->>Student: Displays Multiple Choice & Identification items
    Student->>Handler: Submits answers (POST + CSRF)
    Handler->>Grader: Invokes grade(quizId, userId, answers)
    Note over Grader,DB: Opens PDO Database Transaction
    Grader->>DB: Retrieves true answer key server-side
    Grader->>Grader: Evaluates answers & computes percentage
    Grader->>DB: Inserts quiz_attempt and individual quiz_answers
    Grader->>DB: Inserts assessment_result
    alt Percentage < 70%
        Grader->>Recommender: evaluateAttempt(attemptId, userId, score)
        Recommender->>DB: Inserts targeted learning_recommendations
    end
    Note over Grader,DB: Commits PDO Transaction
    Handler-->>Review: Redirects to quiz-review.php?attempt_id=X
    Review->>DB: Queries attempt, answers & explanations
    Review-->>Student: Renders score card, correct keys, explanations & recommendations
```

---

## 4. Security Architecture

1. **SQL Injection Defense**: Prepared statements with parameterized bindings across all database operations.
2. **Cross-Site Scripting (XSS) Prevention**: All user input and dynamic records passed through `Response::e()` shorthand utilizing `htmlspecialchars($string, ENT_QUOTES, 'UTF-8')`.
3. **Cross-Site Request Forgery (CSRF)**: Cryptographically secure 256-bit tokens generated via `random_bytes(32)`, verified on all state-changing `POST` submissions with timing-attack resistant `hash_equals()`.
4. **Database-Backed Rate Limiting**: Tracks IP addresses and endpoint windows in `rate_limits` table with atomic upserts (`ON DUPLICATE KEY UPDATE`), automatically serving HTTP 429 when thresholds are exceeded.
5. **Storage Isolation**: Uploaded worksheets are assigned random hexadecimal names and saved to `storage/learning-sheets/` guarded by Apache `.htaccess` (`Deny from all`). Files are only served through `download-sheet.php` following authentication validation.

