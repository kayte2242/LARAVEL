<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>About • AutoHub</title>
  <style>
    :root { --primary:#0d6efd; --dark:#0b132b; --muted:#64748b; --bg:#f8fafc; }
    *{box-sizing:border-box}
    body{margin:0;font-family:system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,'Helvetica Neue',Arial,'Noto Sans',sans-serif;background:var(--bg);color:#0f172a}
    a{color:inherit;text-decoration:none}
    .container{max-width:1100px;margin:0 auto;padding:0 16px}
    header{background:#fff;box-shadow:0 2px 12px rgba(0,0,0,.05);position:sticky;top:0;z-index:10}
    .nav{display:flex;align-items:center;justify-content:space-between;height:64px}
    .brand{display:flex;gap:10px;align-items:center;font-weight:700}
    .brand .logo{width:36px;height:36px;border-radius:8px;background:linear-gradient(135deg,var(--primary),#38bdf8)}
    .menu{display:flex;gap:20px}
    .menu a{color:#334155;font-weight:500}
    .cta-btn{padding:10px 16px;background:var(--primary);color:#fff;border-radius:8px;border:none;cursor:pointer;font-weight:600}

    .hero{background:linear-gradient(120deg,#e3f2ff,#fef9e7);padding:48px 0}
    .hero h1{font-size:40px;margin:0 0 8px}
    .hero p{margin:0;color:#334155;max-width:800px}

    .section{padding:40px 0}
    .split{display:grid;grid-template-columns:1.1fr .9fr;gap:28px;align-items:start}
    .card{background:#fff;border:1px solid #e5e7eb;border-radius:14px;padding:16px;box-shadow:0 2px 16px rgba(0,0,0,.04)}
    .kpis{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-top:16px}
    .kpi{background:#fff;border:1px solid #e5e7eb;border-radius:12px;padding:14px;text-align:center}
    .kpi strong{display:block;font-size:22px}

    .timeline{position:relative;padding-left:20px}
    .timeline:before{content:"";position:absolute;left:8px;top:0;bottom:0;width:2px;background:#e2e8f0}
    .tl-item{position:relative;margin:16px 0}
    .tl-item:before{content:"";position:absolute;left:-2px;top:6px;width:10px;height:10px;border-radius:50%;background:var(--primary)}

    .team{display:grid;grid-template-columns:repeat(4,1fr);gap:16px}
    .person{background:#fff;border:1px solid #e5e7eb;border-radius:12px;padding:14px;text-align:center}
    .person img{width:90px;height:90px;border-radius:50%;object-fit:cover;margin:0 auto 10px;box-shadow:0 6px 18px rgba(0,0,0,.12)}

    footer{background:#0b132b;color:#cbd5e1;padding:28px 0;margin-top:28px}

    @media (max-width: 900px){
      .split{grid-template-columns:1fr}
      .kpis{grid-template-columns:repeat(2,1fr)}
      .team{grid-template-columns:repeat(2,1fr)}
    }
    @media (max-width: 560px){
      .kpis{grid-template-columns:1fr}
      .team{grid-template-columns:1fr}
      .menu{display:none}
    }
  </style>
</head>
<body>
  <header>
    <div class="container nav">
      <div class="brand">
        <div class="logo"></div>
        <span>AutoHub</span>
      </div>
      <nav class="menu">
        <a href="/">Home</a>
        <a href="#mission">Mission</a>
        <a href="#story">Our Story</a>
        <a href="#team">Team</a>
      </nav>
      <a href="/" class="cta-btn">Browse Cars</a>
    </div>
  </header>

  <section class="hero">
    <div class="container">
      <h1>About AutoHub</h1>
      <p>We make buying a car simple, transparent, and enjoyable. From rigorous inspections to hassle-free delivery, AutoHub is redefining how drivers find their next ride.</p>
    </div>
  </section>

  <section class="section" id="mission">
    <div class="container split">
      <div>
        <h2>Our Mission</h2>
        <p>To empower every driver with trustworthy information, fair pricing, and delightful service. We believe the road to your next car should be as smooth as the drive itself.</p>
        <div class="kpis">
          <div class="kpi"><strong>250k+</strong><span>Happy drivers</span></div>
          <div class="kpi"><strong>12k+</strong><span>Active listings</span></div>
          <div class="kpi"><strong>98%</strong><span>Buyer satisfaction</span></div>
          <div class="kpi"><strong>24h</strong><span>Fast delivery</span></div>
        </div>
      </div>
      <div class="card">
        <h3 style="margin-top:0">What sets us apart</h3>
        <ul style="margin:0 0 0 18px;color:#334155;line-height:1.7">
          <li>150+ point inspection on every car</li>
          <li>Transparent, no‑haggle pricing</li>
          <li>7‑day money‑back guarantee</li>
          <li>Flexible financing and trade‑ins</li>
        </ul>
      </div>
    </div>
  </section>

  <section class="section" id="story">
    <div class="container">
      <h2>Our Story</h2>
      <div class="timeline">
        <div class="tl-item">
          <h4>2018 — The Idea</h4>
          <p>Frustrated by hidden fees and unclear histories, our founders set out to build a better car‑buying experience.</p>
        </div>
        <div class="tl-item">
          <h4>2019 — First 1,000 Cars</h4>
          <p>We partnered with trusted dealers and inspection centers to ensure quality from day one.</p>
        </div>
        <div class="tl-item">
          <h4>2022 — Nationwide Delivery</h4>
          <p>Launched fast and reliable delivery options across the country.</p>
        </div>
        <div class="tl-item">
          <h4>Today — Growing Community</h4>
          <p>AutoHub connects hundreds of thousands of drivers with cars they love.</p>
        </div>
      </div>
    </div>
  </section>

  <section class="section" id="team">
    <div class="container">
      <h2>Leadership Team</h2>
      <p style="color:#475569">A small group with a big passion for cars and customer experience.</p>
      <div class="team">
        <div class="person">
          <img src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?q=80&w=400&auto=format&fit=crop" alt="CEO"/>
          <div style="font-weight:700">Sarah J</div>
          <div style="color:#64748b">Chief Executive Officer</div>
        </div>
        <div class="person">
          <img src="https://images.unsplash.com/photo-1547425260-76bcadfb4f2c?q=80&w=400&auto=format&fit=crop" alt="COO"/>
          <div style="font-weight:700">Dodong Byarle</div>
          <div style="color:#64748b">Chief Operating Officer</div>
        </div>
        <div class="person">
          <img src="https://images.unsplash.com/photo-1541534401786-2077eed87a63?q=80&w=400&auto=format&fit=crop" alt="CTO"/>
          <div style="font-weight:700">Dodong denden</div>
          <div style="color:#64748b">Chief Technology Officer</div>
        </div>
        <div class="person">
          <img src="https://images.unsplash.com/photo-1549342901-bb35a3b2c8e8?q=80&w=400&auto=format&fit=crop" alt="CPO"/>
          <div style="font-weight:700">Dong popo</div>
          <div style="color:#64748b">Chief Product Officer</div>
        </div>
      </div>
    </div>
  </section>

  <footer>
    <div class="container" style="display:flex;justify-content:space-between;gap:20px;align-items:center;flex-wrap:wrap">
      <p style="margin:0">© <span id="yr"></span> AutoHub. All rights reserved.</p>
      <div style="display:flex;gap:12px;align-items:center">
        <a href="/">Home</a>
        <a href="#mission">Mission</a>
        <a href="#story">Story</a>
        <a href="#team">Team</a>
      </div>
    </div>
  </footer>
  <script>
    document.getElementById('yr').textContent = new Date().getFullYear();
  </script>
</body>
</html>