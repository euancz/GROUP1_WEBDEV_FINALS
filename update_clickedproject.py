from pathlib import Path

content = """<!DOCTYPE html>
<html lang=\"en\">
<head>
  <meta charset=\"UTF-8\" />
  <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\"/>
  <title>Group 1 – Project Detail</title>
  <link href=\"https://fonts.googleapis.com/css2?family=Press+Start+2P&family=Share+Tech+Mono&family=Rajdhani:wght@400;600;700&display=swap\" rel=\"stylesheet\"/>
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

    .page-label {
      font-family: 'Rajdhani', sans-serif;
      font-size: 0.75rem;
      font-weight: 600;
      color: var(--teal);
      letter-spacing: 0.08em;
      text-transform: uppercase;
      padding: 20px 48px 4px;
    }

    .page-title {
      font-family: 'Rajdhani', sans-serif;
      font-size: 2rem;
      font-weight: 900;
      color: var(--text-white);
      padding: 6px 48px 20px;
      text-transform: uppercase;
      letter-spacing: 0.02em;
    }

    .content-main {
      padding: 0 48px 40px;
    }

    .proj-card {
      margin-bottom: 32px;
    }

    .proj-card-meta {
      font-size: 0.82rem;
      color: var(--text-white);
      margin-bottom: 8px;
    }

    .proj-card-meta .tag { font-weight: 700; }
    .proj-card-meta .desc { font-weight: 400; margin-left: 4px; }

    .proj-card-frame {
      width: 100%;
      height: 200px;
      background-color: #0b1e2d;
      border: 1.5px solid var(--teal);
    }

    @media (max-width: 860px) {
      nav { padding: 14px 20px; }
      .nav-links { gap: 20px; }
      .page-label, .page-title, .content-main { padding-left: 20px; padding-right: 20px; }
    }
  </style>
</head>
<body>

  @php
    $projectTitles = [
      'alden' => "Alden's Project",
      'jhian' => "Jhian's Project",
      'justine' => "Justine's Project",
      'project-4' => 'Project 4',
      'project-5' => 'Project 5',
      'project-6' => 'Project 6',
    ];
    $projectTitle = $projectTitles[$person] ?? ucwords(str_replace('-', ' ', $person));
  @endphp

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

  <p class="page-label">Projects &amp; Gallery Page</p>
  <h1 class="page-title">{{ $projectTitle }}</h1>

  <div class="content-main">

    <div class="proj-card">
      <div class="proj-card-meta">
        <span class="tag">Python</span>
        <span class="desc">BLUH BLUH</span>
      </div>
      <div class="proj-card-frame"></div>
    </div>

    <div class="proj-card">
      <div class="proj-card-meta">
        <span class="tag">Digital Art</span>
        <span class="desc">BLUH BLUH</span>
      </div>
      <div class="proj-card-frame"></div>
    </div>

  </div>

</body>
</html>
"""

Path(r"c:\xampp\htdocs\Group1_FinalExam\resources\views\clickedproject.blade.php").write_text(content, encoding="utf-8")
