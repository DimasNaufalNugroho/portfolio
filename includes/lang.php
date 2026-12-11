<?php
/**
 * lang.php — Bilingual translations (English default, Bahasa Indonesia).
 * Switch language with ?lang=id or ?lang=en (stored in a cookie via init.php).
 * Add new keys here and use t('key') in templates.
 */

$LANG = [

'en' => [
    // Nav
    'nav.home' => 'Home', 'nav.about' => 'About', 'nav.skills' => 'Skills',
    'nav.projects' => 'Projects', 'nav.experience' => 'Experience',
    'nav.education' => 'Education', 'nav.certificates' => 'Certificates',
    'nav.contact' => 'Contact', 'nav.cv' => 'Download CV',

    // Hero
    'hero.greeting' => "Hello, I'm",
    'hero.desc' => 'A passionate Cybersecurity Enthusiast and Junior Web Developer focused on web application security, penetration testing, networking, and building technology that solves real problems.',
    'hero.explore' => 'Explore My Work', 'hero.cv' => 'Download CV', 'hero.scroll' => 'Scroll',
    'hero.cta.title' => 'Want to see more?', 'hero.cta.desc' => 'Browse my projects, skills, and experience across cybersecurity, networking, and development.',

    // About
    'about.tag' => '01 — About', 'about.title' => 'About Me',
    'about.subtitle' => 'A brief introduction to who I am and what drives my passion for technology.',
    'about.heading' => 'Turning curiosity into secure, functional technology.',
    'about.p1' => "I'm Dimas Naufal Nugroho, an IT enthusiast with a strong focus on cybersecurity and web development. My journey began with a deep curiosity about how systems work — and more importantly, how they can be broken and secured. That curiosity grew into hands-on practice in penetration testing, network configuration, and software development.",
    'about.p2' => 'I actively explore web application security using industry methodologies such as PTES and the OWASP Top 10, configure production-grade networks with MikroTik, and build applications across the stack. I believe great security engineers must also understand how to build — and great developers must understand how attackers think.',
    'about.p3' => 'My goal is to grow into a well-rounded security professional who can design, build, and defend modern applications, while contributing to a safer digital ecosystem through continuous learning and responsible practice.',
    'about.stats.projects' => 'Projects', 'about.stats.skills' => 'Skill Areas', 'about.stats.years' => 'Years Learning',
    'about.info.education' => 'Education', 'about.info.educationVal' => 'Informatics / Computer Systems',
    'about.info.location' => 'Location', 'about.info.locationVal' => 'Indonesia',
    'about.info.interest' => 'Main Interest', 'about.info.interestVal' => 'Web Security & Pentesting',
    'about.info.focus' => 'Career Focus', 'about.info.focusVal' => 'Security Engineer',

    // Skills
    'skills.tag' => '02 — Skills', 'skills.title' => 'Skills & Expertise',
    'skills.subtitle' => 'A snapshot of the technologies and methodologies I work with across security, networking, and development.',
    'skills.cat1' => 'Cybersecurity', 'skills.cat1sub' => 'Offensive & defensive security',
    'skills.cat2' => 'Networking', 'skills.cat2sub' => 'MikroTik & infrastructure',
    'skills.cat3' => 'Development', 'skills.cat3sub' => 'Full-stack & APIs',
    'skills.cat4' => 'Tools & Technologies', 'skills.cat4sub' => 'Daily workflow essentials',

    // Projects
    'projects.tag' => '03 — Projects', 'projects.title' => 'Featured Projects',
    'projects.subtitle' => 'A selection of work spanning cybersecurity, IoT, networking, and web development.',
    'projects.filter.all' => 'All', 'projects.filter.cybersecurity' => 'Cybersecurity',
    'projects.filter.iot' => 'IoT', 'projects.filter.networking' => 'Networking', 'projects.filter.web' => 'Web Dev',
    'projects.viewDetails' => 'View Details', 'projects.github' => 'GitHub', 'projects.liveDemo' => 'Live Demo',
    'projects.noResults' => 'No projects in this category yet.',
    'projects.back' => '← Back to Projects',
    'project.challenge' => 'Challenge', 'project.solution' => 'Solution',
    'project.features' => 'Key Features', 'project.tech' => 'Technologies',

    // Experience
    'exp.tag' => '04 — Experience', 'exp.title' => 'Experience & Involvement',
    'exp.subtitle' => 'Professional, organizational, and project-based experiences that shaped my growth.',

    // Education
    'edu.tag' => '05 — Education', 'edu.title' => 'Education',
    'edu.subtitle' => 'Academic background and relevant learning experiences.',
    'edu.item2.period' => 'Ongoing', 'edu.item2.name' => 'Self-Directed Learning',
    'edu.item2.major' => 'Cybersecurity & Web Development',
    'edu.item2.desc' => 'Continuous learning through online platforms, hands-on labs, and practical projects in penetration testing, network security, and modern web development tools and frameworks.',

    // Certificates
    'cert.tag' => '06 — Certificates', 'cert.title' => 'Certifications & Achievements',
    'cert.subtitle' => 'Verified credentials and accomplishments. Click any card to preview details.',
    'cert.issuer' => 'Issuer', 'cert.year' => 'Year Issued', 'cert.id' => 'Credential ID',
    'cert.category' => 'Category', 'cert.viewCert' => 'View Credential', 'cert.verify' => 'Verify Credential',

    // Contact
    'contact.tag' => '07 — Contact', 'contact.title' => 'Get In Touch',
    'contact.subtitle' => "Have a project, an opportunity, or just want to connect? I'd love to hear from you.",
    'contact.info.title' => "Let's talk security & technology.",
    'contact.info.desc' => "Whether it's a security assessment, a web project, or a collaboration, feel free to reach out through the form or the channels below.",
    'contact.info.location' => 'Location',
    'contact.form.name' => 'Name', 'contact.form.email' => 'Email', 'contact.form.subject' => 'Subject', 'contact.form.message' => 'Message',
    'contact.form.send' => 'Send Message',
    'contact.form.nameErr' => 'Please enter your name (min 2 characters).',
    'contact.form.emailErr' => 'Please enter a valid email address.',
    'contact.form.subjectErr' => 'Please enter a subject (min 3 characters).',
    'contact.form.messageErr' => 'Please enter a message (min 10 characters).',
    'contact.form.success' => "Message sent successfully! I'll get back to you soon.",
    'contact.form.error' => 'Could not send the message. Please try emailing me directly.',
    'contact.form.spam' => 'Your submission was flagged as spam and ignored.',

    // Footer
    'footer.desc' => 'Cybersecurity Enthusiast & Junior Web Developer focused on building and securing modern applications. Open to opportunities and collaboration.',
    'footer.nav' => 'Navigation', 'footer.connect' => 'Connect',
    'footer.rights' => 'All rights reserved.', 'footer.built' => 'Designed & built with care.',

    // Toast / misc
    'toast.theme.light' => 'Light mode enabled', 'toast.theme.dark' => 'Dark mode enabled',
    'toast.lang' => 'Language switched', 'toast.demo' => 'Live demo link will be configured when the project is deployed.',
    'notfound.title' => 'Page Not Found', 'notfound.desc' => "The page you're looking for doesn't exist or has been moved.",
    'notfound.home' => 'Back to Home',
],

'id' => [
    'nav.home' => 'Beranda', 'nav.about' => 'Tentang', 'nav.skills' => 'Keahlian',
    'nav.projects' => 'Proyek', 'nav.experience' => 'Pengalaman',
    'nav.education' => 'Pendidikan', 'nav.certificates' => 'Sertifikat',
    'nav.contact' => 'Kontak', 'nav.cv' => 'Unduh CV',

    'hero.greeting' => 'Halo, saya',
    'hero.desc' => 'Seorang Cybersecurity Enthusiast dan Junior Web Developer yang berfokus pada keamanan aplikasi web, penetration testing, jaringan, serta membangun teknologi yang menyelesaikan masalah nyata.',
    'hero.explore' => 'Lihat Proyek Saya', 'hero.cv' => 'Unduh CV', 'hero.scroll' => 'Gulir',
    'hero.cta.title' => 'Ingin melihat lebih?', 'hero.cta.desc' => 'Jelajahi proyek, keahlian, dan pengalaman saya di bidang cybersecurity, jaringan, dan pengembangan.',

    'about.tag' => '01 — Tentang', 'about.title' => 'Tentang Saya',
    'about.subtitle' => 'Pengenalan singkat tentang siapa saya dan apa yang mendorong passion saya terhadap teknologi.',
    'about.heading' => 'Mengubah rasa ingin tahu menjadi teknologi yang aman dan fungsional.',
    'about.p1' => 'Saya Dimas Naufal Nugroho, seorang IT enthusiast dengan fokus kuat pada cybersecurity dan web development. Perjalanan saya dimulai dari rasa ingin tahu yang mendalam tentang cara kerja sistem — dan yang lebih penting, bagaimana sistem bisa dibobol dan diamankan. Rasa ingin tahu itu tumbuh menjadi praktik langsung di penetration testing, konfigurasi jaringan, dan pengembangan perangkat lunak.',
    'about.p2' => 'Saya aktif mengeksplorasi keamanan aplikasi web menggunakan metodologi industri seperti PTES dan OWASP Top 10, mengonfigurasi jaringan tingkat produksi dengan MikroTik, serta membangun aplikasi lintas stack. Saya percaya engineer keamanan yang hebat juga harus memahami cara membangun — dan developer yang hebat harus memahami cara berpikir penyerang.',
    'about.p3' => 'Tujuan saya adalah tumbuh menjadi profesional keamanan yang mumpuni dan mampu merancang, membangun, serta mempertahankan aplikasi modern, sekaligus berkontribusi pada ekosistem digital yang lebih aman melalui pembelajaran berkelanjutan dan praktik yang bertanggung jawab.',
    'about.stats.projects' => 'Proyek', 'about.stats.skills' => 'Bidang Keahlian', 'about.stats.years' => 'Tahun Belajar',
    'about.info.education' => 'Pendidikan', 'about.info.educationVal' => 'Informatika / Sistem Komputer',
    'about.info.location' => 'Lokasi', 'about.info.locationVal' => 'Indonesia',
    'about.info.interest' => 'Minat Utama', 'about.info.interestVal' => 'Keamanan Web & Pentesting',
    'about.info.focus' => 'Fokus Karier', 'about.info.focusVal' => 'Security Engineer',

    'skills.tag' => '02 — Keahlian', 'skills.title' => 'Keahlian & Keterampilan',
    'skills.subtitle' => 'Ringkasan teknologi dan metodologi yang saya gunakan di bidang keamanan, jaringan, dan pengembangan.',
    'skills.cat1' => 'Cybersecurity', 'skills.cat1sub' => 'Keamanan ofensif & defensif',
    'skills.cat2' => 'Networking', 'skills.cat2sub' => 'MikroTik & infrastruktur',
    'skills.cat3' => 'Development', 'skills.cat3sub' => 'Full-stack & API',
    'skills.cat4' => 'Tools & Teknologi', 'skills.cat4sub' => 'Perangkat kerja harian',

    'projects.tag' => '03 — Proyek', 'projects.title' => 'Proyek Unggulan',
    'projects.subtitle' => 'Sejumlah karya di bidang cybersecurity, IoT, jaringan, dan pengembangan web.',
    'projects.filter.all' => 'Semua', 'projects.filter.cybersecurity' => 'Cybersecurity',
    'projects.filter.iot' => 'IoT', 'projects.filter.networking' => 'Networking', 'projects.filter.web' => 'Web Dev',
    'projects.viewDetails' => 'Lihat Detail', 'projects.github' => 'GitHub', 'projects.liveDemo' => 'Live Demo',
    'projects.noResults' => 'Belum ada proyek di kategori ini.',
    'projects.back' => '← Kembali ke Proyek',
    'project.challenge' => 'Tantangan', 'project.solution' => 'Solusi',
    'project.features' => 'Fitur Utama', 'project.tech' => 'Teknologi',

    'exp.tag' => '04 — Pengalaman', 'exp.title' => 'Pengalaman & Keterlibatan',
    'exp.subtitle' => 'Pengalaman profesional, organisasi, dan berbasis proyek yang membentuk perkembangan saya.',

    'edu.tag' => '05 — Pendidikan', 'edu.title' => 'Pendidikan',
    'edu.subtitle' => 'Riwayat akademik dan pengalaman belajar yang relevan.',
    'edu.item2.period' => 'Berkelanjutan', 'edu.item2.name' => 'Pembelajaran Mandiri',
    'edu.item2.major' => 'Cybersecurity & Web Development',
    'edu.item2.desc' => 'Pembelajaran berkelanjutan melalui platform online, hands-on lab, dan proyek praktis di penetration testing, keamanan jaringan, serta tools dan framework pengembangan web modern.',

    'cert.tag' => '06 — Sertifikat', 'cert.title' => 'Sertifikasi & Pencapaian',
    'cert.subtitle' => 'Kredensial terverifikasi dan pencapaian. Klik kartu mana pun untuk melihat detail.',
    'cert.issuer' => 'Penerbit', 'cert.year' => 'Tahun Terbit', 'cert.id' => 'Credential ID',
    'cert.category' => 'Kategori', 'cert.viewCert' => 'Lihat Kredensial', 'cert.verify' => 'Verifikasi Kredensial',

    'contact.tag' => '07 — Kontak', 'contact.title' => 'Hubungi Saya',
    'contact.subtitle' => 'Punya proyek, peluang, atau sekadar ingin terhubung? Saya senang mendengar dari Anda.',
    'contact.info.title' => 'Mari bicara keamanan & teknologi.',
    'contact.info.desc' => 'Baik itu asesmen keamanan, proyek web, atau kolaborasi, jangan ragu menghubungi melalui form atau kanal di bawah ini.',
    'contact.info.location' => 'Lokasi',
    'contact.form.name' => 'Nama', 'contact.form.email' => 'Email', 'contact.form.subject' => 'Subjek', 'contact.form.message' => 'Pesan',
    'contact.form.send' => 'Kirim Pesan',
    'contact.form.nameErr' => 'Silakan masukkan nama Anda (min 2 karakter).',
    'contact.form.emailErr' => 'Silakan masukkan alamat email yang valid.',
    'contact.form.subjectErr' => 'Silakan masukkan subjek (min 3 karakter).',
    'contact.form.messageErr' => 'Silakan masukkan pesan (min 10 karakter).',
    'contact.form.success' => 'Pesan berhasil dikirim! Saya akan segera membalas Anda.',
    'contact.form.error' => 'Tidak dapat mengirim pesan. Silakan email saya langsung.',
    'contact.form.spam' => 'Pengiriman Anda ditandai sebagai spam dan diabaikan.',

    'footer.desc' => 'Cybersecurity Enthusiast & Junior Web Developer yang berfokus membangun dan mengamankan aplikasi modern. Terbuka untuk peluang dan kolaborasi.',
    'footer.nav' => 'Navigasi', 'footer.connect' => 'Terhubung',
    'footer.rights' => 'Hak cipta dilindungi.', 'footer.built' => 'Dirancang & dibuat dengan hati-hati.',

    'toast.theme.light' => 'Mode terang aktif', 'toast.theme.dark' => 'Mode gelap aktif',
    'toast.lang' => 'Bahasa diubah', 'toast.demo' => 'Tautan live demo akan dikonfigurasi saat proyek di-deploy.',
    'notfound.title' => 'Halaman Tidak Ditemukan', 'notfound.desc' => 'Halaman yang Anda cari tidak ada atau telah dipindahkan.',
    'notfound.home' => 'Kembali ke Beranda',
],

];