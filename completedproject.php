<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Completed Projects</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
    :root {
      --gold: #b3914a;
      --gold-light: #cfa856;
      --dark: #0D0D0D;
      --dark-blue: #081736;
      --cream: #F5F0E8;
      --text: #1A1A1A;
      --white: #FFFFFF;
      --radius: 8px;
    }

    * { margin: 0; padding: 0; box-sizing: border-box; }
    html { scroll-behavior: smooth; }
    body {
      font-family: 'DM Sans', sans-serif;
      background: #eef1f6;
      color: var(--text);
      overflow-x: hidden;
    }
    
    /* NAV */
    nav {
      position: fixed; top: 0; left: 0; right: 0; z-index: 100;
      display: flex; align-items: center; justify-content: space-between;
      padding: 1.2rem 4rem;
      background: rgba(13,13,13,0.96);
      backdrop-filter: blur(12px);
      border-bottom: 1px solid rgba(179,145,74,0.2);
    }
    .nav-logo {
      font-size: 1.6rem; font-weight: 900;
      color: var(--white); text-decoration: none; letter-spacing: -0.5px;
    }
    .nav-logo span { color: var(--gold); }
    .nav-links { display: flex; align-items: center; gap: 2.5rem; list-style: none; }
    .nav-links a {
      color: rgba(255,255,255,0.75); text-decoration: none;
      font-size: 0.9rem; font-weight: 500; letter-spacing: 0.5px;
      text-transform: uppercase; transition: color 0.2s;
    }
    .nav-links a:hover { color: var(--gold); }

    /* PROJECTS SECTION */
    .projects-section {
      padding: 8rem 4rem 4rem 4rem;
      max-width: 1400px;
      margin: 0 auto;
    }
    .projects-grid { 
      display: grid; 
      grid-template-columns: repeat(3, 1fr); 
      gap: 2rem; 
    }
    
    .project-card {
      position: relative;
      border-radius: 20px;
      overflow: hidden;
      height: 550px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.06);
      cursor: pointer;
      background: var(--white);
    }
    
    .project-card .badge {
      position: absolute;
      top: 20px;
      left: 20px;
      background-color: var(--gold);
      color: white;
      padding: 6px 18px;
      border-radius: 20px;
      font-size: 0.85rem;
      font-weight: 600;
      z-index: 10;
    }
    
    .project-img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: all 0.5s ease;
    }
    
    .project-card:hover .project-img {
      filter: grayscale(100%) brightness(50%);
      transform: scale(1.05);
    }
    
    .project-overlay {
      position: absolute;
      bottom: 0;
      left: 0;
      right: 0;
      background-color: var(--dark-blue);
      color: white;
      padding: 2.5rem 1.5rem 2rem 1.5rem;
      border-radius: 24px 24px 0 0;
      transform: translateY(100%);
      transition: transform 0.5s cubic-bezier(0.16, 1, 0.3, 1);
      display: flex;
      flex-direction: column;
      align-items: center;
      text-align: center;
      min-height: 48%;
      box-shadow: 0 -10px 30px rgba(0,0,0,0.2);
    }
    
    .project-card:hover .project-overlay {
      transform: translateY(0);
    }
    
    .project-overlay h3 {
      font-size: 1.25rem;
      font-weight: 700;
      margin-bottom: 0.75rem;
      text-transform: uppercase;
      letter-spacing: 1px;
    }
    
    .project-overlay p {
      font-size: 0.9rem;
      color: #D1D5DB;
      margin-bottom: 0.5rem;
      line-height: 1.5;
    }
    
    .project-actions {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 1rem;
      margin-top: auto;
      padding-top: 1rem;
    }
    
    .project-contact-btn {
      background: var(--gold);
      color: white;
      font-size: 0.85rem;
      font-weight: 600;
      padding: 0.6rem 1.2rem;
      border-radius: var(--radius);
      text-decoration: none;
      transition: background 0.2s;
    }
    
    .project-contact-btn:hover { background: var(--gold-light); }
    
    .brochure-btn {
      display: inline-flex;
      align-items: center;
      gap: 0.4rem;
      background: transparent;
      color: white;
      font-size: 0.85rem;
      font-weight: 600;
      padding: 0.6rem 1.2rem;
      border-radius: var(--radius);
      text-decoration: none;
      transition: all 0.2s;
      border: 1px solid rgba(255,255,255,0.3);
    }
    
    .brochure-btn:hover { background: rgba(255,255,255,0.1); border-color: white; }

    /* FOOTER */
    footer {
      background: var(--dark); border-top: 1px solid rgba(179,145,74,0.2);
      padding: 3rem 4rem; display: flex; justify-content: space-between;
      align-items: center; flex-wrap: wrap; gap: 1rem;
    }
    .footer-logo { font-size: 1.4rem; font-weight: 900; color: var(--white); }
    .footer-logo span { color: var(--gold); }
    footer p { color: rgba(255,255,255,0.4); font-size: 0.85rem; }
    .footer-links { display: flex; gap: 2rem; list-style: none; }
    .footer-links a { color: rgba(255,255,255,0.45); text-decoration: none; font-size: 0.85rem; transition: color 0.2s; }
    .footer-links a:hover { color: var(--gold); }

    @media (max-width: 1024px) {
      .projects-grid { grid-template-columns: repeat(2, 1fr); gap: 1.5rem; }
    }
    @media (max-width: 768px) {
      nav { padding: 1rem 1.5rem; }
      .nav-links { display: none; }
      .projects-section { padding: 6rem 1.5rem 2rem 1.5rem; }
      .projects-grid { grid-template-columns: 1fr; }
      footer { flex-direction: column; align-items: flex-start; padding: 2.5rem 1.5rem; }
      .footer-links { flex-wrap: wrap; gap: 1rem; }
    }
    </style>
