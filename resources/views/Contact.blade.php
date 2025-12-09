<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact • AutoHub</title>
  <style>
    :root { --primary:#0d6efd; --dark:#0b132b; --muted:#64748b; --bg:#f8fafc; }
    *{box-sizing:border-box}
    body{margin:0;font-family:system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,'Helvetica Neue',Arial,'Noto Sans',sans-serif;background:var(--bg);color:#0f172a}
    a{color:inherit;text-decoration:none}
    img{max-width:100%;display:block}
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

    .section{padding:38px 0}
    .grid{display:grid;grid-template-columns:1fr 1fr;gap:24px}
    .card{background:#fff;border:1px solid #e5e7eb;border-radius:14px;padding:16px;box-shadow:0 2px 16px rgba(0,0,0,.04)}

    form .row{display:grid;grid-template-columns:1fr 1fr;gap:12px}
    label{display:block;margin:8px 0 6px;color:#334155;font-size:14px}
    input, textarea, select{width:100%;padding:11px 12px;border:1px solid #e5e7eb;border-radius:10px;background:#fff}
    textarea{min-height:130px;resize:vertical}
    .actions{display:flex;gap:10px;align-items:center;margin-top:12px}
    .btn{padding:11px 16px;border-radius:10px;border:1px solid #e5e7eb;background:#fff;cursor:pointer;font-weight:600}
    .btn.primary{background:var(--primary);border-color:var(--primary);color:#fff}

    .contact-cards{display:grid;grid-template-columns:repeat(2,1fr);gap:14px}
    .contact-item{display:flex;gap:12px;align-items:flex-start}
    .icon{width:36px;height:36px;border-radius:8px;background:#eef2ff}

    .map{border:0;width:100%;height:280px;border-radius:14px}

    .notice{display:none;margin-top:12px;padding:12px;border-radius:10px;border:1px solid #c7f9cc;background:#e9fce9;color:#14532d}
    .notice.show{display:block}

    footer{background:#0b132b;color:#cbd5e1;padding:28px 0;margin-top:28px}

    @media (max-width: 900px){
      .grid{grid-template-columns:1fr}
      .contact-cards{grid-template-columns:1fr}
      form .row{grid-template-columns:1fr}
    }
    @media (max-width: 560px){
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
        <a href="/about">About</a>
        <a href="/contact">Contact</a>
      </nav>
      <a href="/" class="cta-btn">Browse Cars</a>
    </div>
  </header>

  <section class="hero">
    <div class="container">
      <h1>Contact AutoHub</h1>
      <p>Questions about a listing, financing, or delivery? Send us a message and we’ll get back within one business day.</p>
    </div>
  </section>

  <section class="section">
    <div class="container grid">
      <div class="card">
        <h2 style="margin-top:0">Send us a message</h2>
        <form id="contactForm" novalidate>
          <div class="row">
            <div>
              <label for="name">Full name</label>
              <input id="name" name="name" placeholder="e.g., Alex Morgan" required/>
            </div>
            <div>
              <label for="email">Email</label>
              <input id="email" name="email" type="email" placeholder="you@example.com" required/>
            </div>
          </div>
          <div class="row">
            <div>
              <label for="phone">Phone (optional)</label>
              <input id="phone" name="phone" placeholder="(555) 123-4567"/>
            </div>
            <div>
              <label for="topic">Topic</label>
              <select id="topic" name="topic" required>
                <option value="" selected disabled>Select a topic</option>
                <option>Car availability</option>
                <option>Financing</option>
                <option>Delivery</option>
                <option>Sell my car</option>
                <option>Other</option>
              </select>
            </div>
          </div>
          <div>
            <label for="message">Message</label>
            <textarea id="message" name="message" placeholder="Write your message..." required></textarea>
          </div>
          <div class="actions">
            <button class="btn primary" type="submit">Send message</button>
            <button class="btn" type="reset">Clear</button>
          </div>
          <div id="notice" class="notice">Thanks! Your message has been received. We’ll reach out shortly.</div>
        </form>
      </div>

      <div>
        <div class="contact-cards">
          <div class="card contact-item">
            <div class="icon"></div>
            <div>
              <div style="font-weight:700">Call us</div>
              <div style="color:var(--muted)">+1 (555) 987‑6543</div>
              <div style="color:var(--muted)">Mon–Fri, 9am–6pm</div>
            </div>
          </div>
          <div class="card contact-item">
            <div class="icon"></div>
            <div>
              <div style="font-weight:700">Email</div>
              <a href="mailto:support@autohub.example" style="color:#0ea5e9">support@autohub.example</a>
              <div style="color:var(--muted)">We reply within 1 business day</div>
            </div>
          </div>
          <div class="card contact-item">
            <div class="icon"></div>
            <div>
              <div style="font-weight:700">Visit</div>
              <div style="color:var(--muted)">Tayud, Liloan, Cebu, Philippines</div>
            </div>
          </div>
          <div class="card contact-item">
            <div class="icon"></div>
            <div>
              <div style="font-weight:700">Press</div>
              <a href="mailto:press@autohub.example" style="color:#0ea5e9">press@autohub.example</a>
            </div>
          </div>
        </div>
        <div style="margin-top:16px" class="card">
          <h3 style="margin-top:0">Find us</h3>
          <iframe class="map" src="https://www.google.com/maps?q=Tayud,+Liloan,+Cebu,+Philippines&output=embed" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
      </div>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <div class="card">
        <h2 style="margin:0 0 6px">FAQ</h2>
        <details>
          <summary style="cursor:pointer;font-weight:600">How long does delivery take?</summary>
          <p style="color:#334155">Most cars are delivered within 24–72 hours depending on your location.</p>
        </details>
        <details>
          <summary style="cursor:pointer;font-weight:600">Do you offer financing?</summary>
          <p style="color:#334155">Yes, we partner with leading lenders to offer competitive rates and flexible terms.</p>
        </details>
        <details>
          <summary style="cursor:pointer;font-weight:600">Can I return a car?</summary>
          <p style="color:#334155">You have a 7‑day money‑back guarantee if the car isn’t the right fit.</p>
        </details>
      </div>
    </div>
  </section>

  <footer>
    <div class="container" style="display:flex;justify-content:space-between;gap:20px;align-items:center;flex-wrap:wrap">
      <p style="margin:0">© <span id="yr"></span> AutoHub. All rights reserved.</p>
      <div style="display:flex;gap:12px;align-items:center">
        <a href="/">Home</a>
        <a href="/about">About</a>
        <a href="/contact">Contact</a>
      </div>
    </div>
  </footer>
  <script>
    const form = document.getElementById('contactForm');
    const notice = document.getElementById('notice');
    form.addEventListener('submit', (e) => {
      e.preventDefault();
      if (!form.checkValidity()) {
        form.reportValidity();
        return;
      }
      notice.classList.add('show');
      form.reset();
      window.scrollTo({ top: notice.getBoundingClientRect().top + window.scrollY - 100, behavior: 'smooth' });
    });
    document.getElementById('yr').textContent = new Date().getFullYear();
  </script>
</body>
</html>