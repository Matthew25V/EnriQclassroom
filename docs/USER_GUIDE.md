# EnriKlassroom — User Guide

This guide describes how **Students**, **Teachers**, and **Administrators** interact with the EnriKlassroom educational platform.

---

## 1. Student User Guide

### Account Creation & Sign In
1. Navigate to `http://localhost/enriklassroom/register.php`.
2. Fill in your **Full Name**, **Email**, **Grade Level** (Grade 11 or 12), **Section**, and **Password**.
3. Click **Complete Student Registration**. Your account is immediately activated.
4. If you already have an account, sign in via `login.php`.

### Studying in the Learning Hub
1. Click **Learning Hub** in the navigation bar.
2. Select a category (e.g. *Computer Hardware*, *Operating Systems*, or *Programming Logic*).
3. Click **Start Lesson** on any module card to read structured objectives, explanations, and practical self-check exercises.

### Taking Assessments & Automated Grading
1. Inside a module or from the Learning Hub, click **Take Assessment**.
2. Answer the multiple-choice questions by clicking your choice.
3. Answer identification items by typing the term or acronym into the text box.
4. Click **Submit Answers for Grading**.
5. The grading engine automatically calculates your score and percentage.

### Reviewing Instant Explanations & Recommendations
1. After submission, the **Explanatory Review** scorecard appears immediately.
2. Review correct answers, your submitted answers, and the detailed **Pedagogical Explanation** for each question.
3. If your score is below 70%, the system automatically displays a **Targeted Recommendation** pointing you to specific remedial study modules.
4. Recommendations also appear prominently on your **Student Dashboard** until marked as reviewed.

### Launching the 3D PC Simulation
1. Click **Hardware 3D** in the navigation menu.
2. Click **Launch 3D Simulation (BuildHub.html)** to open the interactive Three.js assembly lab in a dedicated tab.
3. Left-click and drag to orbit around the motherboard workbench.
4. Use precision tools (CPU lever, thermal paste, heatsink screws) and parts inventory to assemble the system, then click **Test Boot**!

### Practicing with Interactive Activities
1. Click **Activities** in the navigation menu.
2. Try the **Component Match Challenge**: Click a hardware part on the left, then click its function on the right to test your knowledge.
3. Try the **Keyboard Shortcut Trainer**: Follow the prompt and press the physical key combination on your keyboard.
4. Try the **Diagnostic Scenario Challenge**: Read realistic PC failure symptoms and select the correct troubleshooting course of action.

---

## 2. Teacher User Guide

### Accessing the Teacher Dashboard
1. Log in with your authorized faculty account (`teacher@enriklassroom.local`).
2. You will be automatically routed to the **Faculty Workspace** (`teacher-dashboard.php`).

### Publishing Learning Modules
1. On the Faculty Workspace, locate the **Author / Publish Educational Module** form.
2. Enter the **Title**, select the **Curriculum Category**, set **Difficulty Level**, and enter the reading duration.
3. Write key learning objectives (one per line).
4. Enter your lesson content (supports Markdown formatting and line breaks).
5. Click **Publish Module to Curriculum**.

### Authoring Assessments in the Quiz Studio
1. Click **Quiz Authoring Studio** from the Teacher Dashboard or open `quiz-management.php`.
2. Under **Create New Assessment**, enter the title, category, description, and passing score percentage (default 70%).
3. Click **Create Assessment**.
4. With the quiz selected, scroll down to **Add Question**:
   - Choose **Multiple Choice**: Provide 4 choices, specify the correct answer string, and write an explanatory feedback note.
   - Choose **Identification**: Enter the question text, the exact answer key, and the explanation.
5. Click **Append Question to Quiz**.

### Uploading Protected Learning Sheets
1. In the Teacher Dashboard, find the **Upload Protected Digital Learning Sheet** form.
2. Enter the title, select the curriculum category, and write student instructions.
3. Choose the document file (PDF, DOCX, PPTX, TXT - Max 15MB).
4. Click **Upload & Secure Learning Sheet**.

### Reviewing Student Performance Analytics
1. The **Recent Student Assessment Submissions** table shows every quiz attempt taken by students in real time.
2. Click **Audit** on any submission to inspect the student's exact answers and awarded points.
3. The **Topic Performance Summary** table shows class-wide averages and pass rates across each curriculum category to help identify topics needing classroom review.

---

## 3. Administrator User Guide

### Initial Master Administrator Provisioning
1. On a fresh installation, navigate to:
   ```text
   http://localhost/enriklassroom/setup-admin.php
   ```
2. Enter your name, email, and master password (minimum 10 characters).
3. Click **Provision Master Administrator**.
4. The script creates your administrator account and automatically self-locks against further access.

### Managing User Accounts & Roles
1. Open the **Master Administrator Console** (`admin-dashboard.php`).
2. In the **User Account Governance** table:
   - To promote a user to teacher or admin: select the new role from the dropdown menu in their row (changes apply immediately).
   - To suspend or activate an account: click the **Suspend** or **Activate** button. Suspended accounts are immediately blocked from logging in.

### Auditing Security Logs & Rate Limits
1. Inspect the **Security & Audit Trail** table to monitor user registrations, login failures, unauthorized access attempts, and content modifications.
2. Review the **Rate Limiting Activity** table to observe client IP addresses and endpoints undergoing request throttling.

