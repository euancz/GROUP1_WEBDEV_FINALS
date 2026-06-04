<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Group 1 - About</title>
  <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&family=Share+Tech+Mono&family=Archivo+Black&family=Orbitron:wght@700&display=swap" rel="stylesheet"/>
  <style>
    :root {
      --bg-dark: #050f1a;
      --bg-nav: #081420;
      --teal: #00e5a0;
      --teal-dark: #00b87a;
      --teal-dim: rgba(0, 229, 160, 0.12);
      --text-white: #e8f4f0;
      --text-muted: #6b8f80;
      --dot-color: rgba(0, 229, 160, 0.18);
      --modal-bg: #0a1e2e;
      --input-bg: #0d2336;
      --border: rgba(0, 229, 160, 0.3);
    }

    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    html { scroll-behavior: smooth; }

    body {
      background-color: var(--bg-dark);
      color: var(--text-white);
      font-family: 'Inter', sans-serif;
      min-height: 100vh;
      overflow-x: hidden;
      position: relative;
    }

    /* DOT GRID BACKGROUND */
    body::before {
      content: '';
      position: fixed;
      inset: 0;
      background-image: radial-gradient(circle, var(--dot-color) 1px, transparent 1px);
      background-size: 28px 28px;
      pointer-events: none;
      z-index: 0;
    }

    /* NAV */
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

    .nav-links {
      display: flex;
      align-items: center;
      gap: 36px;
      list-style: none;
    }

    .nav-links a {
      font-family: 'Inter', sans-serif;
      font-size: 1rem;
      font-weight: 600;
      color: var(--text-white);
      text-decoration: none;
      letter-spacing: 0.5px;
      transition: color 0.2s;
    }

    .nav-links a:hover { color: var(--teal); }

    .nav-links .active {
      color: var(--teal);
      border-bottom: 2px solid var(--teal);
      padding-bottom: 2px;
    }

    .btn-login {
      background: var(--teal);
      color: #050f1a;
      font-family: 'Inter', sans-serif;
      font-size: 0.95rem;
      font-weight: 700;
      letter-spacing: 1px;
      padding: 8px 22px;
      border-radius: 6px;
      border: none;
      cursor: pointer;
      text-decoration: none;
      transition: background 0.2s, transform 0.15s;
    }

    .btn-login:hover {
      background: var(--teal-dark);
      transform: translateY(-1px);
    }

    /* MEMBER BLOCKS */
    .member-block {
      position: relative;
      z-index: 1;
      padding: 60px 60px;
      scroll-margin-top: 80px; /* offset for sticky nav */
    }

    .member-divider {
      border: none;
      border-top: 1px solid rgba(0, 229, 160, 0.18);
      margin: 0 60px;
      position: relative;
      z-index: 1;
    }

    .about {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      gap: 60px;
      margin-bottom: 40px;
    }

    .about-text { flex: 1 1 60%; max-width: 640px; }

    .about-text h1 {
      font-family: 'Archivo Black', sans-serif;
      font-weight: 1000;
      font-size: 70px;
      line-height: 1.1;
      margin-bottom: 10px;
      letter-spacing: 1px;
    }

    .about-text h1 span { color: var(--teal); }

    .about-text h2 {
      
      font-family: 'Archivo Black', sans-serif;
      font-weight: 1000;
      font-size: 50px;
      letter-spacing: 2px;
      margin-bottom: 16px;
      color: white;
      text-transform: uppercase;
    }

    .about-text p {
      font-family: 'Inter', sans-serif;
      font-weight: 500;
      font-size: 1rem;
      line-height: 1.9;
      color: #a8c9be;
      margin-bottom: 18px;
    }

    .contact-line {
      display: flex;
      align-items: center;
      gap: 14px;
      font-size: 0.95rem;
      color: #a8c9be;
      flex-wrap: wrap;
    }

    .contact-line a {
      color: var(--teal);
      text-decoration: none;
      transition: color 0.2s;
    }

    .contact-line a:hover { color: var(--teal-dark); }

    .contact-line .divider { color: #4a6070; }

    .profile-img-box {
      width: 320px;
      min-width: 320px;
      height: 360px;
      border: 4px solid var(--teal);
      background-color: #ffffff;
      flex-shrink: 0;
      overflow: hidden;
    }

    .profile-img-box img,
    .second-img-box img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
    }

    .lower {
      display: flex;
      gap: 40px;
      align-items: flex-start;
    }

    .second-img-box {
      width: 320px;
      min-width: 320px;
      height: 360px;
      border: 4px solid var(--teal);
      background-color: #ffffff;
      flex-shrink: 0;
    }

    .skills-hobbies { flex: 1; }

    .section-title {
      font-family: 'Archivo Black', sans-serif;
      font-weight: 1000;
      font-size: 30px;
      letter-spacing: 2px;
      text-align: center;
      margin-bottom: 10px;
      color: var(--text-white);
      text-transform: uppercase;
    }

    .section-underline {
      width: 300px;
      height: 3px;
      background: var(--teal);
      margin: 0 auto 18px;
      border-radius: 2px;
    }

    .skills-grid {
      display: flex;
      gap: 18px;
      flex-wrap: wrap;
      justify-content: center;
      margin-bottom: 24px;
    }

    .skill-card {
      background-color: rgba(0, 229, 160, 0.08);
      border: 1px solid rgba(0, 229, 160, 0.25);
      border-radius: 8px;
      width: 100px;
      height: 100px;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      gap: 8px;
      font-size: 0.75rem;
      color: var(--text-white);
      font-weight: 500;
      transition: border-color 0.2s, background-color 0.2s;
    }

    .skill-card:hover {
      border-color: var(--teal);
      background-color: rgba(0, 229, 160, 0.12);
    }

    .skill-card img {
      width: 36px;
      height: 36px;
      object-fit: contain;
    }

    .hobbies-grid {
      display: flex;
      gap: 12px;
      flex-wrap: wrap;
      justify-content: center;
    }

    .hobby-card {
      background-color: rgba(0, 229, 160, 0.08);
      border: 1px solid rgba(0, 229, 160, 0.25);
      border-radius: 8px;
      width: 80px;
      height: 80px;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      gap: 6px;
      font-size: 0.75rem;
      color: var(--text-white);
      font-weight: 500;
      transition: border-color 0.2s, background-color 0.2s;
    }

    .hobby-card:hover {
      border-color: var(--teal);
      background-color: rgba(0, 229, 160, 0.12);
    }

    .hobby-card svg {
      width: 36px;
      height: 36px;
      stroke: var(--teal);
    }

    .icon-figma   { background: #1e1e1e; border-radius: 6px; padding: 3px; }
    .icon-java    { background: #e76f00; border-radius: 6px; padding: 3px; }
    .icon-html    { background: #e34c26; border-radius: 6px; padding: 3px; }
    .icon-css     { background: #264de4; border-radius: 6px; padding: 3px; }
    .icon-python  { background: #3776ab; border-radius: 6px; padding: 3px; }
    .icon-php     { background: #777bb3; border-radius: 6px; padding: 3px; }
    .icon-js      { background: #f0db4f; border-radius: 6px; padding: 3px; }
    .icon-mysql   { background: #00758f; border-radius: 6px; padding: 3px; }
    .icon-cpp     { background: #00599c; border-radius: 6px; padding: 3px; }

    /* RESPONSIVE */
    @media (max-width: 900px) {
      .about {
        flex-direction: column;
      }

      .profile-img-box {
        width: 100%;
        min-width: unset;
      }

      .lower {
        flex-direction: column;
      }

      .second-img-box {
        width: 100%;
        min-width: unset;
      }

      .member-block {
        padding: 40px 24px;
      }

      .member-divider {
        margin: 0 24px;
      }
    }
    /* MODAL OVERLAY */
    .modal-overlay {
      display: none;
      position: fixed;
      inset: 0;
      background: rgba(5, 10, 20, 0.72);
      backdrop-filter: blur(4px);
      z-index: 200;
      align-items: center;
      justify-content: center;
    }

    .modal-overlay.active { display: flex; }

    .modal {
      background: var(--modal-bg);
      border: 1.5px solid var(--border);
      border-radius: 12px;
      padding: 48px 44px 40px;
      width: 100%;
      max-width: 460px;
      position: relative;
      box-shadow: 0 0 60px rgba(0, 229, 160, 0.1), 0 24px 60px rgba(0,0,0,0.5);
      animation: modalIn 0.25s ease;
    }

    @keyframes modalIn {
      from { opacity: 0; transform: translateY(-18px) scale(0.97); }
      to   { opacity: 1; transform: translateY(0)    scale(1); }
    }

    .modal-close {
      position: absolute;
      top: 16px; right: 18px;
      background: none;
      border: none;
      color: var(--text-muted);
      font-size: 1.4rem;
      cursor: pointer;
      line-height: 1;
      transition: color 0.2s;
    }

    .modal-close:hover { color: var(--teal); }

    .modal h2 {
      font-family: 'Archivo Black', sans-serif;
      font-size: 1.9rem;
      font-weight: 700;
      color: var(--text-white);
      text-align: center;
      margin-bottom: 32px;
      letter-spacing: 1px;
    }

    .form-group { margin-bottom: 18px; }

    .form-group label {
      display: block;
      font-family: 'Inter', sans-serif;
      font-size: 0.78rem;
      color: #7ab0a0;
      margin-bottom: 8px;
      letter-spacing: 0.5px;
    }

    .form-group input {
      width: 100%;
      background: var(--input-bg);
      border: 1px solid rgba(0, 229, 160, 0.2);
      border-radius: 6px;
      padding: 14px 16px;
      color: var(--text-white);
      font-family: 'Inter', sans-serif;
      font-size: 0.92rem;
      outline: none;
      transition: border-color 0.2s, box-shadow 0.2s;
    }

    .form-group select {
      width: 100%;
      background: var(--input-bg);
      border: 1px solid rgba(0, 229, 160, 0.2);
      border-radius: 6px;
      padding: 14px 16px;
      color: var(--text-white);
      font-family: 'Inter', sans-serif;
      font-size: 0.92rem;
      outline: none;
      transition: border-color 0.2s, box-shadow 0.2s;
      cursor: pointer;
    }

    .form-group input:focus {
      border-color: var(--teal);
      box-shadow: 0 0 0 3px rgba(0, 229, 160, 0.1);
    }

    .form-group input::placeholder { color: var(--text-muted); }

    .btn-submit {
      width: 100%;
      background: var(--teal);
      color: #071812;
      font-family: 'Archivo Black', sans-serif;
      font-size: 1.1rem;
      font-weight: 700;
      letter-spacing: 2px;
      padding: 14px;
      border-radius: 6px;
      border: none;
      cursor: pointer;
      margin-top: 10px;
      transition: background 0.2s, transform 0.15s;
    }

    .btn-submit:hover { background: var(--teal-dark); transform: translateY(-1px); }

    .forgot-link {
      display: block;
      text-align: center;
      margin-top: 16px;
      font-family: 'Inter', sans-serif;
      font-size: 0.78rem;
      color: var(--text-muted);
      text-decoration: none;
      transition: color 0.2s;
    }

    .forgot-link:hover { color: var(--teal); }

    .modal::before, .modal::after {
      content: '';
      position: absolute;
      width: 60px; height: 60px;
      border-color: var(--teal);
      border-style: solid;
      opacity: 0.5;
    }

    .modal::before {
      top: -1px; left: -1px;
      border-width: 2px 0 0 2px;
      border-radius: 12px 0 0 0;
    }

    .modal::after {
      bottom: -1px; right: -1px;
      border-width: 0 2px 2px 0;
      border-radius: 0 0 12px 0;
    }

    /* FOOTER */
    footer {
      border-top: 1px solid var(--border);
      margin-top: 48px;
      padding: 20px 80px 40px;
      font-family: 'Inter', sans-serif;
      font-weight: 400;
      font-size: 0.78rem;
      color: var(--text-muted);
      line-height: 1.7;
      text-align: center;
    }

  </style>
</head>
<body>

  <!-- NAV -->
  <nav>
    <a class="nav-logo" href="{{ route('welcome') }}">GROUP 1</a>
    <ul class="nav-links">
      <li><a href="{{ route('welcome') }}">Home</a></li>
      <li><a href="{{ route('about') }}" class="active">About</a></li>
      <li><a href="{{ route('project') }}">Projects</a></li>
      <li><a href="{{ route('welcome') }}#contact">Contact</a></li>
      <li><button class="btn-login" onclick="openModal()">Login</button></li>
    </ul>
  </nav>

  @php
    $members = [
        'arcie' => [
            'headline' => ' ARCIE!',
            'title' => 'BSIT STUDENT',
            'bio' => "I'm John Arcie Abacial, Student of Mabalacat City College Taking the course of Bachelor of Science in Information Technology.",
            'email' => 'arcie@mcc.edu.ph',
            'phone' => '+63 9174823651',
            'school' => 'Mabalacat City College',
            'images' => [
                'images/members/John Arcie B. Abacial/IMG_2731.jpg',
                'images/members/John Arcie B. Abacial/710756426_2081464612807050_7431442661231744744_n.jpg',
            ],
            'skills' => [
                ['label' => 'Java', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/java/java-original.svg', 'class' => 'icon-java'],
                ['label' => 'HTML 5', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/html5/html5-original.svg', 'class' => 'icon-html'],
                ['label' => 'CSS', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/css3/css3-original.svg', 'class' => 'icon-css'],
                ['label' => 'PHP', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/php/php-original.svg', 'class' => 'icon-php'],
                ['label' => 'Python', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/python/python-original.svg', 'class' => 'icon-python'],
            ],
            'hobbies' => ['Gym', 'Basketball'],
        ],
        'jhian' => [
            'headline' => ' JHIAN!',
            'title' => 'BSIT STUDENT',
            'bio' => 'I am Cunanan Jhian Ambert S., I am currently 19 years old and a student in Mabalacat City College taking the course of Science in Information Technology.',
            'email' => 'jhian@mcc.edu.ph',
            'phone' => '+63 9362748190',
            'school' => 'Mabalacat City College',
            'images' => [
                'images/members/Jhian Ambert S. Cunanan/54a51ce6-f2cb-4035-b2f4-f407543dbdec.jfif',
                'images/members/Jhian Ambert S. Cunanan/9de7d1cb-d350-435a-a970-a5dd7f9d65a7.jfif',
            ],
            'skills' => [
                ['label' => 'Java', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/java/java-original.svg', 'class' => 'icon-java'],
                ['label' => 'Python', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/python/python-original.svg', 'class' => 'icon-python'],
                ['label' => 'HTML 5', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/html5/html5-original.svg', 'class' => 'icon-html'],
                ['label' => 'CSS', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/css3/css3-original.svg', 'class' => 'icon-css'],
                ['label' => 'PHP', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/php/php-original.svg', 'class' => 'icon-php'],
                ['label' => 'MySQL', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/mysql/mysql-original.svg', 'class' => 'icon-mysql'],
            ],
            'hobbies' => ['Digital Art', 'Animation', 'Game Design'],
        ],
        'alden' => [
            'headline' => ' ALDEN!',
            'title' => 'BSIT STUDENT',
            'bio' => 'I am Alden Euan Raine B. Cruz, a student at Mabalacat City College taking the BSIT program. I am passionate about technology and interested in improving my skills in programming and web development.',
            'email' => 'alden@mcc.edu.ph',
            'phone' => '+63 9581037264',
            'school' => 'Mabalacat City College',
            'images' => [
                'images/members/Alden Euan Raine B. Cruz/4ed4664c-7acd-4283-a69d-bbe571ffb078.jfif',
                'images/members/Alden Euan Raine B. Cruz/9aa5e03c-9453-40e8-b5b9-b669635068b1.jfif',
            ],
            'skills' => [
                ['label' => 'Java', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/java/java-original.svg', 'class' => 'icon-java'],
                ['label' => 'HTML 5', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/html5/html5-original.svg', 'class' => 'icon-html'],
                ['label' => 'CSS', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/css3/css3-original.svg', 'class' => 'icon-css'],
                ['label' => 'Python', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/python/python-original.svg', 'class' => 'icon-python'],
                ['label' => 'PHP', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/php/php-original.svg', 'class' => 'icon-php'],
            ],
            'hobbies' => ['Gaming'],
        ],
        'febbie' => [
            'headline' => ' FEBBIE!',
            'title' => 'BSIT STUDENT',
            'bio' => 'I am a BSIT student passionate about technology and creativity. I enjoy designing user-friendly interfaces, creating digital artwork, and developing my programming skills in Python. Outside academics, I spend my time gaming, cycling, and reading fictional stories. I am committed to continuous learning and growth in both technology and design.',
            'email' => 'febbie@mcc.edu.ph',
            'phone' => '+63 9274610385',
            'school' => 'Mabalacat City College',
            'images' => [
                'images/members/Febbie Ann C. Escoto/364fa876-5bf8-4b44-85b4-f402ec65f4a4.jfif',
                'images/members/Febbie Ann C. Escoto/f5b2ac82-83e9-44b3-8a41-80b2f961468b.jfif',
            ],
            'skills' => [
                ['label' => 'UI/UX Design', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/figma/figma-original.svg', 'class' => 'icon-figma'],
                ['label' => 'Web Design', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/html5/html5-original.svg', 'class' => 'icon-html'],
                ['label' => 'Python', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/python/python-original.svg', 'class' => 'icon-python'],
                ['label' => 'CSS', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/css3/css3-original.svg', 'class' => 'icon-css'],
            ],
            'hobbies' => ['Gaming', 'Designing', 'Cycling', 'Reading'],
        ],
        'harry' => [
            'headline' => ' HARRY!',
            'title' => 'BSIT STUDENT',
            'bio' => "I'm Mohammad, Abdul-Harry, student of Mabalacat City College taking the course of BSIT.",
            'email' => 'harry@mcc.edu.ph',
            'phone' => '+63 9418652073',
            'school' => 'Mabalacat City College',
            'images' => [
                'images/members/Abdul-Harry H. Mohammad/7955a6f2-40c0-4629-b4fe-0b3c33eeec90.jfif',
                'images/members/Abdul-Harry H. Mohammad/b891b5db-6333-4611-a752-70717b8df088.jfif',
            ],
            'skills' => [
                ['label' => 'HTML 5', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/html5/html5-original.svg', 'class' => 'icon-html'],
                ['label' => 'CSS', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/css3/css3-original.svg', 'class' => 'icon-css'],
                ['label' => 'Python', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/python/python-original.svg', 'class' => 'icon-python'],
            ],
            'hobbies' => ['Online Games', 'Movies'],
        ],
        'justin' => [
            'headline' => ' JUSTIN!',
            'title' => 'BSIT STUDENT',
            'bio' => "I'm Justin, Student at Mabalacat City College Taking the course of BSIT.",
            'email' => 'justin@mcc.edu.ph',
            'phone' => '+63 9053917482',
            'school' => 'Mabalacat City College',
            'images' => [
                'images/members/Justin M. Quiambao/j.jpg',
                'images/members/Justin M. Quiambao/s.jpg',
            ],
            'skills' => [
                ['label' => 'Java', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/java/java-original.svg', 'class' => 'icon-java'],
                ['label' => 'HTML 5', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/html5/html5-original.svg', 'class' => 'icon-html'],
                ['label' => 'CSS', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/css3/css3-original.svg', 'class' => 'icon-css'],
                ['label' => 'PHP', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/php/php-original.svg', 'class' => 'icon-php'],
            ],
            'hobbies' => ['Gym', 'Mobile Games'],
        ],
        'andres' => [
            'headline' => ' ANDRES!',
            'title' => 'BSIT STUDENT',
            'bio' => "I'm Andres Sebastian E. Soriano, Student of Mabalacat City College taking the course of Bachelor of Science in Information Technology.",
            'email' => 'andres@mcc.edu.ph',
            'phone' => '+63 9687341025',
            'school' => 'Mabalacat City College',
            'images' => [
                'images/members/Andres Sebastian E. Soriano/45b1cc8b-0f89-4f68-9a4d-db6fb9ee179c.jfif',
                'images/members/Andres Sebastian E. Soriano/att.d5MEkblELHnWKxF6M_hfpLbi7kzJH-xKY0h6W4K-skE.jpg',
            ],
            'skills' => [
                ['label' => 'Java', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/java/java-original.svg', 'class' => 'icon-java'],
                ['label' => 'HTML 5', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/html5/html5-original.svg', 'class' => 'icon-html'],
                ['label' => 'CSS', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/css3/css3-original.svg', 'class' => 'icon-css'],
                ['label' => 'PHP', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/php/php-original.svg', 'class' => 'icon-php'],
                ['label' => 'Python', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/python/python-original.svg', 'class' => 'icon-python'],
            ],
            'hobbies' => ['K-Drama', 'Basketball'],
        ],
        'marian' => [
            'headline' => ' MARIAN!',
            'title' => 'BSIT STUDENT',
            'bio' => 'I am Marian Sofie M. Suba, I am currently 19 years old and a student in Mabalacat City College taking the course of Science in Information Technology.',
            'email' => 'marian@mcc.edu.ph',
            'phone' => '+63 9920461837',
            'school' => 'Mabalacat City College',
            'images' => [
                'images/members/Marian Sofie M. Suba/image_1.png',
                'images/members/Marian Sofie M. Suba/image_2.png',
            ],
            'skills' => [
                ['label' => 'Java', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/java/java-original.svg', 'class' => 'icon-java'],
                ['label' => 'Python', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/python/python-original.svg', 'class' => 'icon-python'],
                ['label' => 'HTML 5', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/html5/html5-original.svg', 'class' => 'icon-html'],
                ['label' => 'CSS', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/css3/css3-original.svg', 'class' => 'icon-css'],
                ['label' => 'PHP', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/php/php-original.svg', 'class' => 'icon-php'],
                ['label' => 'MySQL', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/mysql/mysql-original.svg', 'class' => 'icon-mysql'],
            ],
            'hobbies' => ['Digital Art', 'Animation', 'Game Design'],
        ],
    ];
  @endphp

  @foreach ($members as $key => $member)
    <div class="member-block" id="{{ $key }}">

      <section class="about">
        <div class="about-text">
          <h1>HI, I'M <span>{{ $member['headline'] }}</span></h1>
          <h2>{{ $member['title'] }}</h2>
          <p>{{ $member['bio'] }}</p>
          <div class="contact-line">
            <a href="mailto:{{ $member['email'] }}">{{ $member['email'] }}</a>
            <span class="divider">|</span>
            <span>{{ $member['phone'] }}</span>
            <span class="divider">|</span>
            <span>{{ $member['school'] }}</span>
          </div>
        </div>
        <div class="profile-img-box">
          <img src="{{ asset($member['images'][0]) }}" alt="{{ $member['headline'] }}" />
        </div>
      </section>

      <section class="lower">
        <div class="second-img-box">
          <img src="{{ asset($member['images'][1] ?? $member['images'][0]) }}" alt="{{ $member['headline'] }}" />
        </div>
        <div class="skills-hobbies">
          <h3 class="section-title">SKILLS</h3>
          <div class="section-underline"></div>
          <div class="skills-grid">
            @foreach ($member['skills'] as $skill)
              <div class="skill-card">
                <img class="{{ $skill['class'] }}" src="{{ $skill['icon'] }}" alt="{{ $skill['label'] }}"/>
                {{ $skill['label'] }}
              </div>
            @endforeach
          </div>

          <h3 class="section-title">HOBBIES &amp; INTEREST</h3>
          <div class="section-underline"></div>
          <div class="hobbies-grid">
            @foreach ($member['hobbies'] as $hobby)
              <div class="hobby-card">
                <svg viewBox="0 0 24 24" fill="none" stroke="#00e5a0" stroke-width="1.6">
                  <path d="M12 2a10 10 0 1 0 0 20A10 10 0 0 0 12 2z"/>
                  <path d="M12 6v6l4 2"/>
                </svg>
                {{ $hobby }}
              </div>
            @endforeach
          </div>
        </div>
      </section>

    </div>

    @if (!$loop->last)
      <hr class="member-divider">
    @endif
  @endforeach

  <!-- LOGIN MODAL -->
  <div class="modal-overlay" id="loginModal" onclick="handleOverlayClick(event)">
    <div class="modal" onclick="event.stopPropagation()">
      <button class="modal-close" onclick="closeModal()" aria-label="Close">&times;</button>
      <h2>Log in</h2>
      <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="form-group">
          <label for="email">Email:</label>
          <input type="email" id="email" name="email" placeholder="example@mcc.edu.ph" autocomplete="email" required />
        </div>
        <div class="form-group">
          <label for="password">Password:</label>
          <input type="password" id="password" name="password" placeholder="••••••••" autocomplete="current-password" required />
        </div>
        <button type="submit" class="btn-submit">Log in</button>
      </form>
    </div>
  </div>

  <script>
    function openModal() {
      document.getElementById('loginModal').classList.add('active');
    }
    function closeModal() {
      document.getElementById('loginModal').classList.remove('active');
    }
    function handleOverlayClick(e) {
      if (e.target === document.getElementById('loginModal')) closeModal();
    }
    document.addEventListener('keydown', e => {
      if (e.key === 'Escape') closeModal();
    });
  </script>

  <footer>
    <p>© 2026 Group 1 Portfolio. All Rights Reserved.</p>
    <p>Built by Information Technology students of Mabalacat City College. This website showcases our skills, projects, and passion for web development and technology.</p>
  </footer>

</body>
</html>