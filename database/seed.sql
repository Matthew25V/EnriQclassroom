-- =============================================================================
-- EnriKlassroom Database Seed Data
-- =============================================================================

USE `enriklassroom_db`;

SET FOREIGN_KEY_CHECKS = 0;

-- 1. Seed Roles
INSERT INTO `roles` (`role_id`, `role_name`, `description`) VALUES
(1, 'shs_student', 'Senior High School Student with access to learning modules, quizzes, activities, and simulation.'),
(2, 'ict_teacher', 'ICT Educator authorized to author modules, manage learning sheets, publish quizzes, and review assessment metrics.'),
(3, 'shs_admin', 'System Administrator with full management permissions over users, platform configuration, and security logs.')
ON DUPLICATE KEY UPDATE `description` = VALUES(`description`);

-- 2. Seed Initial Educational Accounts
-- Passwords:
-- Teacher: Teacher@123 -> $2y$10$5WoHXX8OvWROOuBrpBqrhevoDI0gkNSsIctQQS.RFyrGgSCu6ho/S (bcrypt)
-- Student: Student@123 -> $2y$10$d6SettEXIh326jTag55mB.gbmj1ZdMFH5WL/9Q0GxwjSrp9OxDpU6 (bcrypt)
INSERT INTO `users` (`user_id`, `role_id`, `full_name`, `email`, `password_hash`, `grade_level`, `section`, `account_status`) VALUES
(1, 2, 'Prof. Maria Santos', 'teacher@enriklassroom.local', '$2y$10$5WoHXX8OvWROOuBrpBqrhevoDI0gkNSsIctQQS.RFyrGgSCu6ho/S', 'Faculty', 'ICT Department', 'active'),
(2, 1, 'Juan Dela Cruz', 'student@enriklassroom.local', '$2y$10$d6SettEXIh326jTag55mB.gbmj1ZdMFH5WL/9Q0GxwjSrp9OxDpU6', 'Grade 11', 'ICT-St. Jude', 'active')
ON DUPLICATE KEY UPDATE `full_name` = VALUES(`full_name`), `password_hash` = VALUES(`password_hash`);

-- 3. Seed Learning Categories
INSERT INTO `learning_categories` (`category_id`, `category_name`, `description`, `display_order`) VALUES
(1, 'Computer Fundamentals', 'Core computing concepts, history of computing, information processing cycle, and basic computer terminology.', 1),
(2, 'Computer Hardware and Software', 'Physical computer components, architecture, peripherals, system software, and application software classification.', 2),
(3, 'Operating Systems', 'Functions of the OS, memory and process management, file systems, user interfaces (CLI vs GUI), and popular OS platforms.', 3),
(4, 'Internet Literacy', 'How the internet works, networking protocols (TCP/IP, HTTP/HTTPS, DNS), web browsers, search techniques, and online safety.', 4),
(5, 'Digital Productivity', 'Effective use of word processors, spreadsheets, presentation software, cloud collaboration, and keyboard shortcuts.', 5),
(6, 'Digital Citizenship', 'Cyber ethics, netiquette, copyright and fair use, protecting digital footprint, privacy, and cybersecurity hygiene.', 6),
(7, 'Basic Troubleshooting', 'Diagnosing common hardware and software problems, POST codes, BSOD analysis, network troubleshooting, and preventive maintenance.', 7),
(8, 'Introduction to Programming', 'Algorithmic thinking, flowcharting, pseudocode, variables, control structures (loops & conditionals), and fundamental logic.', 8)
ON DUPLICATE KEY UPDATE `category_name` = VALUES(`category_name`);

