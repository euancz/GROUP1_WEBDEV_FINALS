<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Group 1 – Projects & Gallery</title>
  <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&family=Share+Tech+Mono&family=Rajdhani:wght@400;600;700&display=swap" rel="stylesheet"/>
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
      --text: #e8f4f0;
    }

    body {
      background-color: var(--bg-dark);
      color: var(--text-white);
      font-family: 'Rajdhani', sans-serif;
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

    .nav-btn {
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
    .nav-btn:hover { background: var(--teal-dark); transform: translateY(-1px); }

    /* ── HERO TEXT ── */
    .hero {
      text-align: center;
      padding: 64px 20px 40px;
    }

    .hero h1 {
      font-family: 'Rajdhani', sans-serif;
      font-size: clamp(2rem, 5vw, 3.2rem);
      font-weight: 700;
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
    }

    .card:hover {
      transform: translateY(-6px);
      box-shadow: 0 12px 40px rgba(0, 229, 160, 0.25);
    }

    /* Image area */
    .card-img {
      width: 100%;
      aspect-ratio: 3 / 3.5;
      background: #ffffff;
      position: relative;
    }

    /* First card: white-to-mint gradient */
    .card:nth-child(1) .card-img {
      background: linear-gradient(to bottom, #ffffff 0%, #c8f7e8 60%, #7eebc8 100%);
    }
    /* 4th card: also gradient */
    .card:nth-child(4) .card-img {
      background: linear-gradient(to bottom, #ffffff 0%, #c8f7e8 60%, #7eebc8 100%);
    }

    /* Card label — sits at bottom of the image, no separate bar */
    .card-label {
      position: absolute;
      bottom: 0;
      left: 0;
      right: 0;
      padding: 10px 14px;
      font-family: 'Rajdhani', sans-serif;
      font-size: 0.95rem;
      font-weight: 700;
      letter-spacing: 1.5px;
      color: #0a1628;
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
      <li><a href="{{ route('contact') }}">Contact</a></li>
      <li><button class="nav-btn">Login</button></li>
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
    <a href="{{ route('clickedproject', ['person' => 'alden']) }}" class="card">
      <div class="card-img"><div class="card-label">ALDEN'S PROJECT</div></div>
    </a>
    <a href="{{ route('clickedproject', ['person' => 'jhian']) }}" class="card">
      <div class="card-img"><div class="card-label">JHIAN'S PROJECT</div></div>
    </a>
    <a href="{{ route('clickedproject', ['person' => 'justine']) }}" class="card">
      <div class="card-img"><div class="card-label">JUSTINE'S PROJECT</div></div>
    </a>
    <a href="{{ route('clickedproject', ['person' => 'project-4']) }}" class="card">
      <div class="card-img"><div class="card-label">PROJECT 4</div></div>
    </a>
    <a href="{{ route('clickedproject', ['person' => 'project-5']) }}" class="card">
      <div class="card-img"><div class="card-label">PROJECT 5</div></div>
    </a>
    <a href="{{ route('clickedproject', ['person' => 'project-6']) }}" class="card">
      <div class="card-img"><div class="card-label">PROJECT 6</div></div>
    </a>
  </section>

</body>
</html>