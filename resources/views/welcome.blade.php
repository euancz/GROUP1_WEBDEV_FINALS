<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Group 1 Portfolio</title>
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

    .nav-links a.active {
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
      font-size: clamp(2rem, 5vw, 3.4rem);
      color: #071812;
      letter-spacing: 0.3px;
      word-spacing: -6px;
      line-height: 1.2;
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
      font-family: 'Inter', sans-serif;
      font-size: 1.5rem;
      font-weight: 700;
      letter-spacing: 3px;
      color: var(--text-white);
      margin-bottom: 20px;
      text-transform: uppercase;
    }

    .hero-content p {
      font-family: 'Inter', monospace;
      font-size: 1.10rem;
      color: #a8c9be;
      line-height: 1.85;
      margin-bottom: 36px;
    }

    .btn-cta {
      display: inline-block;
      background: var(--teal);
      color: #071812;
      font-family: 'Inter', sans-serif;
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
      font-family: 'Archivo Black', sans-serif;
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

    .btn-submit:hover {
      background: var(--teal-dark);
      transform: translateY(-1px);
    }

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
      font-weight: 500;
      display: inline-block;
      font-family: 'Press Start 2P', monospace;
      font-size: 40px;
      position: relative;
    }

    .title h1::after {
      content: '';
      position: absolute;
      left: 0;
      bottom: -10px;
      width: 100%;
      height: 4px;
      background: var(--teal);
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
      color: #051826;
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

    /* ── CONTACT SECTION ── */
    .contact-section {
      position: relative;
      z-index: 1;
      width: 100%;
      padding: 80px 0 0;
    }

    .contact-hero {
      background: linear-gradient(90deg, #006b50 0%, var(--teal) 40%, var(--teal) 60%, #006b50 100%);
      text-align: center;
      padding: 40px 0;
      position: relative;
      overflow: hidden;
    }
    .contact-hero::before {
      content: '';
      position: absolute;
      inset: 0;
      background: linear-gradient(90deg, #003d2e 0%, transparent 20%, transparent 80%, #003d2e 100%);
    }
    .contact-hero h2 {
      font-family: 'Press Start 2P', monospace;
      font-size: clamp(1.4rem, 4vw, 2.4rem);
      font-weight: normal;
      letter-spacing: 0.3px;
      color: #071812;
      position: relative;
      z-index: 1;
      text-shadow: 0 2px 0 rgba(0,0,0,0.2);
    }

    .contact-content {
      max-width: 1060px;
      margin: 0 auto;
      padding: 60px 30px 80px;
      display: grid;
      grid-template-columns: 1fr 2px 1.4fr;
      gap: 0 40px;
      align-items: start;
    }

    .contact-divider {
      background: linear-gradient(to bottom, transparent, var(--teal), transparent);
      align-self: stretch;
      min-height: 380px;
    }

    .contact-left h3 {
      font-family: 'Inter', sans-serif;
      font-size: 2rem;
      font-weight: 700;
      margin-bottom: 18px;
      color: var(--text-white);
    }
    .contact-left p {
      color: var(--text-muted);
      font-size: 0.9rem;
      line-height: 1.7;
      max-width: 340px;
      margin-bottom: 36px;
    }

    .info-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 28px 20px;
    }

    .info-item {
      display: flex;
      flex-direction: column;
      align-items: center;
      text-align: center;
      gap: 8px;
    }

    .info-icon {
      width: 44px;
      height: 44px;
      display: flex;
      align-items: center;
      justify-content: center;
      background: rgba(0, 229, 160, 0.12);
      border-radius: 10px;
    }
    .info-icon svg { width: 22px; height: 22px; fill: var(--teal); }

    .info-label {
      font-family: 'Inter', sans-serif;
      font-weight: 700;
      font-size: 0.95rem;
      letter-spacing: 0.5px;
      color: var(--text-white);
    }

    .info-value {
      color: var(--text-muted);
      font-size: 0.82rem;
    }

    .contact-form-card {
      background: #0d1a2a;
      border: 1px solid var(--border);
      border-radius: 14px;
      padding: 32px 28px;
      display: flex;
      flex-direction: column;
      gap: 16px;
    }

    .contact-form-row {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 14px;
    }

    .contact-form-card input,
    .contact-form-card textarea {
      width: 100%;
      background: #0d2336;
      border: 1px solid rgba(0, 229, 160, 0.2);
      border-radius: 8px;
      padding: 13px 16px;
      font-family: 'Inter', sans-serif;
      font-size: 0.9rem;
      color: var(--text-white);
      outline: none;
      transition: box-shadow 0.2s, border-color 0.2s;
    }
    .contact-form-card input::placeholder,
    .contact-form-card textarea::placeholder { color: var(--text-muted); }
    .contact-form-card input:focus,
    .contact-form-card textarea:focus {
      border-color: var(--teal);
      box-shadow: 0 0 0 3px rgba(0, 229, 160, 0.1);
    }

    .contact-form-card textarea {
      resize: vertical;
      min-height: 130px;
    }

    .contact-submit-btn {
      background: var(--teal);
      color: #051a0e;
      border: none;
      border-radius: 8px;
      padding: 15px;
      font-family: 'Inter', sans-serif;
      font-size: 1.05rem;
      font-weight: 700;
      letter-spacing: 3px;
      cursor: pointer;
      transition: background 0.2s, transform 0.15s, box-shadow 0.2s;
    }
    .contact-submit-btn:hover {
      background: var(--teal-dark);
      transform: translateY(-2px);
      box-shadow: 0 8px 24px rgba(0, 229, 160, 0.3);
    }

    @media (max-width: 780px) {
      .contact-content {
        grid-template-columns: 1fr;
        gap: 40px 0;
        padding: 40px 20px 60px;
      }
      .contact-divider { display: none; }
      .contact-left p { max-width: 100%; }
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
    <a class="nav-logo" href="#">GROUP 1</a>
    <ul class="nav-links">
      <li><a href="{{ route('welcome') }}" class="active">Home</a></li>
      <li><a href="{{ route('about') }}">About</a></li>
      <li><a href="{{ route('project') }}">Projects</a></li>
      <li><a href="#contact">Contact</a></li>
      <li><button class="btn-login" onclick="openModal()">Login</button></li>
    </ul>
  </nav>

  <!-- HERO -->
  <main class="hero">
    <div class="hero-banner">
      <h1>WE ARE THE GROUP 1</h1>
    </div>
    <div class="hero-content">
      <h2>WELCOME TO OUR PORTFOLIO!</h2>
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

  <!-- MEMBERS SECTION -->
  <section class="members-section" id="members-section">
    <div class="title">
      <h1>MEMBERS</h1>
    </div>

    <div class="members-container">
      <a href="{{ route('about') }}#arcie" class="member-card">
        <img src="{{ asset('images/members/John Arcie B. Abacial/710756426_2081464612807050_7431442661231744744_n.jpg') }}" alt="ARCIE"/>
        <div class="overlay">
          <h2>JOHN ARCIE B. ABACIAL</h2>
        </div>
      </a>

      <a href="{{ route('about') }}#jhian" class="member-card">
        <img src="{{ asset('images/members/Jhian Ambert S. Cunanan/54a51ce6-f2cb-4035-b2f4-f407543dbdec.jfif') }}" alt="JHIAN"/>
        <div class="overlay">
          <h2>JHIAN AMBERT S. CUNANAN</h2>
        </div>
      </a>

      <a href="{{ route('about') }}#alden" class="member-card">
        <img src="{{ asset('images/members/Alden Euan Raine B. Cruz/4ed4664c-7acd-4283-a69d-bbe571ffb078.jfif') }}" alt="ALDEN"/>
        <div class="overlay">
          <h2>ALDEN EUAN RAINE B. CRUZ</h2>
        </div>
      </a>

      <a href="{{ route('about') }}#febbie" class="member-card">
        <img src="{{ asset('images/members/Febbie Ann C. Escoto/364fa876-5bf8-4b44-85b4-f402ec65f4a4.jfif') }}" alt="FEBBIE"/>
        <div class="overlay">
          <h2>FEBBIE ANN C. ESCOTO</h2>
        </div>
      </a>

      <a href="{{ route('about') }}#harry" class="member-card">
        <img src="{{ asset('images/members/Abdul-Harry H. Mohammad/7955a6f2-40c0-4629-b4fe-0b3c33eeec90.jfif') }}" alt="HARRY"/>
        <div class="overlay">
          <h2>ABDUL-HARRY H. MOHAMMAD</h2>
        </div>
      </a>

      <a href="{{ route('about') }}#justin" class="member-card">
        <img src="{{ asset('images/members/Justin M. Quiambao/j.jpg') }}" alt="JUSTIN"/>
        <div class="overlay">
          <h2>JUSTIN M. QUIAMBAO</h2>
        </div>
      </a>

      <a href="{{ route('about') }}#andres" class="member-card">
        <img src="{{ asset('images/members/Andres Sebastian E. Soriano/45b1cc8b-0f89-4f68-9a4d-db6fb9ee179c.jfif') }}" alt="ANDRES"/>
        <div class="overlay">
          <h2>ANDRES SEBASTIAN E. SORIANO</h2>
        </div>
      </a>

      <a href="{{ route('about') }}#marian" class="member-card">
        <img src="{{ asset('images/members/Marian Sofie M. Suba/image_1.png') }}" alt="MARIAN"/>
        <div class="overlay">
          <h2>MARIAN SOFIE M. SUBA</h2>
        </div>
      </a>
    </div>
  </section>

  <!-- CONTACT SECTION -->
  <section class="contact-section" id="contact">
    <div class="contact-hero">
      <h2>CONTACT US</h2>
    </div>

    <div class="contact-content">

      <!-- LEFT -->
      <div class="contact-left">
        <h3>Get in Touch</h3>
        <p>Have a question, suggestion, or message for us? We'd love to hear from you. Feel free to reach out using the contact form and we'll get back to you as soon as possible.</p>

        <div class="info-grid">
          <div class="info-item">
            <div class="info-icon">
              <svg viewBox="0 0 24 24"><path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878V14.89h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z"/></svg>
            </div>
            <span class="info-label">Facebook</span>
            <span class="info-value">Group ONE since day One</span>
          </div>

          <div class="info-item">
            <div class="info-icon">
              <svg viewBox="0 0 24 24"><path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4-8 5-8-5V6l8 5 8-5v2z"/></svg>
            </div>
            <span class="info-label">Email Address</span>
            <span class="info-value">Group1@gmail.com</span>
          </div>

          <div class="info-item">
            <div class="info-icon">
              <svg viewBox="0 0 24 24"><path d="M6.62 10.79a15.053 15.053 0 006.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1C10.29 21 3 13.71 3 4.99 3 4.44 3.45 4 4 4h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.24 1.02l-2.21 2.2z"/></svg>
            </div>
            <span class="info-label">Phone Number</span>
            <span class="info-value">+63 948 345 8786</span>
          </div>

          <div class="info-item">
            <div class="info-icon">
              <svg viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5S10.62 6.5 12 6.5s2.5 1.12 2.5 2.5S13.38 11.5 12 11.5z"/></svg>
            </div>
            <span class="info-label">Our Location</span>
            <span class="info-value">Mabalacat City College</span>
          </div>
        </div>
      </div>

      <!-- DIVIDER -->
      <div class="contact-divider"></div>

      <!-- RIGHT FORM -->
      <div class="contact-form-card">
        <div class="contact-form-row">
          <input type="text" placeholder="First Name" />
          <input type="text" placeholder="Last Name" />
        </div>
        <input type="email" placeholder="Email Address" />
        <input type="tel" placeholder="Phone Number" />
        <textarea placeholder="Comments"></textarea>
        <button class="contact-submit-btn">SUBMIT</button>
      </div>

    </div>
  </section>

  <footer>
    <p>© 2026 Group 1 Portfolio. All Rights Reserved.</p>
    <p>Built by Information Technology students of Mabalacat City College. This website showcases our skills, projects, and passion for web development and technology.</p>
  </footer>

</body>
</html>