<?php
/**
 * Idempotent Seeder for Additional SHS ICT Learning Modules & Printable PDF Sheets
 * Generates real PDF 1.4 worksheets under storage/learning-sheets/ and upserts
 * 10 additional learning modules + 9 downloadable sheets across all 8 ICT categories.
 *
 * Run via CLI: c:\xampp\php\php.exe database/seed_shs_ict_content.php
 */

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Forbidden: CLI execution only.');
}

require_once dirname(__DIR__) . '/bootstrap.php';

use EnriKlassroom\Config\Database;

/**
 * Render a clean, standards-compliant single-page PDF 1.4 study guide / worksheet.
 */
function buildStudySheetPdf(string $title, string $category, array $sections): string
{
    $escapePdf = static function (string $text): string {
        // Normalize non-ASCII punctuation to clean ASCII for Type1 Helvetica compatibility
        $map = [
            '—' => '-',
            '–' => '-',
            '•' => '-',
            '“' => '"',
            '”' => '"',
            '‘' => "'",
            '’' => "'",
            '→' => '->',
            '×' => 'x',
        ];
        $ascii = strtr($text, $map);
        $ascii = preg_replace('/[^\x20-\x7E]/', '', $ascii) ?? '';
        return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $ascii);
    };

    $commands = [];

    // Header accent bar
    $commands[] = '0.008 0.008 0.659 rg';
    $commands[] = '48 740 516 4 re f';

    // Top platform label
    $commands[] = 'BT';
    $commands[] = '/F2 9 Tf';
    $commands[] = '0.961 0.400 0.259 rg';
    $commands[] = '48 752 Td';
    $commands[] = '(' . $escapePdf('ENRIQCLASSROOM  |  SENIOR HIGH SCHOOL ICT  |  ' . strtoupper($category)) . ') Tj';
    $commands[] = 'ET';

    // Document Title (wrap if longer than 56 chars)
    $y = 716;
    $titleLines = explode("\n", wordwrap($title, 56, "\n", true));
    foreach ($titleLines as $tLine) {
        $commands[] = 'BT';
        $commands[] = '/F2 16 Tf';
        $commands[] = '0.027 0.051 0.169 rg';
        $commands[] = "48 {$y} Td";
        $commands[] = '(' . $escapePdf($tLine) . ') Tj';
        $commands[] = 'ET';
        $y -= 20;
    }

    // Subtle divider line
    $y -= 2;
    $commands[] = '0.86 0.89 0.95 RG 1 w';
    $commands[] = "48 {$y} m 564 {$y} l S";
    $y -= 18;

    // Sections
    foreach ($sections as $section) {
        if ($y < 95) {
            break;
        }
        $commands[] = 'BT';
        $commands[] = '/F2 11 Tf';
        $commands[] = '0.008 0.008 0.659 rg';
        $commands[] = "48 {$y} Td";
        $commands[] = '(' . $escapePdf($section['heading']) . ') Tj';
        $commands[] = 'ET';
        $y -= 15;

        foreach ($section['lines'] as $rawLine) {
            $wrapped = explode("\n", wordwrap($rawLine, 84, "\n", true));
            foreach ($wrapped as $wLine) {
                if ($y < 72) {
                    break 2;
                }
                $commands[] = 'BT';
                $commands[] = '/F1 9.5 Tf';
                $commands[] = '0.18 0.22 0.33 rg';
                $commands[] = "54 {$y} Td";
                $commands[] = '(' . $escapePdf($wLine) . ') Tj';
                $commands[] = 'ET';
                $y -= 13;
            }
        }
        $y -= 8;
    }

    // Footer divider and attribution
    $commands[] = '0.86 0.89 0.95 RG 0.8 w';
    $commands[] = '48 56 m 564 56 l S';
    $commands[] = 'BT';
    $commands[] = '/F1 8 Tf';
    $commands[] = '0.38 0.44 0.57 rg';
    $commands[] = '48 42 Td';
    $commands[] = '(' . $escapePdf('EnriQclassroom - Learn. Explore. Practice. Innovate.  |  Kurt Matthew Mangaoang - Group 2') . ') Tj';
    $commands[] = 'ET';

    $stream = implode("\n", $commands) . "\n";

    $objects = [];
    $objects[1] = "1 0 obj\n<< /Type /Catalog /Pages 2 0 R >>\nendobj\n";
    $objects[2] = "2 0 obj\n<< /Type /Pages /Kids [3 0 R] /Count 1 >>\nendobj\n";
    $objects[3] = "3 0 obj\n<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Resources << /Font << /F1 4 0 R /F2 5 0 R >> >> /Contents 6 0 R >>\nendobj\n";
    $objects[4] = "4 0 obj\n<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>\nendobj\n";
    $objects[5] = "5 0 obj\n<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold >>\nendobj\n";
    $objects[6] = "6 0 obj\n<< /Length " . strlen($stream) . " >>\nstream\n" . $stream . "endstream\nendobj\n";

    $pdf = "%PDF-1.4\n";
    $offsets = [0 => 0];
    foreach ($objects as $num => $objBody) {
        $offsets[$num] = strlen($pdf);
        $pdf .= $objBody;
    }

    $xrefOffset = strlen($pdf);
    $pdf .= "xref\n0 " . (count($objects) + 1) . "\n";
    $pdf .= "0000000000 65535 f \n";
    foreach ($objects as $num => $_) {
        $pdf .= sprintf("%010d 00000 n \n", $offsets[$num]);
    }

    $pdf .= "trailer\n<< /Size " . (count($objects) + 1) . " /Root 1 0 R >>\n";
    $pdf .= "startxref\n{$xrefOffset}\n%%EOF\n";

    return $pdf;
}