-- 4. Seed Learning Modules
INSERT INTO `learning_modules` (`module_id`, `category_id`, `created_by_user_id`, `title`, `slug`, `description`, `learning_objectives`, `content`, `difficulty_level`, `estimated_duration`, `publication_status`) VALUES
(1, 1, 1, 'Introduction to Computer Systems & The IPOS Cycle', 'computer-fundamentals-ipos-cycle',
 'Discover how computers receive, process, store, and output data through the Information Processing Cycle.',
 '1. Define the four stages of the Information Processing Cycle (Input, Processing, Storage, Output).\n2. Differentiate between raw data and meaningful information.\n3. Identify common input and output devices.',
 '## The Information Processing Cycle (IPOS)\n\nA computer is an electronic, programmable machine that processes raw data into meaningful information. Every computer system, from pocket smartphones to massive cloud servers, operates based on the **IPOS Cycle**:\n\n### 1. Input\nData is captured or entered into the computer system. Users enter instructions or raw facts through input devices such as keyboards, mice, touchscreens, scanners, and microphones.\n\n### 2. Processing\nThe Central Processing Unit (CPU) interprets and calculates the received instructions. The CPU performs arithmetic operations (addition, subtraction) and logical evaluations (comparisons like greater-than or true/false) at billions of cycles per second.\n\n### 3. Storage\nData must be kept for immediate or later access:\n- **Primary Storage (RAM)**: Temporary, volatile memory used while the computer is powered on.\n- **Secondary Storage (SSD, HDD)**: Permanent, non-volatile storage that retains files even when power is turned off.\n\n### 4. Output\nThe processed results are presented to the user in a human-readable format via monitors, printers, speakers, or projectors.\n\n### Real-World Example:\nWhen you type letters on your keyboard (*Input*), your word processor encodes the characters and checks grammar (*Processing*), saves the draft to your solid-state drive (*Storage*), and renders the letters on your screen (*Output*).',
 'Beginner', '15 mins', 'published'),

(2, 2, 1, 'Core PC Hardware Architecture & Component Roles', 'pc-hardware-architecture',
 'Understand the key internal components of a personal computer and how they communicate across the motherboard.',
 '1. Identify the essential hardware parts: CPU, Motherboard, RAM, GPU, Storage, and PSU.\n2. Explain the difference between primary volatile memory and secondary storage.\n3. Describe the role of the motherboard as the central communications backbone.',
 '## Anatomy of Personal Computer Hardware\n\nA desktop computer is a modular system composed of specialized electronic parts working in high-speed coordination.\n\n### 1. Central Processing Unit (CPU)\nThe "brain" of the computer. It executes instructions, runs programs, and directs the flow of data across the system. Clock speed (measured in GHz) and core count determine multi-tasking performance.\n\n### 2. Motherboard (Mainboard)\nThe main printed circuit board (PCB) that holds the processor, memory slots, expansion buses, and chipset. It supplies power and signal traces connecting all parts.\n\n### 3. Random Access Memory (RAM)\nHigh-speed volatile workspace. When programs are launched, their code is loaded into RAM so the CPU can access instructions in nanoseconds.\n\n### 4. Graphics Processing Unit (GPU)\nSpecialized processor designed to compute millions of mathematical calculations simultaneously, rendering 2D/3D visual graphics and video.\n\n### 5. Storage (NVMe M.2 SSD vs SATA HDD)\nSolid-State Drives (SSDs) use flash memory chips with no moving parts, delivering read/write speeds over 5,000 MB/s. Traditional Hard Disk Drives (HDDs) use spinning magnetic platters.\n\n### 6. Power Supply Unit (PSU)\nConverts alternating current (AC) wall power into clean, regulated direct current (DC) at +12V, +5V, and +3.3V rails for system stability.',
 'Beginner', '20 mins', 'published'),

(3, 3, 1, 'Operating Systems: Structure, Functions & Architecture', 'operating-systems-structure',
 'Learn how operating systems bridge human users, application software, and physical computer hardware.',
 '1. Define the fundamental functions of an Operating System.\n2. Contrast the Kernel space with User space.\n3. Compare Command-Line Interfaces (CLI) with Graphical User Interfaces (GUI).',
 '## The Role of the Operating System\n\nAn Operating System (OS) is system software that manages computer hardware resources and provides common services for application software.\n\n### Core Functions of the OS:\n1. **Processor Management**: Allocating CPU time slices among competing processes (multitasking).\n2. **Memory Management**: Tracking memory addresses, allocating RAM to running apps, and managing virtual memory swap space.\n3. **File System Management**: Organizing data into hierarchical directories, files, and permissions (e.g., NTFS, ext4, APFS).\n4. **Device Management**: Communicating with hardware peripherals via device drivers.\n5. **Security and Access Control**: Managing user accounts, authentication, file encryption, and access rights.\n\n### The Kernel vs User Space\nThe **Kernel** is the core component of the OS residing in privileged memory. It directly controls hardware interrupts and memory registers. Applications run in non-privileged **User Space** to prevent buggy programs from crashing the entire machine.',
 'Intermediate', '20 mins', 'published'),

