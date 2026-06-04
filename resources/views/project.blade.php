<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Group 1 – Projects & Gallery</title>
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
      --accent2: #00b87a;
      --muted: #6b8f80;
      --border: rgba(0, 229, 160, 0.3);
      --text: #e8f4f0;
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

    /* ── HERO TEXT ── */
    .hero {
      text-align: center;
      padding: 64px 20px 40px;
    }

    .hero h1 {
      font-family: 'Archivo Black', sans-serif;
      font-size: clamp(2rem, 5vw, 3.2rem);
      font-weight: 900;
      letter-spacing: 4px;
      color: var(--accent);
      margin-bottom: 28px;
    }

    .hero p {
      max-width: 780px;
      margin: 0 auto;
      color: var(--text);
      font-size: clamp(0.95rem, 1.8vw, 1.05rem);
      line-height: 1.75;
      font-weight: 400;
    }

    /* ── GALLERY GRID ── */
    .gallery {
      max-width: 1200px;
      margin: 50px auto 80px;
      padding: 0 30px;
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 24px;
    }

    /* ── PROJECT CARD ── */
    .card {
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

    .card:hover {
      transform: translateY(-6px);
      box-shadow: 0 12px 40px rgba(0, 229, 160, 0.25);
    }

    .card-img {
      width: 100%;
      aspect-ratio: 3 / 3.5;
      position: relative;
      overflow: hidden;
      display: flex;
      align-items: flex-end;
      padding: 24px;
      background: #0b1e2d center/cover no-repeat;
      transition: background 0.4s ease;
    }

    .card-img::before {
      content: '';
      position: absolute;
      inset: 0;
      background: linear-gradient(to top, rgba(0, 229, 160, 0.85), rgba(0, 229, 160, 0.28), transparent 60%);
      opacity: 0;
      transition: opacity 0.4s ease;
    }

    .card:hover .card-img::before {
      opacity: 1;
    }

    .card-label {
      position: relative;
      z-index: 1;
      font-family: 'Inter', sans-serif;
      font-size: 1rem;
      font-weight: 700;
      letter-spacing: 1.5px;
      color: #071812;
      transform: translateY(18px);
      opacity: 0;
      transition: transform 0.4s ease, opacity 0.4s ease;
    }

    .card:hover .card-label {
      transform: translateY(0);
      opacity: 1;
    }

    .card-footer {
      padding: 14px 18px;
      border-top: 1px solid rgba(0, 229, 160, 0.15);
    }

    .card-name {
      font-family: 'Archivo Black', sans-serif;
      font-size: 1rem;
      font-weight: 900;
      letter-spacing: 1px;
      color: var(--text-white);
      text-transform: uppercase;
    }

    .card-role {
      font-family: 'Inter', sans-serif;
      font-size: 0.72rem;
      color: var(--teal);
      margin-top: 2px;
    }

    /* ── RESPONSIVE ── */
    @media (max-width: 860px) {
      .gallery { grid-template-columns: repeat(2, 1fr); }
      nav { padding: 14px 20px; }
      .nav-links { gap: 20px; }
    }
    @media (max-width: 540px) {
      .gallery { grid-template-columns: 1fr; }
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

  <!-- NAV -->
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

  <!-- HERO -->
  <section class="hero">
    <h1>PROJECTS &amp; GALLERY PAGE</h1>
    <p>
      Welcome to our Projects &amp; Gallery section. Here, you can explore a collection of projects that
      showcase our skills, creativity, and knowledge in Information Technology. Each project reflects our
      learning experiences and dedication to creativity, developing practical and innovative solutions.
    </p>
  </section>

  <!-- GALLERY -->
  <section class="gallery">
    <a href="{{ route('clickedproject', ['person' => 'arcie']) }}" class="card">
      <div class="card-img" style="background-image: url('{{ asset('images/members/John Arcie B. Abacial/IMG_2731.jpg') }}');"><div class="card-label">VIEW PROJECTS</div></div>
      <div class="card-footer">
        <div class="card-name">John Arcie B. Abacial</div>
        <div class="card-role">BSIT Student</div>
      </div>
    </a>
    <a href="{{ route('clickedproject', ['person' => 'jhian']) }}" class="card">
      <div class="card-img" style="background-image: url('{{ asset('images/members/Jhian Ambert S. Cunanan/54a51ce6-f2cb-4035-b2f4-f407543dbdec.jfif') }}');"><div class="card-label">VIEW PROJECTS</div></div>
      <div class="card-footer">
        <div class="card-name">Jhian Ambert S. Cunanan</div>
        <div class="card-role">BSIT Student</div>
      </div>
    </a>
    <a href="{{ route('clickedproject', ['person' => 'alden']) }}" class="card">
      <div class="card-img" style="background-image: url('{{ asset('images/members/Alden Euan Raine B. Cruz/4ed4664c-7acd-4283-a69d-bbe571ffb078.jfif') }}');"><div class="card-label">VIEW PROJECTS</div></div>
      <div class="card-footer">
        <div class="card-name">Alden Euan Raine B. Cruz</div>
        <div class="card-role">BSIT Student</div>
      </div>
    </a>
    <a href="{{ route('clickedproject', ['person' => 'febbie']) }}" class="card">
      <div class="card-img" style="background-image: url('{{ asset('images/members/Febbie Ann C. Escoto/364fa876-5bf8-4b44-85b4-f402ec65f4a4.jfif') }}');"><div class="card-label">VIEW PROJECTS</div></div>
      <div class="card-footer">
        <div class="card-name">Febbie Ann C. Escoto</div>
        <div class="card-role">BSIT Student</div>
      </div>
    </a>
    <a href="{{ route('clickedproject', ['person' => 'harry']) }}" class="card">
      <div class="card-img" style="background-image: url('{{ asset('images/members/Abdul-Harry H. Mohammad/7955a6f2-40c0-4629-b4fe-0b3c33eeec90.jfif') }}');"><div class="card-label">VIEW PROJECTS</div></div>
      <div class="card-footer">
        <div class="card-name">Abdul-Harry H. Mohammad</div>
        <div class="card-role">BSIT Student</div>
      </div>
    </a>
    <a href="{{ route('clickedproject', ['person' => 'justin']) }}" class="card">
      <div class="card-img" style="background-image: url('{{ asset('images/members/Justin M. Quiambao/j.jpg') }}');"><div class="card-label">VIEW PROJECTS</div></div>
      <div class="card-footer">
        <div class="card-name">Justin M. Quiambao</div>
        <div class="card-role">BSIT Student</div>
      </div>
    </a>
    <a href="{{ route('clickedproject', ['person' => 'andres']) }}" class="card">
      <div class="card-img" style="background-image: url('{{ asset('images/members/Andres Sebastian E. Soriano/45b1cc8b-0f89-4f68-9a4d-db6fb9ee179c.jfif') }}');"><div class="card-label">VIEW PROJECTS</div></div>
      <div class="card-footer">
        <div class="card-name">Andres Sebastian E. Soriano</div>
        <div class="card-role">BSIT Student</div>
      </div>
    </a>
    <a href="{{ route('clickedproject', ['person' => 'marian']) }}" class="card">
      <div class="card-img" style="background-image: url('{{ asset('images/members/Marian Sofie M. Suba/image_1.png') }}');"><div class="card-label">VIEW PROJECTS</div></div>
      <div class="card-footer">
        <div class="card-name">Marian Sofie M. Suba</div>
        <div class="card-role">BSIT Student</div>
      </div>
    </a>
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