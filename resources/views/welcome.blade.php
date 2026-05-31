<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Group 1 Portfolio</title>
  <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&family=Share+Tech+Mono&family=Rajdhani:wght@400;600;700&family=Orbitron:wght@700&display=swap" rel="stylesheet"/>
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

    body {
      background-color: var(--bg-dark);
      color: var(--text-white);
      font-family: 'Rajdhani', sans-serif;
      min-height: 100vh;
      overflow-x: hidden;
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

    .nav-links a.active {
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

    /* HERO */
    .hero {
      position: relative;
      z-index: 1;
      padding: 80px 0 60px;
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    .hero-banner {
      width: 100%;
      background: linear-gradient(90deg, #006b50 0%, var(--teal) 40%, var(--teal) 60%, #006b50 100%);
      padding: 40px 0;
      text-align: center;
      margin-bottom: 56px;
      position: relative;
      overflow: hidden;
    }

    .hero-banner::before {
      content: '';
      position: absolute;
      inset: 0;
      background: linear-gradient(90deg, #003d2e 0%, transparent 20%, transparent 80%, #003d2e 100%);
    }

    .hero-banner h1 {
      font-family: 'Press Start 2P', monospace;
      font-size: clamp(1.4rem, 3.5vw, 2.4rem);
      color: #071812;
      letter-spacing: 2px;
      line-height: 1.4;
      position: relative;
      z-index: 1;
      text-shadow: 0 2px 0 rgba(0,0,0,0.2);
    }

    .hero-content {
      text-align: center;
      max-width: 680px;
      padding: 0 24px;
    }

    .hero-content h2 {
      font-family: 'Rajdhani', sans-serif;
      font-size: 1.5rem;
      font-weight: 700;
      letter-spacing: 3px;
      color: var(--text-white);
      margin-bottom: 20px;
      text-transform: uppercase;
    }

    .hero-content p {
      font-family: 'Share Tech Mono', monospace;
      font-size: 0.92rem;
      color: #a8c9be;
      line-height: 1.85;
      margin-bottom: 36px;
    }

    .btn-cta {
      display: inline-block;
      background: var(--teal);
      color: #071812;
      font-family: 'Rajdhani', sans-serif;
      font-size: 1.05rem;
      font-weight: 700;
      letter-spacing: 1.5px;
      padding: 14px 36px;
      border-radius: 6px;
      border: none;
      cursor: pointer;
      text-decoration: none;
      transition: background 0.2s, transform 0.15s, box-shadow 0.2s;
      box-shadow: 0 0 24px rgba(0, 229, 160, 0.25);
    }

    .btn-cta:hover {
      background: var(--teal-dark);
      transform: translateY(-2px);
      box-shadow: 0 0 36px rgba(0, 229, 160, 0.4);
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
      font-family: 'Rajdhani', sans-serif;
      font-size: 1.9rem;
      font-weight: 700;
      color: var(--text-white);
      text-align: center;
      margin-bottom: 32px;
      letter-spacing: 1px;
    }

    .form-group {
      margin-bottom: 18px;
    }

    .form-group label {
      display: block;
      font-family: 'Share Tech Mono', monospace;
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
      font-family: 'Share Tech Mono', monospace;
      font-size: 0.92rem;
      outline: none;
      transition: border-color 0.2s, box-shadow 0.2s;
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
      font-family: 'Rajdhani', sans-serif;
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

    .btn-submit:hover {
      background: var(--teal-dark);
      transform: translateY(-1px);
    }

    .forgot-link {
      display: block;
      text-align: center;
      margin-top: 16px;
      font-family: 'Share Tech Mono', monospace;
      font-size: 0.78rem;
      color: var(--text-muted);
      text-decoration: none;
      transition: color 0.2s;
    }

    .forgot-link:hover { color: var(--teal); }

    /* GLOW CORNER ACCENTS ON MODAL */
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

    /* MEMBERS SECTION */
    .members-section {
      position: relative;
      z-index: 1;
      width: 100%;
      min-height: 100vh;
      padding: 60px 70px;
    }

    .title {
      text-align: center;
      margin-bottom: 50px;
    }

    .title h1 {
      display: inline-block;
      font-family: 'Orbitron', sans-serif;
      font-size: 45px;
      position: relative;
    }

    .title h1::after {
      content: '';
      position: absolute;
      left: 0;
      bottom: -10px;
      width: 100%;
      height: 4px;
      background: transparent;
      transition: background 0.15s ease;
    }

    .title:hover h1::after {
      background: var(--teal);
    }

    .members-container {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 24px;
      max-width: 1200px;
      margin: 0 auto;
      justify-items: center;
    }

    .member-card {
      display: block;
      width: 100%;
      max-width: 260px;
      aspect-ratio: 3 / 4;
      position: relative;
      overflow: hidden;
      background: #ddd;
      cursor: pointer;
      color: inherit;
      text-decoration: none;
    }

    .member-card img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: 0.5s;
    }

    .overlay {
      position: absolute;
      inset: 0;
      background: linear-gradient(
        to top,
        rgba(0, 229, 160, 0.95),
        rgba(0, 229, 160, 0.3),
        transparent
      );
      display: flex;
      align-items: flex-end;
      padding: 20px;
      opacity: 0;
      transition: 0.4s ease;
    }

    .overlay h2 {
      font-size: 24px;
      font-weight: 700;
      transform: translateY(20px);
      transition: 0.4s ease;
    }

    .member-card:hover .overlay {
      opacity: 1;
    }

    .member-card:hover .overlay h2 {
      transform: translateY(0);
    }

    .member-card:hover img {
      transform: scale(1.05);
    }

    @media(max-width: 950px){
      .members-container {
        grid-template-columns: repeat(2, 1fr);
      }
    }

    @media(max-width: 650px){
      .members-section {
        padding: 40px 20px;
      }

      .members-container {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>
<body>

  <!-- NAV -->
  <nav>
    <a class="nav-logo" href="#">GROUP 1</a>
    <ul class="nav-links">
      <li><a href="{{ route('welcome') }}" class="active">Home</a></li>
      <li><a href="{{ route('about') }}">About</a></li>
      <li><a href="{{ route('project') }}">Projects</a></li>
      <li><a href="{{ route('contact') }}">Contact</a></li>
      <li><button class="btn-login" onclick="openModal()">Login</button></li>
    </ul>
  </nav>

  <!-- HERO -->
  <main class="hero">
    <div class="hero-banner">
      <h1>WE ARE THE GROUP 1</h1>
    </div>
    <div class="hero-content">
      <h2>WELCOME TO OUR PORTFOLIO!!</h2>
      <p>
        This website compiles the individual portfolios of each member,
        showcasing our skills, projects, achievements, and experiences in
        Information Technology. Explore our work and discover our passion
        for coding, design, and development.
      </p>
      <a href="#members-section" class="btn-cta">Meet the Members</a>
    </div>
  </main>

  <!-- LOGIN MODAL -->
  <div class="modal-overlay" id="loginModal" onclick="handleOverlayClick(event)">
    <div class="modal">
      <button class="modal-close" onclick="closeModal()" aria-label="Close">&times;</button>
      <h2>Log in</h2>
      <div class="form-group">
        <label for="email">Email Address:</label>
        <input type="email" id="email" placeholder="Alden@mcc.edu.ph" autocomplete="email"/>
      </div>
      <div class="form-group">
        <label for="password">Password :</label>
        <input type="password" id="password" placeholder="••••••••" autocomplete="current-password"/>
      </div>
      <button class="btn-submit">Log in</button>
      <a href="#" class="forgot-link">Forgot Password?</a>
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

  <!-- MEMBERS SECTION -->
  <section class="members-section" id="members-section">
    <div class="title">
      <h1>MEMBERS</h1>
    </div>

    <div class="members-container">
      <a href="{{ route('about') }}#arcie" class="member-card">
        <img src="placeholder.png" alt="ARCIE"/>
        <div class="overlay">
          <h2>JOHN ARCIE B. ABACIAL</h2>
        </div>
      </a>

      <a href="{{ route('about') }}#jhian" class="member-card">
        <img src="placeholder.png" alt="JHIAN"/>
        <div class="overlay">
          <h2>JHIAN AMBERT S. CUNANAN</h2>
        </div>
      </a>

      <a href="{{ route('about') }}#alden" class="member-card">
        <img src="placeholder.png" alt="ALDEN"/>
        <div class="overlay">
          <h2>ALDEN EUAN RAINE B. CRUZ</h2>
        </div>
      </a>

      <a href="{{ route('about') }}#febbie" class="member-card">
        <img src="placeholder.png" alt="FEBBIE"/>
        <div class="overlay">
          <h2>FEBBIE ANN C. ESCOTO</h2>
        </div>
      </a>

      <a href="{{ route('about') }}#harry" class="member-card">
        <img src="placeholder.png" alt="HARRY"/>
        <div class="overlay">
          <h2>ABDUL-HARRY H. MOHAMMAD</h2>
        </div>
      </a>

      <a href="{{ route('about') }}#justin" class="member-card">
        <img src="placeholder.png" alt="JUSTIN"/>
        <div class="overlay">
          <h2>JUSTIN M. QUIAMBAO</h2>
        </div>
      </a>

      <a href="{{ route('about') }}#andres" class="member-card">
        <img src="placeholder.png" alt="ANDRES"/>
        <div class="overlay">
          <h2>ANDRES SEBASTIAN E. SORIANO</h2>
        </div>
      </a>

      <a href="{{ route('about') }}#marian" class="member-card">
        <img src="placeholder.png" alt="MARIAN"/>
        <div class="overlay">
          <h2>MARIAN SOFIE M. SUBA</h2>
        </div>
      </a>
    </div>
  </section>

</body>
</html>