(4, 4, 1, 'Internet Architecture: Protocols, Packets & Web Navigation', 'internet-architecture-protocols',
 'Demystify the global network: how packets travel across routers, DNS resolution, and secure web protocols.',
 '1. Explain the client-server model.\n2. Trace how Domain Name System (DNS) maps human names to IP addresses.\n3. Differentiate between unencrypted HTTP and encrypted HTTPS.',
 '## How the Internet Works\n\nThe internet is a global network of interconnected computer networks communicating through standardized communication protocols.\n\n### 1. Packet Switching & TCP/IP\nData sent across the internet is broken into small chunks called **packets**. Each packet carries a header (source IP, destination IP, packet order) and payload data. Routers steer packets across various paths. Upon arrival, the Transmission Control Protocol (TCP) reassembles them in exact sequence.\n\n### 2. The Domain Name System (DNS)\nComputers communicate using numeric IP addresses (like `142.250.190.46`). Humans remember domain names (like `google.com`). DNS acts as the phonebook of the internet, resolving human-friendly names into IP addresses.\n\n### 3. HTTP vs HTTPS\n- **HTTP (Hypertext Transfer Protocol)**: Transmits data in plaintext. Anyone intercepting the packets can read usernames, passwords, or messages.\n- **HTTPS (HTTP Secure)**: Uses Transport Layer Security (TLS/SSL) encryption. Packets are encrypted so third parties only see unintelligible ciphertext.',
 'Beginner', '15 mins', 'published'),

(5, 5, 1, 'Digital Productivity: Spreadsheets, Documents & Efficiency', 'digital-productivity-mastery',
 'Harness essential software productivity workflows, formula fundamentals, and time-saving shortcuts.',
 '1. Master spreadsheet formulas: SUM, AVERAGE, IF, and cell referencing ($A$1 vs A1).\n2. Apply document formatting standards for academic reports.\n3. Utilize essential keyboard shortcuts for rapid navigation.',
 '## Maximizing Digital Productivity\n\nIn modern ICT and workplace environments, digital productivity software (like Google Workspace or Microsoft 365) is foundational.\n\n### Spreadsheet Mastery:\n- **Formulas vs Functions**: A formula is an expression (e.g., `=A1+B1`), while a function is a built-in calculation (e.g., `=SUM(A1:A10)`).\n- **Relative vs Absolute Referencing**: `A1` updates when copied across cells; `$A$1` remains locked to cell A1.\n\n### Essential Keyboard Shortcuts:\n- `Ctrl + C` / `Ctrl + V`: Copy and Paste\n- `Ctrl + Z` / `Ctrl + Y`: Undo and Redo\n- `Ctrl + F`: Quick find in document\n- `Alt + Tab`: Switch between open windows\n- `Win + Shift + S`: Snipping tool screenshot',
 'Beginner', '15 mins', 'published'),

(6, 6, 1, 'Digital Citizenship, Cyber Ethics & Online Privacy', 'digital-citizenship-cyber-ethics',
 'Cultivate responsible digital behavior, protect your digital footprint, and spot online security threats.',
 '1. Recognize digital footprint permanence and privacy implications.\n2. Identify phishing techniques and social engineering attacks.\n3. Understand copyright, intellectual property, and Creative Commons licensing.',
 '## Responsible Digital Citizenship\n\nDigital citizenship refers to the responsible, respectful, and ethical use of technology and the internet.\n\n### 1. Your Digital Footprint\nEverything you post, search, or upload leaves a permanent digital trail. Future schools, employers, and organizations can inspect public records. Always practice think-before-you-post.\n\n### 2. Identifying Phishing & Scams\nPhishing is an attack where cybercriminals impersonate legitimate organizations (banks, schools, social media) to trick you into revealing passwords or credit card numbers. Look for:\n- Suspicious sender email domains.\n- Urgent or threatening language ("Account suspended immediately!").\n- Generic greetings.\n- Suspicious links with mismatched URLs.\n\n### 3. Strong Password Hygiene\n- Never reuse passwords across accounts.\n- Use passphrases with 12+ characters combining uppercase, lowercase, numbers, and symbols.\n- Always enable Two-Factor Authentication (2FA) wherever available.',
 'Beginner', '15 mins', 'published'),

