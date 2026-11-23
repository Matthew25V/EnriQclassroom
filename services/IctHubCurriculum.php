<?php
/**
 * ICT Literacy Learning Hub Curriculum Repository
 * Structured modules for Word Processing, Database Applications, and Web Designing.
 */

declare(strict_types=1);

namespace EnriKlassroom\Services;

class IctHubCurriculum
{
    public const LESSON_KEYS = [
        'intro',
        'key-concepts',
        'applications',
        'examples',
        'demonstration',
        'knowledge-check',
    ];

    public const PASSING_SCORE = 70;

    /**
     * Check if a module key exists in the hub curriculum
     */
    public static function isValidModuleKey(string $moduleKey): bool
    {
        return array_key_exists($moduleKey, self::getModules());
    }

    /**
     * Ordered list of required lesson section keys per module
     */
    public static function getLessonKeys(): array
    {
        return self::LESSON_KEYS;
    }

    /**
     * Retrieve a single module including server-only grading keys
     */
    public static function getModule(string $moduleKey): ?array
    {
        $modules = self::getModules();
        return $modules[$moduleKey] ?? null;
    }

    /**
     * Retrieve a sanitized version of the module safe for frontend rendering
     * Strips diagnostic and assessment answer keys before student submission.
     */
    public static function getPublicModule(string $moduleKey): ?array
    {
        $module = self::getModule($moduleKey);
        if (!$module) {
            return null;
        }

        $sanitizedDiagnostic = [];
        foreach ($module['diagnostic'] as $q) {
            $sanitizedDiagnostic[] = [
                'id'            => $q['id'],
                'question_text' => $q['question_text'],
                'question_type' => $q['question_type'],
                'options'       => $q['options'] ?? [],
                'placeholder'   => $q['placeholder'] ?? '',
            ];
        }
        $module['diagnostic'] = $sanitizedDiagnostic;

        $sanitizedAssessment = [];
        foreach ($module['assessment'] as $q) {
            $sanitizedAssessment[] = [
                'id'            => $q['id'],
                'question_text' => $q['question_text'],
                'question_type' => $q['question_type'],
                'options'       => $q['options'] ?? [],
                'placeholder'   => $q['placeholder'] ?? '',
                'objective_ref' => $q['objective_ref'] ?? '',
            ];
        }
        $module['assessment'] = $sanitizedAssessment;

        return $module;
    }

    /**
     * Complete curriculum catalog for the 3 ICT Literacy Hub modules
     */
    public static function getModules(): array
    {
        return [
            'word-processing'       => self::wordProcessingModule(),
            'database-applications' => self::databaseApplicationsModule(),
            'web-designing'         => self::webDesigningModule(),
        ];
    }

