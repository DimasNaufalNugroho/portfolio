<?php
/**
 * data.php — All editable content data.
 * This is the single source of truth for projects, certificates, skills,
 * experience, and education. Edit these arrays to update site content
 * WITHOUT touching any markup.
 *
 * NOTE: Items wrapped in 【…】 are placeholders — replace with real data.
 */

$PROJECTS = [
    [
        'id'            => 'ptes-analysis',
        'category'      => 'cybersecurity',
        'categoryLabel' => 'Cybersecurity',
        'title'         => 'Website Security Analysis Using PTES',
        'desc'          => 'A structured website security assessment performed following the Penetration Testing Execution Standard (PTES), covering information gathering, threat modeling, vulnerability analysis, exploitation, and reporting.',
        'tech'          => ['Kali Linux', 'OWASP ZAP', 'CVSS', 'PTES', 'Web Security Tools'],
        'challenge'     => 'Mapping a broad attack surface into a reproducible, methodology-driven workflow while avoiding noise from false positives.',
        'solution'      => 'Adopted PTES as the end-to-end backbone, combined with OWASP ZAP active scans and manual validation, then prioritized findings with CVSS scores.',
        'features'      => [
            'Information gathering & reconnaissance',
            'Threat modeling of the target',
            'Vulnerability analysis & validation',
            'Controlled exploitation',
            'Executive + technical report',
        ],
        'demoUrl'   => '#',
        'githubUrl' => '#',
        'colorClass'=> 'c1',
        'icon'      => 'shield',
    ],
    [
        'id'            => 'greenpath',
        'category'      => 'iot',
        'categoryLabel' => 'Internet of Things',
        'title'         => 'GreenPath — Line Follower Plant Watering Robot',
        'desc'          => 'A line-following robot that automates plant watering by integrating an ESP32, Arduino UNO, RFID authentication, an ultrasonic sensor for obstacle detection, and a Flutter mobile app over Bluetooth.',
        'tech'          => ['ESP32', 'Arduino UNO', 'RFID', 'Ultrasonic Sensor', 'Flutter', 'Bluetooth'],
        'challenge'     => 'Coordinating multiple microcontrollers and sensors in real time while keeping the mobile app responsive over a low-bandwidth Bluetooth link.',
        'solution'      => 'Split responsibilities between ESP32 (connectivity/app protocol) and Arduino UNO (motor/sensor control), with RFID gating operation and ultrasonic sensors ensuring safe navigation.',
        'features'      => [
            'Autonomous line-following navigation',
            'RFID-based activation',
            'Automated plant watering',
            'Obstacle avoidance via ultrasonic',
            'Flutter dashboard & control',
        ],
        'demoUrl'   => '#',
        'githubUrl' => '#',
        'colorClass'=> 'c2',
        'icon'      => 'bot',
    ],
    [
        'id'            => 'mikrotik-config',
        'category'      => 'networking',
        'categoryLabel' => 'Networking',
        'title'         => 'MikroTik Network Configuration',
        'desc'          => 'Design, implementation, and configuration of a MikroTik-based network covering routing, firewall policies, VLAN segmentation, DHCP, and dynamic routing with OSPF.',
        'tech'          => ['MikroTik RouterOS', 'Winbox', 'OSPF', 'VLAN', 'Firewall'],
        'challenge'     => 'Building a segmented, secure, and resilient network on a single router without compromising performance or manageability.',
        'solution'      => 'Segmented the network with VLANs, hardened the perimeter with layered firewall rules, and used OSPF for dynamic, self-healing route advertisement.',
        'features'      => [
            'VLAN segmentation',
            'Firewall rule hardening',
            'Centralized DHCP',
            'Dynamic routing (OSPF)',
            'Documented topology & SOPs',
        ],
        'demoUrl'   => '#',
        'githubUrl' => '#',
        'colorClass'=> 'c3',
        'icon'      => 'network',
    ],
    [
        'id'            => 'cybersafe',
        'category'      => 'web',
        'categoryLabel' => 'Web Development / Cybersecurity Education',
        'title'         => 'CyberSafe.id',
        'desc'          => 'A concept platform for cybersecurity education delivering learning materials, quizzes, phishing simulations, progress tracking, and digital certificates for learners.',
        'tech'          => ['HTML', 'CSS', 'JavaScript', 'Backend (TBD)'],
        'challenge'     => 'Making security education engaging and measurable while simulating realistic phishing scenarios safely.',
        'solution'      => 'Designed a modular learning path with interactive quizzes, a safe in-platform phishing simulation, and a progress dashboard tied to digital certificates.',
        'features'      => [
            'Structured learning materials',
            'Interactive quizzes',
            'Safe phishing simulation',
            'Progress tracking',
            'Digital certificates',
        ],
        'demoUrl'   => '#',
        'githubUrl' => '#',
        'colorClass'=> 'c4',
        'icon'      => 'code',
    ],
];