</head>
<body>

<nav>
  <a href="index.php" class="nav-logo">SDP <span>BUILDCON</span> LLP</a>
  <ul class="nav-links">
    <li><a href="#services">Services</a></li>
    <li><a href="#projects">Projects</a></li>
    <li><a href="#brochures">Brochures</a></li>
    <li><a href="#contact">Contact</a></li>
    <li><a href="projects.php">Portfolio</a></li>
  </ul>
</nav>

<section class="projects-section" id="projects">
  <div class="projects-grid">
    
    <div class="project-card">
      <div class="badge">3BHK Flat</div>
      <img class="project-img" src="images/aramn.jpg" alt="Arman 28" loading="lazy">
      <div class="project-overlay">
        <h3>Arman 28</h3>
        <p>Opp. Seventh-Day High School, Maninagar, Ahmedabad.</p>
        <p style="font-size: 0.75rem; color: #a9b5c7;">PR/GJ/AHMEDABAD/AHMEDABAD CITY</p>
        <div class="project-actions">
          <a href="tel:9879112764" class="project-contact-btn">📞 9879112764</a>
          <a href="images/AARMAN 28_Changes.pdf" class="brochure-btn" download target="_blank">⬇ Download Now</a>
        </div>
      </div>
    </div>

    <div class="project-card">
      <div class="badge">3BHK Flat</div>
      <img class="project-img" src="images/2.png" alt="INTRAPRASTH-2" loading="lazy">
      <div class="project-overlay">
        <h3>INTRAPRASTH-2</h3>
        <p>G.G.R.C, Ahmedabad.</p>
        <p style="font-size: 0.75rem; color: #a9b5c7;">PR/GJ/AHMEDABAD/AHMEDABAD CITY</p>
        <div class="project-actions">
          <a href="tel:9879112764" class="project-contact-btn">📞 9879112764</a>
          <a href="images/PDF.pdf" class="brochure-btn" download target="_blank">⬇ Download Now</a>
        </div>
      </div>
    </div>

    <div class="project-card">
      <div class="badge">3BHK Flat</div>
      <img class="project-img" src="images/1.png" alt="Dhramdev" loading="lazy">
      <div class="project-overlay">
        <h3>Dhramdev</h3>
        <p>Raman Nagar na takrey, Near Shraddha Hospital, Maninagar, Ahmedabad</p>
        <div class="project-actions">
           <a href="tel:9879112764" class="project-contact-btn">📞 9879112764</a>
           <a href="images/dHRAMDEV_15-6-23 (1).pdf" class="brochure-btn" download target="_blank">⬇ Download Now</a>
        </div>
      </div>
    </div>

    <div class="project-card">
      <div class="badge">3BHK Flat</div>
      <img class="project-img" src="images/3.png" alt="River Exotica" loading="lazy">
      <div class="project-overlay">
        <h3>River Exotica</h3>
        <p>Near sangam bridge, Kapadvanj (Dist. Kheda) Gujarat.</p>
        <div class="project-actions">
           <a href="tel:9879112764" class="project-contact-btn">📞 9879112764</a>
           <a href="images/River Exotica (1).pdf" class="brochure-btn" download target="_blank">⬇ Download Now</a>
        </div>
      </div>
    </div>

    <div class="project-card">
      <div class="badge">3BHK Flat</div>
      <img class="project-img" src="images/4.png" alt="TRIVENI" loading="lazy">
      <div class="project-overlay">
        <h3>TRIVENI 3 BHK Flats</h3>
        <p>Giraffe Circle, NR. Vasant Vadi, Kankariya, Maninagar, Ahmedabad</p>
        <div class="project-actions">
            <a href="tel:9879112764" class="project-contact-btn">📞 9879112764</a>
           <a href="images/my brochure Pdf.pdf" class="brochure-btn" download target="_blank">⬇ Download Now</a>
        </div>
      </div>
    </div>

  </div>
</section>

  <!-- FOOTER -->
<footer>
  <div class="footer-logo">SDP <span>BUILDCON</span> LLP</div>
  <p>© <?= date('Y') ?> SDP Buildcon LLP. All rights reserved.</p>
  <ul class="footer-links">
    <li><a href="#services">Services</a></li>
    <li><a href="projects.php">Projects</a></li>
    <li><a href="#brochures">Brochures</a></li>
    <li><a href="#contact">Contact</a></li>
    <li><a href="login.php">Admin Login</a></li>
  </ul>
</footer>

</body>
</html>