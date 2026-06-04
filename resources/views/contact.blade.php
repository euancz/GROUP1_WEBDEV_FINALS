<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Group 1 – Contact</title>
  <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&family=Share+Tech+Mono&family=Rajdhani:wght@400;600;700&family=Orbitron:wght@700&display=swap" rel="stylesheet"/>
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
      /* Aliases for compatibility */
      --accent: #00e5a0;
      --accent2: #00b87a;
      --muted: #6b8f80;
      --border: rgba(0, 229, 160, 0.25);
      --card: #0d1a2a;
      --surface: #0a1520;
      --input-bg: #e8f0f8;
      --modal-bg: #0a1e2e;
      --input-bg: #0d2336;
      --border: rgba(0, 229, 160, 0.3);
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

    /* ── HERO BANNER ── */
    .hero {
      background: linear-gradient(135deg, #00e5a0 0%, #009e70 40%, #0a3d2e 100%);
      text-align: center;
      padding: 52px 20px;
      position: relative;
      overflow: hidden;
    }
    .hero::before {
      content: '';
      position: absolute;
      inset: 0;
      background: radial-gradient(ellipse at 50% 120%, rgba(0,0,0,0.4) 0%, transparent 70%);
    }
    .hero h1 {
      font-family: 'Rajdhani', sans-serif;
      font-size: clamp(2.4rem, 6vw, 3.6rem);
      font-weight: 700;
      letter-spacing: 6px;
      color: #0a1f14;
      position: relative;
      text-shadow: 0 2px 8px rgba(255,255,255,0.15);
    }

    /* ── MAIN CONTENT ── */
    .content {
      max-width: 1060px;
      margin: 0 auto;
      padding: 60px 30px 80px;
      display: grid;
      grid-template-columns: 1fr 2px 1.4fr;
      gap: 0 40px;
      align-items: start;
    }

    /* vertical divider */
    .divider {
      background: linear-gradient(to bottom, transparent, var(--accent), transparent);
      align-self: stretch;
      min-height: 380px;
    }

    /* ── LEFT PANEL ── */
    .left h2 {
      font-family: 'Rajdhani', sans-serif;
      font-size: 2rem;
      font-weight: 700;
      margin-bottom: 18px;
    }
    .left p {
      color: var(--muted);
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
      background: rgba(0,229,160,0.12);
      border-radius: 10px;
    }

    .info-icon svg {
      width: 22px;
      height: 22px;
      fill: var(--accent);
    }

    .info-label {
      font-family: 'Rajdhani', sans-serif;
      font-weight: 700;
      font-size: 0.95rem;
      letter-spacing: 0.5px;
    }

    .info-value {
      color: var(--muted);
      font-size: 0.82rem;
    }

    /* ── RIGHT FORM ── */
    .form-card {
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: 14px;
      padding: 32px 28px;
      display: flex;
      flex-direction: column;
      gap: 16px;
    }

    .form-row {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 14px;
    }

    input, textarea {
      width: 100%;
      background: var(--input-bg);
      border: none;
      border-radius: 8px;
      padding: 13px 16px;
      font-family: 'Barlow', sans-serif;
      font-size: 0.9rem;
      color: #1a2a3a;
      outline: none;
      transition: box-shadow .2s;
    }
    input::placeholder, textarea::placeholder {
      color: #7a94ab;
    }
    input:focus, textarea:focus {
      box-shadow: 0 0 0 2px var(--accent);
    }

    textarea {
      resize: vertical;
      min-height: 130px;
    }

    .submit-btn {
      background: var(--accent);
      color: #051a0e;
      border: none;
      border-radius: 8px;
      padding: 15px;
      font-family: 'Rajdhani', sans-serif;
      font-size: 1.05rem;
      font-weight: 700;
      letter-spacing: 3px;
      cursor: pointer;
      transition: background .2s, transform .15s, box-shadow .2s;
    }
    .submit-btn:hover {
      background: var(--accent2);
      transform: translateY(-2px);
      box-shadow: 0 8px 24px rgba(0,229,160,0.3);
    }

    .submit-btn:active { transform: translateY(0); }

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

    @keyframes modalIn { from { opacity: 0; transform: translateY(-18px) scale(0.97); } to { opacity: 1; transform: translateY(0) scale(1); } }
    .modal-close { position: absolute; top: 16px; right: 18px; background: none; border: none; color: var(--text-muted); font-size: 1.4rem; cursor: pointer; line-height: 1; transition: color 0.2s; }
    .modal-close:hover { color: var(--teal); }
    .modal h2 { font-family: 'Rajdhani', sans-serif; font-size: 1.9rem; font-weight: 700; color: var(--text-white); text-align: center; margin-bottom: 32px; letter-spacing: 1px; }
    .form-group { margin-bottom: 18px; }
    .form-group label { display: block; font-family: 'Share Tech Mono', monospace; font-size: 0.78rem; color: #7ab0a0; margin-bottom: 8px; letter-spacing: 0.5px; }
    .form-group input { width: 100%; background: var(--input-bg); border: 1px solid rgba(0, 229, 160, 0.2); border-radius: 6px; padding: 14px 16px; color: var(--text-white); font-family: 'Share Tech Mono', monospace; font-size: 0.92rem; outline: none; transition: border-color 0.2s, box-shadow 0.2s; }
    .form-group select { width: 100%; background: var(--input-bg); border: 1px solid rgba(0, 229, 160, 0.2); border-radius: 6px; padding: 14px 16px; color: var(--text-white); font-family: 'Share Tech Mono', monospace; font-size: 0.92rem; outline: none; transition: border-color 0.2s, box-shadow 0.2s; cursor: pointer; }
    .form-group input:focus { border-color: var(--teal); box-shadow: 0 0 0 3px rgba(0, 229, 160, 0.1); }
    .form-group input::placeholder { color: var(--text-muted); }
    .btn-submit { width: 100%; background: var(--teal); color: #071812; font-family: 'Rajdhani', sans-serif; font-size: 1.1rem; font-weight: 700; letter-spacing: 2px; padding: 14px; border-radius: 6px; border: none; cursor: pointer; margin-top: 10px; transition: background 0.2s, transform 0.15s; }
    .btn-submit:hover { background: var(--teal-dark); transform: translateY(-1px); }
    .forgot-link { display: block; text-align: center; margin-top: 16px; font-family: 'Share Tech Mono', monospace; font-size: 0.78rem; color: var(--text-muted); text-decoration: none; transition: color 0.2s; }
    .forgot-link:hover { color: var(--teal); }
    .modal::before, .modal::after { content: ''; position: absolute; width: 60px; height: 60px; border-color: var(--teal); border-style: solid; opacity: 0.5; }
    .modal::before { top: -1px; left: -1px; border-width: 2px 0 0 2px; border-radius: 12px 0 0 0; }
    .modal::after { bottom: -1px; right: -1px; border-width: 0 2px 2px 0; border-radius: 0 0 12px 0; }

    /* ── RESPONSIVE ── */
    @media (max-width: 780px) {
      nav { padding: 14px 20px; }
      .nav-links { gap: 20px; }

      .content {
        grid-template-columns: 1fr;
        gap: 40px 0;
        padding: 40px 20px 60px;
      }
      .divider { display: none; }
      .left p { max-width: 100%; }
    }

    /* FOOTER */
    footer {
      border-top: 1px solid var(--border);
      margin-top: 48px;
      padding-top: 20px;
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
    <div class="nav-logo">GROUP 1</div>
    <ul class="nav-links">
      <li><a href="{{ route('welcome') }}">Home</a></li>
      <li><a href="{{ route('about') }}">About</a></li>
      <li><a href="{{ route('project') }}">Projects</a></li>
      <li><a href="{{ route('contact') }}" class="active">Contact</a></li>
      <li><button class="nav-btn" onclick="openModal()">Login</button></li>
    </ul>
  </nav>

  <!-- HERO -->
  <section class="hero">
    <h1>CONTACT US</h1>
  </section>

  <!-- MAIN -->
  <main class="content">

    <!-- LEFT -->
    <div class="left">
      <h2>Get in Touch</h2>
      <p>Have a question, suggestion, or message for us? We'd love to hear from you. Feel free to reach out using the contact form below, and we'll get back to you as soon as possible.</p>

      <div class="info-grid">
        <!-- Facebook -->
        <div class="info-item">
          <div class="info-icon">
            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
              <path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878V14.89h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z"/>
            </svg>
          </div>
          <span class="info-label">Facebook</span>
          <span class="info-value">Group ONE since day One</span>
        </div>

        <!-- Email -->
        <div class="info-item">
          <div class="info-icon">
            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
              <path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4-8 5-8-5V6l8 5 8-5v2z"/>
            </svg>
          </div>
          <span class="info-label">Email Address</span>
          <span class="info-value">Group1@gmail.com</span>
        </div>

        <!-- Phone -->
        <div class="info-item">
          <div class="info-icon">
            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
              <path d="M6.62 10.79a15.053 15.053 0 006.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1C10.29 21 3 13.71 3 4.99 3 4.44 3.45 4 4 4h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.24 1.02l-2.21 2.2z"/>
            </svg>
          </div>
          <span class="info-label">Phone Number</span>
          <span class="info-value">+63 948 345 8786</span>
        </div>

        <!-- Location -->
        <div class="info-item">
          <div class="info-icon">
            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
              <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5S10.62 6.5 12 6.5s2.5 1.12 2.5 2.5S13.38 11.5 12 11.5z"/>
            </svg>
          </div>
          <span class="info-label">Our Location</span>
          <span class="info-value">Mabalacat City College</span>
        </div>
      </div>
    </div>

    <!-- DIVIDER -->
    <div class="divider"></div>

    <!-- RIGHT FORM -->
    <div class="form-card">
      <div class="form-row">
        <input type="text" placeholder="First Name" />
        <input type="text" placeholder="Last Name" />
      </div>
      <input type="email" placeholder="Email Address" />
      <input type="tel" placeholder="Phone Number" />
      <textarea placeholder="Comments"></textarea>
      <button class="submit-btn">SUBMIT</button>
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