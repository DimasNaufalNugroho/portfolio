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
        'id'            => 'VulnTrack',
        'category'      => 'cybersecurity',
        'categoryLabel' => 'Web Development / Cybersecurity',
        'title'         => 'Web Application Vulnerability Management Platform',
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
        'demoUrl'       => 'https://vulntrackporto.vercel.app/.',
        'githubUrl'     => 'https://github.com/DimasNaufalNugroho/VulnTrack.git',
        'colorClass'    => 'image',
        'image'         => 'assets/image/project/vulntrack.png',
        'icon'          => 'shield',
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
    ['id' => 'cert1', 
            'name' => 'Cisco Networking Academy',        
            'issuer' => 'Netacad',         
            'year' => '2024', 'category' => 'Networking',   
            'credentialId' => '8052f57d-797f-41fc-a030-60d9e1cfea81',
            'credentialUrl' => 'https://www.netacad.com/certificates/?issuanceId=8052f57d-797f-41fc-a030-60d9e1cfea81', 
            'colorClass' => 'c2', 
            'image' => 'image/certificate/CCNA.jpg',
            'icon' => 'award'],
    ['id' => 'cert2', 
            'name' => 'Certificate in Networking Security Associate ',        
            'issuer' => 'CertNexus',         
            'year' => '2026', 'category' => 'Cybersecurity',   
            'credentialId' => '198581890',
            'credentialUrl' => 'https://certifications.certnexus.com/4d816ab4-e805-409f-8440-81bd87c11b0e#acc.0bDZK4vk', 
            'colorClass' => 'c2', 
            'image' => 'image/certificate/CNSA.jpg',
            'icon' => 'award'],
    ['id' => 'cert3', 
            'name' => 'Blue Team Fundamentals',  
            'issuer' => 'CyberWarfareLabs',     
            'year' => '2026', 
            'category' => 'Cybersecurity', 
            'credentialId' => 'BTF-6b1b9b3c2addb03ed56ec76f', 
            'credentialUrl' => 'https://labs.cyberwarfare.live/credential/achievement/6b1b9b3c2addb03ed56ec76f', 
            'colorClass' => 'c1', 
            'image' => 'image/certificate/BTF.jpg',
            'icon' => 'award'],
    ['id' => 'cert4', 
            'name' => 'Cyber Security Analyst',        
            'issuer' => 'CyberWarfareLabs',         
            'year' => '2026', 'category' => 'Cybersecurity',   
            'credentialId' => 'C3SA-6b1ba48c2addb03ed56ecf37',
            'credentialUrl' => 'https://labs.cyberwarfare.live/credential/achievement/6b1ba48c2addb03ed56ecf37', 
            'colorClass' => 'c2', 
            'image' => 'image/certificate/C3SA.jpg',
            'icon' => 'award'],
    ['id' => 'cert5', 
            'name' => 'Project Integration Methodology of Excellence',        
            'issuer' => 'CertNexus',         
            'year' => '2026', 'category' => 'Project Integration',   
            'credentialId' => '198581931',
            'credentialUrl' => 'https://certifications.certnexus.com/a65dd9ff-3dc4-4c74-81d2-2f970e2e40f0#acc.1ILtT3F7', 
            'colorClass' => 'c2', 
            'image' => 'image/certificate/PRIME.jpg',
            'icon' => 'award'],
];

/**
 * Experience timeline. Replace 【…】 placeholders with real data.
 */
$EXPERIENCE = [
    [
        'period' => '【August - October 2025】',
        'role'   => 'Network & Infrastructure Intern',
        'org'    => '【Institut Seni Budaya Indonesia Bandung】',
        'bullets'=> [
            'Configured and maintained MikroTik routers including firewall rules, VLAN segmentation, and DHCP pools.',
            'Implemented dynamic routing with OSPF and performed network troubleshooting for connectivity issues.',
            'Documented network topology and standard operating procedures for the IT team.',
        ],
        'tags' => ['MikroTik', 'Winbox', 'OSPF', 'VLAN', 'Firewall'],
    ],
    
];

/**
 * Education cards. First entry is the formal institution (placeholder).
 */
$EDUCATION = [
    [
        'period' => '【2020 — 2022】',
        'name'   => '【SMK TI Pembangunan】',
        'major'  => 'software Engineering',
        'desc'   => 'Vocational education with a primary focus on web application development and database management. It also establishes a strong foundation in programming logic, object-oriented programming (OOP), UI/UX design, and software project management through various practical projects aligned with industry standards.',
        'icon'   => 'grad',
    ],
    [
        'period' => '【2022 — 2026】',  // uses t('edu.item2.period')
        'name'   => '【Universitas Teknologi Bandung】', // uses t('edu.item2.name')
        'major'  => 'informatics engineering', // uses t('edu.item2.major')
        'desc'   => 'An education focused on the analysis, design, and development of information technology solutions, incorporating fundamentals such as algorithms, data structures, and software programming to design and build applications or web-based systems that are functional, efficient, and aligned with industry requirements.', // uses t('edu.item2.desc')
        'icon'   => 'grad',
    ],
];