    private static function wordProcessingModule(): array
    {
        return [
            'key'               => 'word-processing',
            'number'            => '01',
            'title'             => 'Word Processing',
            'reference_app'     => 'Microsoft Word',
            'icon'              => 'icons/ms-word.svg',
            'accent_color'      => '#185ABD',
            'estimated_time'    => '35 mins',
            'difficulty'        => 'Beginner',
            'short_description' => 'Master document creation, formatting, page layout, tables, and visual presentation using Microsoft Word and modern word processors.',
            'guiding_question'  => 'Do students know what word-processing applications are and what they are used for?',
            'objectives'        => [
                'Understand what word processing means.',
                'Identify common word-processing applications.',
                'Understand the purpose and uses of Microsoft Word.',
                'Identify essential features such as text formatting, paragraph alignment, page layout, tables, images, and document management.',
                'Understand how word-processing applications are used in academic and professional environments.',
            ],
            'diagnostic' => [
                [
                    'id'                 => 'wp_diag_1',
                    'question_type'      => 'multiple_choice',
                    'question_text'      => 'Which statement best describes what a word-processing application is used for?',
                    'options'            => [
                        'Creating, editing, formatting, and saving text-based documents such as reports and letters',
                        'Compiling machine code into desktop software executables',
                        'Managing relational database tables with SQL primary keys',
                        'Routing packets across wide area networks',
                    ],
                    'correct_answer'     => 'Creating, editing, formatting, and saving text-based documents such as reports and letters',
                    'insight'            => 'A word processor is designed for composing, formatting, organizing, and printing text-driven documents cleanly.',
                ],
                [
                    'id'                 => 'wp_diag_2',
                    'question_type'      => 'true_false',
                    'question_text'      => 'Microsoft Word can only type plain black-and-white text and cannot insert tables or images.',
                    'options'            => ['True', 'False'],
                    'correct_answer'     => 'False',
                    'insight'            => 'Modern word processors like Microsoft Word support tables, images, charts, headers, footers, and styled layouts.',
                ],
                [
                    'id'                 => 'wp_diag_3',
                    'question_type'      => 'multiple_choice',
                    'question_text'      => 'Which application is a widely used desktop word processor created by Microsoft?',
                    'options'            => [
                        'Microsoft Word',
                        'Microsoft Access',
                        'Visual Studio Code',
                        'Adobe Photoshop',
                    ],
                    'correct_answer'     => 'Microsoft Word',
                    'insight'            => 'Microsoft Word is the industry-standard word processor alongside cloud options like Google Docs and LibreOffice Writer.',
                ],
                [
                    'id'                 => 'wp_diag_4',
                    'question_type'      => 'identification',
                    'question_text'      => 'Identify the text formatting style (one word) used to make important headings darker and thicker so they stand out.',
                    'placeholder'        => 'Type one formatting term...',
                    'correct_answer'     => 'Bold',
                    'acceptable_answers' => ['bold', 'boldface'],
                    'insight'            => 'Bold styling increases stroke thickness so titles and key terms catch the reader\'s eye immediately.',
                ],
            ],
            'lessons' => [
                'intro' => [
                    'key'     => 'intro',
                    'title'   => 'Introduction',
                    'summary' => 'What word processing is and why every SHS student relies on it.',
                    'markdown' => <<<'MD'
## What Is Word Processing?

**Word processing** means using a computer program to create, type, edit, format, save, and print written documents. Before digital word processors existed, students and office workers used typewriters—meaning a single spelling mistake often meant retyping the entire page from scratch!

Today, a **word processor** acts like a smart digital sheet of paper. You can rewrite sentences effortlessly, check spelling automatically, rearrange sections in seconds, insert pictures or structured tables, and share clean files digitally.

### Core Benefits for Learners
- **Non-destructive editing**: Fix typos, move paragraphs, and test layouts before ever printing a page.
- **Professional readability**: Apply consistent fonts, spacing, and headings so reports look organized and credible.
- **Reusable templates**: Start essays, resumes, certificates, and research papers with pre-configured formatting.
MD,
                    'callout' => [
                        'title' => 'Guiding Question Check-In',
                        'body'  => 'Whenever you write a Senior High School research chapter, a formal excuse letter, or a club newsletter, you are practicing word processing.',
                    ],
                ],
                'key-concepts' => [
                    'key'     => 'key-concepts',
                    'title'   => 'Key Concepts',
                    'summary' => 'Text formatting, alignment, page layout, tables, images, and file management.',
                    'markdown' => <<<'MD'
## Essential Word-Processing Features Explained

Every modern word processor organizes its tools into six essential capability groups:

### 1. Text Formatting
Controls how individual characters look so key details stand out:
- **Font Family & Size**: Choosing clean typefaces (like Calibri, Arial, or Times New Roman) and appropriate sizes (`11pt`–`12pt` for body text, `14pt`–`18pt` for titles).
- **Emphasis Styles**: **Bold** (`Ctrl + B`) highlights key words, *Italic* (`Ctrl + I`) marks book titles or foreign terms, and <u>Underline</u> draws attention selectively.
- **Styles & Headings**: Pre-built heading tiers (`Heading 1`, `Heading 2`) keep long documents uniform and unlock automatic Tables of Contents.

### 2. Paragraph Alignment & Spacing
Controls how blocks of text sit between the left and right margins:
- **Left Align (`Ctrl + L`)**: Standard alignment for essays, body paragraphs, and letters.
- **Center Align (`Ctrl + E`)**: Used for cover page titles, headings, and certificates.
- **Right Align (`Ctrl + R`)**: Helpful for dates, page numbers, or signature blocks.
- **Justify (`Ctrl + J`)**: Stretches lines evenly along both left and right edges (common in newspapers and printed books).
- **Line Spacing & Lists**: Adjusting space (`1.15` or `1.5`) makes reading comfortable, while **Bulleted** and **Numbered Lists** break down steps cleanly.

### 3. Page Layout
Sets up the physical sheet properties: **Margins** (white space around the edge), **Orientation** (tall **Portrait** vs. wide **Landscape**), **Paper Size** (Letter `8.5" x 11"` or A4), and **Headers/Footers** for recurring page numbers.

### 4. Tables & Images
- **Tables**: Grids made of horizontal **rows** and vertical **columns** used to compare schedules, budgets, or survey data neatly.
- **Images & Text Wrapping**: Photos, school logos, or diagrams paired with wrapping rules (such as *Square* or *Top and Bottom*) so text flows neatly around visuals.

### 5. Document Management
Saving early (`Ctrl + S`), choosing clear file names (e.g., `Grade11_ICT_Report_DelaCruz.docx`), exporting final versions as **PDF** (`.pdf`) so layouts never shift, and checking version history.
MD,
                    'table_preview' => [
                        'headers' => ['Shortcut / Tool', 'Category', 'Practical Document Role'],
                        'rows' => [
                            ['Ctrl + B / Bold', 'Text Formatting', 'Highlights headings and important terms cleanly'],
                            ['Ctrl + E / Center', 'Paragraph Alignment', 'Centers document titles and cover headers'],
                            ['1.5 Line Spacing', 'Paragraph Layout', 'Improves readability for long SHS essays'],
                            ['Insert -> Table', 'Structured Content', 'Organizes data cleanly into rows and columns'],
                            ['Save As -> PDF', 'Document Management', 'Locks formatting for reliable printing or submission'],
                        ],
                    ],
                ],
                'applications' => [
                    'key'     => 'applications',
                    'title'   => 'Applications and Tools',
                    'summary' => 'Microsoft Word and common alternatives compared.',
                    'markdown' => <<<'MD'
## Microsoft Word and Common Word Processors

**Microsoft Word** is the flagship desktop and cloud word processor in the Microsoft 365 suite. It saves documents natively in the `.docx` format and organizes hundreds of tools into a top **Ribbon** with tabs such as *Home*, *Insert*, *Layout*, *References*, and *Review*.

### Purpose of Microsoft Word
Microsoft Word is built for turning rough thoughts into structured, print-ready or submission-ready documents. Features like **Track Changes**, **Comments**, **Spell & Grammar Check**, and **Mail Merge** make it especially valuable in schools and workplaces.

### Common Word-Processing Applications
- **Microsoft Word**: Industry standard for school research papers, formal business reports, and office administration.
- **Google Docs**: Free, browser-based word processor ideal for real-time group collaboration (multiple classmates typing simultaneously).
- **LibreOffice Writer**: Free, open-source desktop word processor that works offline across Windows, macOS, and Linux.
- **Apple Pages**: Built-in word processor on macOS and iPadOS focused on clean visual layouts.

### Why Choose a Word Processor Over a Basic Text Editor?
Simple text editors like Windows **Notepad** store only unformatted plain characters—you cannot insert a table, center a title, adjust margins, or embed a chart. Word processors store rich formatting alongside your writing.
MD,
                    'callout' => [
                        'title' => 'School Tip: Always Check File Formats',
                        'body'  => 'Save an editable copy in .docx while drafting so you can revise later, and export to .pdf when submitting your final work to a teacher.',
                    ],
                ],
                'examples' => [
                    'key'     => 'examples',
                    'title'   => 'Examples',
                    'summary' => 'Real Senior High School and workplace document scenarios.',
                    'markdown' => <<<'MD'
## Real-World & Academic Scenarios

Word processors are used daily across classrooms, offices, and community organizations.

### 1. Academic Scenarios (Senior High School)
- **Research Papers & Essays**: Students set `1-inch` margins, `1.5` line spacing, apply `Heading 1` and `Heading 2` to organize chapters, insert citations, and generate an automatic Table of Contents.
- **Science Laboratory Reports**: Learners insert a **Table** to record experimental trials cleanly and attach labeled **Images** of setups.
- **Event Proposals & Formal Letters**: Student council officers use clean headers, school logos, bulleted budget lists, and right-aligned signature lines.

### 2. Professional & Workplace Scenarios
- **Resumes & Application Letters**: Job applicants use consistent typography, clean alignment, and concise bullet lists to summarize skills—then export as PDF before emailing employers.
- **Company Memoranda & Policies**: HR teams apply standardized templates with company letterheads in the document **Header** and page numbering in the **Footer**.
- **Training Manuals**: Staff combine numbered step-by-step instructions with annotated screenshots using text wrapping.
MD,
                ],
                'demonstration' => [
                    'key'     => 'demonstration',
                    'title'   => 'Practical Demonstration',
                    'summary' => 'Step-by-step workflow: building an organized SHS ICT summary report.',
                    'markdown' => <<<'MD'
## Step-by-Step Walkthrough: Formatting an SHS Report in Microsoft Word

Follow these 5 structured steps whenever you turn a rough draft into a polished document:

1. **Configure Page Layout First** (`Layout` tab): Choose Letter or A4 paper size, confirm `1-inch` margins, and select **Portrait** orientation (switch to **Landscape** only if a wide table needs extra horizontal space).
2. **Style the Document Title** (`Home` tab): Type your title on line 1, select it, set font size to `18pt`, turn on **Bold**, and click **Center Align**.
3. **Structure Sections with Headings & Alignment**: Use **Left Align** for body paragraphs (`11pt` or `12pt`), apply **Heading Styles** to major subtopics, and convert steps into **Bulleted** or **Numbered Lists**.
4. **Enrich with a Table and Image** (`Insert` tab): Insert a 3-column summary table to present key metrics clearly, and add a relevant diagram with *Square* or *Top and Bottom* wrapping.
5. **Review & Manage the File** (`Review` + `File` tabs): Run **Spelling & Grammar Check**, save the editable source (`ICT_Report.docx`), and export a final submission copy (`File -> Save As -> PDF`).

> Ready to try this yourself? In the next **Hands-On Activity** tab, you will apply these formatting controls directly in our interactive Word Document Studio!
MD,
                ],
                'knowledge-check' => [
                    'key'     => 'knowledge-check',
                    'title'   => 'Knowledge Check',
                    'summary' => 'Quick reinforcement questions before your hands-on activity.',
                    'markdown' => <<<'MD'
## Concept Reinforcement Check

Test your recall of the core word-processing concepts covered so far. Select an option for each quick check below to get immediate feedback, then mark this lesson section complete to unlock the hands-on activity!
MD,
                    'quick_checks' => [
                        [
                            'id'            => 'wp_kc_1',
                            'question'      => 'Which alignment option centers a report title horizontally between the left and right page margins?',
                            'options'       => ['Left Align', 'Center Align', 'Justify', 'Landscape'],
                            'correct_index' => 1,
                            'feedback'      => 'Center Align places the heading equally between both margins, making titles stand out visually.',
                        ],
                        [
                            'id'            => 'wp_kc_2',
                            'question'      => 'Which feature organizes comparison items neatly into horizontal rows and vertical columns?',
                            'options'       => ['Page Orientation', 'Header & Footer', 'Table', 'Italic Formatting'],
                            'correct_index' => 2,
                            'feedback'      => 'Tables arrange multi-column data cleanly in rows and columns so figures are easy to scan.',
                        ],
                        [
                            'id'            => 'wp_kc_3',
                            'question'      => 'Why do students often export a finished .docx report as a PDF before turning it in?',
                            'options'       => [
                                'PDF preserves exact fonts, margins, and layout across different computers',
                                'PDF automatically translates the essay into another language',
                                'PDF converts text into executable computer code',
                                'PDF deletes all images to reduce readability',
                            ],
                            'correct_index' => 0,
                            'feedback'      => 'Exporting to PDF locks down your formatting so your document looks identical on a teacher\'s screen.',
                        ],
                    ],
                ],
            ],
            'activity' => [
                'title'       => 'Microsoft Word Document Formatting & Layout Studio',
                'description' => 'Complete all three practical word-processing tasks without leaving your browser: format an unstyled report draft, match Ribbon tools to document tasks, and arrange report sections cleanly.',
                'tasks' => [
                    [
                        'id'    => 'wp_task_1',
                        'title' => 'Task 1: Interactive Document Formatting Workbench',
                        'desc'  => 'Use the simulated Word Ribbon toolbar to apply: (1) Bold formatting to the document title, (2) Center alignment to the title, (3) Heading style to the section subtitle, and (4) Bulleted list formatting to the key takeaways.',
                    ],
                    [
                        'id'    => 'wp_task_2',
                        'title' => 'Task 2: Essential Tool Matching',
                        'desc'  => 'Select the correct Microsoft Word feature for each real document scenario.',
                    ],
                    [
                        'id'    => 'wp_task_3',
                        'title' => 'Task 3: Logical Document Structure Sequence',
                        'desc'  => 'Arrange the four parts of a formal school report in proper top-to-bottom order.',
                    ],
                ],
                'tool_matches' => [
                    [
                        'id'      => 'match_table',
                        'prompt'  => 'Organizing student names, strands, and quiz scores neatly in rows and columns',
                        'options' => ['Insert Table', 'Page Margins', 'Bold Text', 'Italic Text'],
                        'answer'  => 'Insert Table',
                    ],
                    [
                        'id'      => 'match_wrap',
                        'prompt'  => 'Placing a school banner logo cleanly with text flowing neatly around it',
                        'options' => ['Find & Replace', 'Image & Text Wrapping', 'Word Count', 'Landscape Mode'],
                        'answer'  => 'Image & Text Wrapping',
                    ],
                    [
                        'id'      => 'match_pdf',
                        'prompt'  => 'Saving a finished assignment so margins and fonts never shift on another PC',
                        'options' => ['Export as PDF', 'Line Spacing', 'Bullet List', 'Backspace Key'],
                        'answer'  => 'Export as PDF',
                    ],
                ],
                'sequence_correct' => [
                    'Document Title & Header',
                    'Introductory Paragraph',
                    'Data Comparison Table & Diagram',
                    'Conclusion & Page Footer',
                ],
            ],
            'assessment' => [
                [
                    'id'            => 'wp_q1',
                    'question_type' => 'multiple_choice',
                    'objective_ref' => 'Understand what word processing means',
                    'question_text' => 'Which definition accurately explains word processing?',
                    'options'       => [
                        'Using software to compose, edit, format, save, and print text-based documents',
                        'Designing printed circuit boards for desktop computers',
                        'Storing encrypted user passwords in a server database',
                        'Rendering 3D game models in a web browser',
                    ],
                    'correct_answer' => 'Using software to compose, edit, format, save, and print text-based documents',
                    'explanation'    => 'Word processing encompasses creating, revising, visually formatting, managing, and outputting written documents digitally.',
                ],
                [
                    'id'            => 'wp_q2',
                    'question_type' => 'multiple_choice',
                    'objective_ref' => 'Identify common word-processing applications',
                    'question_text' => 'Which pair consists ONLY of dedicated word-processing applications?',
                    'options'       => [
                        'Microsoft Word and Google Docs',
                        'Microsoft Access and MySQL',
                        'Visual Studio Code and Chrome DevTools',
                        'Windows Notepad and Power Supply Unit',
                    ],
                    'correct_answer' => 'Microsoft Word and Google Docs',
                    'explanation'    => 'Microsoft Word (desktop/cloud) and Google Docs (web-based) are dedicated word processors with rich formatting and layout features.',
                ],
                [
                    'id'            => 'wp_q3',
                    'question_type' => 'multiple_choice',
                    'objective_ref' => 'Identify essential features (page layout)',
                    'question_text' => 'A student needs to insert an extra-wide 10-column schedule table that will not fit across a tall page. Which Page Layout setting should they change?',
                    'options'       => [
                        'Change Page Orientation from Portrait to Landscape',
                        'Convert the paragraph text to Italic',
                        'Decrease the font family to Wingdings',
                        'Remove the document footer',
                    ],
                    'correct_answer' => 'Change Page Orientation from Portrait to Landscape',
                    'explanation'    => 'Landscape orientation turns the page horizontally, providing extra width for wide tables and charts.',
                ],
                [
                    'id'            => 'wp_q4',
                    'question_type' => 'true_false',
                    'objective_ref' => 'Document management and formatting',
                    'question_text' => 'True or False: Using built-in Heading styles (such as Heading 1 and Heading 2) makes long reports more consistent and allows automatic generation of a Table of Contents.',
                    'options'       => ['True', 'False'],
                    'correct_answer' => 'True',
                    'explanation'    => 'Heading styles tag section hierarchy semantically, letting Microsoft Word keep fonts uniform and automatically generate clickable Tables of Contents.',
                ],
                [
                    'id'            => 'wp_q5',
                    'question_type' => 'multiple_choice',
                    'objective_ref' => 'Academic and professional uses',
                    'question_text' => 'In a professional office, why would staff combine a Word document template with a Header and Footer for official memos?',
                    'options'       => [
                        'To automatically display the company logo at the top and page numbers at the bottom of every page',
                        'To disable spell check across the entire operating system',
                        'To compress raw videos before uploading them online',
                        'To replace all databases used for payroll',
                    ],
                    'correct_answer' => 'To automatically display the company logo at the top and page numbers at the bottom of every page',
                    'explanation'    => 'Headers and footers repeat consistently across every page, preserving letterhead branding and clear page numbering.',
                ],
                [
                    'id'                 => 'wp_q6',
                    'question_type'      => 'identification',
                    'objective_ref'      => 'Paragraph alignment concepts',
                    'question_text'      => 'Identify the paragraph alignment option that stretches text lines evenly along BOTH the left and right margins (common in printed textbooks and formal academic essays).',
                    'placeholder'        => 'Enter paragraph alignment name...',
                    'correct_answer'     => 'Justify',
                    'acceptable_answers' => ['justify', 'justified', 'justify align', 'justified alignment'],
                    'explanation'        => 'Justify alignment adjusts word spacing so both left and right edges of a paragraph align cleanly with the page margins.',
                ],
            ],
        ];
    }

