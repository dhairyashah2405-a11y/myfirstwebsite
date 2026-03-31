<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';

$pdo = getDB();

$category = $_GET['cat'] ?? '';
$where = $category ? "WHERE category = ?" : "";
$params = $category ? [$category] : [];

$stmt = $pdo->prepare("SELECT * FROM projects $where ORDER BY created_at DESC");
$stmt->execute($params);
$projects = $stmt->fetchAll();

$cats = $pdo->query("SELECT DISTINCT category FROM projects ORDER BY category")->fetchAll(PDO::FETCH_COLUMN);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Portfolio — BuildCraft Pro</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
:root {
  --gold: #C9A84C;
  --dark: #0D0D0D;
  --dark2: #1A1A1A;
  --cream: #F5F0E8;
  --cream2: #EDE7D9;
  --text: #1A1A1A;
  --text-muted: #6B6560;
  --white: #fff;
  --radius: 4px;
}
* { margin: 0; padding: 0; box-sizing: border-box; }
body { font-family: 'DM Sans', sans-serif; background: var(--cream); color: var(--text); }
nav {
  display: flex; align-items: center; justify-content: space-between;
  padding: 1.2rem 4rem;
  background: var(--dark);
  border-bottom: 1px solid rgba(201,168,76,0.2);
}
.nav-logo { font-family: 'Playfair Display', serif; font-size: 1.5rem; font-weight: 900; color: #fff; text-decoration: none; }
.nav-logo span { color: var(--gold); }
.nav-links { display: flex; gap: 2rem; list-style: none; }
.nav-links a { color: rgba(255,255,255,0.7); text-decoration: none; font-size: 0.9rem; transition: color 0.2s; }
.nav-links a:hover { color: var(--gold); }

.page-hero {
  background: var(--dark);
  padding: 5rem 4rem 4rem;
  border-bottom: 1px solid rgba(201,168,76,0.15);
}
.page-hero .label { font-size: 0.75rem; letter-spacing: 3px; text-transform: uppercase; color: var(--gold); margin-bottom: 0.75rem; font-weight: 700; }
.page-hero h1 {
  font-family: 'Playfair Display', serif;
  font-size: clamp(2.5rem, 5vw, 4rem);
  font-weight: 900; color: #fff;
}

.filters {
  padding: 2rem 4rem;
  background: var(--cream2);
  border-bottom: 1px solid rgba(0,0,0,0.08);
  display: flex; gap: 0.8rem; flex-wrap: wrap; align-items: center;
}
.filters span { font-size: 0.8rem; font-weight: 600; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px; margin-right: 0.5rem; }
.filter-btn {
  padding: 0.5rem 1.2rem;
  border-radius: 2rem;
  border: 1.5px solid rgba(0,0,0,0.15);
  background: transparent;
  font-family: 'DM Sans', sans-serif;
  font-size: 0.85rem;
  cursor: pointer;
  text-decoration: none;
  color: var(--text-muted);
  transition: all 0.2s;
}
.filter-btn:hover, .filter-btn.active {
  background: var(--dark);
  border-color: var(--dark);
  color: #fff;
}

.projects-container { padding: 4rem 4rem; max-width: 1400px; margin: 0 auto; }
.projects-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
  gap: 2.5rem;
}
.project-card {
  position: relative;
  border-radius: 20px;
  overflow: hidden;
  height: 520px;
  box-shadow: 0 10px 30px rgba(0,0,0,0.1);
  transition: transform 0.3s ease, box-shadow 0.3s ease;
  background: var(--dark);
  cursor: pointer;
}
.project-card:hover {
  transform: translateY(-8px);
  box-shadow: 0 20px 40px rgba(0,0,0,0.25);
}
.project-img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: filter 0.4s ease, transform 0.4s ease;
}
.project-card:hover .project-img {
  filter: grayscale(100%);
  transform: scale(1.02);
}
.project-badge {
  position: absolute;
  top: 20px;
  left: 20px;
  background-color: #A68C34;
  color: #fff;
  font-size: 0.8rem;
  font-weight: 700;
  padding: 0.45rem 1.1rem;
  border-radius: 30px;
  z-index: 10;
  box-shadow: 0 4px 10px rgba(0,0,0,0.2);
  letter-spacing: 0.5px;
}
.project-overlay {
  position: absolute;
  bottom: 0;
  left: 0;
  width: 100%;
  background-color: #061938;
  color: #fff;
  padding: 2.5rem 1.5rem;
  text-align: center;
  border-radius: 20px;
  transform: translateY(110%);
  opacity: 0;
  transition: transform 0.4s cubic-bezier(0.1, 0.9, 0.2, 1), opacity 0.4s ease;
  z-index: 20;
}
.project-card:hover .project-overlay {
  transform: translateY(0);
  opacity: 1;
}
.project-overlay h3 {
  font-family: 'DM Sans', sans-serif;
  font-size: 1.15rem;
  font-weight: 700;
  letter-spacing: 0.5px;
  margin-bottom: 0.8rem;
  color: #fff;
  text-transform: uppercase;
}
.project-location {
  font-size: 0.85rem;
  line-height: 1.5;
  color: rgba(255,255,255,0.85);
  margin-bottom: 1rem;
}
.project-actions {
  display: flex;
  justify-content: center;
  gap: 0.6rem;
  margin-top: 1.5rem;
}
.action-btn {
  display: inline-block;
  font-size: 0.75rem;
  font-weight: 600;
  padding: 0.5rem 1rem;
  border-radius: 30px;
  text-decoration: none;
  border: 1px solid rgba(255,255,255,0.3);
  color: #fff;
  transition: all 0.2s;
}
.action-btn:hover {
  background: #A68C34;
  border-color: #A68C34;
}

