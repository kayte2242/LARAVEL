<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>AutoHub | Find Your Next Car</title>
  <style>
    :root { --primary:#0d6efd; --dark:#0b132b; --muted:#6c757d; --bg:#f8f9fa; --accent:#ffc107; }
    *{box-sizing:border-box}
    body{margin:0;font-family:system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,'Helvetica Neue',Arial,'Noto Sans',sans-serif;background:var(--bg);color:#111}
    a{color:inherit;text-decoration:none}
    img{max-width:100%;display:block}
    .container{max-width:1160px;margin:0 auto;padding:0 16px}
    header{background:#fff;box-shadow:0 2px 12px rgba(0,0,0,.04);position:sticky;top:0;z-index:50}
    .nav{display:flex;align-items:center;justify-content:space-between;height:64px}
    .brand{display:flex;gap:10px;align-items:center;font-weight:700}
    .brand .logo{width:36px;height:36px;border-radius:8px;background:linear-gradient(135deg,var(--primary),#38bdf8)}
    .menu{display:flex;gap:20px}
    .menu a{color:#333;font-weight:500}
    .cta-btn{padding:10px 16px;background:var(--primary);color:#fff;border-radius:8px;border:none;cursor:pointer;font-weight:600}

    .hero{background:linear-gradient(120deg,#e3f2ff,#fef9e7);padding:56px 0}
    .hero-grid{display:grid;grid-template-columns:1.2fr .8fr;gap:28px;align-items:center}
    .badge{display:inline-flex;align-items:center;gap:8px;background:#fff;border:1px solid #e5e7eb;color:#0d47a1;padding:6px 10px;border-radius:999px;font-size:12px;font-weight:600}
    .hero h1{font-size:44px;line-height:1.1;margin:14px 0 10px}
    .hero p{color:#334155;font-size:18px;margin:0 0 18px}
    .search{display:flex;gap:8px;background:#fff;border:1px solid #e5e7eb;padding:8px;border-radius:12px;box-shadow:0 4px 24px rgba(0,0,0,.06)}
    .search input, .search select{flex:1;padding:10px 12px;border:1px solid #e5e7eb;border-radius:8px}
    .hero .stats{display:flex;gap:20px;margin-top:16px;color:#334155}
    .stat strong{display:block;font-size:22px;color:#000}

    .section{padding:40px 0}
    .section h2{font-size:28px;margin:0 0 8px}
    .section p.lead{color:#475569;margin:0 0 18px}

    .cards{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}
    .card{background:#fff;border:1px solid #e5e7eb;border-radius:14px;overflow:hidden;box-shadow:0 2px 16px rgba(0,0,0,.04)}
    .card-body{padding:14px}
    .meta{display:flex;gap:10px;color:var(--muted);font-size:13px}
    .price{font-weight:800;font-size:18px;margin-left:auto;color:var(--dark)}
    .tags{display:flex;gap:8px;margin-top:10px}
    .tag{font-size:12px;background:#f1f5f9;color:#0f172a;padding:4px 8px;border-radius:999px}

    .grid-4{display:grid;grid-template-columns:repeat(4,1fr);gap:16px}
    .category{background:#fff;border:1px solid #e5e7eb;padding:16px;border-radius:12px;display:flex;gap:10px;align-items:center}
    .category .icon{width:36px;height:36px;border-radius:8px;background:#eef2ff}

    .testimonials{display:grid;grid-template-columns:repeat(3,1fr);gap:16px}
    .quote{background:#fff;border:1px solid #e5e7eb;padding:16px;border-radius:12px}
    .quote p{color:#334155}
    .quote .author{margin-top:12px;font-weight:600}

    footer{background:#0b132b;color:#cbd5e1;padding:28px 0;margin-top:28px}

    @media (max-width: 900px){
      .hero-grid{grid-template-columns:1fr}
      .cards{grid-template-columns:1fr 1fr}
      .testimonials{grid-template-columns:1fr}
      .grid-4{grid-template-columns:1fr 1fr}
    }
    @media (max-width: 560px){
      .cards{grid-template-columns:1fr}
      .grid-4{grid-template-columns:1fr}
      .nav .menu{display:none}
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
        <a href="#cars">Cars</a>
        <a href="#categories">Categories</a>
        <a href="#reviews">Reviews</a>
        <a href="#contact">Contact</a>
      </nav>
      <button class="cta-btn">Sell a Car</button>
    </div>
  </header>

  <section class="hero">
    <div class="container hero-grid">
      <div>
        <span class="badge">Trusted by 250k+ drivers</span>
        <h1>Find your perfect car. Buy with confidence.</h1>
        <p>Browse hand‑inspected cars from top brands with full history, transparent pricing, and easy financing.</p>
        <div class="search">
          <select>
            <option>Make</option>
            <option>Toyota</option>
            <option>Honda</option>
            <option>Tesla</option>
            <option>BMW</option>
          </select>
          <select>
            <option>Model</option>
            <option>Corolla</option>
            <option>Civic</option>
            <option>Model 3</option>
            <option>3 Series</option>
          </select>
          <input placeholder="Max price (USD)"/>
          <button class="cta-btn">Search</button>
        </div>
        <div class="stats">
          <div class="stat"><strong>12,400+</strong> Cars listed</div>
          <div class="stat"><strong>98%</strong> Happy buyers</div>
          <div class="stat"><strong>24h</strong> Delivery options</div>
        </div>
      </div>
      <div>
        <img src="https://images.unsplash.com/photo-1549923746-c502d488b3ea?q=80&w=1400&auto=format&fit=crop" alt="Sports car" style="border-radius:16px;box-shadow:0 10px 30px rgba(0,0,0,.15)"/>
      </div>
    </div>
  </section>

  <section class="section" id="cars">
    <div class="container">
      <h2>Featured Cars</h2>
      <p class="lead">Popular picks this week curated by our experts.</p>
      <div class="cards">
        <article class="card">
          <img src="https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?q=80&w=1200&auto=format&fit=crop" alt="Sedan"/>
          <div class="card-body">
            <div style="display:flex;align-items:center;gap:12px">
              <h3 style="margin:0;font-size:18px">2019 Toyota Camry SE</h3>
              <span class="price">$19,900</span>
            </div>
            <div class="meta">
              <span>42k mi</span>
              <span>Automatic</span>
              <span>Gasoline</span>
            </div>
            <div class="tags">
              <span class="tag">One owner</span>
              <span class="tag">Service history</span>
            </div>
          </div>
        </article>
        <article class="card">
          <img src="https://images.unsplash.com/photo-1542362567-b07e54358753?q=80&w=1200&auto=format&fit=crop" alt="SUV"/>
          <div class="card-body">
            <div style="display:flex;align-items:center;gap:12px">
              <h3 style="margin:0;font-size:18px">2021 Tesla Model 3 LR</h3>
              <span class="price">$33,500</span>
            </div>
            <div class="meta">
              <span>18k mi</span>
              <span>Single-speed</span>
              <span>Electric</span>
            </div>
            <div class="tags">
              <span class="tag">Autopilot</span>
              <span class="tag">0-60 in 4.2s</span>
            </div>
          </div>
        </article>
        <article class="card">
          <img src="https://images.unsplash.com/photo-1517677208171-0bc6725a3e60?q=80&w=1200&auto=format&fit=crop" alt="Coupe"/>
          <div class="card-body">
            <div style="display:flex;align-items:center;gap:12px">
              <h3 style="margin:0;font-size:18px">2018 BMW 430i Coupe</h3>
              <span class="price">$25,400</span>
            </div>
            <div class="meta">
              <span>36k mi</span>
              <span>Automatic</span>
              <span>Gasoline</span>
            </div>
            <div class="tags">
              <span class="tag">M Sport</span>
              <span class="tag">Premium sound</span>
            </div>
          </div>
        </article>
      </div>
    </div>
  </section>

  <section class="section" id="categories">
    <div class="container">
      <h2>Browse by Category</h2>
      <p class="lead">Find the perfect fit for your lifestyle.</p>
      <div class="grid-4">
        <div class="category"><div class="icon"></div> Sedans</div>
        <div class="category"><div class="icon"></div> SUVs</div>
        <div class="category"><div class="icon"></div> Electric</div>
        <div class="category"><div class="icon"></div> Convertibles</div>
      </div>
    </div>
  </section>

  <section class="section" id="reviews">
    <div class="container">
      <h2>What buyers say</h2>
      <p class="lead">Real stories from happy drivers.</p>
      <div class="testimonials">
        <div class="quote">
          <p>Seamless experience from browsing to delivery. The car was exactly as described.</p>
          <div class="author">— Aisha K.</div>
        </div>
        <div class="quote">
          <p>Transparent pricing and great financing options. Would definitely recommend.</p>
          <div class="author">— Michael R.</div>
        </div>
        <div class="quote">
          <p>Inspection report gave me full confidence. Loving my new ride!</p>
          <div class="author">— Diego S.</div>
        </div>
      </div>
    </div>
  </section>

  <footer id="contact">
    <div class="container" style="display:flex;justify-content:space-between;gap:20px;align-items:center;flex-wrap:wrap">
      <p style="margin:0">© <span id="yr"></span> AutoHub. All rights reserved.</p>
      <div style="display:flex;gap:12px;align-items:center">
        <a href="#">Privacy</a>
        <a href="#">Terms</a>
        <a href="mailto:sales@autohub.example">sales@autohub.example</a>
      </div>
    </div>
  </footer>
  <script>
    document.getElementById('yr').textContent = new Date().getFullYear();
  </script>
</body>
</html>