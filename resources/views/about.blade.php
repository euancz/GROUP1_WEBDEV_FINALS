<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Group 1 - About</title>
  <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&family=Share+Tech+Mono&family=Rajdhani:wght@400;600;700&display=swap" rel="stylesheet"/>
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
    }

    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    html { scroll-behavior: smooth; }

    body {
      background-color: var(--bg-dark);
      color: var(--text-white);
      font-family: 'Rajdhani', sans-serif;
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
      font-family: 'Rajdhani', sans-serif;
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
      font-family: 'Rajdhani', sans-serif;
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
      font-family: 'Rajdhani', sans-serif;
      font-weight: 700;
      font-size: 2.8rem;
      line-height: 1.1;
      margin-bottom: 12px;
      letter-spacing: 1px;
    }

    .about-text h1 span { color: var(--teal); }

    .about-text h2 {
      font-family: 'Share Tech Mono', monospace;
      font-weight: 400;
      font-size: 1rem;
      letter-spacing: 2px;
      margin-bottom: 16px;
      color: var(--text-muted);
      text-transform: uppercase;
    }

    .about-text p {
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
      font-family: 'Rajdhani', sans-serif;
      font-weight: 700;
      font-size: 1.3rem;
      letter-spacing: 2px;
      text-align: center;
      margin-bottom: 16px;
      color: var(--text-white);
      text-transform: uppercase;
    }

    .section-underline {
      width: 100px;
      height: 4px;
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
      <li><a href="{{ route('contact') }}">Contact</a></li>
      <li><button class="btn-login">Login</button></li>
    </ul>
  </nav>

  @php
    $members = [
        'arcie' => [
            'headline' => 'JOHN ARCIE B. ABACIAL',
            'title' => 'BSIT STUDENT',
            'bio' => 'I am John Arcie B. Abacial, a BSIT student at Mabalacat City College. I enjoy building web interfaces, learning new programming languages, and solving real-world problems with clean design and efficient code.',
            'email' => 'arcie@mcc.edu.ph',
            'phone' => '+63 9XXXXXXXXX',
            'school' => 'Mabalacat City College',
            'skills' => [
                ['label' => 'Java', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/java/java-original.svg', 'class' => 'icon-java'],
                ['label' => 'HTML 5', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/html5/html5-original.svg', 'class' => 'icon-html'],
                ['label' => 'CSS', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/css3/css3-original.svg', 'class' => 'icon-css'],
                ['label' => 'JavaScript', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/javascript/javascript-original.svg', 'class' => 'icon-js'],
            ],
            'hobbies' => ['Gaming', 'Tech Meetups'],
        ],
        'jhian' => [
            'headline' => 'JHIAN AMBERT S. CUNANAN',
            'title' => 'BSIT STUDENT',
            'bio' => 'I am Jhian Ambert S. Cunanan, a BSIT student at Mabalacat City College. I love exploring software development, digital art, and how creativity can shape user experiences online.',
            'email' => 'jhian@mcc.edu.ph',
            'phone' => '+63 9XXXXXXXXX',
            'school' => 'Mabalacat City College',
            'skills' => [
                ['label' => 'HTML 5', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/html5/html5-original.svg', 'class' => 'icon-html'],
                ['label' => 'CSS', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/css3/css3-original.svg', 'class' => 'icon-css'],
                ['label' => 'Python', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/python/python-original.svg', 'class' => 'icon-python'],
            ],
            'hobbies' => ['Drawing', 'Music'],
        ],
        'alden' => [
            'headline' => 'ALDEN EUAN RAINE B. CRUZ',
            'title' => 'BSIT STUDENT',
            'bio' => 'I am Alden Euan Raine B. Cruz, a student at Mabalacat City College taking the BSIT program. I am passionate about technology and interested in improving my skills in programming and web development.',
            'email' => 'alden@mcc.edu.ph',
            'phone' => '+63 9839492243',
            'school' => 'Mabalacat City College',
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
            'headline' => 'FEBBIE ANN C. ESCOTO',
            'title' => 'BSIT STUDENT',
            'bio' => 'I am Febbie Ann C. Escoto, studying BSIT at Mabalacat City College. I enjoy web development, improving user interfaces, and learning more about front-end and design systems.',
            'email' => 'febbie@mcc.edu.ph',
            'phone' => '+63 9XXXXXXXXX',
            'school' => 'Mabalacat City College',
            'skills' => [
                ['label' => 'HTML 5', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/html5/html5-original.svg', 'class' => 'icon-html'],
                ['label' => 'CSS', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/css3/css3-original.svg', 'class' => 'icon-css'],
                ['label' => 'Python', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/python/python-original.svg', 'class' => 'icon-python'],
            ],
            'hobbies' => ['Reading', 'Design'],
        ],
        'harry' => [
            'headline' => 'ABDUL-HARRY H. MOHAMMAD',
            'title' => 'BSIT STUDENT',
            'bio' => 'I am Abdul-Harry H. Mohammad, a BSIT student at Mabalacat City College. I am interested in software engineering, system design, and building practical tools that help people.',
            'email' => 'harry@mcc.edu.ph',
            'phone' => '+63 9XXXXXXXXX',
            'school' => 'Mabalacat City College',
            'skills' => [
                ['label' => 'C++', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/cplusplus/cplusplus-original.svg', 'class' => 'icon-cpp'],
                ['label' => 'Python', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/python/python-original.svg', 'class' => 'icon-python'],
                ['label' => 'PHP', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/php/php-original.svg', 'class' => 'icon-php'],
            ],
            'hobbies' => ['Coding Challenges'],
        ],
        'justin' => [
            'headline' => 'JUSTIN M. QUIAMBAO',
            'title' => 'BSIT STUDENT',
            'bio' => 'I am Justin M. Quiambao, a BSIT student at Mabalacat City College. I like combining logic and visual design when I build websites and apps.',
            'email' => 'justin@mcc.edu.ph',
            'phone' => '+63 9XXXXXXXXX',
            'school' => 'Mabalacat City College',
            'skills' => [
                ['label' => 'JavaScript', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/javascript/javascript-original.svg', 'class' => 'icon-js'],
                ['label' => 'HTML 5', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/html5/html5-original.svg', 'class' => 'icon-html'],
                ['label' => 'CSS', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/css3/css3-original.svg', 'class' => 'icon-css'],
            ],
            'hobbies' => ['UI Design'],
        ],
        'andres' => [
            'headline' => 'ANDRES SEBASTIAN E. SORIANO',
            'title' => 'BSIT STUDENT',
            'bio' => 'I am Andres Sebastian E. Soriano, a BSIT student at Mabalacat City College. I enjoy learning back-end development and how data moves through an application.',
            'email' => 'andres@mcc.edu.ph',
            'phone' => '+63 9XXXXXXXXX',
            'school' => 'Mabalacat City College',
            'skills' => [
                ['label' => 'HTML 5', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/html5/html5-original.svg', 'class' => 'icon-html'],
                ['label' => 'CSS', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/css3/css3-original.svg', 'class' => 'icon-css'],
                ['label' => 'JavaScript', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/javascript/javascript-original.svg', 'class' => 'icon-js'],
            ],
            'hobbies' => ['Web Apps'],
        ],
        'marian' => [
            'headline' => 'MARIAN SOFIE M. SUBA',
            'title' => 'BSIT STUDENT',
            'bio' => 'I am Marian Sofie M. Suba, a BSIT student at Mabalacat City College. I love designing user-friendly experiences and learning new front-end technologies.',
            'email' => 'marian@mcc.edu.ph',
            'phone' => '+63 9XXXXXXXXX',
            'school' => 'Mabalacat City College',
            'skills' => [
                ['label' => 'Java', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/java/java-original.svg', 'class' => 'icon-java'],
                ['label' => 'PHP', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/php/php-original.svg', 'class' => 'icon-php'],
                ['label' => 'MySQL', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/mysql/mysql-original.svg', 'class' => 'icon-mysql'],
            ],
            'hobbies' => ['Photography'],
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
        <div class="profile-img-box"></div>
      </section>

      <section class="lower">
        <div class="second-img-box"></div>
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

</body>
</html>