function getShsModulesSeed(): array
{
    return [
        [
            'category_id'         => 1,
            'title'               => 'Binary, Decimal & Hexadecimal Number Systems in Computing',
            'slug'                => 'number-systems-binary-logic',
            'description'         => 'Learn how computers encode numbers, letters, and storage capacities using Base-2 binary, Base-10 decimal, and Base-16 hexadecimal notation.',
            'learning_objectives' => "1. Explain why digital processors operate on binary bits (0 and 1).\n2. Convert values between 8-bit binary, decimal, and hexadecimal.\n3. Distinguish storage units from bits and bytes to gigabytes and terabytes.",
            'difficulty_level'    => 'Intermediate',
            'estimated_duration'  => '20 mins',
            'content'             => <<<'MD'
## Why Computers Think in Binary (Base-2)

Inside every microprocessor are billions of microscopic electronic switches called **transistors**. Each switch can occupy only two reliable states: **OFF (0)** or **ON (1)**. This two-state system is **Binary (Base-2)**, where a single digit is called a **bit** (*binary digit*).

### Bits, Bytes & Digital Storage Units
- **1 Bit**: A single `0` or `1`.
- **1 Nibble**: `4 bits` (one hexadecimal digit).
- **1 Byte**: `8 bits` — enough to represent one ASCII character such as `'A'` (`01000001`, decimal `65`).
- **Kilobyte (KB), Megabyte (MB), Gigabyte (GB), Terabyte (TB)**: Used to measure documents, RAM modules, and SSD storage capacities.

### Converting Binary to Decimal
Each position in an 8-bit binary number carries a power-of-2 place value (`128, 64, 32, 16, 8, 4, 2, 1`). Add the place values where a `1` appears:
- Example: `00101010` = `32 + 8 + 2` = **`42`** in Decimal.

### Hexadecimal (Base-16) in Web & Hardware Work
Hexadecimal uses digits `0-9` and letters `A-F` (`10-15`) as compact shorthand for binary groups of 4 bits. You see Hex daily in:
- **Web Design Color Codes**: EnriQclassroom's Fire Orange `#f56642` and Deep Blue `#0202a8`.
- **Network MAC Addresses**: Hardware identifiers written as `00:1A:2B:3C:4D:5E`.
MD,
        ],
        [
            'category_id'         => 2,
            'title'               => 'System Software, Application Software & Licensing Models',
            'slug'                => 'computer-software-types-licensing',
            'description'         => 'Classify system software, utility programs, productivity applications, and open-source versus proprietary licensing models.',
            'learning_objectives' => "1. Differentiate between System Software, Application Software, and Utility Software.\n2. Identify common ICT productivity and authoring suites.\n3. Compare proprietary, freeware, shareware, and open-source licenses.",
            'difficulty_level'    => 'Beginner',
            'estimated_duration'  => '15 mins',
            'content'             => <<<'MD'
## Software Classification in Modern Computing

Hardware provides the physical circuitry, while **software** provides the step-by-step instructions that make hardware useful to Senior High School students and professionals.

### 1. System Software
Runs directly over hardware and creates an environment for apps:
- **Operating Systems**: Windows 11, macOS, Linux (Ubuntu), Android, iOS.
- **Device Drivers**: Translate OS commands into exact signals for printers, GPUs, and audio chips.
- **Firmware (UEFI/BIOS)**: Embedded instructions stored cleanly on motherboard ROM chips.

### 2. Utility Programs
Focused maintenance tools: disk cleanup, backup managers, antivirus scanners, and archive compressors (7-Zip, WinRAR).

### 3. Application Software
Programs built for end-user tasks:
- **Word Processors**: Microsoft Word, Google Docs, LibreOffice Writer.
- **Databases & Spreadsheets**: Microsoft Access, Microsoft Excel.
- **Code Editors & Browsers**: Visual Studio Code, Chrome, Firefox.

### Software Licensing Models
- **Proprietary / Commercial**: Paid license terms, closed source code (e.g., Microsoft 365, Adobe Creative Cloud).
- **Open-Source**: Free to use, inspect, modify, and share source code (e.g., Linux, LibreOffice, PHP, MariaDB).
- **Freeware**: Free to use at zero cost, though source code stays closed (e.g., Google Chrome, Visual Studio Code binaries).
MD,
        ],
        [
            'category_id'         => 2,
            'title'               => 'PC Assembly Best Practices, ESD Safety & BIOS/UEFI Setup',
            'slug'                => 'pc-assembly-esd-safety-css',
            'description'         => 'Apply DepEd SHS Computer Systems Servicing (CSS) hardware safety procedures, electrostatic discharge prevention, and post-build UEFI checks.',
            'learning_objectives' => "1. Practice Electrostatic Discharge (ESD) protection before touching sensitive PC components.\n2. Follow the safe bench-to-chassis assembly sequence.\n3. Verify installed hardware specs and boot order inside UEFI BIOS.",
            'difficulty_level'    => 'Intermediate',
            'estimated_duration'  => '25 mins',
            'content'             => <<<'MD'
## Computer Systems Servicing (CSS): Safe PC Assembly

In Senior High School CSS labs (and inside the **EnriQclassroom 3D BuildHub Simulator**), protecting components from physical stress and electrical discharge comes first.

### 1. Preventing Electrostatic Discharge (ESD)
Human bodies build static electricity exceeding 3,000 volts—unfelt by us, yet strong enough to damage CPU pins or RAM memory chips (`< 30V` tolerance):
- Wear an **anti-static wrist strap** clipped to bare unpainted metal on the PC chassis.
- Work on a clean, dry wooden or anti-static mat rather than carpeted floors.
- Hold circuit boards (motherboard, RAM, GPU, NVMe SSD) strictly by their edges—never touch gold contact fingers.

### 2. Modular Assembly Sequence
1. **Bench Preparation**: Place the motherboard on its non-conductive box. Open socket lever, seat the CPU gently using its alignment triangle, close retention plate, install M.2 NVMe SSD + screw, snap DDR5/DDR4 RAM into matching dual-channel slots (`A2` & `B2`), apply pea-sized thermal paste, and mount the CPU cooler.
2. **Chassis Installation**: Confirm brass standoffs match ATX screw holes (`9 standoffs`) so the motherboard back does not short-circuit against steel, secure motherboard, mount PSU and route 24-pin ATX + 8-pin EPS cables, then lock the discrete GPU in the primary PCIe x16 slot.

### 3. First Power-On & UEFI BIOS Verification
Press Startup and enter UEFI (`Del` / `F2`): check CPU temperature, verify full detected RAM capacity and XMP/EXPO speed, verify NVMe SSD presence, and confirm OS boot priority.
MD,
        ],
        [
            'category_id'         => 3,
            'title'               => 'File Systems, Partitioning & Essential Command-Line Tools',
            'slug'                => 'file-management-cli-disk-utilities',
            'description'         => 'Understand NTFS, FAT32, and ext4 storage formats, folder permissions, and practical Windows CMD/PowerShell utilities.',
            'learning_objectives' => "1. Compare FAT32, exFAT, NTFS, and ext4 file systems.\n2. Organize project directories with clean naming conventions and permissions.\n3. Execute essential Windows CLI commands for file inspection and system checks.",
            'difficulty_level'    => 'Intermediate',
            'estimated_duration'  => '20 mins',
            'content'             => <<<'MD'
## How Operating Systems Organize Storage

Before an operating system can save your documents or videos onto a drive, that drive partition must be formatted with a **file system**.

### Common File Systems Compared
- **NTFS (New Technology File System)**: Standard Windows system format supporting large files (`> 4 GB`), user access permissions, and crash-recovery journaling.
- **FAT32**: Older universal format readable almost everywhere, but limited to `4 GB` maximum individual file size (unsuitable for large ISO disk images).
- **exFAT**: Modern flash drive format retaining broad Windows/macOS compatibility without the 4 GB cap.
- **ext4**: Standard journaling file system widely used on Linux servers and workstations.

### Clean Project File Management Habits
- Avoid spaces and ambiguous labels like `final_final2.docx`. Use clear lowercase or descriptive patterns (`2026-11_ICT_Grade11_Report.docx`).
- Separate backups across local SSDs and encrypted cloud/external drives using the **3-2-1 Backup Principle**.

### Essential Command-Line Commands (Windows)
- `dir`: List folders and files in the active directory.
- `cd path\to\folder`: Switch working directory.
- `mkdir FolderName`: Create a clean new directory.
- `copy source dest`: Duplicate a file safely.
- `chkdsk` / `sfc /scannow`: Built-in integrity utilities for repairing corrupted Windows file sectors.
MD,
        ],
        [
            'category_id'         => 4,
            'title'               => 'Local Area Networks (LAN), IP Addressing & Ethernet Cabling',
            'slug'                => 'lan-networking-ip-cabling-basics',
            'description'         => 'Explore switches, routers, IPv4 addresses, subnet masks, and T568A/T568B RJ-45 Ethernet wiring standards.',
            'learning_objectives' => "1. Contrast LANs, WANs, switches, and routers.\n2. Read IPv4 addresses, default gateways, and subnet masks.\n3. Identify T568B straight-through vs crossover Ethernet wiring standards.",
            'difficulty_level'    => 'Intermediate',
            'estimated_duration'  => '25 mins',
            'content'             => <<<'MD'
## Connecting Devices Across Networks

In school computer laboratories, workstations communicate locally through a **Local Area Network (LAN)** before connecting outward to the global **Wide Area Network (WAN / Internet)**.

### Key Networking Hardware
- **Network Switch**: Connects multiple PCs and printers inside one room/LAN efficiently by forwarding frames using MAC addresses.
- **Router**: Bridges separate networks (your school LAN and your ISP's internet backbone) and assigns private LAN IP addresses via **DHCP**.
- **Wireless Access Point (WAP)**: Broadcasts Wi-Fi (`802.11ax / Wi-Fi 6`) signals for laptops and mobile phones.

### Understanding IPv4 Addressing
An IPv4 address consists of four octets (`0–255`), e.g., `192.168.1.25`:
- **Subnet Mask** (e.g., `255.255.255.0`): Separates the *network portion* (`192.168.1`) from the *device host ID* (`25`).
- **Default Gateway** (e.g., `192.168.1.1`): The router interface packets travel through when leaving your LAN.
- **Loopback Address (`127.0.0.1` / `localhost`)**: Points back to your own computer—used when developing PHP & MySQL apps locally in XAMPP!

### TIA/EIA-568B Ethernet Cabling Color Order (Pins 1 to 8)
Used when crimping standard RJ-45 straight-through patch cables in SHS CSS labs:
1. White-Orange
2. Orange
3. White-Green
4. Blue
5. White-Blue
6. Green
7. White-Brown
8. Brown
MD,
        ],
        [
            'category_id'         => 5,
            'title'               => 'Word Processing Mastery: Formatting Academic & Workplace Documents',
            'slug'                => 'word-processing-academic-documents',
            'description'         => 'Structure research papers, memos, tables, headers, and PDF exports cleanly using Microsoft Word and modern document workflows.',
            'learning_objectives' => "1. Apply consistent font hierarchy, Heading styles, and paragraph spacing.\n2. Configure page margins, Portrait/Landscape orientation, headers, and footers.\n3. Embed comparison tables and wrapped visuals cleanly before PDF export.",
            'difficulty_level'    => 'Beginner',
            'estimated_duration'  => '20 mins',
            'content'             => <<<'MD'
## Crafting Polished Digital Documents

Whether writing a Senior High School capstone research paper or an employment application letter, formatting clarity signals credibility before a single paragraph is even read.

### 1. Visual Hierarchy & Paragraph Spacing
- **Headings Over Manual Bold**: Use built-in `Heading 1` / `Heading 2` styles so fonts stay consistent and automatic Tables of Contents stay accurate when pages shift.
- **Readable Body Defaults**: Set body paragraphs to `11pt–12pt` sans-serif or serif fonts (`Calibri`, `Inter`, or `Times New Roman`) with `1.15` or `1.5` line spacing.
- **Alignment Rules**: Use **Center Align** for title blocks, **Left Align** or **Justify** for multi-sentence body paragraphs, and **Right Align** for header dates and page numbers.

### 2. Tables, Images & Wrapping
- Use **Tables** rather than hitting `Space` dozens of times to line up columns—tables stay perfectly aligned across screen widths and paper sizes.
- Apply **Square** or **Top & Bottom** text wrapping on photos and diagrams so captions never overlap body text.

### 3. Professional File Delivery
Always retain your editable `.docx` draft for revisions and use **File -> Save As -> PDF** for final submissions so fonts, page breaks, and margins remain locked on every recipient device.
MD,
        ],
        [
            'category_id'         => 5,
            'title'               => 'Database Foundations: Tables, Primary Keys, Queries, Forms & Reports',
            'slug'                => 'database-management-tables-queries',
            'description'         => 'Learn how relational databases like Microsoft Access and MariaDB organize structured records safely and answer complex questions instantaneously.',
            'learning_objectives' => "1. Distinguish relational Tables, Fields (columns), Records (rows), and Primary Keys.\n2. Explain how Queries filter data across criteria.\n3. Contrast user-friendly Forms for data entry against formatted printable Reports.",
            'difficulty_level'    => 'Intermediate',
            'estimated_duration'  => '25 mins',
            'content'             => <<<'MD'
## Organizing Structured Data with Relational Databases

A **Database Management System (DBMS)**—like **Microsoft Access** for desktop learning or **MariaDB/MySQL** inside **XAMPP**—stores interconnected facts accurately without redundant clutter.

### 1. Core Relational Objects
- **Table**: Stores records for one entity type (such as `Students`, `Modules`, or `Books`).
- **Field (Column)**: One attribute category (`Student_ID`, `Full_Name`, `Strand`) assigned a strict data type (`Text`, `Integer`, `Date`).
- **Record (Row)**: One complete entity row holding all attributes for a single student or transaction.
- **Primary Key**: A strictly unique, non-empty field (`Student_ID` or `LRN`) ensuring two students sharing the same name never overwrite or collide with each other.

### 2. Working Objects in Microsoft Access
- **Query**: Filters and retrieves specific matching rows (e.g., *"List all Grade 11 ICT learners enrolled this semester"*).
- **Form**: Presents a safe, screen-friendly layout to enter or edit one record at a time with validation checks.
- **Report**: Transforms query outputs and tables into grouped, printable summaries (transcripts, inventory logs, attendance sheets).
MD,
        ],
        [
            'category_id'         => 6,
            'title'               => 'Media & Information Literacy, Copyright, Fair Use & Ethical Tech Use',
            'slug'                => 'information-literacy-copyright-ai-ethics',
            'description'         => 'Evaluate online sources critically, apply proper academic citations, respect copyright licenses, and practice ethical AI use in school.',
            'learning_objectives' => "1. Verify website credibility using the CRAAP evaluation framework.\n2. Distinguish Copyright, Creative Commons, Fair Use, and Public Domain.\n3. Practice academic honesty and responsible use of AI study tools.",
            'difficulty_level'    => 'Beginner',
            'estimated_duration'  => '15 mins',
            'content'             => <<<'MD'
## Critical Thinking & Ethics in Digital Information

With billions of webpages and AI-generated summaries online, Senior High School learners must evaluate what is accurate, cite creators fairly, and protect academic integrity.

### 1. Evaluating Online Sources (CRAAP Test)
Before citing an article in your research paper, inspect:
- **Currency**: When was the information published or updated? Tech specs from 2012 are outdated today.
- **Relevance**: Does it truly address your Senior High research question?
- **Authority**: Who wrote it? Prefer official documentation, peer-reviewed journals, or verified educational institutions over anonymous blogs.
- **Accuracy**: Are claims backed by verifiable evidence and references?
- **Purpose**: Is the page trying to inform objectively, or sell a product / push clickbait?

### 2. Intellectual Property & Licensing
- **Copyright**: Protects original writing, code, music, and graphics automatically; do not copy entire essays or images without permission/attribution.
- **Fair Use**: Allows limited quotation for commentary, classroom study, or critique when properly credited.
- **Creative Commons (CC)**: Creators explicitly allow sharing or remixing under terms like **CC BY** (Credit required) or **CC BY-NC** (Non-commercial).

### 3. Responsible Use of AI & Study Tools
Use assistants to explain difficult concepts or check logic—never submit unverified generated essays as your own original research without understanding and citing sources.
MD,
        ],
        [
            'category_id'         => 7,
            'title'               => 'Preventive Maintenance, Network Diagnostics & OS Recovery',
            'slug'                => 'network-os-troubleshooting-preventive-maintenance',
            'description'         => 'Extend hardware lifespan with thermal/dust maintenance and pinpoint Wi-Fi, DNS, and operating system startup glitches systematically.',
            'learning_objectives' => "1. Perform routine hardware and software preventive maintenance safely.\n2. Diagnose network drops using ipconfig, ping, and tracert.\n3. Recover unresponsive software and use Windows Safe Mode / System Restore.",
            'difficulty_level'    => 'Intermediate',
            'estimated_duration'  => '20 mins',
            'content'             => <<<'MD'
## Preventive Maintenance & Systematic Recovery

Waiting for a computer to overheat or fail before a deadline is stressful and preventable. Good technicians combine scheduled care with logical diagnostics.

### 1. Hardware & Software Preventive Maintenance
- **Dust & Airflow**: Every 3–6 months, power down, unplug AC power, hold fan blades still, and clear dust filters with compressed air so fans don't over-spin or clog heatsinks.
- **Thermal Monitoring**: Replace dried CPU thermal paste if idle/load temperatures climb unexpectedly (`> 85-90°C` under light tasks).
- **Software Hygiene**: Keep OS security updates active, uninstall unused startup bloatware via Task Manager (`Ctrl + Shift + Esc`), and verify at least `15–20%` free SSD capacity for healthy wear-leveling.

### 2. Command-Line Network Troubleshooting Flow
Test connectivity in order from your PC outward:
1. `ipconfig`: Confirm you received a valid local IP and Default Gateway from the router (an address starting with `169.254.x.x` means DHCP failed).
2. `ping 127.0.0.1`: Verify local TCP/IP stack health.
3. `ping <Gateway_IP>`: Verify link to your local router/switch.
4. `ping 8.8.8.8` vs `ping google.com`: If `8.8.8.8` replies but `google.com` fails, your **DNS settings** need adjustment!

### 3. OS Recovery Options
If a newly installed driver crashes Windows at boot, enter **Safe Mode** (minimal generic drivers) or roll back via **System Restore** without erasing personal documents.
MD,
        ],
        [
            'category_id'         => 8,
            'title'               => 'Web Designing Foundations: HTML5, CSS3 Flexbox & JavaScript Basics',
            'slug'                => 'web-design-html-css-js-foundations',
            'description'         => 'Learn how developers build responsive websites in Visual Studio Code using semantic HTML structure, Flexbox CSS styling, and interactive JavaScript.',
            'learning_objectives' => "1. Explain the separation of concerns across HTML, CSS, and JavaScript.\n2. Write clean semantic HTML5 page sections inside Visual Studio Code.\n3. Use CSS Flexbox and mobile breakpoints to build responsive layouts.",
            'difficulty_level'    => 'Beginner',
            'estimated_duration'  => '25 mins',
            'content'             => <<<'MD'
## Designing Modern Responsive Websites

Every webpage you visit in Chrome or Edge is crafted using three complementary layers edited inside code editors such as **Visual Studio Code**:

### 1. HTML5 — *Semantic Structure*
HTML defines *what* each element means so browsers, search engines, and screen readers understand page organization:
```html
<header><h1>SHS ICT Showcase</h1></header>
<main>
  <section class="card">
    <h2>Project Goal</h2>
    <p>Build accessible web apps.</p>
  </section>
</main>
```

### 2. CSS3 & Flexbox — *Visual Styling & Responsive Layout*
CSS sets colors, typography, spacing, and flexible layouts. Using **Flexbox** (`display: flex; gap: 1rem; flex-wrap: wrap;`), cards sit neatly side-by-side on desktop monitors and automatically wrap into clean stacked columns on mobile smartphones without horizontal scrolling.

### 3. JavaScript — *Interactive Behavior*
JavaScript responds immediately when users interact with your UI (`addEventListener('click', ...)`), validating form entries, opening mobile navigation drawers, or updating live score indicators dynamically without full page reloads.

### Next Step
Visit the **ICT Literacy Learning Hub** (`Web Designing` module) to experiment interactively with live HTML, CSS, and JavaScript layer toggles inside our VS Code preview studio!
MD,
        ],
    ];
}

function getShsSheetsSeed(): array
{
    return [
        [
            'category_id'       => 1,
            'title'             => 'Binary & Digital Storage Units Conversion Worksheet',
            'description'       => 'Step-by-step SHS practice sheet covering bit-to-byte conversions, 8-bit binary to decimal problems, and storage capacity comparisons.',
            'file_path'         => 'shs_binary_conversion_worksheet.pdf',
            'original_filename' => 'SHS_Binary_Storage_Conversion_Worksheet.pdf',
            'pdf_sections'      => [
                [
                    'heading' => '1. Learning Objectives',
                    'lines'   => [
                        '- Convert 8-bit binary numbers (Base-2) into standard decimal integers (Base-10).',
                        '- Compare bit, byte, KB, MB, GB, and TB units in real file and RAM scenarios.',
                    ],
                ],
                [
                    'heading' => '2. Quick Place-Value Reference Chart',
                    'lines'   => [
                        'Bit Weights (Left to Right):  128  |  64  |  32  |  16  |  8  |  4  |  2  |  1',
                        'Example:  00101101  =  0(128)+0(64)+1(32)+0(16)+1(8)+1(4)+0(2)+1(1)  =  45',
                        'Units: 1 Byte = 8 bits  |  1 KB = 1,024 Bytes  |  1 MB = 1,024 KB  |  1 GB = 1,024 MB',
                    ],
                ],
                [
                    'heading' => '3. Student Practice Exercises',
                    'lines'   => [
                        'A. Convert to Decimal:   (1) 00001111 = ______   (2) 01000001 = ______   (3) 10101010 = ______',
                        'B. Convert to 8-bit Binary:  (4) 25 = ____________   (5) 100 = ____________',
                        'C. Problem Solving: How many 4 MB photos fit roughly on a 2 GB USB drive? _______________',
                    ],
                ],
            ],
        ],
        [
            'category_id'       => 2,
            'title'             => 'PC Assembly Safety, ESD & First-Boot BIOS Checklist',
            'description'       => 'Printable bench lab checklist for Computer Systems Servicing (CSS): anti-static precautions, standoff checks, power cables, and UEFI validation.',
            'file_path'         => 'shs_pc_assembly_checklist.pdf',
            'original_filename' => 'SHS_PC_Assembly_ESD_BIOS_Checklist.pdf',
            'pdf_sections'      => [
                [
                    'heading' => '1. ESD & Workbench Safety Verification',
                    'lines'   => [
                        '[ ] Workspace clean, dry, insulated (no carpet; liquid drinks kept away from bench).',
                        '[ ] Anti-static ESD wrist strap grounded to bare unpainted chassis metal.',
                        '[ ] Motherboard, CPU, RAM, and GPU held strictly by PCB edges (never touch gold pins).',
                    ],
                ],
                [
                    'heading' => '2. Critical Hardware Assembly Milestones',
                    'lines'   => [
                        '[ ] CPU socket alignment triangle matched; socket retention lever locked cleanly.',
                        '[ ] Dual-channel DDR4/DDR5 RAM modules seated fully into A2/B2 with latches clicked.',
                        '[ ] Pea-sized thermal compound applied before securing CPU cooler fan cable to CPU_FAN.',
                        '[ ] Case brass standoffs verified against ATX motherboard holes prior to tightening.',
                        '[ ] 24-pin ATX Main Power, 8-pin CPU EPS, and GPU PCIe power connectors latched.',
                    ],
                ],
                [
                    'heading' => '3. UEFI / BIOS Post-Assembly Verification',
                    'lines'   => [
                        '[ ] Verify full RAM capacity and clock profile detected cleanly in UEFI summary.',
                        '[ ] Verify NVMe M.2 / SATA drive recognized and CPU idle temp stable below 50 C.',
                    ],
                ],
            ],
        ],
        [
            'category_id'       => 3,
            'title'             => 'Operating Systems & Windows CLI Command Reference Sheet',
            'description'       => 'Desk cheat sheet covering NTFS vs FAT32 vs exFAT formats and essential Windows Command Prompt / PowerShell commands.',
            'file_path'         => 'shs_os_cli_reference.pdf',
            'original_filename' => 'SHS_OS_CLI_Command_Reference.pdf',
            'pdf_sections'      => [
                [
                    'heading' => '1. Storage File System Quick Comparison',
                    'lines'   => [
                        '- NTFS  : Default Windows OS drive format; supports security ACLs, journaling, > 4 GB files.',
                        '- exFAT : Ideal for modern USB flash drives shared across Windows/macOS (> 4 GB files).',
                        '- FAT32 : Universal legacy compatibility, strict 4 GB single-file limit.',
                        '- ext4  : Standard journaling file system for Linux workstations and servers.',
                    ],
                ],
                [
                    'heading' => '2. Essential Windows CLI & File Commands',
                    'lines'   => [
                        '- dir / ls              : List files and subdirectories in the current directory.',
                        '- cd <folder>           : Change active folder (use "cd .." to move up one level).',
                        '- mkdir <folder>        : Create a new organized workspace directory.',
                        '- sfc /scannow          : Scan and repair protected Windows operating system files.',
                        '- tasklist / taskmgr    : Inspect running background processes and memory consumption.',
                    ],
                ],
                [
                    'heading' => '3. Practical Reflection Prompt',
                    'lines'   => [
                        'Scenario: Why fails copying a 6.5 GB Linux ISO onto a FAT32 USB flash drive? What fix applies?',
                        'Answer Notes: _______________________________________________________________________',
                    ],
                ],
            ],
        ],
        [
            'category_id'       => 4,
            'title'             => 'Networking, IP Addressing & T568B Cabling Lab Sheet',
            'description'       => 'Student reference & lab sheet covering LAN switches vs routers, IPv4 anatomy, loopback tests, and TIA/EIA-568B pinouts.',
            'file_path'         => 'shs_networking_cabling_sheet.pdf',
            'original_filename' => 'SHS_Networking_IP_T568B_Lab_Sheet.pdf',
            'pdf_sections'      => [
                [
                    'heading' => '1. Core Networking Concepts & Addresses',
                    'lines'   => [
                        '- Switch vs Router : Switch connects devices inside one LAN; Router connects distinct networks.',
                        '- DHCP             : Automatically leases IPv4, Subnet Mask, Gateway, and DNS to clients.',
                        '- Loopback IP      : 127.0.0.1 (localhost) tests your PC TCP/IP stack without external hardware.',
                        '- DNS              : Translates human domain names (example.edu) into numeric IP addresses.',
                    ],
                ],
                [
                    'heading' => '2. TIA/EIA-568B Straight-Through Pin Order (Pins 1 to 8)',
                    'lines'   => [
                        '1: White-Orange   2: Orange   3: White-Green   4: Blue',
                        '5: White-Blue     6: Green    7: White-Brown   8: Brown',
                    ],
                ],
                [
                    'heading' => '3. Lab Activity Prompts',
                    'lines'   => [
                        '1. Run "ipconfig" on your lab PC. Record IPv4: ____________  Gateway: ____________',
                        '2. Run "ping 8.8.8.8" vs "ping localhost". Did packets receive 0% loss?  [ ] Yes  [ ] No',
                        '3. Why must both ends of a PC-to-Switch patch cord follow identical T568B color order?',
                    ],
                ],
            ],
        ],
        [
            'category_id'       => 5,
            'title'             => 'Word Processing Formatting & Academic Report Guide',
            'description'       => 'Practical Microsoft Word / Google Docs guide covering Heading hierarchy, alignment, tables, image wrapping, and PDF submission.',
            'file_path'         => 'shs_word_processing_worksheet.pdf',
            'original_filename' => 'SHS_Word_Processing_Formatting_Guide.pdf',
            'pdf_sections'      => [
                [
                    'heading' => '1. Essential Microsoft Word Ribbon Tools & Shortcuts',
                    'lines'   => [
                        '- Text Styling       : Bold (Ctrl+B), Italic (Ctrl+I), Heading 1/2 Styles for clean structure.',
                        '- Paragraph Align    : Left (Ctrl+L) body text | Center (Ctrl+E) titles | Justify (Ctrl+J) blocks.',
                        '- Page Setup         : Portrait (vertical reports) vs Landscape (wide multi-column tables).',
                        '- Visual Elements    : Insert Table for crisp rows/columns; Square Wrapping around images.',
                    ],
                ],
                [
                    'heading' => '2. Academic Document Quality Checklist',
                    'lines'   => [
                        '[ ] Margins set uniformly (e.g., 1 inch) and body line spacing set to 1.15 or 1.5.',
                        '[ ] Document Headers (course/title) and Footers (page numbers) added consistently.',
                        '[ ] Spell & Grammar review executed before final PDF export (File -> Save As -> PDF).',
                    ],
                ],
                [
                    'heading' => '3. Short Comprehension Check',
                    'lines'   => [
                        'Why should students use "Insert -> Table" instead of pressing Spacebar repeatedly to align columns?',
                        'Notes: _______________________________________________________________________________',
                    ],
                ],
            ],
        ],
        [
            'category_id'       => 5,
            'title'             => 'Database Design: Tables, Keys & Queries Practice Sheet',
            'description'       => 'Hands-on Microsoft Access practice sheet exploring Tables, Fields, Records, Primary Keys, Queries, Forms, and Reports.',
            'file_path'         => 'shs_database_design_worksheet.pdf',
            'original_filename' => 'SHS_Database_Tables_Keys_Queries_Sheet.pdf',
            'pdf_sections'      => [
                [
                    'heading' => '1. Sample Relational Table: SHS_Library_Books',
                    'lines'   => [
                        'Book_ID (PK) | Book_Title                  | Category   | Status',
                        'BK-101       | Computer Hardware Basics    | Hardware   | Available',
                        'BK-102       | Intro to Database Systems   | Databases  | Checked Out',
                        'BK-103       | Web Design with VS Code     | Web Dev    | Available',
                    ],
                ],
                [
                    'heading' => '2. Core Access Object Roles',
                    'lines'   => [
                        '- Table       : Stores records cleanly in vertical Fields (columns) and horizontal Records (rows).',
                        '- Primary Key : Uniquely identifies every row (e.g., Book_ID) so duplicates never collide.',
                        '- Query       : Filters records matching criteria (e.g., Status = "Available").',
                        '- Form        : User-friendly data-entry screen  |  Report : Clean printable summary sheet.',
                    ],
                ],
                [
                    'heading' => '3. Guided Practice Questions',
                    'lines'   => [
                        '1. Identify every Field name in SHS_Library_Books: ____________________________________',
                        '2. Which rows are returned if a Query filters Status = "Available"? ____________________',
                        '3. Why is Book_ID a safer Primary Key than Book_Title? ________________________________',
                    ],
                ],
            ],
        ],
        [
            'category_id'       => 6,
            'title'             => 'Digital Citizenship, Phishing Spotting & Cyber Hygiene Sheet',
            'description'       => 'Interactive awareness worksheet covering CRAAP source verification, Creative Commons, strong passwords, and phishing detection.',
            'file_path'         => 'shs_cyber_hygiene_worksheet.pdf',
            'original_filename' => 'SHS_Digital_Citizenship_Cyber_Hygiene.pdf',
            'pdf_sections'      => [
                [
                    'heading' => '1. Five Golden Rules of SHS Cyber Safety',
                    'lines'   => [
                        '1. Inspect sender domain names carefully before clicking urgent login links.',
                        '2. Use distinct 12+ character passphrases across school, email, and social accounts.',
                        '3. Enable Two-Factor Authentication (2FA) via authenticator apps wherever supported.',
                        '4. Protect your Digital Footprint: pause before posting photos or private details publicly.',
                        '5. Credit authors properly (Copyright / Creative Commons / Fair Use) in all class outputs.',
                    ],
                ],
                [
                    'heading' => '2. Phishing Red-Flag Inspection Exercise',
                    'lines'   => [
                        'Message: "URGENT: From admin@sch00l-portal-verify.com - Click now or account deletes in 1 hr!"',
                        'List 3 warning signs present in this deceptive message:',
                        '  (1) ________________________  (2) ________________________  (3) ________________________',
                    ],
                ],
            ],
        ],
        [
            'category_id'       => 7,
            'title'             => '6-Step PC & Network Troubleshooting Diagnostic Worksheet',
            'description'       => 'Structured technician field guide for isolating boot failures, overheating, and Wi-Fi/DNS dropouts systematically.',
            'file_path'         => 'shs_troubleshooting_worksheet.pdf',
            'original_filename' => 'SHS_6Step_Troubleshooting_Worksheet.pdf',
            'pdf_sections'      => [
                [
                    'heading' => '1. Industry-Standard 6-Step Troubleshooting Methodology',
                    'lines'   => [
                        'Step 1: Identify the problem (gather symptoms, recent changes, error codes).',
                        'Step 2: Establish a theory of probable cause (always test simple causes first!).',
                        'Step 3: Test the theory to determine root cause.',
                        'Step 4: Establish a plan of action & implement the fix safely.',
                        'Step 5: Verify full system functionality & preventive measures.',
                        'Step 6: Document findings, actions taken, and final outcome.',
                    ],
                ],
                [
                    'heading' => '2. Diagnostic Decision Matrix',
                    'lines'   => [
                        '- No Power at All         : Check wall outlet, PSU rear rocker switch (I), 24-pin cable.',
                        '- Fans Spin / No Display  : Inspect motherboard DRAM/VGA debug LEDs; reseat RAM & GPU.',
                        '- Ping 8.8.8.8 OK / Web X : IP works, DNS name resolution failed - check DNS server settings.',
                    ],
                ],
                [
                    'heading' => '3. Lab Case Exercise',
                    'lines'   => [
                        'Case: PC turns on, DRAM LED glows amber, monitor stays black. What non-destructive Step 3 test',
                        'should you perform before replacing any hardware? _______________________________________',
                    ],
                ],
            ],
        ],
        [
            'category_id'       => 8,
            'title'             => 'HTML5, CSS3 Flexbox & Programming Logic Quick Study Sheet',
            'description'       => 'Beginner programmer cheat sheet unifying variables/loops/conditionals with Visual Studio Code HTML5, CSS Flexbox, and JS events.',
            'file_path'         => 'shs_web_programming_cheatsheet.pdf',
            'original_filename' => 'SHS_Web_HTML_CSS_Programming_Sheet.pdf',
            'pdf_sections'      => [
                [
                    'heading' => '1. Core Programming Building Blocks',
                    'lines'   => [
                        '- Algorithm : Step-by-step finite instructions solving a computational problem.',
                        '- Sequence  : Top-to-bottom linear execution of program statements.',
                        '- Selection : Branching based on boolean conditions (if / else).',
                        '- Iteration : Repeating instructions cleanly (for / while loops).',
                    ],
                ],
                [
                    'heading' => '2. Web Designing Trio Inside Visual Studio Code',
                    'lines'   => [
                        '- HTML5 (Structure)   : Semantic tags (<header>, <main>, <section>, <h1>, <p>, <button>).',
                        '- CSS3 (Presentation) : Colors, fonts, and "display: flex; flex-wrap: wrap;" responsive layouts.',
                        '- JavaScript (Action) : Event handlers (button.addEventListener("click", ...)) in the browser.',
                    ],
                ],
                [
                    'heading' => '3. Mini Code Tracing Check',
                    'lines'   => [
                        'What happens visually when CSS is removed from an HTML webpage?',
                        'Answer: ______________________________________________________________________________',
                    ],
                ],
            ],
        ],
    ];
}

echo "Seeding additional SHS ICT Learning Modules & Downloadable PDF Sheets...\n";

try {
    $pdo = Database::pdo();
    $config = require dirname(__DIR__) . '/config/app.php';
    $storageDir = rtrim($config['uploads']['storage_path'], '/\\') . DIRECTORY_SEPARATOR;

    if (!is_dir($storageDir) && !mkdir($storageDir, 0775, true) && !is_dir($storageDir)) {
        throw new RuntimeException("Could not create sheet storage directory: {$storageDir}");
    }

    // 1. Resolve educator author ID safely (prefer user 1 / ict_teacher)
    $authorStmt = $pdo->query("
        SELECT u.user_id
        FROM users u
        JOIN roles r ON u.role_id = r.role_id
        WHERE r.role_name IN ('ict_teacher', 'shs_admin')
        ORDER BY (r.role_name = 'ict_teacher') DESC, u.user_id ASC
        LIMIT 1
    ");
    $authorId = (int)($authorStmt->fetchColumn() ?: 1);

    // 2. Upsert 10 Learning Modules idempotently by unique slug
    $modSql = "
        INSERT INTO learning_modules (
            category_id, created_by_user_id, title, slug, description,
            learning_objectives, content, difficulty_level, estimated_duration, publication_status
        ) VALUES (
            :category_id, :author_id, :title, :slug, :description,
            :objectives, :content, :difficulty, :duration, 'published'
        )
        ON DUPLICATE KEY UPDATE
            category_id = VALUES(category_id),
            title = VALUES(title),
            description = VALUES(description),
            learning_objectives = VALUES(learning_objectives),
            content = VALUES(content),
            difficulty_level = VALUES(difficulty_level),
            estimated_duration = VALUES(estimated_duration),
            publication_status = 'published'
    ";
    $modStmt = $pdo->prepare($modSql);

    $modules = getShsModulesSeed();
    foreach ($modules as $mod) {
        $modStmt->execute([
            'category_id' => $mod['category_id'],
            'author_id'   => $authorId,
            'title'       => $mod['title'],
            'slug'        => $mod['slug'],
            'description' => $mod['description'],
            'objectives'  => $mod['learning_objectives'],
            'content'     => $mod['content'],
            'difficulty'  => $mod['difficulty_level'],
            'duration'    => $mod['estimated_duration'],
        ]);
        echo "  [OK] Module ready: {$mod['slug']}\n";
    }

    // Load category map for PDF labels
    $catNames = [];
    foreach ($pdo->query("SELECT category_id, category_name FROM learning_categories")->fetchAll() as $c) {
        $catNames[(int)$c['category_id']] = $c['category_name'];
    }

    // 3. Generate real PDFs and upsert Learning Sheets idempotently by file_path
    $findSheetStmt = $pdo->prepare("SELECT sheet_id FROM learning_sheets WHERE file_path = :file_path LIMIT 1");
    $insertSheetStmt = $pdo->prepare("
        INSERT INTO learning_sheets (
            uploaded_by_user_id, category_id, title, description,
            file_path, original_filename, mime_type, file_size, publication_status, uploaded_at
        ) VALUES (
            :user_id, :cat_id, :title, :description,
            :file_path, :original_filename, 'application/pdf', :file_size, 'published', NOW()
        )
    ");
    $updateSheetStmt = $pdo->prepare("
        UPDATE learning_sheets
        SET category_id = :cat_id,
            title = :title,
            description = :description,
            original_filename = :original_filename,
            mime_type = 'application/pdf',
            file_size = :file_size,
            publication_status = 'published'
        WHERE sheet_id = :sheet_id
    ");

    $sheets = getShsSheetsSeed();
    foreach ($sheets as $sheet) {
        $catLabel = $catNames[$sheet['category_id']] ?? 'ICT Education';
        $pdfBinary = buildStudySheetPdf($sheet['title'], $catLabel, $sheet['pdf_sections']);
        $fullPath = $storageDir . $sheet['file_path'];

        if (file_put_contents($fullPath, $pdfBinary) === false) {
            throw new RuntimeException("Failed writing PDF file: {$fullPath}");
        }
        $bytes = filesize($fullPath);
        if (!$bytes || !str_starts_with($pdfBinary, '%PDF-1.4')) {
            throw new RuntimeException("Invalid generated PDF header for: {$sheet['file_path']}");
        }

        $findSheetStmt->execute(['file_path' => $sheet['file_path']]);
        $existingId = $findSheetStmt->fetchColumn();

        if ($existingId) {
            $updateSheetStmt->execute([
                'cat_id'            => $sheet['category_id'],
                'title'             => $sheet['title'],
                'description'       => $sheet['description'],
                'original_filename' => $sheet['original_filename'],
                'file_size'         => $bytes,
                'sheet_id'          => (int)$existingId,
            ]);
        } else {
            $insertSheetStmt->execute([
                'user_id'           => $authorId,
                'cat_id'            => $sheet['category_id'],
                'title'             => $sheet['title'],
                'description'       => $sheet['description'],
                'file_path'         => $sheet['file_path'],
                'original_filename' => $sheet['original_filename'],
                'file_size'         => $bytes,
            ]);
        }
        echo "  [OK] PDF Sheet ready: {$sheet['file_path']} ({$bytes} bytes)\n";
    }

    $modCount = (int)$pdo->query("SELECT COUNT(*) FROM learning_modules WHERE publication_status = 'published'")->fetchColumn();
    $sheetCount = (int)$pdo->query("SELECT COUNT(*) FROM learning_sheets WHERE publication_status = 'published'")->fetchColumn();
    echo "\nSeeding complete. Published totals -> Modules: {$modCount}, Learning Sheets: {$sheetCount}\n";
    exit(0);
} catch (Throwable $e) {
    fwrite(STDERR, "Seeder Error: " . $e->getMessage() . "\n");
    exit(1);
}