(7, 7, 1, 'Computer Troubleshooting & Diagnostic Methodologies', 'computer-troubleshooting-methodologies',
 'Develop a logical diagnostic mindset to resolve common hardware faults, operating system errors, and connectivity problems.',
 '1. Execute the 6-step troubleshooting methodology.\n2. Interpret POST beeps and motherboard debug indicators.\n3. Diagnose common network connectivity issues.',
 '## The Systematic Troubleshooting Process\n\nEffective technicians do not guess; they follow a systematic diagnostic methodology:\n\n1. **Identify the Problem**: Gather information from the user, observe symptoms, and identify error messages.\n2. **Establish a Theory of Probable Cause**: Brainstorm obvious causes first (e.g., Is power plugged in? Is the monitor cable loose?).\n3. **Test the Theory**: Test the easiest hypothesis first to confirm or eliminate causes.\n4. **Establish a Plan of Action & Implement the Solution**: Take measured steps to fix the root cause.\n5. **Verify Full System Functionality**: Confirm the issue is resolved and no new issues were introduced.\n6. **Document Findings, Actions, and Outcomes**: Record the fix for future reference.\n\n### Diagnostic Tips:\n- **No POST / Black Screen**: Check RAM seating, ensure 24-pin and 8-pin EPS power cables are firmly plugged in, check debug LEDs.\n- **Overheating / Sudden Shutdown**: Inspect CPU thermal paste application and verify cooler fan spinning.',
 'Intermediate', '20 mins', 'published'),

(8, 8, 1, 'Introduction to Programming Logic & Algorithms', 'intro-programming-logic-algorithms',
 'Build computational thinking skills through algorithms, flowcharts, variables, and decision structures.',
 '1. Define an algorithm and trace step-by-step logic.\n2. Interpret standard flowchart symbols (terminal, input/output, process, decision).\n3. Understand fundamental programming constructs: sequential execution, selection, and iteration.',
 '## Algorithmic Thinking & Foundations\n\nProgramming is the art of telling a computer step-by-step how to solve a problem.\n\n### 1. What is an Algorithm?\nAn algorithm is an unambiguous, finite sequence of step-by-step instructions designed to accomplish a specific goal or solve a problem.\n\n### 2. The Three Fundamental Control Structures:\n1. **Sequence**: Executing instructions in linear order, one after the other.\n2. **Selection (Conditionals / If-Else)**: Making decisions based on whether a condition evaluates to true or false.\n3. **Iteration (Loops / While / For)**: Repeating a block of code until a termination condition is reached.\n\n### 3. Variables & Data Types:\nA variable is a named storage container in memory holding a value that can change during execution. Common data types:\n- `Integer`: Whole numbers (e.g., 42)\n- `Float`: Decimals (e.g., 3.14)\n- `String`: Text characters (e.g., "Hello World")\n- `Boolean`: Logical truth values (`true` or `false`)',
 'Beginner', '25 mins', 'published')
ON DUPLICATE KEY UPDATE `title` = VALUES(`title`);

-- 5. Seed Quizzes
INSERT INTO `quizzes` (`quiz_id`, `created_by_user_id`, `category_id`, `module_id`, `title`, `description`, `passing_score`, `time_limit`, `publication_status`) VALUES
(1, 1, 1, 1, 'Computer Fundamentals & IPOS Assessment', 'Test your knowledge on the Information Processing Cycle, data vs information, and essential computer terminology.', 70, 10, 'published'),
(2, 1, 2, 2, 'PC Hardware Components & Architecture Quiz', 'Demonstrate your understanding of the CPU, RAM, motherboard, graphics, and power distribution.', 70, 12, 'published'),
(3, 1, 3, 3, 'Operating Systems & File Systems Assessment', 'Evaluate your comprehension of OS functions, kernels, memory management, and file systems.', 70, 10, 'published'),
(4, 1, 4, 4, 'Internet Literacy & Protocols Quiz', 'Test your grasp of TCP/IP packets, DNS lookup, web browsers, and encrypted communications.', 70, 10, 'published'),
(5, 1, 5, 5, 'Digital Productivity & Spreadsheet Foundations', 'Assess your skills with productivity formulas, cell references, and vital keyboard shortcuts.', 70, 10, 'published'),
(6, 1, 6, 6, 'Digital Citizenship & Cybersecurity Quiz', 'Examine your awareness of digital footprints, phishing detection, password security, and ethics.', 70, 10, 'published'),
(7, 1, 7, 7, 'Hardware & System Troubleshooting Assessment', 'Validate your systematic problem-solving, POST analysis, and diagnostic methodology.', 70, 12, 'published'),
(8, 1, 8, 8, 'Programming Logic & Algorithm Concepts', 'Challenge your understanding of algorithms, control structures, variables, and logic.', 70, 15, 'published')
ON DUPLICATE KEY UPDATE `title` = VALUES(`title`);