    private static function databaseApplicationsModule(): array
    {
        return [
            'key'               => 'database-applications',
            'number'            => '02',
            'title'             => 'Database Applications',
            'reference_app'     => 'Microsoft Access',
            'icon'              => 'icons/ms-access.svg',
            'accent_color'      => '#A4373A',
            'estimated_time'    => '40 mins',
            'difficulty'        => 'Beginner',
            'short_description' => 'Discover how databases store, organize, query, and safeguard structured information using tables, records, primary keys, forms, and reports.',
            'guiding_question'  => 'Are students familiar with applications used to store, organize, and manage information?',
            'objectives'        => [
                'Understand what a database is.',
                'Identify common database applications.',
                'Understand how database applications organize and manage information.',
                'Learn fundamental database concepts, including tables, fields, records, primary keys, queries, forms, and reports.',
                'Understand practical database applications in schools, businesses, and organizations.',
            ],
            'diagnostic' => [
                [
                    'id'             => 'db_diag_1',
                    'question_type'  => 'multiple_choice',
                    'question_text'  => 'What is the main purpose of a database application such as Microsoft Access?',
                    'options'        => [
                        'To store, organize, search, and manage large collections of structured information reliably',
                        'To paint digital illustrations and edit photographs pixel by pixel',
                        'To write formatted essays and cover letters',
                        'To stream live audio to headphones',
                    ],
                    'correct_answer' => 'To store, organize, search, and manage large collections of structured information reliably',
                    'insight'        => 'Database applications keep interconnected records neatly structured so users can retrieve exact facts in seconds without duplicating data.',
                ],
                [
                    'id'             => 'db_diag_2',
                    'question_type'  => 'true_false',
                    'question_text'  => 'In a database table, a single horizontal row representing all details about one student is called a Record.',
                    'options'        => ['True', 'False'],
                    'correct_answer' => 'True',
                    'insight'        => 'Exactly right! Each row is a complete Record (one person or item), while each column is a Field (one attribute like Name or Grade Level).',
                ],
                [
                    'id'             => 'db_diag_3',
                    'question_type'  => 'multiple_choice',
                    'question_text'  => 'Which Microsoft Office application is specifically built for creating relational desktop databases with tables, queries, forms, and reports?',
                    'options'        => [
                        'Microsoft Access',
                        'Microsoft Word',
                        'Microsoft Paint',
                        'Visual Studio Code',
                    ],
                    'correct_answer' => 'Microsoft Access',
                    'insight'        => 'Microsoft Access combines storage tables with visual builders for queries, data-entry forms, and printable reports.',
                ],
                [
                    'id'                 => 'db_diag_4',
                    'question_type'      => 'identification',
                    'question_text'      => 'What two-word database term describes a unique identifier field (such as Student_ID) that ensures no two records are identical?',
                    'placeholder'        => 'Type two words...',
                    'correct_answer'     => 'Primary Key',
                    'acceptable_answers' => ['primary key', 'primary keys'],
                    'insight'            => 'A Primary Key uniquely identifies every record in a table so two students with the same name never get confused.',
                ],
            ],
            'lessons' => [
                'intro' => [
                    'key'     => 'intro',
                    'title'   => 'Introduction',
                    'summary' => 'What a database is and how organized data beats scattered files.',
                    'markdown' => <<<'MD'
## What Is a Database?

A **database** is an organized collection of structured information stored electronically so a computer system can find, update, sort, and summarize data rapidly.

Imagine a Senior High School registrar keeping 1,200 student records inside separate Word files! Finding every Grade 11 ICT student living in one barangay would take hours of opening files manually. In a **Database Application**, that exact search finishes in milliseconds and prevents conflicting copies.

### Why Databases Matter
- **Zero Duplicate Clutter**: Store each student's name and ID once, then connect attendance, grades, and borrowed library books reliably.
- **Instant Filtering & Sorting**: Ask questions ("Show all Grade 12 learners with honor grades") and receive instant results.
- **Accuracy Rules**: Require valid dates, numbers, and unique IDs so typos do not corrupt records.
MD,
                    'callout' => [
                        'title' => 'Guiding Question Check-In',
                        'body'  => 'Every time you log in to EnriQclassroom, check your grades, or borrow a book with a school ID barcode, a database is managing that information behind the scenes.',
                    ],
                ],
                'key-concepts' => [
                    'key'     => 'key-concepts',
                    'title'   => 'Key Concepts',
                    'summary' => 'Tables, Fields, Records, Primary Keys, Queries, Forms, and Reports.',
                    'markdown' => <<<'MD'
## Seven Core Database Building Blocks

In applications like **Microsoft Access**, information is organized around seven fundamental concepts:

### 1. Table
The foundational container where data is stored in an organized grid of columns and rows—similar in appearance to a spreadsheet, but with strict data rules (for example, a `Students` table or a `Books` table).

### 2. Field (Column)
Each **vertical column** in a table represents one specific piece of attribute data, such as `Student_ID`, `Full_Name`, `Grade_Level`, or `Section`. Every field has a data type (Short Text, Number, Date/Time, Currency).

### 3. Record (Row)
Each **horizontal row** holds all the related information for a single person, item, or transaction—for example, all columns belonging to student `#1001`.

### 4. Primary Key
A **Primary Key** is a designated field (like `Student_ID` or `LRN`) whose value is guaranteed to be **unique** and never empty for every record. Even if two students share the exact name *"Juan Dela Cruz"*, their different Primary Keys (`2026-001` vs. `2026-002`) keep them distinct.

### 5. Query
A **Query** is a saved question or filter rule applied to one or more tables. Instead of reading 1,000 rows, a query retrieves only the records matching specific criteria (e.g., `Grade_Level = "Grade 11" AND Strand = "ICT"`).

### 6. Form
A **Form** is a user-friendly screen designed for entering, editing, or viewing one record at a time without accidentally editing the raw database grid directly.

### 7. Report
A **Report** formats data from tables or queries into clean, printable summaries—such as semester report cards, attendance sheets, or inventory totals.
MD,
                    'table_preview' => [
                        'headers' => ['Student_ID (Primary Key)', 'Full_Name (Field)', 'Grade_Level (Field)', 'Strand (Field)'],
                        'rows' => [
                            ['2026-101', 'Maria Clara Santos', 'Grade 11', 'ICT'],
                            ['2026-102', 'Juan Dela Cruz', 'Grade 11', 'ICT'],
                            ['2026-103', 'Elena Bautista', 'Grade 12', 'STEM'],
                        ],
                    ],
                ],
                'applications' => [
                    'key'     => 'applications',
                    'title'   => 'Applications and Tools',
                    'summary' => 'Microsoft Access and popular relational database management systems.',
                    'markdown' => <<<'MD'
## Microsoft Access & Database Management Systems (DBMS)

Software used to create, maintain, and control access to databases is called a **Database Management System (DBMS)**.

### Purpose of Microsoft Access
**Microsoft Access** is a beginner-friendly relational database application for Windows. Unlike heavyweight command-line server databases, Access puts all four major tools in one visual workspace:
1. **Tables** to define fields and Primary Keys visually.
2. **Queries** to filter, sort, and join related tables using drag-and-drop or SQL.
3. **Forms** to give clerks and teachers clean data-entry screens.
4. **Reports** to turn raw rows into neatly formatted summary printouts.

### Common Database Applications
- **Microsoft Access**: Ideal for school clubs, small offices, desktop tracking tools, and SHS database lessons (`.accdb` files).
- **MySQL / MariaDB**: Open-source database server powering web platforms—including **EnriQclassroom** itself on XAMPP!
- **PostgreSQL & Microsoft SQL Server**: Enterprise-grade databases used by banks, universities, and large web services.
- **SQLite**: Lightweight embedded database stored inside mobile phones and desktop web browsers.
MD,
                    'callout' => [
                        'title' => 'Did You Know?',
                        'body'  => 'EnriQclassroom runs on MariaDB (MySQL-compatible) right inside XAMPP! Your quiz scores and learning progress are stored as structured Records inside relational Tables with Primary Keys.',
                    ],
                ],
                'examples' => [
                    'key'     => 'examples',
                    'title'   => 'Examples',
                    'summary' => 'How schools, clinics, and businesses rely on databases daily.',
                    'markdown' => <<<'MD'
## Practical Database Applications in Everyday Life

### 1. Schools & Registrars
- **Student Information System (SIS)**: Stores enrollment records (`Student_ID` as Primary Key), links attendance tables and grade records, lets teachers submit scores via **Forms**, and generates report cards as **Reports**.
- **School Library System**: Tracks `Book_ID`, title, author, and borrower status. A **Query** instantly lists all overdue books every Friday afternoon.

### 2. Businesses & Retail Stores
- **Point-of-Sale & Inventory**: Supermarkets scan product barcodes (`Product_ID` Primary Key) to look up prices instantly and subtract sold items from warehouse stock counts.
- **Online Shopping Carts**: Stores product catalogs, customer orders, and shipping addresses separately so your order history stays intact even if product prices later change.

### 3. Healthcare & Government Organizations
- **Hospital Patient Records**: Links a patient's unique Medical ID to lab tests, doctor notes, and prescriptions safely without mixing up patients who share similar names.
MD,
                ],
                'demonstration' => [
                    'key'     => 'demonstration',
                    'title'   => 'Practical Demonstration',
                    'summary' => 'Designing a School Book Lending Tracker with Table -> Form -> Query -> Report.',
                    'markdown' => <<<'MD'
## Guided Demonstration: From Raw Table to Useful Report

Let's walk through how an ICT student sets up a **Classroom Device Borrowing Log** in Microsoft Access:

1. **Create the Table (`tbl_Devices`)**: Define fields: `Asset_Tag` (Short Text — **Primary Key**), `Device_Name` (Short Text), `Borrowed_By` (Short Text), `Status` (Short Text: `Available` or `Checked Out`).
2. **Verify Uniqueness with Primary Keys**: Two laptops may both be named *"Dell Latitude 3420"*, yet assigning `EQ-LAP-01` and `EQ-LAP-02` as Primary Keys guarantees each physical device is tracked individually.
3. **Build a Data-Entry Form (`frm_LoanDevice`)**: Create a tidy form with dropdown choices so student assistants type entries accurately without altering table structure.
4. **Run a Query (`qry_CheckedOut`)**: Apply criterion `Status = "Checked Out"` to list only devices that still need to be returned before dismissal.
5. **Generate a Report (`rpt_DailySummary`)**: Print or export the query output cleanly with page dates for the ICT coordinator to sign.

> In the **Hands-On Activity** tab next, you will inspect a live `SHS_Students` database table, identify fields/records/Primary Keys, and test live database queries!
MD,
                ],
                'knowledge-check' => [
                    'key'     => 'knowledge-check',
                    'title'   => 'Knowledge Check',
                    'summary' => 'Verify your grasp of database tables, keys, queries, forms, and reports.',
                    'markdown' => <<<'MD'
## Quick Database Knowledge Check

Answer these three quick checks to confirm you can tell apart tables, fields, records, primary keys, queries, forms, and reports.
MD,
                    'quick_checks' => [
                        [
                            'id'            => 'db_kc_1',
                            'question'      => 'In a Students table, what is the purpose of setting Student_ID as the Primary Key?',
                            'options'       => [
                                'To change the font color of names to dark red',
                                'To uniquely identify every student record so no duplicates collide',
                                'To export the whole table as a desktop wallpaper',
                                'To restrict the table to at most three rows',
                            ],
                            'correct_index' => 1,
                            'feedback'      => 'A Primary Key guarantees a unique identifier for every record in a table.',
                        ],
                        [
                            'id'            => 'db_kc_2',
                            'question'      => 'Which Access object acts like a targeted question that pulls only records matching specific criteria?',
                            'options'       => ['Table', 'Query', 'Report', 'Margin'],
                            'correct_index' => 1,
                            'feedback'      => 'Queries filter and retrieve subsets of records based on conditions you specify.',
                        ],
                        [
                            'id'            => 'db_kc_3',
                            'question'      => 'Which Access object provides a clean, guided screen for users to enter new records safely?',
                            'options'       => ['Form', 'Primary Key', 'Query', 'Hard Drive'],
                            'correct_answer' => 'Form',
                            'correct_index' => 0,
                            'feedback'      => 'Forms present one record cleanly at a time with helpful controls so data entry stays accurate.',
                        ],
                    ],
                ],
            ],
            'activity' => [
                'title'       => 'Microsoft Access Table Inspector & Query Builder Lab',
                'description' => 'Examine a live SHS_Students relational table, identify structural components (Field, Record, Primary Key), execute a dynamic query filter, and match Access database objects to their roles.',
                'sample_table' => [
                    'columns' => ['Student_ID', 'Full_Name', 'Grade_Level', 'Strand', 'Status'],
                    'rows' => [
                        ['2026-101', 'Maria Clara Santos', 'Grade 11', 'ICT', 'Active'],
                        ['2026-102', 'Juan Dela Cruz', 'Grade 11', 'ICT', 'Active'],
                        ['2026-103', 'Elena Bautista', 'Grade 12', 'STEM', 'Active'],
                        ['2026-104', 'Marco Villanueva', 'Grade 11', 'ABM', 'Active'],
                        ['2026-105', 'Sophia Reyes', 'Grade 12', 'ICT', 'Graduating'],
                    ],
                ],
                'tasks' => [
                    [
                        'id'    => 'db_task_1',
                        'title' => 'Task 1: Database Table Anatomy Identification',
                        'desc'  => 'Inspect the SHS_Students table above and correctly identify its Primary Key, what a Field represents, and what a Record represents.',
                    ],
                    [
                        'id'    => 'db_task_2',
                        'title' => 'Task 2: Live Database Query Filter Exercise',
                        'desc'  => 'Build a query filter for Grade_Level = "Grade 11" AND Strand = "ICT", run the query on the table, and record how many matching records appear.',
                    ],
                    [
                        'id'    => 'db_task_3',
                        'title' => 'Task 3: Access Object Roles (Table, Query, Form, Report)',
                        'desc'  => 'Match each database scenario to the appropriate Microsoft Access object.',
                    ],
                ],
                'object_matches' => [
                    [
                        'id'      => 'obj_form',
                        'prompt'  => 'A school clerk needs an easy screen to type in one newly enrolled learner at a time',
                        'options' => ['Table', 'Query', 'Form', 'Report'],
                        'answer'  => 'Form',
                    ],
                    [
                        'id'      => 'obj_report',
                        'prompt'  => 'The principal needs a neatly formatted, printable Honor Roll list for distribution',
                        'options' => ['Table', 'Query', 'Form', 'Report'],
                        'answer'  => 'Report',
                    ],
                    [
                        'id'      => 'obj_query',
                        'prompt'  => 'Find only Grade 12 ICT students who have not yet returned a lab kit',
                        'options' => ['Table', 'Query', 'Form', 'Report'],
                        'answer'  => 'Query',
                    ],
                ],
            ],
            'assessment' => [
                [
                    'id'             => 'db_q1',
                    'question_type'  => 'multiple_choice',
                    'objective_ref'  => 'Understand what a database is',
                    'question_text'  => 'Which statement best defines a database?',
                    'options'        => [
                        'An organized electronic collection of structured data that can be searched, updated, and managed efficiently',
                        'A printed binder containing scanned hand-written essays',
                        'A programming tool strictly used to color buttons on a webpage',
                        'A computer hardware cable connecting the monitor to the GPU',
                    ],
                    'correct_answer' => 'An organized electronic collection of structured data that can be searched, updated, and managed efficiently',
                    'explanation'    => 'A database stores related data in structured structures (usually tables) for fast retrieval, integrity, and reporting.',
                ],
                [
                    'id'             => 'db_q2',
                    'question_type'  => 'multiple_choice',
                    'objective_ref'  => 'Identify tables, fields, and records',
                    'question_text'  => 'In a Library_Books table containing columns ISBN, Book_Title, and Author, what is "Book_Title"?',
                    'options'        => [
                        'A Field (column representing one specific attribute of each book)',
                        'A Record (complete horizontal row for one book)',
                        'A Report (printed summary chart)',
                        'A Web Browser',
                    ],
                    'correct_answer' => 'A Field (column representing one specific attribute of each book)',
                    'explanation'    => 'Fields are vertical columns storing one attribute type (such as Book_Title), whereas horizontal rows are complete Records.',
                ],
                [
                    'id'             => 'db_q3',
                    'question_type'  => 'multiple_choice',
                    'objective_ref'  => 'Learn primary keys',
                    'question_text'  => 'Why is "Full_Name" usually a POOR choice for a Primary Key in a large school database?',
                    'options'        => [
                        'Two different students can share the exact same name, violating uniqueness',
                        'Databases cannot store alphabetical letters in any field',
                        'Primary keys can only store colors or sound files',
                        'Using names prevents queries from filtering records',
                    ],
                    'correct_answer' => 'Two different students can share the exact same name, violating uniqueness',
                    'explanation'    => 'A Primary Key must uniquely distinguish every single record; an ID number like Student_ID guarantees uniqueness.',
                ],
                [
                    'id'             => 'db_q4',
                    'question_type'  => 'multiple_choice',
                    'objective_ref'  => 'Learn queries, forms, and reports',
                    'question_text'  => 'Which pair of Microsoft Access objects handles (1) easy user data entry and (2) formatted printable output?',
                    'options'        => [
                        'Form for data entry, Report for printable output',
                        'Primary Key for data entry, Bold for printable output',
                        'HTML for data entry, CSS for printable output',
                        'Table for printable output only, Query for hardware power',
                    ],
                    'correct_answer' => 'Form for data entry, Report for printable output',
                    'explanation'    => 'Forms streamline screen-based input/editing, while Reports arrange query or table records for crisp printing.',
                ],
                [
                    'id'             => 'db_q5',
                    'question_type'  => 'true_false',
                    'objective_ref'  => 'Identify common database applications',
                    'question_text'  => 'True or False: Microsoft Access, MySQL/MariaDB, and PostgreSQL are examples of database applications or Database Management Systems (DBMS).',
                    'options'        => ['True', 'False'],
                    'correct_answer' => 'True',
                    'explanation'    => 'All three are Database Management Systems designed to create, store, query, and manage relational data.',
                ],
                [
                    'id'                 => 'db_q6',
                    'question_type'      => 'identification',
                    'objective_ref'      => 'Understand queries',
                    'question_text'      => 'Identify the one-word database term for a saved question or filter condition used to extract matching records from one or more tables.',
                    'placeholder'        => 'Enter one database term...',
                    'correct_answer'     => 'Query',
                    'acceptable_answers' => ['query', 'queries'],
                    'explanation'        => 'A Query asks the database for specific records based on conditions (such as finding all active Grade 11 ICT students).',
                ],
            ],
        ];
    }

