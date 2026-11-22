<?php
/**
 * Rule-Based Educational Learning Assistant
 * Provides keyword-matched, curriculum-aligned pedagogical answers without external AI APIs
 */

declare(strict_types=1);

namespace EnriKlassroom\Services;

class KnowledgeAssistantService
{
    /**
     * Knowledge base dictionary: keywords, answer, category, module_slug, and follow-ups
     */
    private static array $knowledgeBase = [
        'ram' => [
            'keywords' => ['what is ram', 'ram', 'random access memory', 'memory', 'volatile memory'],
            'topic'    => 'Computer Hardware',
            'response' => "RAM stands for **Random Access Memory**. It serves as the computer's high-speed temporary workspace. When you launch an application or open a file, data is copied from slow permanent storage into RAM so the CPU can access instructions in nanoseconds. However, RAM is *volatile*, meaning everything in it is erased when your PC shuts down.",
            'module'   => 'pc-hardware-architecture',
            'module_title' => 'Core PC Hardware Architecture',
            'followups' => ['What is the difference between RAM and SSD?', 'Why does my PC slow down when RAM is full?', 'How much RAM do I need for SHS ICT?']
        ],
        'cpu' => [
            'keywords' => ['what is cpu', 'cpu', 'processor', 'central processing unit', 'ghz', 'cores'],
            'topic'    => 'Computer Hardware',
            'response' => "The **CPU (Central Processing Unit)** is the primary computational brain of your computer. It retrieves instructions from software programs, decodes them, and executes mathematical and logical calculations through its Arithmetic Logic Unit (ALU). Clock speed (e.g., 3.8 GHz) indicates how many billions of instruction cycles it can perform per second.",
            'module'   => 'pc-hardware-architecture',
            'module_title' => 'Core PC Hardware Architecture',
            'followups' => ['What are CPU cores and threads?', 'What is thermal paste and why is it needed?', 'What is the CPU socket on a motherboard?']
        ],
        'motherboard' => [
            'keywords' => ['motherboard', 'mainboard', 'mobo', 'pcb', 'chipset', 'am5'],
            'topic'    => 'Computer Hardware',
            'response' => "The **Motherboard** (or mainboard) is the central printed circuit board that connects all PC hardware components together. It houses the CPU socket, RAM DIMM slots, PCIe expansion lanes for graphics cards, M.2 slots for fast SSDs, and rear input/output connectors.",
            'module'   => 'pc-hardware-architecture',
            'module_title' => 'Core PC Hardware Architecture',
            'followups' => ['How do I install RAM in dual-channel?', 'What is an M.2 NVMe slot?', 'How does the 3D Hardware Simulation work?']
        ],
        'storage' => [
            'keywords' => ['ssd', 'hdd', 'storage', 'hard drive', 'nvme', 'solid state drive'],
            'topic'    => 'Computer Hardware',
            'response' => "**Storage** provides permanent, non-volatile retention for your operating system, programs, and documents. **Solid-State Drives (SSDs)** use flash memory chips with zero moving parts, making them up to 10-30 times faster than mechanical **Hard Disk Drives (HDDs)** which rely on spinning magnetic platters.",
            'module'   => 'pc-hardware-architecture',
            'module_title' => 'Core PC Hardware Architecture',
            'followups' => ['Why is an NVMe SSD faster than SATA?', 'Can I use an SSD and HDD together?', 'How does storage differ from RAM?']
        ],
        'ipos' => [
            'keywords' => ['ipos', 'information processing cycle', 'input processing storage output', 'computer fundamentals'],
            'topic'    => 'Computer Fundamentals',
            'response' => "The **Information Processing Cycle (IPOS)** describes the four fundamental steps every computer performs:\n1. **Input**: Entering raw data via keyboard, mouse, or sensors.\n2. **Processing**: Calculating and organizing data using the CPU.\n3. **Storage**: Saving files temporarily (RAM) or permanently (SSD/HDD).\n4. **Output**: Presenting meaningful information to users via monitor, audio, or print.",
            'module'   => 'computer-fundamentals-ipos-cycle',
            'module_title' => 'Introduction to Computer Systems & The IPOS Cycle',
            'followups' => ['What is the difference between data and information?', 'Give examples of input and output devices.', 'How does a scanner work in IPOS?']
        ],
        'os' => [
            'keywords' => ['operating system', 'what is os', 'windows', 'linux', 'kernel', 'cli', 'gui'],
            'topic'    => 'Operating Systems',
            'response' => "An **Operating System (OS)** is system software that manages physical computer hardware and provides common services for applications. The **Kernel** resides in privileged supervisor memory, managing processor scheduling, memory allocation, and peripheral communication.",
            'module'   => 'operating-systems-structure',
            'module_title' => 'Operating Systems: Structure, Functions & Architecture',
            'followups' => ['What is the difference between CLI and GUI?', 'Why is Linux popular in web servers?', 'What is virtual memory?']
        ],
        'dns' => [
            'keywords' => ['dns', 'domain name system', 'how internet works', 'ip address', 'packets'],
            'topic'    => 'Internet Literacy',
            'response' => "The **Domain Name System (DNS)** functions as the address directory of the internet. Because computers communicate across networks using numerical IP addresses (such as `142.250.190.46`), DNS servers translate human-friendly domain names (like `google.com`) into computer-routable IP addresses.",
            'module'   => 'internet-architecture-protocols',
            'module_title' => 'Internet Architecture: Protocols, Packets & Web Navigation',
            'followups' => ['What is the difference between HTTP and HTTPS?', 'What is a packet in TCP/IP?', 'What is an IP address?']
        ],
        'phishing' => [
            'keywords' => ['phishing', 'cybersecurity', 'scam', 'passwords', 'digital footprint', 'privacy'],
            'topic'    => 'Digital Citizenship',
            'response' => "**Phishing** is a deceptive social engineering attack where malicious actors impersonate trusted organizations (like schools, banks, or online services) to steal credentials or private information. Always check the sender's actual email address, inspect URLs before typing passwords, and look for manufactured urgency.",
            'module'   => 'digital-citizenship-cyber-ethics',
            'module_title' => 'Digital Citizenship, Cyber Ethics & Online Privacy',
            'followups' => ['How do I create a strong passphrase?', 'What is Two-Factor Authentication (2FA)?', 'What is a digital footprint?']
        ],
        'troubleshooting' => [
            'keywords' => ['troubleshoot', 'post', 'no display', 'blue screen', 'bsod', 'overheating', 'pc wont turn on'],
            'topic'    => 'Basic Troubleshooting',
            'response' => "When troubleshooting a PC that won't turn on or display video:\n1. **Check Physical Connections**: Confirm power cable, wall outlet switch, and PSU I/O switch.\n2. **Inspect Motherboard Debug LEDs**: Look for CPU, DRAM, VGA, or BOOT indicator lights.\n3. **Reseat RAM**: Remove memory sticks and firmly press them into slots A2 and B2 until latches click.\n4. **Verify Monitor Input**: Ensure display cable is plugged into the discrete GPU, not the motherboard rear I/O.",
            'module'   => 'computer-troubleshooting-methodologies',
            'module_title' => 'Computer Troubleshooting & Diagnostic Methodologies',
            'followups' => ['What does a POST beep code mean?', 'What causes a PC to overheat?', 'What should I do during a Blue Screen of Death?']
        ],
        'programming' => [
            'keywords' => ['programming', 'algorithm', 'loop', 'variable', 'flowchart', 'if else', 'coding'],
            'topic'    => 'Introduction to Programming',
            'response' => "An **Algorithm** is an unambiguous, step-by-step procedure designed to solve a problem or accomplish a task. In programming, all software is built from three core control structures:\n1. **Sequence**: Instructions run one after another.\n2. **Selection (If-Else)**: Decisions based on conditions.\n3. **Iteration (Loops)**: Repeating actions until a target condition is met.",
            'module'   => 'intro-programming-logic-algorithms',
            'module_title' => 'Introduction to Programming Logic & Algorithms',
            'followups' => ['What is a variable?', 'What are the main shapes in a flowchart?', 'What is pseudocode?']
        ],
        'shortcuts' => [
            'keywords' => ['shortcuts', 'keyboard shortcuts', 'ctrl c', 'ctrl v', 'spreadsheet', 'productivity'],
            'topic'    => 'Digital Productivity',
            'response' => "Keyboard shortcuts boost digital productivity tremendously:\n- `Ctrl + C` / `Ctrl + V`: Copy and Paste\n- `Ctrl + Z` / `Ctrl + Y`: Undo and Redo\n- `Ctrl + S`: Save current document\n- `Alt + Tab`: Quickly toggle between active windows\n- `Win + Shift + S`: Capture rectangular screen snips on Windows.",
            'module'   => 'digital-productivity-mastery',
            'module_title' => 'Digital Productivity: Spreadsheets, Documents & Efficiency',
            'followups' => ['How do absolute cell references work in spreadsheets?', 'What is the SUM function?', 'How do I organize computer files effectively?']
        ]
    ];