-- 6. Seed Quiz Questions (Multiple Choice & Identification)
INSERT INTO `quiz_questions` (`question_id`, `quiz_id`, `question_text`, `question_type`, `options_json`, `correct_answer`, `explanation`, `points`, `display_order`) VALUES
-- Quiz 1 Questions
(1, 1, 'Which stage of the IPOS cycle is responsible for converting raw data into meaningful results through mathematical and logical calculations?', 'multiple_choice', '["Input", "Processing", "Storage", "Output"]', 'Processing', 'The Processing stage is performed by the CPU, where calculations and logical evaluations transform raw data into information.', 1, 1),
(2, 1, 'What is the full acronym meaning of RAM in personal computer architecture?', 'identification', NULL, 'Random Access Memory', 'RAM stands for Random Access Memory. It acts as fast, volatile primary storage for instructions currently in use.', 1, 2),
(3, 1, 'Which of the following devices is classified strictly as an Output device?', 'multiple_choice', '["Optical Mouse", "Document Scanner", "Flatbed Monitor", "Mechanical Keyboard"]', 'Flatbed Monitor', 'A monitor displays visual information to the user, making it an output device. Mice, scanners, and keyboards are input devices.', 1, 3),
(4, 1, 'Identify the term for unprocessed raw facts, figures, and symbols entered into a computer system before any calculations.', 'identification', NULL, 'Data', 'Data refers to raw, unorganized facts. Once processed and organized into meaningful context, it becomes Information.', 1, 4),

-- Quiz 2 Questions (Hardware)
(5, 2, 'Which core PC component is commonly referred to as the "brain" of the computer because it interprets and executes program instructions?', 'multiple_choice', '["Central Processing Unit (CPU)", "Power Supply Unit (PSU)", "Solid State Drive (SSD)", "Random Access Memory (RAM)"]', 'Central Processing Unit (CPU)', 'The CPU (Central Processing Unit) executes code instructions, manages calculation threads, and controls data flow.', 1, 1),
(6, 2, 'What type of non-volatile solid-state storage connects directly to the motherboard via high-speed PCIe lanes using the M.2 form factor?', 'identification', NULL, 'NVMe SSD', 'NVMe (Non-Volatile Memory Express) M.2 SSDs connect directly over PCIe lanes to deliver multi-gigabyte per second speeds.', 1, 2),
(7, 2, 'Why must thermal paste (thermal interface material) be applied between the CPU heatspreader and the cooling heatsink?', 'multiple_choice', '["To glue the cooler permanently so it never falls", "To fill microscopic air pockets and conduct heat efficiently", "To provide electrical insulation to the CPU pins", "To make the CPU run at higher clock frequencies automatically"]', 'To fill microscopic air pockets and conduct heat efficiently', 'Microscopic air gaps between metal surfaces insulate heat. Thermal paste conducts heat away from the CPU into the cooler heatsink.', 1, 3),
(8, 2, 'What is the name of the main printed circuit board that connects all PC hardware components together?', 'identification', NULL, 'Motherboard', 'The motherboard (or mainboard) provides electrical traces, expansion slots, and the chipset connecting all computer hardware.', 1, 4),