footer { background: var(--dark); padding: 2.5rem 4rem; display: flex; justify-content: space-between; align-items: center; border-top: 1px solid rgba(201,168,76,0.15); }
.footer-logo { font-family: 'Playfair Display', serif; font-size: 1.3rem; font-weight: 900; color: #fff; }
.footer-logo span { color: var(--gold); }
footer p { color: rgba(255,255,255,0.4); font-size: 0.82rem; }

@media (max-width: 768px) {
  nav, .page-hero, .filters, .projects-container, footer { padding-left: 1.5rem; padding-right: 1.5rem; }
}
</style>
</head>
<body>

<nav>
  <a href="index.php" class="nav-logo"><span>SDP BUILDCON LLP</span></a>
  <ul class="nav-links">
    <li><a href="index.php#services">Services</a></li>
    <li><a href="projects.php">Portfolio</a></li>
    <li><a href="index.php#contact">Contact</a></li>
    <?php if (isAdmin()): ?>
      <li><a href="admin/index.php" style="color:var(--gold)">Dashboard</a></li>
    <?php endif; ?>
  </ul>
</nav>

<div class="page-hero">
  <div class="label">Our Work</div>
  <h1>Project Portfolio</h1>
</div>



<div class="projects-container" id="projects">
  <div class="projects-grid">
    
    <!-- Project 1 -->
    <div class="project-card">
      <img class="project-img" src="images/aramn.jpg" alt="Arman 28" loading="lazy">
      <div class="project-badge">3BHK Flat</div>
      <div class="project-overlay">
        <h3>Arman 28</h3>
        <p class="project-location">Maninagar, Ahmedabad</p>
        <div class="project-actions">
          <a href="tel:9879112764" class="action-btn">📞 Call Now</a>
          <a href="images/AARMAN%2028_Changes.pdf" class="action-btn" download target="_blank">⬇ Brochure</a>
        </div>
      </div>
    </div>

    <!-- Project 2 -->
    <div class="project-card">
      <img class="project-img" src="images/2.png" alt="INTRAPRASTH-2" loading="lazy">
      <div class="project-badge">Residential</div>
      <div class="project-overlay">
        <h3>INTRAPRASTH-2</h3>
        <p class="project-location">G.G.R.C</p>
        <div class="project-actions">
          <a href="tel:9879112764" class="action-btn">📞 Call Now</a>
          <a href="images/PDF.pdf" class="action-btn" download target="_blank">⬇ Brochure</a>
        </div>
      </div>
    </div>

    <!-- Project 3 -->
    <div class="project-card">
      <img class="project-img" src="images/1.png" alt="Dhramdev" loading="lazy">
      <div class="project-badge">3BHK Flat</div>
      <div class="project-overlay">
        <h3>Dhramdev</h3>
        <p class="project-location">Raman Nagar na takrey, Near Shraddha Hospital, Maninagar, Ahmedabad</p>
        <div class="project-actions">
          <a href="tel:9879112764" class="action-btn">📞 Call Now</a>
          <a href="images/dHRAMDEV_15-6-23%20(1).pdf" class="action-btn" download target="_blank">⬇ Brochure</a>
        </div>
      </div>
    </div>

    <!-- Project 4 -->
    <div class="project-card">
      <img class="project-img" src="images/3.png" alt="River Exotica" loading="lazy">
      <div class="project-badge">Residential</div>
      <div class="project-overlay">
        <h3>River Exotica</h3>
        <p class="project-location">Near sangam bridge, Kapadvanj (Dist. Kheda) Gujarat</p>
        <div class="project-actions">
          <a href="tel:9879112764" class="action-btn">📞 Call Now</a>
          <a href="images/River%20Exotica%20(1).pdf" class="action-btn" download target="_blank">⬇ Brochure</a>
        </div>
      </div>
    </div>

    <!-- Project 5 -->
    <div class="project-card">
      <img class="project-img" src="images/4.png" alt="TRIVENI" loading="lazy">
      <div class="project-badge">3BHK Flat</div>
      <div class="project-overlay">
        <h3>TRIVENI</h3>
        <p class="project-location">Giraffe Circle, NR. Vasant Vadi, Kankariya, Maninagar</p>
        <div class="project-actions">
          <a href="tel:9879112764" class="action-btn">📞 Call Now</a>
          <a href="images/my%20brochure%20Pdf.pdf" class="action-btn" download target="_blank">⬇ Brochure</a>
        </div>
      </div>
    </div>

  </div>
</div>

<footer>
  <div class="footer-logo">SDP<span>BUILDCON</span>LLP</div>
  <p>© <?= date('Y') ?> SDP BUILDCON LLP. All rights reserved.</p>
</footer>

<script>
function toggleSociety(id, btn) {
  var box = document.getElementById(id);
  var isOpen = box.classList.contains('open');
  box.classList.toggle('open', !isOpen);
  btn.setAttribute('aria-expanded', !isOpen);
  btn.textContent = isOpen ? '🏢 About Society' : '✖ Close';
}
</script>

</body>
</html>