    /**
     * Process student query and return response
     */
    public static function ask(string $query): array
    {
        $normalized = mb_strtolower(trim($query));
        // Strip punctuation
        $clean = preg_replace('/[^\p{L}\p{N}\s]/u', ' ', $normalized);
        $clean = preg_replace('/\s+/', ' ', $clean);

        if (mb_strlen($clean) < 2) {
            return [
                'success' => true,
                'response' => "Hello! I am the **EnriKlassroom Learning Assistant**. Please ask any question about Computer Fundamentals, PC Hardware, Operating Systems, Networking, or Programming logic!",
                'topic' => 'General',
                'module_slug' => null,
                'module_title' => null,
                'followups' => ['What is RAM?', 'How does the IPOS cycle work?', 'How do I build a PC in the simulation?']
            ];
        }

        // Direct keyword matching with scoring
        $bestMatch = null;
        $highestScore = 0;

        foreach (self::$knowledgeBase as $key => $entry) {
            $score = 0;
            foreach ($entry['keywords'] as $keyword) {
                if (str_contains($clean, $keyword)) {
                    // Exact phrase match receives higher score
                    $score += mb_strlen($keyword) * 2;
                } else {
                    // Check individual keyword terms
                    $terms = explode(' ', $keyword);
                    $matchedTerms = 0;
                    foreach ($terms as $term) {
                        if (mb_strlen($term) > 2 && str_contains($clean, $term)) {
                            $matchedTerms++;
                        }
                    }
                    if ($matchedTerms === count($terms)) {
                        $score += mb_strlen($keyword);
                    }
                }
            }

            if ($score > $highestScore) {
                $highestScore = $score;
                $bestMatch = $entry;
            }
        }

        if ($bestMatch && $highestScore > 0) {
            return [
                'success'      => true,
                'response'     => $bestMatch['response'],
                'topic'        => $bestMatch['topic'],
                'module_slug'  => $bestMatch['module'],
                'module_title' => $bestMatch['module_title'],
                'followups'    => $bestMatch['followups']
            ];
        }

        // Fallback response for unmapped topics
        return [
            'success'      => true,
            'response'     => "I don't have a specific answer for that question yet. As a rule-based educational assistant for Senior High School ICT, I can explain topics like **Computer Hardware** (CPU, RAM, Motherboard, GPU), **The IPOS Cycle**, **Operating Systems**, **Networking & DNS**, **Cybersecurity & Phishing**, **Troubleshooting POST codes**, or **Programming Logic**.",
            'topic'        => 'Assistance',
            'module_slug'  => 'pc-hardware-architecture',
            'module_title' => 'Core PC Hardware Architecture',
            'followups'    => [
                'What is the difference between RAM and storage?',
                'How do I troubleshoot a PC that will not turn on?',
                'What is an algorithm in programming?'
            ]
        ];
    }
}