    private static function webDesigningModule(): array
    {
        return [
            'key'               => 'web-designing',
            'number'            => '03',
            'title'             => 'Web Designing',
            'reference_app'     => 'Visual Studio Code',
            'icon'              => 'icons/vs-code.svg',
            'accent_color'      => '#007ACC',
            'estimated_time'    => '40 mins',
            'difficulty'        => 'Beginner',
            'short_description' => 'Explore how websites are structured, styled, and made interactive with Visual Studio Code, HTML, CSS, JavaScript, and responsive UX principles.',
            'guiding_question'  => 'Do students know the software and tools used to create websites?',
            'objectives'        => [
                'Understand what web designing is.',
                'Identify common web development and design tools.',
                'Understand the purpose of Visual Studio Code as a code editor.',
                'Introduce the fundamental roles of HTML, CSS, and JavaScript.',
                'Understand how developers design, structure, and build websites.',
                'Recognize the importance of responsive design and user experience.',
            ],
            'diagnostic' => [
                [
                    'id'             => 'web_diag_1',
                    'question_type'  => 'multiple_choice',
                    'question_text'  => 'What software category does Visual Studio Code (VS Code) belong to in web development?',
                    'options'        => [
                        'A source-code editor used by developers to write, organize, and inspect website code',
                        'A relational database storage server for storing school grades',
                        'A spreadsheet calculator for accounting balance sheets',
                        'An antivirus scanner',
                    ],
                    'correct_answer' => 'A source-code editor used by developers to write, organize, and inspect website code',
                    'insight'        => 'Visual Studio Code is the most popular free code editor for writing HTML, CSS, JavaScript, PHP, and more.',
                ],
                [
                    'id'             => 'web_diag_2',
                    'question_type'  => 'multiple_choice',
                    'question_text'  => 'Among the three core web technologies (HTML, CSS, JavaScript), which one defines a webpage\'s visual appearance like colors, fonts, and layout?',
                    'options'        => ['HTML', 'CSS', 'JavaScript', 'SQL'],
                    'correct_answer' => 'CSS',
                    'insight'        => 'CSS (Cascading Style Sheets) handles visual styling, while HTML provides structure and JavaScript adds interactivity.',
                ],
                [
                    'id'             => 'web_diag_3',
                    'question_type'  => 'true_false',
                    'question_text'  => 'Responsive web design ensures a website adapts cleanly across desktop monitors, tablets, and smartphone screens.',
                    'options'        => ['True', 'False'],
                    'correct_answer' => 'True',
                    'insight'        => 'Yes! Responsive design lets layouts resize and reflow smoothly so mobile learners can read and tap buttons easily without zooming sideways.',
                ],
                [
                    'id'                 => 'web_diag_4',
                    'question_type'      => 'identification',
                    'question_text'      => 'Identify the four-letter markup language that provides the structural skeleton (headings, paragraphs, links, buttons) of every webpage.',
                    'placeholder'        => 'Enter 4-letter acronym...',
                    'correct_answer'     => 'HTML',
                    'acceptable_answers' => ['html', 'hypertext markup language'],
                    'insight'            => 'HTML (HyperText Markup Language) creates the semantic building blocks of every webpage.',
                ],
            ],
            'lessons' => [
                'intro' => [
                    'key'     => 'intro',
                    'title'   => 'Introduction',
                    'summary' => 'What web designing is and what actually builds the pages you visit daily.',
                    'markdown' => <<<'MD'
## What Is Web Designing?

**Web designing** is the craft of planning, structuring, visually styling, and building web pages and interactive web applications that run inside browsers such as Chrome, Edge, Firefox, or Safari.

Think about opening a school portal, an online dictionary, or even **EnriQclassroom** right now. Everything you read, click, or interact with combines clear visual organization (layout, colors, typography, readability) with clean underlying code.

### Why Web Designing Matters Today
- **Universal Access**: Websites run across laptops, tablets, and phones without requiring users to install separate programs.
- **Communication & Clarity**: Good design guides visitors immediately to what they need—whether checking announcements, taking an online quiz, or browsing a club event schedule.
MD,
                    'callout' => [
                        'title' => 'Guiding Question Check-In',
                        'body'  => 'Unlike word processors that print onto paper sheets, web developers use dedicated code editors like Visual Studio Code and open browser tools to build interactive sites.',
                    ],
                ],
                'key-concepts' => [
                    'key'     => 'key-concepts',
                    'title'   => 'Key Concepts',
                    'summary' => 'The trio of HTML, CSS, and JavaScript + Responsive Design & UX.',
                    'markdown' => <<<'MD'
## How Websites Work: HTML, CSS, JavaScript & UX

Every modern webpage relies on three complementary languages working together—plus two vital design principles:

### 1. HTML (HyperText Markup Language) — *The Structure*
Think of **HTML** as the **skeleton or architectural frame** of a house. It defines *what* things are on the page: headings (`<h1>`), paragraphs (`<p>`), navigation links (`<a>`), images (`<img>`), and forms (`<form>`).

### 2. CSS (Cascading Style Sheets) — *The Presentation*
Think of **CSS** as the **paint, spacing, typography, and interior layout**. Using Flexbox and CSS Grid, CSS controls colors, brand palettes, borders, button sizing, and column layouts.

### 3. JavaScript (JS) — *The Behavior*
Think of **JavaScript** as the **electrical wiring and interactive switches**. It makes pages respond immediately when you click a menu toggle, validate a form input, update a live quiz progress bar, or reveal instant feedback.

### 4. Responsive Design
Websites must work cleanly on both wide desktop screens (`1440px`) and small mobile phones (`375px`). **Responsive design** uses flexible Flexbox/Grid containers and CSS `@media` breakpoints so navigation bars adapt and cards stack neatly without horizontal scrolling.

### 5. User Experience (UX)
**UX** focuses on how easy, clear, and welcoming a site feels to real human visitors—including legible font contrast, consistent buttons, logical menus, and fast feedback.
MD,
                    'table_preview' => [
                        'headers' => ['Web Component', 'Analogy', 'What It Controls'],
                        'rows' => [
                            ['HTML', 'Building Frame / Skeleton', 'Headings, paragraphs, buttons, links, semantic page structure'],
                            ['CSS', 'Interior Design & Paint', 'Colors, fonts, padding, Flexbox/Grid alignment, mobile layout'],
                            ['JavaScript', 'Wiring & Switches', 'Click actions, mobile menu drawers, dynamic previews, calculators'],
                            ['Responsive UX', 'Adaptable Floorplan', 'Comfortable reading and tapping on both desktop monitors and phones'],
                        ],
                    ],
                ],
                'applications' => [
                    'key'     => 'applications',
                    'title'   => 'Applications and Tools',
                    'summary' => 'Visual Studio Code, browsers, DevTools, and UI design helpers.',
                    'markdown' => <<<'MD'
## Visual Studio Code & Web Development Tools

While you *could* type HTML in a plain text editor, real developers rely on purpose-built tools to work quickly and catch typos immediately.

### Purpose of Visual Studio Code (VS Code)
**Visual Studio Code** is a free, lightweight, industry-standard **code editor** developed by Microsoft. Developers use VS Code because it offers:
- **Syntax Highlighting**: Colors HTML tags, CSS rules, and JS keywords differently so mistakes stand out at a glance.
- **IntelliSense / Auto-Complete**: Suggests closing tags and CSS property names automatically as you type.
- **Explorer Sidebar**: Organizes project folders neatly (`index.php`, `css/app.css`, `js/app.js`, `icons/`).
- **Live Server Extensions & Built-in Terminal**: Lets learners preview HTML changes in the browser right away.

### Other Common Web Design & Development Tools
- **Web Browsers & DevTools (`F12`)**: Chrome, Edge, and Firefox include built-in Inspector tools to test mobile screen sizes and inspect live Flexbox CSS rules.
- **UI Prototyping Tools (Figma / Canva)**: Used to sketch page layouts and color palettes before coding.
- **Git & GitHub**: Version-control tools used by teams to back up code changes safely.
MD,
                    'callout' => [
                        'title' => 'Notice the Difference!',
                        'body'  => 'Visual Studio Code is a CODE EDITOR (writes HTML/CSS/JS source code), whereas Microsoft Word is a WORD PROCESSOR (writes formatted documents). Never write website code in Microsoft Word—Word adds hidden document formatting that breaks code!',
                    ],
                ],
                'examples' => [
                    'key'     => 'examples',
                    'title'   => 'Examples',
                    'summary' => 'Real websites built with HTML, CSS, JavaScript, and responsive UX.',
                    'markdown' => <<<'MD'
## Seeing HTML, CSS, and JavaScript in Action

Look at familiar school and real-world website components:

### 1. School Organization Announcements Portal
- **HTML** provides the header (`<h1>Science Fair Schedule</h1>`), event table, and "Register Team" button.
- **CSS** styles the banner in the school's brand colors, aligns cards cleanly in a Flexbox grid, and wraps them into 1 column on smartphones.
- **JavaScript** filters events instantly when a student types `"Robotics"` in the search bar.

### 2. EnriQclassroom Login & Quiz Interface
Even on this very platform:
- **HTML** builds the `<form>`, radio buttons, and `<button>` elements.
- **CSS** aligns inputs cleanly with `#0202a8` Deep Blue and `#f56642` Fire Orange tokens and adapts the sidebar on mobile.
- **JavaScript** tracks how many quiz questions you have answered live in the progress bar (`quizProgressFill`) without reloading the page!
MD,
                ],
                'demonstration' => [
                    'key'     => 'demonstration',
                    'title'   => 'Practical Demonstration',
                    'summary' => 'Developer workflow inside Visual Studio Code from wireframe to browser.',
                    'markdown' => <<<'MD'
## How Developers Build a Webpage Step by Step

1. **Plan Layout & User Experience (UX)**: Sketch who the page serves (e.g., Grade 11 learners checking ICT club schedules) and pick clean colors and readable typography.
2. **Create Project Files in Visual Studio Code**: Open a folder (`my-school-site/`) and create `index.html` and `styles.css`.
3. **Write Semantic HTML Structure**: Add clean tags (`<header>`, `<main>`, `<section>`, `<h1>`, `<p>`, `<button>`) so both browsers and screen readers understand the hierarchy.
4. **Add CSS Styling & Responsive Layout**: Link `styles.css`, apply colors and spacing, arrange cards with `display: flex`, and add a `@media` query for smaller mobile screens.
5. **Add JavaScript Interactivity & Test in DevTools**: Attach a `click` event listener for interactive actions, then inspect both desktop (`1280px`) and mobile (`375px`) layouts inside browser DevTools.

> Head over to the **Hands-On Activity** tab next to toggle HTML, CSS, and JavaScript live on an interactive mini webpage preview!
MD,
                ],
                'knowledge-check' => [
                    'key'     => 'knowledge-check',
                    'title'   => 'Knowledge Check',
                    'summary' => 'Quick check on VS Code, HTML, CSS, JavaScript, and Responsive UX.',
                    'markdown' => <<<'MD'
## Web Designing Reinforcement Check

Test your understanding of web development tools and the three core web languages below.
MD,
                    'quick_checks' => [
                        [
                            'id'            => 'web_kc_1',
                            'question'      => 'Why do web developers write HTML and CSS inside Visual Studio Code instead of Microsoft Word?',
                            'options'       => [
                                'VS Code is a dedicated code editor with syntax highlighting and clean plain-text code output',
                                'Microsoft Word cannot open on Windows computers',
                                'VS Code automatically grades paper worksheets',
                                'HTML only works on printers',
                            ],
                            'correct_index' => 0,
                            'feedback'      => 'VS Code writes clean code files with syntax highlighting and auto-completion without inserting proprietary word-processor markup.',
                        ],
                        [
                            'id'            => 'web_kc_2',
                            'question'      => 'If a webpage shows all the text and buttons, but everything is plain black text stacked on a white screen with zero spacing or colors, which layer is missing?',
                            'options'       => ['CSS (Cascading Style Sheets)', 'Primary Key', 'Word Processor', 'CPU Thermal Paste'],
                            'correct_index' => 0,
                            'feedback'      => 'Without CSS, a browser displays raw unstyled HTML with default black-on-white typography and no Flexbox/Grid styling.',
                        ],
                        [
                            'id'            => 'web_kc_3',
                            'question'      => 'Which technology makes a webpage respond immediately when a student clicks a button to toggle Dark/Light mode or check a quiz progress bar?',
                            'options'       => ['HTML', 'JavaScript', 'Page Margins', 'Database Table'],
                            'correct_index' => 1,
                            'feedback'      => 'JavaScript handles interactive logic and live DOM updates directly inside the browser.',
                        ],
                    ],
                ],
            ],
            'activity' => [
                'title'       => 'Visual Studio Code Structure, Style & Responsive UX Lab',
                'description' => 'Experiment with live web technologies inside our browser-based mini VS Code workbench: match HTML/CSS/JS/VS Code tools, test toggling Structure/Style/Interactivity in real time, and validate a responsive mobile UX choice.',
                'tasks' => [
                    [
                        'id'    => 'web_task_1',
                        'title' => 'Task 1: Web Tools & Technologies Matcher',
                        'desc'  => 'Match HTML, CSS, JavaScript, and Visual Studio Code to their exact development responsibilities.',
                    ],
                    [
                        'id'    => 'web_task_2',
                        'title' => 'Task 2: Live VS Code Structure, Style & Script Explorer',
                        'desc'  => 'Inside the interactive workspace below, inspect all three tabs/layers (HTML Structure, CSS Presentation, JavaScript Behavior) and switch the viewport preview between Desktop and Mobile.',
                    ],
                    [
                        'id'    => 'web_task_3',
                        'title' => 'Task 3: Responsive Design & UX Decision',
                        'desc'  => 'Diagnose a common mobile usability problem and choose the responsive UX fix.',
                    ],
                ],
                'tool_matches' => [
                    [
                        'id'      => 'match_html',
                        'prompt'  => 'Defines the webpage skeleton: headings, paragraphs, images, and form buttons',
                        'options' => ['HTML', 'CSS', 'JavaScript', 'Visual Studio Code'],
                        'answer'  => 'HTML',
                    ],
                    [
                        'id'      => 'match_css',
                        'prompt'  => 'Controls colors, fonts, Flexbox spacing, and responsive breakpoints',
                        'options' => ['HTML', 'CSS', 'JavaScript', 'Visual Studio Code'],
                        'answer'  => 'CSS',
                    ],
                    [
                        'id'      => 'match_js',
                        'prompt'  => 'Powers interactive clicks, menu drawers, and live calculator updates in the browser',
                        'options' => ['HTML', 'CSS', 'JavaScript', 'Visual Studio Code'],
                        'answer'  => 'JavaScript',
                    ],
                    [
                        'id'      => 'match_vscode',
                        'prompt'  => 'Code editor software with syntax highlighting and explorer used to write project files',
                        'options' => ['HTML', 'CSS', 'JavaScript', 'Visual Studio Code'],
                        'answer'  => 'Visual Studio Code',
                    ],
                ],
                'ux_question' => [
                    'prompt'  => 'When previewing on Mobile (375px width), what ensures a 3-column card layout stays readable without forcing users to scroll horizontally?',
                    'options' => [
                        'Reflowing cards into a single stacked vertical column using responsive CSS / Flexbox wrap',
                        'Hiding all text below 500px so the page looks blank',
                        'Shrinking the font size down to 4px so all 3 columns fit side by side',
                        'Removing HTML headings completely',
                    ],
                    'answer'  => 'Reflowing cards into a single stacked vertical column using responsive CSS / Flexbox wrap',
                ],
            ],
            'assessment' => [
                [
                    'id'             => 'web_q1',
                    'question_type'  => 'multiple_choice',
                    'objective_ref'  => 'Understand what web designing is',
                    'question_text'  => 'Which option best describes what web designing involves?',
                    'options'        => [
                        'Planning, structuring, visually styling, and building accessible pages for web browsers',
                        'Repairing laptop cooling fans and applying thermal paste',
                        'Formatting physical A4 binders in a print shop',
                        'Assigning student ID numbers manually inside a paper ledger',
                    ],
                    'correct_answer' => 'Planning, structuring, visually styling, and building accessible pages for web browsers',
                    'explanation'    => 'Web designing blends visual layout/UX decisions with front-end markup, styling, and interactivity delivered via browsers.',
                ],
                [
                    'id'             => 'web_q2',
                    'question_type'  => 'multiple_choice',
                    'objective_ref'  => 'Purpose of Visual Studio Code',
                    'question_text'  => 'What is the primary role of Visual Studio Code in a student web project?',
                    'options'        => [
                        'A code editor offering syntax highlighting, folder management, and intelligent auto-complete for HTML, CSS, and JS files',
                        'A cloud storage drive that only accepts .docx files',
                        'A hardware motherboard BIOS chip',
                        'A spreadsheet formula solver',
                    ],
                    'correct_answer' => 'A code editor offering syntax highlighting, folder management, and intelligent auto-complete for HTML, CSS, and JS files',
                    'explanation'    => 'Visual Studio Code helps developers write, inspect, and organize clean web source files efficiently.',
                ],
                [
                    'id'             => 'web_q3',
                    'question_type'  => 'multiple_choice',
                    'objective_ref'  => 'Fundamental roles of HTML, CSS, JavaScript',
                    'question_text'  => 'Which correctly pairs each core web language with its primary responsibility?',
                    'options'        => [
                        'HTML = Structure, CSS = Visual Styling, JavaScript = Interactive Behavior',
                        'HTML = Visual Styling, CSS = Server Hardware, JavaScript = Font Printing',
                        'HTML = Database Primary Keys, CSS = Antivirus, JavaScript = Paper Margins',
                        'CSS = Structure, HTML = Interactivity, JavaScript = Color Palettes Only',
                    ],
                    'correct_answer' => 'HTML = Structure, CSS = Visual Styling, JavaScript = Interactive Behavior',
                    'explanation'    => 'HTML provides semantic structure, CSS styles layout and colors, and JavaScript drives interactive behavior.',
                ],
                [
                    'id'             => 'web_q4',
                    'question_type'  => 'multiple_choice',
                    'objective_ref'  => 'Identify common web tools',
                    'question_text'  => 'Besides a code editor like VS Code, which built-in tool inside Chrome or Edge helps web designers inspect CSS Flexbox layouts and test mobile viewports?',
                    'options'        => [
                        'Browser Developer Tools (DevTools / Inspect)',
                        'Microsoft Access Report Wizard',
                        'Disk Defragmenter',
                        'Microsoft Word Mail Merge',
                    ],
                    'correct_answer' => 'Browser Developer Tools (DevTools / Inspect)',
                    'explanation'    => 'Browser DevTools let developers inspect HTML elements, tweak CSS rules live, and simulate phone or tablet screens.',
                ],
                [
                    'id'             => 'web_q5',
                    'question_type'  => 'true_false',
                    'objective_ref'  => 'Responsive design and user experience',
                    'question_text'  => 'True or False: Responsive web design only matters for desktop gamers and has no benefit for students opening school sites on smartphones.',
                    'options'        => ['True', 'False'],
                    'correct_answer' => 'False',
                    'explanation'    => 'Many Senior High School students access learning platforms on smartphones and tablets; responsive design ensures legible text, tap-friendly buttons, and zero horizontal overflow on every screen size.',
                ],
                [
                    'id'                 => 'web_q6',
                    'question_type'      => 'identification',
                    'objective_ref'      => 'Fundamental role of CSS',
                    'question_text'      => 'Identify the three-letter stylesheet language responsible for website colors, fonts, Flexbox grids, and responsive layout styling.',
                    'placeholder'        => 'Enter 3-letter acronym...',
                    'correct_answer'     => 'CSS',
                    'acceptable_answers' => ['css', 'cascading style sheets'],
                    'explanation'        => 'CSS (Cascading Style Sheets) controls the visual appearance and responsive layout of HTML documents.',
                ],
            ],
        ];
    }
}
