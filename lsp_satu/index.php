<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Voyago Travel</title>

<style>
*{
  margin:0;
  padding:0;
  box-sizing:border-box;
  font-family:Segoe UI, sans-serif
}

body{
  background:#0f172a;
  color:#e5e7eb
}

/* NAVBAR */
nav{
  position:fixed;
  top:0;
  width:100%;
  padding:12px 60px;
  display:flex;
  justify-content:space-between;
  align-items:center;
  background:rgba(15,23,42,.75);
  backdrop-filter:blur(10px);
  z-index:99
}
nav h2{font-size:20px;font-weight:700}
nav a{
  color:white;
  text-decoration:none;
  margin-left:24px;
  font-size:15px
}

/* HERO */
.hero{
  height:100vh;
  background:
    linear-gradient(rgba(0,0,0,.6),rgba(0,0,0,.3)),
    url("https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=1600&q=80")
    center/cover;
  display:flex;
  align-items:center;
  padding:120px 80px;
}
.hero h1{font-size:52px;margin-bottom:20px}

/* BUTTON */
.btn{
  display:inline-block;
  padding:14px 36px;
  background:#38bdf8;
  color:black;
  border-radius:999px;
  text-decoration:none;
  font-weight:600;
  margin-top:25px
}

/* SECTION */
section{padding:100px 80px}
h2{font-size:36px;margin-bottom:50px}

/* CARDS */
.cards{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
  gap:40px
}

.card{
  text-decoration:none;
  color:inherit;
  position:relative;
  height:440px;
  border-radius:24px;
  overflow:hidden;
  cursor:pointer;
  display:block
}

.card img{
  width:100%;
  height:100%;
  object-fit:cover;
  transition:.5s
}
.card:hover img{transform:scale(1.1)}

.overlay{
  position:absolute;
  inset:0;
  background:linear-gradient(to top,rgba(0,0,0,.85),rgba(0,0,0,.2));
  padding:28px;
  display:flex;
  flex-direction:column;
  justify-content:flex-end
}

.overlay h3{
  color:white;
  font-size:24px;
  margin-bottom:6px
}

.overlay p{
  color:#cbd5f5;
  font-size:14px;
  line-height:1.5;
  margin-bottom:12px
}

.meta{
  display:flex;
  gap:16px;
  font-size:13px;
  color:#e2e8f0;
  margin-bottom:14px
}

.price{
  background:#38bdf8;
  color:black;
  padding:6px 16px;
  border-radius:999px;
  width:fit-content;
  font-weight:700;
  font-size:14px
}

/* VIDEO */
iframe{
  width:100%;
  height:480px;
  border-radius:26px;
  border:none;
  box-shadow:0 20px 40px rgba(0,0,0,.3)
}

/* FOOTER */
footer{
  text-align:center;
  padding:50px;
  color:#94a3b8;
  border-top:1px solid rgba(255,255,255,.1)
}
</style>
</head>

<body>

<!-- NAVBAR -->
<nav>
  <h2>Voyago</h2>
  <div>
    <a href="#paket">Paket</a>
    <a href="#video">Video</a>
  </div>
</nav>

<!-- HERO -->
<div class="hero">
  <div>
    <h1>Explore Dunia, Tanpa Ribet</h1>
    <p style="max-width:500px;color:#cbd5f5">
      Trip udah disiapin, itinerary jelas, spot foto aman. Kamu tinggal nikmati perjalanan.
    </p>
    <a href="#paket" class="btn">Lihat Paket</a>
  </div>
</div>

<!-- PAKET -->
<section id="paket">
  <h2>Paket Favorit</h2>

  <div class="cards">

    <a href="pesan.php?paket=A" class="card">
      <img src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1200&q=80">
      <div class="overlay">
        <h3>Paket A – One Day Trip</h3>
        <p>
          Healing singkat tanpa ribet. Cocok buat kamu yang pengen refreshing cepat tapi tetap dapet pengalaman seru.
        </p>
        <div class="meta">
          <span>⏱ 1 Hari</span>
          <span>📍 2 Destinasi</span>
          <span>📸 Dokumentasi</span>
        </div>
        <div class="price">Rp 600.000</div>
      </div>
    </a>

    <a href="pesan.php?paket=B" class="card">
      <img src="https://images.unsplash.com/photo-1501785888041-af3ef285b470?auto=format&fit=crop&w=1200&q=80">
      <div class="overlay">
        <h3>Paket B – Nature Escape</h3>
        <p>
          Trip paling favorit! Jelajah alam 2 hari 1 malam, tidur nyaman, dan spot foto estetik.
        </p>
        <div class="meta">
          <span>⏱ 2H 1M</span>
          <span>📍 3–4 Destinasi</span>
          <span>🚐 Transport</span>
        </div>
        <div class="price">Rp 700.000</div>
      </div>
    </a>

    <a href="pesan.php?paket=C" class="card">
      <img src="https://images.unsplash.com/photo-1469854523086-cc02fe5d8800?auto=format&fit=crop&w=1200&q=80">
      <div class="overlay">
        <h3>Paket C – Full Experience</h3>
        <p>
          Liburan total tanpa mikir. Full itinerary, guide premium, kuliner rekomendasi, dokumentasi lengkap.
        </p>
        <div class="meta">
          <span>⏱ 3 Hari</span>
          <span>📍 4–5 Destinasi</span>
          <span>⭐ Premium Guide</span>
        </div>
        <div class="price">Rp 800.000</div>
      </div>
    </a>

  </div>
</section>

<!-- VIDEO -->
<section id="video">
  <h2>Suasana Perjalanan</h2>
  <iframe src="https://www.youtube.com/embed/Scxs7L0vhZ4" allowfullscreen></iframe>
</section>

<footer>
  © 2026 Voyago Travel
</footer>

</body>
</html>