-- Quiz 3 Questions (Operating Systems)
(9, 3, 'Which core component of an Operating System has direct control over hardware and operates in privileged supervisor mode?', 'multiple_choice', '["The Web Browser", "The Kernel", "The Desktop Wallpaper", "The File Explorer"]', 'The Kernel', 'The Kernel is the central core of an operating system with complete authority over CPU registers, memory spaces, and physical devices.', 1, 1),
(10, 3, 'What does the abbreviation GUI stand for in operating system interface design?', 'identification', NULL, 'Graphical User Interface', 'GUI stands for Graphical User Interface, enabling users to interact via visual icons, windows, and pointers instead of typing CLI commands.', 1, 2),

-- Quiz 4 Questions (Internet Literacy)
(11, 4, 'Which network system translates human-friendly domain names like google.com into numeric IP addresses?', 'multiple_choice', '["Domain Name System (DNS)", "Dynamic Host Configuration Protocol (DHCP)", "Simple Mail Transfer Protocol (SMTP)", "File Transfer Protocol (FTP)"]', 'Domain Name System (DNS)', 'DNS acts as the internet directory, mapping domain names to IP addresses so network packets reach the right destination.', 1, 1),
(12, 4, 'What protocol provides secure, encrypted web communication using TLS/SSL to safeguard user credentials?', 'identification', NULL, 'HTTPS', 'HTTPS (Hypertext Transfer Protocol Secure) encrypts all data sent between the browser and web server.', 1, 2),

-- Quiz 5 Questions (Productivity)
(13, 5, 'In a spreadsheet application, which character is placed before column and row references (e.g. $A$1) to create an absolute cell reference?', 'multiple_choice', '["Ampersand (&)", "Dollar sign ($)", "Asterisk (*)", "Percentage (%)"]', 'Dollar sign ($)', 'The dollar sign ($) locks the column or row coordinate in a spreadsheet formula so it does not shift when copied.', 1, 1),
(14, 5, 'What universal keyboard shortcut combination is used to undo the most recent action in almost all desktop applications?', 'identification', NULL, 'Ctrl + Z', 'Ctrl + Z is the universal keyboard shortcut for Undo.', 1, 2),

-- Quiz 6 Questions (Citizenship)
(15, 6, 'What fraudulent cyber attack uses deceptive emails mimicking banks or schools to trick recipients into entering passwords?', 'multiple_choice', '["Phishing", "Defragmentation", "Overclocking", "Bandwidth Throttling"]', 'Phishing', 'Phishing is a social engineering attack where malicious actors impersonate trusted organizations to steal sensitive credentials.', 1, 1),
(16, 6, 'What term describes the permanent trail of data, posts, and activities you leave behind while using the internet?', 'identification', NULL, 'Digital Footprint', 'Your digital footprint consists of all traces of your online activity, posts, search queries, and digital records.', 1, 2),

-- Quiz 7 Questions (Troubleshooting)
(17, 7, 'What is the very first step in the industry-standard CompTIA 6-step troubleshooting methodology?', 'multiple_choice', '["Establish a theory of probable cause", "Identify the problem", "Document findings and outcomes", "Implement the solution immediately"]', 'Identify the problem', 'Always identify the problem first by gathering facts, asking the user questions, and noting visible error symptoms.', 1, 1),
(18, 7, 'What does the acronym POST stand for during initial computer boot diagnostics before the OS loads?', 'identification', NULL, 'Power-On Self-Test', 'POST stands for Power-On Self-Test. The firmware checks CPU, RAM, GPU, and critical subsystems upon startup.', 1, 2),

-- Quiz 8 Questions (Programming)
(19, 8, 'Which fundamental programming construct evaluates a boolean condition to choose between alternative code execution paths?', 'multiple_choice', '["Selection (If-Else)", "Iteration (Loop)", "Sequential Assignment", "Variable Declaration"]', 'Selection (If-Else)', 'Selection control structures evaluate conditional statements (true or false) to execute different blocks of code.', 1, 1),
(20, 8, 'What is the term for an unambiguous, step-by-step set of instructions designed to perform a task or solve a problem?', 'identification', NULL, 'Algorithm', 'An algorithm is a finite, well-defined procedure for solving a computational problem.', 1, 2)
ON DUPLICATE KEY UPDATE `question_text` = VALUES(`question_text`);

