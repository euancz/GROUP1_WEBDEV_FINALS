<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Group 1 – Project Detail</title>
  <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&family=Archivo+Black&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet"/>
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --bg-dark: #050f1a;
      --bg-nav: #081420;
      --teal: #00e5a0;
      --teal-dark: #00b87a;
      --teal-dim: rgba(0, 229, 160, 0.12);
      --text-white: #e8f4f0;
      --text-muted: #6b8f80;
      --dot-color: rgba(0, 229, 160, 0.18);
      --accent: #00e5a0;
      --muted: #6b8f80;
      --border: rgba(0, 229, 160, 0.3);
      --modal-bg: #0a1e2e;
      --input-bg: #0d2336;
    }

    body {
      background-color: var(--bg-dark);
      color: var(--text-white);
      font-family: 'Inter', sans-serif;
      min-height: 100vh;
      overflow-x: hidden;
      background-image: radial-gradient(circle, var(--dot-color) 1px, transparent 1px);
      background-size: 28px 28px;
    }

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
    .nav-links a.active {
      color: var(--teal);
      border-bottom: 2px solid var(--teal);
      padding-bottom: 2px;
    }

    .nav-btn {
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
    .nav-btn:hover { background: var(--teal-dark); transform: translateY(-1px); }

    .page-label {
      font-family: 'Inter', sans-serif;
      font-size: 0.75rem;
      font-weight: 600;
      color: var(--teal);
      letter-spacing: 0.08em;
      text-transform: uppercase;
      padding: 28px 48px 4px;
    }

    .page-title {
      font-family: 'Archivo Black', sans-serif;
      font-size: 2.2rem;
      font-weight: 900;
      color: var(--text-white);
      padding: 6px 48px 28px;
      text-transform: uppercase;
      letter-spacing: 0.02em;
    }

    /* ── PROJECT GALLERY GRID ── */
    .proj-gallery {
      max-width: 1200px;
      margin: 0 auto 80px;
      padding: 0 48px;
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 24px;
    }

    /* ── PROJECT CARD ── */
    .proj-card {
      border: 2px solid var(--accent);
      border-radius: 6px;
      overflow: hidden;
      position: relative;
      cursor: pointer;
      transition: transform .25s, box-shadow .25s;
      display: flex;
      flex-direction: column;
      background: #0b1e2d;
      text-decoration: none;
    }

    .proj-card:hover {
      transform: translateY(-6px);
      box-shadow: 0 12px 40px rgba(0, 229, 160, 0.25);
    }

    .proj-card-img {
      width: 100%;
      aspect-ratio: 3 / 3.5;
      position: relative;
      overflow: hidden;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-direction: column;
      gap: 16px;
      padding: 24px;
      background: #0b1e2d;
    }

    .proj-card-logos {
      display: flex;
      gap: 14px;
      align-items: center;
      justify-content: center;
      flex-wrap: wrap;
      position: relative;
      z-index: 1;
      transition: transform 0.4s ease;
    }

    .proj-card:hover .proj-card-logos {
      transform: translateY(-10px);
    }

    .proj-card-logos img {
      width: 64px;
      height: 64px;
      object-fit: contain;
      border-radius: 10px;
      padding: 8px;
      background: rgba(255,255,255,0.06);
      border: 1px solid rgba(0,229,160,0.15);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .proj-card:hover .proj-card-logos img {
      box-shadow: 0 0 16px rgba(0,229,160,0.3);
    }

    .proj-card-img::before {
      content: '';
      position: absolute;
      inset: 0;
      background: linear-gradient(to top, rgba(0, 229, 160, 0.85), rgba(0, 229, 160, 0.28), transparent 60%);
      opacity: 0;
      transition: opacity 0.4s ease;
    }

    .proj-card:hover .proj-card-img::before {
      opacity: 1;
    }

    .proj-card-label {
      position: relative;
      z-index: 1;
      font-family: 'Inter', sans-serif;
      font-size: 0.9rem;
      font-weight: 700;
      letter-spacing: 1.5px;
      color: #071812;
      transform: translateY(18px);
      opacity: 0;
      transition: transform 0.4s ease, opacity 0.4s ease;
    }

    .proj-card:hover .proj-card-label {
      transform: translateY(0);
      opacity: 1;
    }

    .proj-card-footer {
      padding: 14px 18px;
      border-top: 1px solid rgba(0, 229, 160, 0.15);
    }

    .proj-card-title {
      font-family: 'Archivo Black', sans-serif;
      font-size: 1rem;
      font-weight: 900;
      letter-spacing: 0.8px;
      color: var(--text-white);
      text-transform: uppercase;
    }

    .proj-card-tech {
      font-family: 'Inter', sans-serif;
      font-size: 0.72rem;
      color: var(--teal);
      margin-top: 2px;
    }

    /* ── RESPONSIVE ── */
    @media (max-width: 860px) {
      nav { padding: 14px 20px; }
      .nav-links { gap: 20px; }
      .page-label, .page-title { padding-left: 20px; padding-right: 20px; }
      .proj-gallery { padding: 0 20px; grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 540px) {
      .proj-gallery { grid-template-columns: 1fr; }
    }

    /* MODAL OVERLAY */
    .modal-overlay { display: none; position: fixed; inset: 0; background: rgba(5, 10, 20, 0.72); backdrop-filter: blur(4px); z-index: 200; align-items: center; justify-content: center; }
    .modal-overlay.active { display: flex; }
    .modal { background: var(--modal-bg); border: 1.5px solid var(--border); border-radius: 12px; padding: 48px 44px 40px; width: 100%; max-width: 460px; position: relative; box-shadow: 0 0 60px rgba(0, 229, 160, 0.1), 0 24px 60px rgba(0,0,0,0.5); animation: modalIn 0.25s ease; }
    @keyframes modalIn { from { opacity: 0; transform: translateY(-18px) scale(0.97); } to { opacity: 1; transform: translateY(0) scale(1); } }
    .modal-close { position: absolute; top: 16px; right: 18px; background: none; border: none; color: var(--text-muted); font-size: 1.4rem; cursor: pointer; line-height: 1; transition: color 0.2s; }
    .modal-close:hover { color: var(--teal); }
    .modal h2 { font-family: 'Inter', sans-serif; font-size: 1.9rem; font-weight: 700; color: var(--text-white); text-align: center; margin-bottom: 32px; letter-spacing: 1px; }
    .form-group { margin-bottom: 18px; }
    .form-group label { display: block; font-family: 'Inter', sans-serif; font-size: 0.78rem; color: #7ab0a0; margin-bottom: 8px; letter-spacing: 0.5px; }
    .form-group input { width: 100%; background: var(--input-bg); border: 1px solid rgba(0, 229, 160, 0.2); border-radius: 6px; padding: 14px 16px; color: var(--text-white); font-family: 'Inter', sans-serif; font-size: 0.92rem; outline: none; transition: border-color 0.2s, box-shadow 0.2s; }
    .form-group input:focus { border-color: var(--teal); box-shadow: 0 0 0 3px rgba(0, 229, 160, 0.1); }
    .form-group input::placeholder { color: var(--text-muted); }
    .btn-submit { width: 100%; background: var(--teal); color: #071812; font-family: 'Inter', sans-serif; font-size: 1.1rem; font-weight: 700; letter-spacing: 2px; padding: 14px; border-radius: 6px; border: none; cursor: pointer; margin-top: 10px; transition: background 0.2s, transform 0.15s; }
    .btn-submit:hover { background: var(--teal-dark); transform: translateY(-1px); }
    .modal::before, .modal::after { content: ''; position: absolute; width: 60px; height: 60px; border-color: var(--teal); border-style: solid; opacity: 0.5; }
    .modal::before { top: -1px; left: -1px; border-width: 2px 0 0 2px; border-radius: 12px 0 0 0; }
    .modal::after { bottom: -1px; right: -1px; border-width: 0 2px 2px 0; border-radius: 0 0 12px 0; }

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

  @php
    $di = 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons';
    $memberProjects = [
      'arcie' => [
        'name' => 'John Arcie B. Abacial',
        'projects' => [
          ['title' => 'Personal Portfolio Website', 'tech' => 'HTML · CSS · JavaScript', 'logos' => ["$di/html5/html5-original.svg", "$di/css3/css3-original.svg", "$di/javascript/javascript-original.svg"]],
          ['title' => 'Java OOP Inventory System',  'tech' => 'Java',                    'logos' => ["$di/java/java-original.svg"]],
          ['title' => 'Interactive Quiz App',        'tech' => 'JavaScript · CSS',        'logos' => ["$di/javascript/javascript-original.svg", "$di/css3/css3-original.svg"]],
        ],
      ],
      'jhian' => [
        'name' => 'Jhian Ambert S. Cunanan',
        'projects' => [
          ['title' => 'Digital Art Showcase',    'tech' => 'Digital Art · Illustration', 'logos' => ["$di/figma/figma-original.svg"]],
          ['title' => 'Python Data Visualizer',  'tech' => 'Python · Matplotlib',        'logos' => ["$di/python/python-original.svg"]],
          ['title' => 'Responsive Landing Page', 'tech' => 'HTML · CSS',                 'logos' => ["$di/html5/html5-original.svg", "$di/css3/css3-original.svg"]],
        ],
      ],
      'alden' => [
        'name' => 'Alden Euan Raine B. Cruz',
        'projects' => [
          ['title' => 'Python Expense Tracker', 'tech' => 'Python',      'logos' => ["$di/python/python-original.svg"]],
          ['title' => 'PHP Student Portal',     'tech' => 'PHP · MySQL', 'logos' => ["$di/php/php-original.svg", "$di/mysql/mysql-original.svg"]],
          ['title' => 'CSS Animation Gallery',  'tech' => 'HTML · CSS',  'logos' => ["$di/html5/html5-original.svg", "$di/css3/css3-original.svg"]],
        ],
      ],
      'febbie' => [
        'name' => 'Febbie Ann C. Escoto',
        'projects' => [
          ['title' => 'UI Component Library',    'tech' => 'HTML · CSS',  'logos' => ["$di/html5/html5-original.svg", "$di/css3/css3-original.svg"]],
          ['title' => 'Python Grade Calculator', 'tech' => 'Python',      'logos' => ["$di/python/python-original.svg"]],
          ['title' => 'Design System Prototype', 'tech' => 'Figma · CSS', 'logos' => ["$di/figma/figma-original.svg", "$di/css3/css3-original.svg"]],
        ],
      ],
      'harry' => [
        'name' => 'Abdul-Harry H. Mohammad',
        'projects' => [
          ['title' => 'C++ Sorting Algorithm Visualizer', 'tech' => 'C++',         'logos' => ["$di/cplusplus/cplusplus-original.svg"]],
          ['title' => 'PHP Task Management App',          'tech' => 'PHP · MySQL', 'logos' => ["$di/php/php-original.svg", "$di/mysql/mysql-original.svg"]],
          ['title' => 'Python CLI File Organizer',        'tech' => 'Python',      'logos' => ["$di/python/python-original.svg"]],
        ],
      ],
      'justin' => [
        'name' => 'Justin M. Quiambao',
        'projects' => [
          ['title' => 'JavaScript Weather Dashboard', 'tech' => 'JavaScript · API',        'logos' => ["$di/javascript/javascript-original.svg"]],
          ['title' => 'Responsive Portfolio UI',      'tech' => 'HTML · CSS · JavaScript', 'logos' => ["$di/html5/html5-original.svg", "$di/css3/css3-original.svg", "$di/javascript/javascript-original.svg"]],
          ['title' => 'CSS Grid Layout Builder',      'tech' => 'HTML · CSS',              'logos' => ["$di/html5/html5-original.svg", "$di/css3/css3-original.svg"]],
        ],
      ],
      'andres' => [
        'name' => 'Andres Sebastian E. Soriano',
        'projects' => [
          ['title' => 'JavaScript To-Do Web App', 'tech' => 'JavaScript · HTML · CSS', 'logos' => ["$di/javascript/javascript-original.svg", "$di/html5/html5-original.svg", "$di/css3/css3-original.svg"]],
          ['title' => 'REST API Demo',             'tech' => 'JavaScript · Fetch API', 'logos' => ["$di/javascript/javascript-original.svg"]],
          ['title' => 'Responsive Blog Template',  'tech' => 'HTML · CSS',             'logos' => ["$di/html5/html5-original.svg", "$di/css3/css3-original.svg"]],
        ],
      ],
      'marian' => [
        'name' => 'Marian Sofie M. Suba',
        'projects' => [
          ['title' => 'PHP Photo Gallery CMS',      'tech' => 'PHP · MySQL',             'logos' => ["$di/php/php-original.svg", "$di/mysql/mysql-original.svg"]],
          ['title' => 'Java Desktop Scheduler',     'tech' => 'Java',                    'logos' => ["$di/java/java-original.svg"]],
          ['title' => 'Photography Portfolio Site', 'tech' => 'HTML · CSS · JavaScript', 'logos' => ["$di/html5/html5-original.svg", "$di/css3/css3-original.svg", "$di/javascript/javascript-original.svg"]],
        ],
      ],
    ];

    $member = $memberProjects[$person] ?? ['name' => ucwords(str_replace('-', ' ', $person)), 'projects' => []];
  @endphp

  <nav>
    <div class="nav-logo">GROUP 1</div>
    <ul class="nav-links">
      <li><a href="{{ route('welcome') }}">Home</a></li>
      <li><a href="{{ route('about') }}">About</a></li>
      <li><a href="{{ route('project') }}" class="active">Projects</a></li>
      <li><a href="{{ route('welcome') }}#contact">Contact</a></li>
      <li><button class="nav-btn" onclick="openModal()">Login</button></li>
    </ul>
  </nav>

  <p class="page-label">Projects &amp; Gallery Page</p>
  <h1 class="page-title">{{ $member['name'] }}</h1>

  <section class="proj-gallery">
    @foreach ($member['projects'] as $proj)
      <div class="proj-card">
        <div class="proj-card-img">
          <div class="proj-card-logos">
            @foreach ($proj['logos'] as $logo)
              <img src="{{ $logo }}" alt="tech logo" />
            @endforeach
          </div>
          <div class="proj-card-label">VIEW PROJECT</div>
        </div>
        <div class="proj-card-footer">
          <div class="proj-card-title">{{ $proj['title'] }}</div>
          <div class="proj-card-tech">{{ $proj['tech'] }}</div>
        </div>
      </div>
    @endforeach
  </section>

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
    function openModal() { document.getElementById('loginModal').classList.add('active'); }
    function closeModal() { document.getElementById('loginModal').classList.remove('active'); }
    function handleOverlayClick(e) { if (e.target === document.getElementById('loginModal')) closeModal(); }
    document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModal(); });
  </script>

  <footer>
    <p>© 2026 Group 1 Portfolio. All Rights Reserved.</p>
    <p>Built by Information Technology students of Mabalacat City College. This website showcases our skills, projects, and passion for web development and technology.</p>
  </footer>

</body>
</html>