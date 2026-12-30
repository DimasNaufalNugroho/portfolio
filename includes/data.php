<?php

$PROJECTS = [
    [
        'id'            => 'VulnTrack',
        'category'      => 'cybersecurity',
        'categoryLabel' => 'Web Development / Cybersecurity',
        'title'         => 'VulnTrack — Web Application Vulnerability Management Platform',
        'desc'          => 'VulnTrack is a web-based vulnerability management application that helps penetration testers and security teams record, assess, track and report findings from web application and API security testing. Users can manage testing targets, document vulnerabilities with evidence, impact and recommendations, classify them by the OWASP Top 10 2021, and rate their severity using CVSS v3.1. A dashboard gives a visual overview of the security posture, and test results can be compiled into reports and exported to PDF.',
        'tech'          => ['PHP Native', 'OWASP Top 10 2021', 'CVSSv3.1', 'PDF Generator', 'Session Management'],
        'challenge'     => 'Findings are often scattered across spreadsheets, documents and personal notes, making them hard to track.Severity ratings can be inconsistent without a standard. The remediation status of each vulnerability is difficult to monitor. Priorities become unclear as the number of findings grows. Writing reports manually takes time and risks leaving findings out.Vulnerability data is sensitive, so access to it must be protected.',
        'solution'      => 'VulnTrack was built to bring the vulnerability management workflow into a single platform, from registering targets and recording findings to assessing risk, tracking remediation and reporting. The OWASP and CVSS standards make classification and prioritization more consistent. The dashboard simplifies monitoring, while PDF export speeds up sharing results with stakeholders.',
        'features'      => [
            'Dashboard with statistics, severity charts, monthly trends, OWASP categories and recent activity',
            'Target Management (production, staging, development)',
            'Vulnerability Management & Tracking Status',
            'CVSS v3.1 Calculator with automatic severity rating',
            'OWASP Top 10 2021 Classification',
            'Security Reports (Penetration Test, Vulnerability Assessment, Retest)',
            'Account Security: secure login, login attempt limiting, CSRF protection and session timeout',
            'PDF Report Export',
        ],
        'demoUrl'       => 'https://vulntrackporto.vercel.app/.',
        'githubUrl'     => 'https://github.com/DimasNaufalNugroho/VulnTrack.git',
        'colorClass'    => 'image',
        'image'         => 'assets/image/project/vulntrack.png',
        'icon'          => 'shield',
    ],
        [
        'id'            => 'API Playground',
        'category'      => 'web',
        'categoryLabel' => 'Web Development',
        'title'         => 'API Playground — API Testing Platform',
        'desc'          => 'API Playground is a web application for testing and debugging REST APIs directly in the browser, with no additional software to install. Users can build HTTP requests, configure query parameters, headers, authorization and request bodies, then analyze responses with their status codes, response times, data sizes and structured JSON views. It also provides collections, request history, environment variables and various developer tools. On the backend, it includes a sample API for practice and a CORS proxy with protection against SSRF attacks.',
        'tech'          => ['TypeScript', 'Tailwind CSS 4', 'React 19', 'REST API', 'JSON', 'IndexedDB', 'JWT', 'Bearer Token', 'API Key', 'Base64', 'URL Encoding'],
        'challenge'     => 'API testing tools often require installation, and some require an account, which makes quick testing less convenient. Browser-based API testing is often blocked by CORS policies. Long, deeply nested JSON responses are hard to read without proper formatting. Retyping URLs, tokens and settings for every request is time-consuming and error-prone. Credentials such as tokens and passwords can leak if stored or exported carelessly. Developers have to switch between websites to format JSON, decode JWTs or generate UUIDs. Beginners often struggle to find APIs that are safe to practice with.',
        'solution'      => 'API Playground was built to provide a lightweight API testing workspace that is ready to use in the browser. The CORS proxy helps users reach allowed APIs that the browser would otherwise block, while collections, history and environment variables reduce repetitive work. User data is stored locally in the browser, and saving credentials is optional. Built-in developer tools and sample APIs bring learning, testing and debugging together in one place.',
        'features'      => [
            'HTTP Request Builder (GET, POST, PUT, PATCH, DELETE)',
            'Authorization Manager (Bearer Token, Basic Auth, API Key)',
            'Request Body (JSON, text, URL-encoded form)',
            'Response Viewer (Pretty/JSON tree, Raw, Preview, Headers)',
            'Collections with JSON import and export',
            'Developer Tools: JSON Formatter, UUID Generator, Base64, URL Encode/Decode, JWT Decoder, JSON to Table, Timestamp Converter',
            'CORS Proxy with host allowlist and SSRF protection',
            'dark/light/system theme, timeout, response size limit',
        ],
        'demoUrl'       => '',
        'githubUrl'     => 'https://github.com/DimasNaufalNugroho/apiplayground.git',
        'colorClass'    => 'image',
        'image'         => 'assets/image/project/apiplayground.png',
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