$CERTS = [
    ['id' => 'cert1', 'name' => 'Web Penetration Testing Fundamentals', 'issuer' => 'Online Security Platform',     'year' => '2025', 'category' => 'Cybersecurity', 'credentialId' => 'WPT-2025-XXXX', 'credentialUrl' => '#', 'colorClass' => 'c1', 'icon' => 'award'],
    ['id' => 'cert2', 'name' => 'MikroTik Network Configuration',        'issuer' => 'MikroTik Training Center',         'year' => '2025', 'category' => 'Networking',   'credentialId' => 'MTCNA-2025-XXXX','credentialUrl' => '#', 'colorClass' => 'c2', 'icon' => 'award'],
    ['id' => 'cert3', 'name' => 'Web Development Bootcamp',              'issuer' => 'Programming Course Provider',      'year' => '2024', 'category' => 'Development',  'credentialId' => 'WB-2024-XXXX',  'credentialUrl' => '#', 'colorClass' => 'c3', 'icon' => 'award'],
    ['id' => 'cert4', 'name' => 'OWASP Top 10 Security Essentials',      'issuer' => 'Security Education Platform',      'year' => '2024', 'category' => 'Cybersecurity', 'credentialId' => 'OWASP-2024-XXXX','credentialUrl' => '#', 'colorClass' => 'c4', 'icon' => 'award'],
    ['id' => 'cert5', 'name' => 'IoT & Embedded Systems',                'issuer' => 'Academic / Training',               'year' => '2024', 'category' => 'IoT',          'credentialId' => 'IOT-2024-XXXX',  'credentialUrl' => '#', 'colorClass' => 'c2', 'icon' => 'award'],
    ['id' => 'cert6', 'name' => '【Additional certificate — to be added】', 'issuer' => '【Issuer】',                        'year' => '—',    'category' => 'Other',        'credentialId' => '—',              'credentialUrl' => '#', 'colorClass' => 'c1', 'icon' => 'award'],
];

/**
 * Skill categories. Each item: [name, level 0-100].
 * Levels are editable estimates — adjust to reflect true proficiency.
 */
$SKILLS = [
    'c1' => ['titleKey' => 'skills.cat1', 'subKey' => 'skills.cat1sub', 'icon' => 'shield', 'items' => [
        ['Web Penetration Testing', 80], ['Vulnerability Assessment', 78], ['OWASP Top 10', 82],
        ['Threat Modeling', 70], ['OWASP ZAP', 75],
    ]],
    'c2' => ['titleKey' => 'skills.cat2', 'subKey' => 'skills.cat2sub', 'icon' => 'network', 'items' => [
        ['MikroTik Configuration', 85], ['Firewall', 80], ['Routing & VLAN', 78],
        ['DHCP & OSPF', 72], ['Network Troubleshooting', 76],
    ]],
    'c3' => ['titleKey' => 'skills.cat3', 'subKey' => 'skills.cat3sub', 'icon' => 'code', 'items' => [
        ['HTML & CSS', 88], ['JavaScript', 80], ['PHP & MySQL', 78],
        ['Python', 75], ['Java & REST API', 70],
    ]],
    'c4' => ['titleKey' => 'skills.cat4', 'subKey' => 'skills.cat4sub', 'icon' => 'tools', 'items' => [
        ['Kali Linux', 82], ['Git & GitHub', 84], ['Visual Studio Code', 90],
        ['Postman & Figma', 74], ['Microsoft Office', 86],
    ]],
];

/**
 * Experience timeline. Replace 【…】 placeholders with real data.
 */
$EXPERIENCE = [
    [
        'period' => '【Period — to be filled】',
        'role'   => 'Network & Infrastructure Intern',
        'org'    => '【Company / Organization — to be filled】',
        'bullets'=> [
            'Configured and maintained MikroTik routers including firewall rules, VLAN segmentation, and DHCP pools.',
            'Implemented dynamic routing with OSPF and performed network troubleshooting for connectivity issues.',
            'Documented network topology and standard operating procedures for the IT team.',
        ],
        'tags' => ['MikroTik', 'Winbox', 'OSPF', 'VLAN', 'Firewall'],
    ],
    [
        'period' => '【Period — to be filled】',
        'role'   => 'Cybersecurity Project Contributor',
        'org'    => 'Independent / Academic Project',
        'bullets'=> [
            'Conducted website security analysis following the PTES methodology from information gathering through reporting.',
            'Identified and documented vulnerabilities mapped to the OWASP Top 10 with CVSS scoring.',
            'Produced actionable remediation recommendations for stakeholders and developers.',
        ],
        'tags' => ['Kali Linux', 'OWASP ZAP', 'PTES', 'CVSS'],
    ],
    [
        'period' => '【Period — to be filled】',
        'role'   => 'IoT Project Developer',
        'org'    => 'Academic Team Project — GreenPath',
        'bullets'=> [
            'Developed a line-following plant-watering robot integrating ESP32, Arduino UNO, and RFID.',
            'Built a Flutter mobile app communicating with the robot over Bluetooth.',
            'Designed the sensor integration logic for ultrasonic obstacle detection and automated watering.',
        ],
        'tags' => ['ESP32', 'Arduino', 'Flutter', 'RFID'],
    ],
];

/**
 * Education cards. First entry is the formal institution (placeholder).
 */
$EDUCATION = [
    [
        'period' => '【Start — End year】',
        'name'   => '【Institution Name】',
        'major'  => 'Informatics / Computer Engineering',
        'desc'   => 'Formal education focused on software development, computer systems, networking, and information security fundamentals, with hands-on coursework in programming and system analysis.',
        'icon'   => 'grad',
    ],
    [
        'period' => null, // uses t('edu.item2.period')
        'name'   => null, // uses t('edu.item2.name')
        'major'  => null, // uses t('edu.item2.major')
        'desc'   => null, // uses t('edu.item2.desc')
        'icon'   => 'book',
    ],
];