-- 7. Seed Hardware Components Reference Data
INSERT INTO `hardware_components` (`component_id`, `name`, `category`, `description`, `specs_json`) VALUES
(1, 'AMD Ryzen 7 7800X3D Processor', 'CPU', 'High-performance 8-core, 16-thread desktop processor utilizing AMD 3D V-Cache technology on the AM5 platform.', '{"cores": 8, "threads": 16, "base_clock": "4.2 GHz", "boost_clock": "5.0 GHz", "socket": "AM5", "tdp": "120W"}'),
(2, 'EnriBoard X870 Wi-Fi Motherboard', 'Motherboard', 'Flagship ATX motherboard featuring PCIe 5.0 x16 graphics slot, dual M.2 NVMe slots, and robust 16+2 VRM power delivery.', '{"form_factor": "ATX", "chipset": "AMD X870", "memory_slots": 4, "max_ram": "192GB DDR5", "pcie_lanes": "PCIe 5.0"}'),
(3, '32GB DDR5-6000MHz Dual-Channel Memory Kit', 'RAM', 'High-speed dual-channel memory kit engineered for rapid data transfer and multi-tasking workloads.', '{"capacity": "32GB (2x16GB)", "speed": "6000 MT/s", "timing": "CL30", "voltage": "1.35V"}'),
(4, 'NVIDIA GeForce RTX 5080 Graphics Card', 'GPU', 'Next-generation discrete graphics processor equipped with 16GB GDDR7 memory for real-time ray tracing and rendering.', '{"memory": "16GB GDDR7", "interface": "PCIe 5.0 x16", "outputs": "3x DP 2.1, 1x HDMI 2.1", "recommended_psu": "850W"}'),
(5, '2TB PCIe 4.0 NVMe M.2 Solid State Drive', 'Storage', 'High-throughput solid-state storage offering up to 7,400 MB/s sequential read rates with integrated aluminum heatsink.', '{"form_factor": "M.2 2280", "interface": "PCIe 4.0 x4", "read_speed": "7400 MB/s", "write_speed": "6800 MB/s"}'),
(6, '850W 80 PLUS Gold Fully Modular Power Supply', 'PSU', 'High-efficiency power supply unit delivering clean +12V DC power with Japanese 105C capacitors and ATX 3.0 compliance.', '{"wattage": "850W", "efficiency": "80 PLUS Gold", "modularity": "Fully Modular", "fan_bearing": "Fluid Dynamic Bearing"}'),
(7, 'Dual-Tower 120mm Air CPU Cooler', 'Cooler', 'Twin aluminum fin stack heatsink with six sintered copper heatpipes and dual PWM cooling fans.', '{"heatsink_material": "Aluminum + Copper", "fan_rpm": "500-1850 RPM", "noise_level": "28 dBA", "thermal_compound": "Included"}'),
(8, 'Mid-Tower Airflow Tempered Glass PC Case', 'Case', 'High-airflow chassis with mesh front panel, four pre-installed 120mm ARGB fans, and tool-free tempered glass side panel.', '{"form_factor": "Mid-Tower", "motherboard_support": "E-ATX, ATX, Micro-ATX, Mini-ITX", "gpu_clearance": "410mm", "cpu_cooler_height": "175mm"}')
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`);

-- 8. Seed Knowledge Library Resources
INSERT INTO `knowledge_library` (`resource_id`, `title`, `description`, `category`, `resource_type`, `link_or_content`) VALUES
(1, 'Computer Hardware Glossary & Anatomy Cheat Sheet', 'Quick-reference guide explaining common hardware acronyms (CPU, GPU, RAM, ROM, BIOS, NVMe, PCIe).', 'Hardware', 'cheatsheet',
 '### Essential Hardware Acronyms\n\n- **CPU (Central Processing Unit)**: The computer\'s main computational brain.\n- **RAM (Random Access Memory)**: Fast, volatile memory storing currently active programs.\n- **ROM (Read-Only Memory)**: Permanent non-volatile memory holding foundational startup firmware.\n- **POST (Power-On Self-Test)**: Initial diagnostic routine verifying critical hardware on power-up.\n- **BIOS/UEFI**: The firmware interface bridging hardware initialization and OS booting.\n- **PCIe (Peripheral Component Interconnect Express)**: High-bandwidth serial expansion bus used by GPUs and SSDs.\n- **NVMe (Non-Volatile Memory Express)**: Storage communication protocol designed specifically for fast flash drives.\n- **TDP (Thermal Design Power)**: Maximum amount of heat in Watts a cooling system must dissipate.'),

(2, 'Mastering Command Line Basics: Windows CMD & PowerShell', 'Essential terminal commands for file navigation, directory manipulation, and network verification.', 'Operating Systems', 'guide',
 '### Essential CLI Commands\n\n| Action | Windows Command | Purpose |\n|---|---|---|\n| List files | `dir` or `ls` | Displays directory contents |\n| Change folder | `cd <folder>` | Navigates to target directory |\n| Create folder | `mkdir <name>` | Creates a new directory |\n| Test connectivity | `ping 8.8.8.8` | Sends ICMP echo packets to test network reachability |\n| View IP address | `ipconfig /all` | Displays network adapters and DNS server details |\n| Trace network route | `tracert google.com` | Shows all router hops to a remote server |'),

(3, 'Cybersecurity Best Practices for Senior High School Learners', 'Practical guide to securing personal accounts, managing 2FA, and avoiding modern phishing vectors.', 'Digital Citizenship', 'article',
 '### 5 Golden Rules of Personal Cybersecurity\n\n1. **Use Unique Passwords**: Never reuse the same password for school, social media, and banking. If one service is breached, your other accounts remain safe.\n2. **Enable Multi-Factor Authentication (MFA/2FA)**: Authentication apps (Google Authenticator, Microsoft Authenticator) prevent unauthorized logins even if someone steals your password.\n3. **Inspect URLs Before Entering Credentials**: Check the domain name carefully. Attackers often register lookalike domains like `accounts-g00gle.com` instead of `accounts.google.com`.\n4. **Keep Software Updated**: Operating system and browser patches close security vulnerabilities exploited by malware.\n5. **Be Skeptical of "Urgent" Requests**: Phishing relies on creating panic or false excitement (e.g., "Claim your scholarship grant immediately!"). Always verify through official channels.'),

(4, 'Spreadsheet Formula Reference Guide: Essential Functions', 'Comprehensive reference for essential spreadsheet formulas used in academic and workplace tasks.', 'Digital Productivity', 'reference',
 '### Essential Spreadsheet Functions\n\n- `=SUM(range)`: Adds all numbers in a given range.\n- `=AVERAGE(range)`: Calculates the arithmetic mean.\n- `=COUNT(range)`: Counts cells containing numeric values.\n- `=COUNTA(range)`: Counts non-empty cells.\n- `=IF(logical_test, value_if_true, value_if_false)`: Evaluates a condition and returns corresponding value.\n- `=VLOOKUP(lookup_value, table_array, col_index, [range_lookup])`: Searches for a value in the leftmost column and returns a value from the specified column.\n- `=CONCATENATE(text1, text2)`: Merges multiple text strings together.')
ON DUPLICATE KEY UPDATE `title` = VALUES(`title`);

-- 9. Seed Sample Learning Sheets
INSERT INTO `learning_sheets` (`sheet_id`, `uploaded_by_user_id`, `category_id`, `title`, `description`, `file_path`, `original_filename`, `mime_type`, `file_size`, `publication_status`) VALUES
(1, 1, 1, 'Information Processing Cycle Study Guide & Worksheet', 'Comprehensive student study sheet detailing Input, Processing, Storage, and Output with exercises.', 'sample_ipos_worksheet.pdf', 'IPOS_Cycle_Worksheet.pdf', 'application/pdf', 245760, 'published'),
(2, 1, 2, 'PC Hardware Components Identification Sheet', 'Illustrated diagram sheet highlighting CPU socket, DIMM slots, PCIe connectors, and rear I/O.', 'sample_hardware_diagram.pdf', 'Hardware_Component_Guide.pdf', 'application/pdf', 524288, 'published'),
(3, 1, 5, 'Spreadsheet Formulas & Keyboard Shortcuts Cheat Sheet', 'Quick printable desk reference for high school ICT students learning spreadsheet calculations.', 'sample_spreadsheet_cheat_sheet.pdf', 'Spreadsheet_Shortcuts_Guide.pdf', 'application/pdf', 184320, 'published')
ON DUPLICATE KEY UPDATE `title` = VALUES(`title`);

SET FOREIGN_KEY_CHECKS = 1;

