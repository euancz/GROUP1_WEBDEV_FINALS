<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Group 1 – Dashboard</title>
  <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <style>
    :root {
      --bg:        #0b1120;
      --card-bg:   #111827;
      --accent:    #00d4a0;
      --accent-dk: #00b388;
      --text:      #e2e8f0;
      --muted:     #94a3b8;
      --border:    rgba(0, 212, 160, 0.2);
      --bg-nav:    #081420;
      --teal:      #00e5a0;
      --teal-dark: #00b87a;
      --text-white:#e8f4f0;
      --text-muted:#6b8f80;
      --modal-bg:  #0a1e2e;
      --input-bg:  #0d2336;
      --modal-border: rgba(0, 229, 160, 0.3);
    }

    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      background: var(--bg);
      color: var(--text);
      font-family: 'Inter', sans-serif;
      font-weight: 500;
      font-size: 16px;
      min-height: 100vh;
      overflow-x: hidden;
    }

    /* ── NAV ── */
    nav {
      position: sticky;
      top: 0;
      z-index: 100;
      background: var(--bg-nav);
      border-bottom: 1px solid rgba(0, 229, 160, 0.1);
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 48px;
      height: 70px;
    }

    .nav-logo {
      font-family: 'Press Start 2P', monospace;
      font-size: 1rem;
      color: var(--text-white);
      letter-spacing: 2px;
      text-decoration: none;
    }

    /* Profile dropdown (replaces login button) */
    .nav-user { position: relative; }

    .nav-profile-btn {
      display: flex;
      align-items: center;
      gap: 8px;
      background: var(--accent);
      color: #0b1120;
      border: none;
      border-radius: 6px;
      padding: 8px 16px;
      font-family: 'Inter', sans-serif;
      font-weight: 600;
      font-size: 0.92rem;
      cursor: pointer;
      transition: background 0.2s;
      letter-spacing: 0.3px;
    }
    .nav-profile-btn:hover { background: var(--accent-dk); }
    .nav-profile-btn svg { width: 16px; height: 16px; flex-shrink: 0; }
    .nav-profile-btn .chevron { width: 10px; height: 10px; }

    .nav-dropdown {
      display: none;
      position: absolute;
      right: 0;
      top: calc(100% + 6px);
      background: var(--accent);
      border-radius: 8px;
      min-width: 170px;
      overflow: hidden;
      box-shadow: 0 8px 24px rgba(0,0,0,0.5);
      z-index: 200;
    }
    .nav-dropdown.open { display: block; }
    .nav-dropdown a {
      display: block;
      padding: 11px 18px;
      color: #0b1120;
      font-family: 'Inter', sans-serif;
      font-weight: 600;
      font-size: 0.88rem;
      text-decoration: none;
      transition: background 0.15s;
    }
    .nav-dropdown a:hover { background: rgba(0,0,0,0.1); }
    .nav-dropdown a.danger { color: #b91c1c; }

    /* ── MAIN ── */
    main {
      max-width: 1400px;
      margin: 0 auto;
      padding: 48px 80px 80px;
    }

    /* ── PROFILE CARD ── */
    .profile-card {
      position: relative;
      margin-bottom: 0;
    }

    .cover-photo {
      height: 200px;
      background: linear-gradient(135deg, #f0f4f8, #e2e8f0);
      border-radius: 12px;
    }

    .avatar-wrap {
      flex-shrink: 0;
      margin-top: -75px;
    }

    .avatar {
      width: 150px;
      height: 150px;
      border-radius: 50%;
      background: #111;
      border: 4px solid var(--accent);
      display: block;
      background-size: cover;
      background-position: center;
    }

    .profile-body {
      display: flex;
      align-items: flex-end;
      gap: 24px;
      padding: 12px 36px 0;
      position: relative;
    }

    .profile-info {
      display: flex;
      flex: 1;
      align-items: center;
      gap: 24px;
      padding-bottom: 8px;
    }

    .profile-details { flex: 1; }

    .profile-name {
      font-family: 'Inter', sans-serif;
      font-weight: 700;
      font-size: 1.6rem;
      color: var(--text);
      margin-bottom: 8px;
    }

    .profile-meta {
      display: flex;
      align-items: center;
      gap: 14px;
      font-size: 0.9rem;
      color: var(--muted);
      flex-wrap: wrap;
      font-weight: 500;
    }
    .profile-meta a { color: var(--text); text-decoration: underline; }
    .profile-meta .sep { color: #4a5568; }

    .edit-btn {
      background: var(--accent);
      color: #0b1120;
      border: none;
      border-radius: 6px;
      padding: 10px 20px;
      font-family: 'Inter', sans-serif;
      font-weight: 600;
      font-size: 0.88rem;
      cursor: pointer;
      display: flex;
      align-items: center;
      gap: 6px;
      transition: background 0.2s;
      white-space: nowrap;
      flex-shrink: 0;
      align-self: center;
    }
    .edit-btn:hover { background: var(--accent-dk); }
    .edit-btn svg { width: 13px; height: 13px; }

    /* ── DIVIDER ── */
    .divider {
      border: none;
      border-top: 1px solid var(--border);
      margin: 36px 0;
    }

    /* ── SECTION TITLE ── */
    .section-title {
      font-family: 'Inter', sans-serif;
      font-weight: 700;
      font-size: 1.35rem;
      color: var(--text);
      margin-bottom: 18px;
    }

    /* ── ABOUT ── */
    .about-text {
      font-family: 'Inter', sans-serif;
      font-weight: 400;
      font-size: 1rem;
      color: var(--muted);
      line-height: 1.8;
    }

    /* ── STATS ── */
    .stats {
      display: flex;
      border: 1px solid var(--border);
      border-radius: 10px;
      overflow: hidden;
      margin-top: 24px;
    }

    .stat {
      flex: 1;
      padding: 28px 32px;
      border-right: 1px solid var(--border);
    }
    .stat:last-child { border-right: none; }

    .stat-label {
      font-family: 'Inter', sans-serif;
      font-weight: 500;
      font-size: 0.92rem;
      color: var(--muted);
      margin-bottom: 8px;
    }

    .stat-value {
      font-family: 'Inter', sans-serif;
      font-weight: 700;
      font-size: 2.2rem;
      color: var(--text);
      line-height: 1;
    }

    /* ── PORTFOLIO ── */
    .portfolio-item {
      background: var(--accent);
      border-radius: 10px;
      padding: 16px 20px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      position: relative;
    }

    .portfolio-left {
      display: flex;
      align-items: center;
      gap: 14px;
      flex: 1;
    }

    .portfolio-icon {
      width: 40px;
      height: 40px;
      background: rgba(0,0,0,0.15);
      border-radius: 8px;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }

    .portfolio-name {
      font-family: 'Inter', sans-serif;
      font-weight: 700;
      font-size: 1.15rem;
      color: #0b1120;
    }

    .portfolio-date {
      font-family: 'Inter', sans-serif;
      font-weight: 500;
      font-size: 0.8rem;
      color: rgba(0,0,0,0.5);
    }

    .portfolio-right { display: flex; align-items: center; gap: 12px; flex-shrink: 0; }
    .portfolio-menu-wrap { position: relative; }

    .portfolio-menu-btn {
      background: none;
      border: none;
      cursor: pointer;
      color: #0b1120;
      padding: 4px 6px;
      border-radius: 4px;
      display: flex;
      align-items: center;
      font-size: 1.4rem;
      font-weight: 700;
      line-height: 1;
      letter-spacing: 2px;
    }

    .portfolio-dropdown {
      display: none;
      position: absolute;
      right: 0;
      top: calc(100% + 8px);
      background: #1e293b;
      border-radius: 8px;
      min-width: 160px;
      overflow: hidden;
      box-shadow: 0 8px 24px rgba(0,0,0,0.5);
      z-index: 10;
    }
    .portfolio-dropdown.open { display: block; }
    .portfolio-dropdown a {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 11px 16px;
      color: var(--text);
      font-family: 'Inter', sans-serif;
      font-weight: 600;
      font-size: 0.88rem;
      text-decoration: none;
      transition: background 0.15s;
    }
    .portfolio-dropdown a:hover { background: rgba(255,255,255,0.06); }
    .portfolio-dropdown a svg { width: 14px; height: 14px; flex-shrink: 0; }
    .portfolio-dropdown a.danger { color: #ef4444; }

    /* ── PROJECTS ── */
    .projects-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 20px;
    }

    .project-card {
      border: 2px solid var(--accent);
      border-radius: 6px;
      overflow: hidden;
      display: flex;
      flex-direction: column;
      background: #0b1e2d;
      cursor: pointer;
      transition: transform 0.25s, box-shadow 0.25s;
      text-decoration: none;
    }
    .project-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 12px 36px rgba(0, 212, 160, 0.22);
    }

    .project-card-img {
      width: 100%;
      aspect-ratio: 3 / 2.5;
      position: relative;
      overflow: hidden;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-direction: column;
      gap: 16px;
      padding: 20px;
      background: #0b1e2d;
    }

    .project-card-logos {
      display: flex;
      gap: 12px;
      align-items: center;
      justify-content: center;
      flex-wrap: wrap;
      position: relative;
      z-index: 1;
      transition: transform 0.4s ease;
    }

    .project-card:hover .project-card-logos {
      transform: translateY(-8px);
    }

    .project-card-logos img {
      width: 56px;
      height: 56px;
      object-fit: contain;
      border-radius: 10px;
      padding: 8px;
      background: rgba(255,255,255,0.06);
      border: 1px solid rgba(0,212,160,0.15);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .project-card:hover .project-card-logos img {
      box-shadow: 0 0 14px rgba(0,212,160,0.3);
    }

    .project-card-img::before {
      content: '';
      position: absolute;
      inset: 0;
      background: linear-gradient(to top, rgba(0, 212, 160, 0.85), rgba(0, 212, 160, 0.28), transparent 60%);
      opacity: 0;
      transition: opacity 0.4s ease;
    }

    .project-card:hover .project-card-img::before {
      opacity: 1;
    }

    .project-card-hover-label {
      position: relative;
      z-index: 1;
      font-family: 'Inter', sans-serif;
      font-size: 0.82rem;
      font-weight: 700;
      letter-spacing: 1.5px;
      color: #071812;
      text-transform: uppercase;
      transform: translateY(14px);
      opacity: 0;
      transition: transform 0.4s ease, opacity 0.4s ease;
    }

    .project-card:hover .project-card-hover-label {
      transform: translateY(0);
      opacity: 1;
    }

    .project-card-footer {
      padding: 12px 16px;
      border-top: 1px solid rgba(0, 212, 160, 0.15);
    }

    .project-card-title {
      font-family: 'Inter', sans-serif;
      font-size: 0.92rem;
      font-weight: 700;
      color: var(--text);
      letter-spacing: 0.4px;
    }

    .project-card-tech {
      font-family: 'Inter', sans-serif;
      font-size: 0.72rem;
      color: var(--accent);
      margin-top: 3px;
      font-weight: 500;
    }

    /* ── SKILLS ── */
    .skills-grid {
      display: flex;
      flex-wrap: wrap;
      gap: 14px;
    }

    .skill-badge {
      background: var(--card-bg);
      border: 1px solid var(--border);
      border-radius: 10px;
      padding: 18px 22px;
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 10px;
      min-width: 100px;
      transition: border-color 0.2s, transform 0.2s;
      cursor: default;
    }
    .skill-badge:hover {
      border-color: var(--accent);
      transform: translateY(-2px);
    }
    .skill-badge img {
      width: 48px;
      height: 48px;
      object-fit: contain;
    }
    .skill-badge span {
      font-family: 'Inter', sans-serif;
      font-weight: 500;
      font-size: 0.85rem;
      color: var(--muted);
    }

    /* ── HOBBIES ── */
    .hobbies-row {
      display: flex;
      flex-wrap: wrap;
      gap: 14px;
    }

    .hobby-badge {
      background: var(--card-bg);
      border: 1px solid var(--border);
      border-radius: 10px;
      padding: 18px 22px;
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 10px;
      min-width: 100px;
      transition: border-color 0.2s;
    }
    .hobby-badge:hover { border-color: var(--accent); }

    .hobby-icon {
      width: 48px;
      height: 48px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--accent);
    }

    .hobby-badge span {
      font-family: 'Inter', sans-serif;
      font-weight: 500;
      font-size: 0.85rem;
      color: var(--muted);
    }

    /* ── FOOTER ── */
    footer {
      border-top: 1px solid var(--border);
      margin-top: 48px;
      padding-top: 20px;
      font-family: 'Inter', sans-serif;
      font-weight: 400;
      font-size: 0.78rem;
      color: var(--muted);
      line-height: 1.7;
      text-align: center;
    }

    /* ── RESPONSIVE ── */
    @media (max-width: 860px) {
      nav { padding: 14px 20px; }
      main { padding: 24px 20px 60px; }
      .projects-grid { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 540px) {
      .projects-grid { grid-template-columns: 1fr; }
    }
  </style>
</head>
<body>

  @php
    $members = [
        'arcie' => [
            'headline' => 'JOHN ARCIE B. ABACIAL',
            'bio' => "I'm John Arcie Abacial, Student of Mabalacat City College Taking the course of Bachelor of Science in Information Technology.",
            'email' => 'arcie@mcc.edu.ph',
            'phone' => '+63 9174823651',
            'school' => 'Mabalacat City College',
            'images' => ['images/members/John Arcie B. Abacial/IMG_2731.jpg'],
            'skills' => [
                ['label' => 'Java',   'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/java/java-original.svg'],
                ['label' => 'HTML 5', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/html5/html5-original.svg'],
                ['label' => 'CSS',    'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/css3/css3-original.svg'],
                ['label' => 'PHP',    'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/php/php-original.svg'],
                ['label' => 'Python', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/python/python-original.svg'],
            ],
            'hobbies' => ['Gym', 'Basketball'],
        ],
        'jhian' => [
            'headline' => 'JHIAN AMBERT S. CUNANAN',
            'bio' => 'I am Cunanan Jhian Ambert S., I am currently 19 years old and a student in Mabalacat City College taking the course of Science in Information Technology.',
            'email' => 'jhian@mcc.edu.ph',
            'phone' => '+63 9362748190',
            'school' => 'Mabalacat City College',
            'images' => ['images/members/Jhian Ambert S. Cunanan/54a51ce6-f2cb-4035-b2f4-f407543dbdec.jfif'],
            'skills' => [
                ['label' => 'Java',   'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/java/java-original.svg'],
                ['label' => 'Python', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/python/python-original.svg'],
                ['label' => 'HTML 5', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/html5/html5-original.svg'],
                ['label' => 'CSS',    'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/css3/css3-original.svg'],
                ['label' => 'PHP',    'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/php/php-original.svg'],
                ['label' => 'MySQL',  'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/mysql/mysql-original.svg'],
            ],
            'hobbies' => ['Digital Art', 'Animation', 'Game Design'],
        ],
        'alden' => [
            'headline' => 'ALDEN EUAN RAINE B. CRUZ',
            'bio' => 'I am Alden Euan Raine B. Cruz, a student at Mabalacat City College taking the BSIT program. I am passionate about technology and interested in improving my skills in programming and web development.',
            'email' => 'alden@mcc.edu.ph',
            'phone' => '+63 9581037264',
            'school' => 'Mabalacat City College',
            'images' => ['images/members/Alden Euan Raine B. Cruz/4ed4664c-7acd-4283-a69d-bbe571ffb078.jfif'],
            'skills' => [
                ['label' => 'Java',   'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/java/java-original.svg'],
                ['label' => 'HTML 5', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/html5/html5-original.svg'],
                ['label' => 'CSS',    'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/css3/css3-original.svg'],
                ['label' => 'Python', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/python/python-original.svg'],
                ['label' => 'PHP',    'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/php/php-original.svg'],
            ],
            'hobbies' => ['Gaming'],
        ],
        'febbie' => [
            'headline' => 'FEBBIE ANN C. ESCOTO',
            'bio' => 'I am a BSIT student passionate about technology and creativity. I enjoy designing user-friendly interfaces, creating digital artwork, and developing my programming skills in Python. Outside academics, I spend my time gaming, cycling, and reading fictional stories. I am committed to continuous learning and growth in both technology and design.',
            'email' => 'febbie@mcc.edu.ph',
            'phone' => '+63 9274610385',
            'school' => 'Mabalacat City College',
            'images' => ['images/members/Febbie Ann C. Escoto/364fa876-5bf8-4b44-85b4-f402ec65f4a4.jfif'],
            'skills' => [
                ['label' => 'UI/UX Design', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/figma/figma-original.svg'],
                ['label' => 'Web Design',   'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/html5/html5-original.svg'],
                ['label' => 'Python',       'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/python/python-original.svg'],
                ['label' => 'CSS',          'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/css3/css3-original.svg'],
            ],
            'hobbies' => ['Gaming', 'Designing', 'Cycling', 'Reading'],
        ],
        'harry' => [
            'headline' => 'ABDUL-HARRY H. MOHAMMAD',
            'bio' => "I'm Mohammad, Abdul-Harry, student of Mabalacat City College taking the course of BSIT.",
            'email' => 'harry@mcc.edu.ph',
            'phone' => '+63 9418652073',
            'school' => 'Mabalacat City College',
            'images' => ['images/members/Abdul-Harry H. Mohammad/7955a6f2-40c0-4629-b4fe-0b3c33eeec90.jfif'],
            'skills' => [
                ['label' => 'HTML 5', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/html5/html5-original.svg'],
                ['label' => 'CSS',    'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/css3/css3-original.svg'],
                ['label' => 'Python', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/python/python-original.svg'],
            ],
            'hobbies' => ['Online Games', 'Movies'],
        ],
        'justin' => [
            'headline' => 'JUSTIN M. QUIAMBAO',
            'bio' => "I'm Justin, Student at Mabalacat City College Taking the course of BSIT.",
            'email' => 'justin@mcc.edu.ph',
            'phone' => '+63 9053917482',
            'school' => 'Mabalacat City College',
            'images' => ['images/members/Justin M. Quiambao/j.jpg'],
            'skills' => [
                ['label' => 'Java',   'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/java/java-original.svg'],
                ['label' => 'HTML 5', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/html5/html5-original.svg'],
                ['label' => 'CSS',    'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/css3/css3-original.svg'],
                ['label' => 'PHP',    'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/php/php-original.svg'],
            ],
            'hobbies' => ['Gym', 'Mobile Games'],
        ],
        'andres' => [
            'headline' => 'ANDRES SEBASTIAN E. SORIANO',
            'bio' => "I'm Andres Sebastian E. Soriano, Student of Mabalacat City College taking the course of Bachelor of Science in Information Technology.",
            'email' => 'andres@mcc.edu.ph',
            'phone' => '+63 9687341025',
            'school' => 'Mabalacat City College',
            'images' => ['images/members/Andres Sebastian E. Soriano/45b1cc8b-0f89-4f68-9a4d-db6fb9ee179c.jfif'],
            'skills' => [
                ['label' => 'Java',   'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/java/java-original.svg'],
                ['label' => 'HTML 5', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/html5/html5-original.svg'],
                ['label' => 'CSS',    'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/css3/css3-original.svg'],
                ['label' => 'PHP',    'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/php/php-original.svg'],
                ['label' => 'Python', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/python/python-original.svg'],
            ],
            'hobbies' => ['K-Drama', 'Basketball'],
        ],
        'marian' => [
            'headline' => 'MARIAN SOFIE M. SUBA',
            'bio' => 'I am Marian Sofie M. Suba, I am currently 19 years old and a student in Mabalacat City College taking the course of Science in Information Technology.',
            'email' => 'marian@mcc.edu.ph',
            'phone' => '+63 9920461837',
            'school' => 'Mabalacat City College',
            'images' => ['images/members/Marian Sofie M. Suba/image_1.png'],
            'skills' => [
                ['label' => 'Java',   'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/java/java-original.svg'],
                ['label' => 'Python', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/python/python-original.svg'],
                ['label' => 'HTML 5', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/html5/html5-original.svg'],
                ['label' => 'CSS',    'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/css3/css3-original.svg'],
                ['label' => 'PHP',    'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/php/php-original.svg'],
                ['label' => 'MySQL',  'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/mysql/mysql-original.svg'],
            ],
            'hobbies' => ['Digital Art', 'Animation', 'Game Design'],
        ],
    ];

    $hobbyIcons = [
        'Gaming'       => '<path d="M17 4H7C4.8 4 3 5.8 3 8v8c0 2.2 1.8 4 4 4h10c2.2 0 4-1.8 4-4V8c0-2.2-1.8-4-4-4zm-9 9H7v1H6v-1H5v-1h1v-1h1v1h1v1zm6.5.5a1 1 0 1 1 0-2 1 1 0 0 1 0 2zm2-3a1 1 0 1 1 0-2 1 1 0 0 1 0 2z"/>',
        'Gym'          => '<path d="M20.57 14.86L22 13.43 20.57 12 17 15.57 8.43 7 12 3.43 10.57 2 9.14 3.43 7.71 2 5.57 4.14 4.14 2.71 2.71 4.14l1.43 1.43L2 7.71l1.43 1.43L2 10.57 3.43 12 7 8.43 15.57 17 12 20.57 13.43 22l1.43-1.43L16.29 22l2.14-2.14 1.43 1.43 1.43-1.43-1.43-1.43L22 16.29l-1.43-1.43z"/>',
        'Basketball'   => '<path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zm6.93 6h-2.95a15.65 15.65 0 0 0-1.38-3.56A8.03 8.03 0 0 1 18.92 8zM12 4.04c.83 1.2 1.48 2.53 1.91 3.96h-3.82c.43-1.43 1.08-2.76 1.91-3.96zM4.26 14C4.1 13.36 4 12.69 4 12s.1-1.36.26-2h3.38c-.08.66-.14 1.32-.14 2s.06 1.34.14 2H4.26zm.82 2h2.95c.32 1.25.78 2.45 1.38 3.56A7.987 7.987 0 0 1 5.08 16zm2.95-8H5.08a7.987 7.987 0 0 1 4.33-3.56A15.65 15.65 0 0 0 8.03 8zM12 19.96c-.83-1.2-1.48-2.53-1.91-3.96h3.82c-.43 1.43-1.08 2.76-1.91 3.96zM14.34 14H9.66c-.09-.66-.16-1.32-.16-2s.07-1.35.16-2h4.68c.09.65.16 1.32.16 2s-.07 1.34-.16 2zm.25 5.56c.6-1.11 1.06-2.31 1.38-3.56h2.95a8.03 8.03 0 0 1-4.33 3.56zM16.36 14c.08-.66.14-1.32.14-2s-.06-1.34-.14-2h3.38c.16.64.26 1.31.26 2s-.1 1.36-.26 2h-3.38z"/>',
        'Digital Art'  => '<path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04a1 1 0 0 0 0-1.41l-2.34-2.34a1 1 0 0 0-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/>',
        'Animation'    => '<path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 14.5v-9l6 4.5-6 4.5z"/>',
        'Game Design'  => '<path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zM4 18V8h16v10H4z"/><circle cx="8" cy="13" r="2"/><path d="M14 11h4v2h-4zm0 3h4v2h-4z"/>',
        'Designing'    => '<path d="M12 3c-4.97 0-9 4.03-9 9s4.03 9 9 9c.83 0 1.5-.67 1.5-1.5 0-.39-.15-.74-.39-1.01-.23-.26-.38-.61-.38-.99 0-.83.67-1.5 1.5-1.5H16c2.76 0 5-2.24 5-5 0-4.42-4.03-8-9-8zm-5.5 9c-.83 0-1.5-.67-1.5-1.5S5.67 9 6.5 9 8 9.67 8 10.5 7.33 12 6.5 12zm3-4C8.67 8 8 7.33 8 6.5S8.67 5 9.5 5s1.5.67 1.5 1.5S10.33 8 9.5 8zm5 0c-.83 0-1.5-.67-1.5-1.5S13.67 5 14.5 5s1.5.67 1.5 1.5S15.33 8 14.5 8zm3 4c-.83 0-1.5-.67-1.5-1.5S16.67 9 17.5 9s1.5.67 1.5 1.5-.67 1.5-1.5 1.5z"/>',
        'Cycling'      => '<path d="M13.49 5.48c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2zm-3.6 13.9l1-4.4 2.1 2v6h2v-7.5l-2.1-2 .6-3c1.3 1.5 3.3 2.5 5.5 2.5v-2c-1.9 0-3.5-1-4.3-2.4l-1-1.6c-.4-.6-1-1-1.7-1-.3 0-.5.1-.8.1l-5.2 2.2v4.7h2v-3.4l1.8-.7-1.6 8.1-4.9-1-.4 2 7 1.4z"/>',
        'Reading'      => '<path d="M18 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2zM6 4h5v8l-2.5-1.5L6 12V4z"/>',
        'Online Games' => '<path d="M17 4H7C4.8 4 3 5.8 3 8v8c0 2.2 1.8 4 4 4h10c2.2 0 4-1.8 4-4V8c0-2.2-1.8-4-4-4zm-9 9H7v1H6v-1H5v-1h1v-1h1v1h1v1zm6.5.5a1 1 0 1 1 0-2 1 1 0 0 1 0 2zm2-3a1 1 0 1 1 0-2 1 1 0 0 1 0 2z"/>',
        'Movies'       => '<path d="M18 4l2 4h-3l-2-4h-2l2 4h-3l-2-4H8l2 4H7L5 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V4h-4z"/>',
        'Mobile Games' => '<path d="M17 1.01L7 1c-1.1 0-2 .9-2 2v18c0 1.1.9 2 2 2h10c1.1 0 2-.9 2-2V3c0-1.1-.9-1.99-2-1.99zM17 19H7V5h10v14zm-4-5.46V11h2V9h-2V7h-2v2H9v2h2v2.54C9.22 14 8 15.33 8 17c0 1.66 1.34 3 3 3s3-1.34 3-3c0-1.67-1.22-3-3-3.46z"/>',
        'K-Drama'      => '<path d="M21 3H3c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h5v2h8v-2h5c1.1 0 1.99-.9 1.99-2L23 5c0-1.1-.9-2-2-2zm0 14H3V5h18v12z"/>',
    ];
    $defaultIcon = '<path d="M12 2a10 10 0 1 0 0 20A10 10 0 0 0 12 2zm1 15H11v-2h2v2zm0-4H11V7h2v6z"/>';

    $di = 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons';
    $memberProjects = [
        'arcie' => [
            ['title' => 'Personal Portfolio Website',  'tech' => 'HTML · CSS · JavaScript', 'logos' => ["$di/html5/html5-original.svg", "$di/css3/css3-original.svg", "$di/javascript/javascript-original.svg"]],
            ['title' => 'Java OOP Inventory System',   'tech' => 'Java',                    'logos' => ["$di/java/java-original.svg"]],
            ['title' => 'Interactive Quiz App',        'tech' => 'JavaScript · CSS',        'logos' => ["$di/javascript/javascript-original.svg", "$di/css3/css3-original.svg"]],
        ],
        'jhian' => [
            ['title' => 'Digital Art Showcase',        'tech' => 'Digital Art · Illustration', 'logos' => ["$di/figma/figma-original.svg"]],
            ['title' => 'Python Data Visualizer',      'tech' => 'Python · Matplotlib',        'logos' => ["$di/python/python-original.svg"]],
            ['title' => 'Responsive Landing Page',     'tech' => 'HTML · CSS',                 'logos' => ["$di/html5/html5-original.svg", "$di/css3/css3-original.svg"]],
        ],
        'alden' => [
            ['title' => 'Python Expense Tracker',      'tech' => 'Python',      'logos' => ["$di/python/python-original.svg"]],
            ['title' => 'PHP Student Portal',          'tech' => 'PHP · MySQL', 'logos' => ["$di/php/php-original.svg", "$di/mysql/mysql-original.svg"]],
            ['title' => 'CSS Animation Gallery',       'tech' => 'HTML · CSS',  'logos' => ["$di/html5/html5-original.svg", "$di/css3/css3-original.svg"]],
        ],
        'febbie' => [
            ['title' => 'UI Component Library',        'tech' => 'HTML · CSS',  'logos' => ["$di/html5/html5-original.svg", "$di/css3/css3-original.svg"]],
            ['title' => 'Python Grade Calculator',     'tech' => 'Python',      'logos' => ["$di/python/python-original.svg"]],
            ['title' => 'Design System Prototype',     'tech' => 'Figma · CSS', 'logos' => ["$di/figma/figma-original.svg", "$di/css3/css3-original.svg"]],
        ],
        'harry' => [
            ['title' => 'C++ Sorting Algorithm Visualizer', 'tech' => 'C++',         'logos' => ["$di/cplusplus/cplusplus-original.svg"]],
            ['title' => 'PHP Task Management App',          'tech' => 'PHP · MySQL', 'logos' => ["$di/php/php-original.svg", "$di/mysql/mysql-original.svg"]],
            ['title' => 'Python CLI File Organizer',        'tech' => 'Python',      'logos' => ["$di/python/python-original.svg"]],
        ],
        'justin' => [
            ['title' => 'JavaScript Weather Dashboard', 'tech' => 'JavaScript · API',        'logos' => ["$di/javascript/javascript-original.svg"]],
            ['title' => 'Responsive Portfolio UI',      'tech' => 'HTML · CSS · JavaScript', 'logos' => ["$di/html5/html5-original.svg", "$di/css3/css3-original.svg", "$di/javascript/javascript-original.svg"]],
            ['title' => 'CSS Grid Layout Builder',      'tech' => 'HTML · CSS',              'logos' => ["$di/html5/html5-original.svg", "$di/css3/css3-original.svg"]],
        ],
        'andres' => [
            ['title' => 'JavaScript To-Do Web App',    'tech' => 'JavaScript · HTML · CSS', 'logos' => ["$di/javascript/javascript-original.svg", "$di/html5/html5-original.svg", "$di/css3/css3-original.svg"]],
            ['title' => 'REST API Demo',               'tech' => 'JavaScript · Fetch API',  'logos' => ["$di/javascript/javascript-original.svg"]],
            ['title' => 'Responsive Blog Template',    'tech' => 'HTML · CSS',              'logos' => ["$di/html5/html5-original.svg", "$di/css3/css3-original.svg"]],
        ],
        'marian' => [
            ['title' => 'PHP Photo Gallery CMS',       'tech' => 'PHP · MySQL',             'logos' => ["$di/php/php-original.svg", "$di/mysql/mysql-original.svg"]],
            ['title' => 'Java Desktop Scheduler',      'tech' => 'Java',                    'logos' => ["$di/java/java-original.svg"]],
            ['title' => 'Photography Portfolio Site',  'tech' => 'HTML · CSS · JavaScript', 'logos' => ["$di/html5/html5-original.svg", "$di/css3/css3-original.svg", "$di/javascript/javascript-original.svg"]],
        ],
    ];

    $memberKey   = auth()->user()->member_key;
    $member      = $members[$memberKey] ?? $members['alden'];
    $projects    = $memberProjects[$memberKey] ?? $memberProjects['alden'];
    $userName    = explode(' ', auth()->user()->name)[0];
    $displayName = mb_convert_case(mb_strtolower($member['headline']), MB_CASE_TITLE, 'UTF-8');
    $firstName   = explode(' ', $displayName)[0];
  @endphp

  <!-- NAV -->
  <nav>
    <div class="nav-logo">GROUP 1</div>
    <div class="nav-user">
      <button class="nav-profile-btn" id="navBtn" onclick="toggleNavDropdown()">
        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/></svg>
        {{ $userName }}
        <svg class="chevron" viewBox="0 0 24 24" fill="currentColor"><path d="M7 10l5 5 5-5z"/></svg>
      </button>
      <div class="nav-dropdown" id="navDropdown">
        <a href="#">Settings</a>
        <a href="#">Help &amp; support</a>
        <a href="{{ route('logout') }}" class="danger" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Log out</a>
        <form id="logout-form" method="POST" action="{{ route('logout') }}" style="display:none;">@csrf</form>
      </div>
    </div>
  </nav>

  <main>

    <!-- PROFILE CARD -->
    <div class="profile-card">
      <div class="cover-photo"></div>
      <div class="profile-body">
        <div class="avatar-wrap">
          <div class="avatar" style="background-image: url('{{ asset($member['images'][0]) }}');"></div>
        </div>
        <div class="profile-info">
          <div class="profile-details">
            <div class="profile-name">{{ $displayName }}</div>
            <div class="profile-meta">
              <a href="mailto:{{ $member['email'] }}">{{ $member['email'] }}</a>
              <span class="sep">|</span>
              <span>{{ $member['phone'] }}</span>
              <span class="sep">|</span>
              <span>{{ $member['school'] }}</span>
            </div>
          </div>
          <button class="edit-btn">
            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04a1 1 0 0 0 0-1.41l-2.34-2.34a1 1 0 0 0-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/></svg>
            Edit profile
          </button>
        </div>
      </div>
    </div>


    <hr class="divider" />

    <!-- ABOUT -->
    <section>
      <div class="section-title">About</div>
      <p class="about-text">{{ $member['bio'] }}</p>
    </section>

    <!-- STATS -->
    <div class="stats">
      <div class="stat">
        <div class="stat-label">Visits</div>
        <div class="stat-value">999,999</div>
      </div>
      <div class="stat">
        <div class="stat-label">Projects Uploaded</div>
        <div class="stat-value">999,999</div>
      </div>
      <div class="stat">
        <div class="stat-label">Skills</div>
        <div class="stat-value">999,999</div>
      </div>
    </div>

    <hr class="divider" />

    <!-- PORTFOLIO -->
    <section>
      <div class="section-title">Portfolio</div>
      <div class="portfolio-item">
        <div class="portfolio-left">
          <div class="portfolio-icon">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="#0b1120">
              <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6zm-1 1.5L18.5 9H13V3.5zM6 20V4h5v7h7v9H6z"/>
            </svg>
          </div>
          <div>
            <div class="portfolio-name">{{ $firstName }}'s Portfolio</div>
            <div class="portfolio-date">Added June 1, 2026</div>
          </div>
        </div>
        <div class="portfolio-right">
          <div class="portfolio-menu-wrap">
            <button class="portfolio-menu-btn" onclick="togglePortDropdown()" aria-label="Portfolio menu">
              &bull;&bull;&bull;
            </button>
            <div class="portfolio-dropdown" id="portDropdown">
              <a href="#">
                <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z"/></svg>
                View
              </a>
              <a href="#">
                <svg viewBox="0 0 24 24" fill="currentColor"><path d="M19 9h-4V3H9v6H5l7 7 7-7zM5 18v2h14v-2H5z"/></svg>
                Download
              </a>
              <a href="#">
                <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 14H9V8h2v8zm4 0h-2V8h2v8z"/></svg>
                Replace File
              </a>
              <a href="#" class="danger">
                <svg viewBox="0 0 24 24" fill="currentColor"><path d="M6 19a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z"/></svg>
                Delete
              </a>
            </div>
          </div>
        </div>
      </div>
    </section>

    <hr class="divider" />

    <!-- PROJECTS -->
    <section>
      <div class="section-title">Projects</div>
      <div class="projects-grid">
        @foreach ($projects as $proj)
          <div class="project-card">
            <div class="project-card-img">
              <div class="project-card-logos">
                @foreach ($proj['logos'] as $logo)
                  <img src="{{ $logo }}" alt="tech logo" />
                @endforeach
              </div>
              <div class="project-card-hover-label">View Project</div>
            </div>
            <div class="project-card-footer">
              <div class="project-card-title">{{ $proj['title'] }}</div>
              <div class="project-card-tech">{{ $proj['tech'] }}</div>
            </div>
          </div>
        @endforeach
      </div>
    </section>

    <hr class="divider" />

    <!-- SKILLS -->
    <section>
      <div class="section-title">Skills</div>
      <div class="skills-grid">
        @foreach ($member['skills'] as $skill)
          <div class="skill-badge">
            <img src="{{ $skill['icon'] }}" alt="{{ $skill['label'] }}" />
            <span>{{ $skill['label'] }}</span>
          </div>
        @endforeach
      </div>
    </section>

    <!-- HOBBIES -->
    <section style="margin-top: 28px;">
      <div class="section-title">Hobbies &amp; Interest</div>
      <div class="hobbies-row">
        @foreach ($member['hobbies'] as $hobby)
          <div class="hobby-badge">
            <div class="hobby-icon">
              <svg width="32" height="32" viewBox="0 0 24 24" fill="currentColor">
                {!! $hobbyIcons[$hobby] ?? $defaultIcon !!}
              </svg>
            </div>
            <span>{{ $hobby }}</span>
          </div>
        @endforeach
      </div>
    </section>

    <hr class="divider" />

    <footer>
      <p>© 2026 Group 1 Portfolio. All Rights Reserved.</p>
      <p>Built by Information Technology students of Mabalacat City College. This website showcases our skills, projects, and passion for web development and technology.</p>
    </footer>

  </main>

  <script>
    function toggleNavDropdown() {
      document.getElementById('navDropdown').classList.toggle('open');
      document.getElementById('portDropdown').classList.remove('open');
    }

    function togglePortDropdown() {
      document.getElementById('portDropdown').classList.toggle('open');
      document.getElementById('navDropdown').classList.remove('open');
    }

    document.addEventListener('click', function(e) {
      if (!e.target.closest('#navBtn') && !e.target.closest('#navDropdown')) {
        document.getElementById('navDropdown').classList.remove('open');
      }
      if (!e.target.closest('.portfolio-menu-btn') && !e.target.closest('#portDropdown')) {
        document.getElementById('portDropdown').classList.remove('open');
      }
    });
  </script>

</body>
</html>