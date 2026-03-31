<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';

$pdo = getDB();

// Fetch featured projects
$projects = $pdo->query("SELECT * FROM projects WHERE featured = 1 ORDER BY created_at DESC LIMIT 6")->fetchAll();

// Static project data from brochures (used as fallback or merged)
$staticProjects = [
  [
    'title'               => 'Arman 28',
    'category'            => 'Residential',
    'description'         => '3 BHK iconic living space by Aarushi Riddhi Group in the heart of Maninagar. Premium amenities, modern architecture, RERA registered.',
    'society_description' => 'Presenting Arman 28 — a 3 BHK extravagant address by Aarushi Riddhi Group at one of the most desired locations of Maninagar. What sets Arman 28 apart from other projects in the vicinity is its unique proposition in everything. From the location with ease of connectivity to premium amenities, the scheme simply creates an exceptional imagery. Built on the inherent founding values of quality, perfection and safety. At Arman 28, beyond the stunning first impression lies an equally rich and gratifying living experience. Let the lush lawn and manicured garden work their spell on you. These homes are designed with love, dedication and careful attention to detail, ensuring a new, refined and blissful living experience.',
    'location'            => 'Nr. Rajkamal Bakery, Bhairavnath, Maninagar, Ahmedabad',
    'image_url'           => 'https://images.unsplash.com/photo-1545324418-cc1a3fa10c00?w=600',
    'completion_date'     => '2024-12-01',
    'rera'                => 'PR/GJ/AHMEDABAD/AHMEDABADCITY/AUDA/RAA10425/120722',
    'type'                => '3 BHK Apartments',
    'amenities'           => 'Security Cabin, Video Door Phone, Basement Parking, Children Play Area, CCTV, Activity Room, Community Seating',
    'contact'             => '+91 99 78 99 44 66',
    'brochure'            => 'attached_assets/AARMAN_28_Changes_1774542462602.pdf',
    'brochure_label'      => 'Arman 28 Brochure',
  ],
  [
    'title'               => 'Dharma Dev',
    'category'            => 'Residential',
    'description'         => '3 BHK iconic living space by DK Infracon near Maninagar railway crossing. Ready-to-experience modern apartments with quality finishes.',
    'society_description' => 'Dharma Dev by DK Infracon is a quality residential project located near Raman Nagar crossing, adjacent to Shraddha Hospital, Maninagar. This 245 sq.yd. 3 BHK project is crafted with premium construction standards by AN Associate. The society features modern automatic elevators, CCTV surveillance, dedicated parking, and video door phones to ensure safety and comfort for every resident.',
    'location'            => 'Raman Nagar na takrey, Nr. Shraddha Hospital, Maninagar Railway Crossing, Ahmedabad',
    'image_url'           => 'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?w=600',
    'completion_date'     => '2023-06-15',
    'rera'                => '',
    'type'                => '3 BHK Apartments (245 Sq.Yd.)',
    'amenities'           => 'Automatic Elevators, CCTV Camera, Parking Area, Video Door Phone',
    'contact'             => '',
    'brochure'            => 'attached_assets/dHRAMDEV_15-6-23_(1)_1774542462603.pdf',
    'brochure_label'      => 'Dharma Dev Brochure',
  ],
  [
    'title'               => 'Triveni',
    'category'            => 'Residential',
    'description'         => 'Premium 3 BHK flats by Dev Group near Giraffe Circle, Kankariya. A symbol of status with sleek design, terrace garden, and stunning views.',
    'society_description' => 'Triveni by Dev Group is a premium residential address near Giraffe Circle, Vasant Vadi, Kankariya — one of the most sought-after micro-markets in Maninagar, Ahmedabad. With only 2 units per floor, each residence offers exclusivity and privacy. The society features a rooftop terrace garden, ample parking, solar panels for common areas, AC concealed lines, and a dedicated security point. RERA registered till 2026, Triveni is a symbol of refined living.',
    'location'            => 'Giraffe Circle, Nr. Vasant Vadi, Kankariya, Maninagar, Ahmedabad',
    'image_url'           => 'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?w=600',
    'completion_date'     => '2025-03-01',
    'rera'                => 'PR/GJ/AHMEDABAD/AHMEDABAD CITY/Ahmedabad Municipal Corporation/RAA13443/040524/300626',
    'type'                => '3 BHK Flats (2 Units per Floor)',
    'amenities'           => 'Security Point, Video Door Phone, Common Solar Panel, A.C. Concealed Line, Terrace Garden, Ample Parking, Bore Well, CCTV Camera',
    'contact'             => '+91 98250 09790',
    'brochure'            => '',
    'brochure_label'      => '',
  ],
  [
    'title'               => 'River Exotica',
    'category'            => 'Plotted Development',
    'description'         => 'A new civilization by the river — plotted residential development at the confluence of rivers Varsi & Mahor, near Sangam Bridge, Kapadvanj.',
    'society_description' => 'River Exotica is a landmark plotted residential development situated at the serene confluence of rivers Varsi and Mahor, near Sangam Bridge, Kapadvanj — just 55 km from Ahmedabad. Plot sizes range from 250 to 1500 sq.yd., offering flexibility for bungalows and villas. The township includes named villa types — Lotus, Corolla, Petal, Tulip, and Saffron — each designed for luxurious riverside living. World-class amenities include a club house, swimming pool, restaurant, kid zone, senior citizen park, jogger\'s park, indoor games, gazebo, party plot, temple, 24-hour security, and CCTV. A truly complete community at the riverbank.',
    'location'            => 'Near Sangam Bridge, Kapadvanj, Dist. Kheda, Gujarat (55 km from Ahmedabad)',
    'image_url'           => 'https://images.unsplash.com/photo-1600607687920-4e2a09cf159d?w=600',
    'completion_date'     => '2024-06-01',
    'rera'                => '',
    'type'                => 'Residential Plots + Villas (Lotus, Corolla, Petal, Tulip, Saffron)',
    'amenities'           => 'Club House, Swimming Pool, Restaurant, Accommodation, Kid Zone, Senior Citizen Park, Jogger\'s Park, Indoor Games, Gazebo, Party Plot, Temple, 24-Hour Security, CCTV',
    'contact'             => '+91 7567458090',
    'brochure'            => 'attached_assets/River_Exotica_(1)_1774542462605.pdf',
    'brochure_label'      => 'River Exotica Brochure',
  ],
];

// If DB returned no projects, use static data
if (empty($projects)) {
    $projects = $staticProjects;
}

// Fetch services
$services = $pdo->query("SELECT * FROM services ORDER BY sort_order")->fetchAll();

// Handle quote form submission
$formSuccess = false;
$formError = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['quote_submit'])) {
    $name = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $project_type = sanitize($_POST['project_type'] ?? '');
    $budget = sanitize($_POST['budget'] ?? '');
    $message = sanitize($_POST['message'] ?? '');

    if ($name && $email && $message) {
        $stmt = $pdo->prepare("INSERT INTO quote_requests (name, email, phone, project_type, budget, message) VALUES (?,?,?,?,?,?)");
        $stmt->execute([$name, $email, $phone, $project_type, $budget, $message]);
        $formSuccess = true;
    } else {
        $formError = 'Please fill in all required fields.';
    }
}

// Collect brochures list for the brochures section
$brochures = [
  [
    'title'    => 'Arman 28',
    'subtitle' => '3 BHK Residential — Maninagar, Ahmedabad',
    'file'     => 'attached_assets/AARMAN_28_Changes_1774542462602.pdf',
    'icon'     => '🏢',
  ],
  [
    'title'    => 'Dharma Dev',
    'subtitle' => '3 BHK Residential — Maninagar Railway Crossing, Ahmedabad',
    'file'     => 'attached_assets/dHRAMDEV_15-6-23_(1)_1774542462603.pdf',
    'icon'     => '🏠',
  ],
  [
    'title'    => 'River Exotica',
    'subtitle' => 'Plotted Development — Kapadvanj, Dist. Kheda, Gujarat',
    'file'     => 'attached_assets/River_Exotica_(1)_1774542462605.pdf',
    'icon'     => '🌊',
  ],
  [
    'title'    => 'River Exotica — Phase 2',
    'subtitle' => 'Plotted Development — Kapadvanj, Dist. Kheda, Gujarat',
    'file'     => 'attached_assets/River_Exotica_2_(1)_1774542462606.pdf',
    'icon'     => '🌿',
  ],
  [
    'title'    => 'SDP Buildcon — Project Portfolio',
    'subtitle' => 'General Company Brochure',
    'file'     => 'attached_assets/my_brochure_Pdf_1774542462604.pdf',
    'icon'     => '📋',
  ],
  [
    'title'    => 'SDP Buildcon — Company Profile',
    'subtitle' => 'General Company Profile & Services',
    'file'     => 'attached_assets/PDF_1774542462605.pdf',
    'icon'     => '📄',
  ],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SDP BUILDCON LLP — Construction & Real Estate</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
:root {
  --gold: #C9A84C;
  --gold-light: #E8C97A;
  --dark: #0D0D0D;
  --dark2: #1A1A1A;
  --dark3: #2A2A2A;
  --cream: #F5F0E8;
  --cream2: #EDE7D9;
  --text: #1A1A1A;
  --text-muted: #6B6560;
  --white: #FFFFFF;
  --radius: 4px;
}

* { margin: 0; padding: 0; box-sizing: border-box; }
html { scroll-behavior: smooth; }
body {
  font-family: 'DM Sans', sans-serif;
  background: var(--cream);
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
  border-bottom: 1px solid rgba(201,168,76,0.2);
}
.nav-logo {
  font-family: 'Playfair Display', serif;
  font-size: 1.6rem; font-weight: 900;
  color: #c9a84c; text-decoration: none; letter-spacing: -0.5px;
}
.nav-logo span { color: var(--gold); }
.nav-links { display: flex; align-items: center; gap: 2.5rem; list-style: none; }
.nav-links a {
  color: rgba(255,255,255,0.75); text-decoration: none;
  font-size: 0.9rem; font-weight: 500; letter-spacing: 0.5px;
  text-transform: uppercase; transition: color 0.2s;
}
.nav-links a:hover { color: var(--gold); }
.btn-nav {
  background: var(--gold); color: var(--dark) !important;
  padding: 0.6rem 1.4rem; border-radius: var(--radius);
  font-weight: 600 !important; transition: background 0.2s !important;
}
.btn-nav:hover { background: var(--gold-light) !important; }

/* HERO */
.hero {
  min-height: 100vh; background: var(--dark);
  display: flex; align-items: center;
  position: relative; overflow: hidden; padding: 0 4rem;
}
.hero-bg {
  position: absolute; inset: 0;
  background: url('https://images.unsplash.com/photo-1486325212027-8081e485255e?w=1600') center/cover no-repeat;
  opacity: 0.18;
}
.hero-pattern {
  position: absolute; inset: 0;
  background-image: repeating-linear-gradient(0deg, transparent, transparent 60px, rgba(201,168,76,0.03) 60px, rgba(201,168,76,0.03) 61px),
    repeating-linear-gradient(90deg, transparent, transparent 60px, rgba(201,168,76,0.03) 60px, rgba(201,168,76,0.03) 61px);
}
.hero-content { position: relative; z-index: 2; max-width: 700px; animation: fadeUp 0.9s ease both; }
@keyframes fadeUp {
  from { opacity: 0; transform: translateY(40px); }
  to { opacity: 1; transform: translateY(0); }
}
.hero-tag {
  display: inline-flex; align-items: center; gap: 0.6rem;
  background: rgba(201,168,76,0.12); border: 1px solid rgba(201,168,76,0.35);
  color: var(--gold); font-size: 0.78rem; font-weight: 600;
  letter-spacing: 2px; text-transform: uppercase;
  padding: 0.4rem 1rem; border-radius: 2px; margin-bottom: 2rem;
}
.hero h1 {
  font-family: 'Playfair Display', serif;
  font-size: clamp(3rem, 6vw, 5.5rem); font-weight: 900;
  line-height: 1.05; color: var(--white); margin-bottom: 1.5rem;
}
.hero h1 em { font-style: normal; color: var(--gold); }
.hero p {
  font-size: 1.1rem; color: rgba(255,255,255,0.65);
  line-height: 1.7; max-width: 520px; margin-bottom: 2.5rem;
}
.hero-ctas { display: flex; gap: 1rem; flex-wrap: wrap; }
.btn-primary {
  display: inline-block; background: var(--gold); color: var(--dark);
  padding: 0.95rem 2.2rem; border-radius: var(--radius);
  font-weight: 700; font-size: 0.95rem; text-decoration: none;
  letter-spacing: 0.3px; transition: all 0.2s; border: 2px solid var(--gold);
}
.btn-primary:hover { background: transparent; color: var(--gold); }
.btn-outline {
  display: inline-block; background: transparent; color: var(--white);
  padding: 0.95rem 2.2rem; border-radius: var(--radius);
  font-weight: 600; font-size: 0.95rem; text-decoration: none;
  border: 2px solid rgba(255,255,255,0.3); transition: all 0.2s;
}
.btn-outline:hover { border-color: var(--white); background: rgba(255,255,255,0.08); }
.hero-stats {
  position: absolute; right: 4rem; bottom: 4rem;
  display: flex; gap: 3rem; z-index: 2; animation: fadeUp 1.1s 0.3s ease both;
}
.stat { text-align: center; }
.stat-num {
  font-family: 'Playfair Display', serif; font-size: 2.5rem;
  font-weight: 900; color: var(--gold); display: block;
}
.stat-label { font-size: 0.78rem; color: rgba(255,255,255,0.5); text-transform: uppercase; letter-spacing: 1px; }

/* SECTIONS */
section { padding: 6rem 4rem; }
.section-label {
  font-size: 0.75rem; font-weight: 700; letter-spacing: 3px;
  text-transform: uppercase; color: var(--gold); margin-bottom: 0.75rem;
}
.section-title {
  font-family: 'Playfair Display', serif;
  font-size: clamp(2rem, 4vw, 3rem); font-weight: 900;
  line-height: 1.15; color: var(--dark);
}
.section-title.light { color: var(--white); }

/* SERVICES */
.services-section { background: var(--dark); }
.services-header { display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 3.5rem; }
.services-grid {
  display: grid; grid-template-columns: repeat(3, 1fr);
  gap: 1.5px; background: rgba(201,168,76,0.15); border: 1.5px solid rgba(201,168,76,0.15);
}
.service-card { background: var(--dark2); padding: 2.5rem; transition: background 0.25s; }
.service-card:hover { background: var(--dark3); }
.service-icon { font-size: 2.5rem; margin-bottom: 1.2rem; display: block; }
.service-card h3 {
  font-family: 'Playfair Display', serif; font-size: 1.2rem;
  font-weight: 700; color: var(--white); margin-bottom: 0.75rem;
}
.service-card p { font-size: 0.9rem; color: rgba(255,255,255,0.5); line-height: 1.7; }

/* PROJECTS */
.projects-section { background: var(--cream2); }
.projects-header { display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 3rem; }
.projects-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem; }
.project-card {
  background: var(--white); border-radius: var(--radius);
  overflow: hidden; border: 1px solid rgba(0,0,0,0.08);
  transition: transform 0.25s, box-shadow 0.25s;
}
.project-card:hover { transform: translateY(-6px); box-shadow: 0 24px 48px rgba(0,0,0,0.12); }
.project-img { width: 100%; height: 220px; object-fit: cover; display: block; }
.project-body { padding: 1.6rem; }
.project-cat {
  font-size: 0.72rem; font-weight: 700; letter-spacing: 2px;
  text-transform: uppercase; color: var(--gold); margin-bottom: 0.5rem;
}
.project-body h3 {
  font-family: 'Playfair Display', serif; font-size: 1.25rem;
  font-weight: 700; color: var(--dark); margin-bottom: 0.5rem;
}
.project-body p { font-size: 0.88rem; color: var(--text-muted); line-height: 1.6; margin-bottom: 1rem; }
.project-meta { display: flex; gap: 1.5rem; font-size: 0.8rem; color: var(--text-muted); flex-wrap: wrap; }
.project-meta span { display: flex; align-items: center; gap: 0.3rem; }
.project-type { font-size: 0.8rem; font-weight: 600; color: var(--dark); margin-bottom: 0.4rem; }
.project-amenities {
  font-size: 0.78rem; color: var(--text-muted);
  background: rgba(201,168,76,0.07); border-left: 3px solid var(--gold);
  padding: 0.4rem 0.7rem; border-radius: 2px; margin-bottom: 0.75rem; line-height: 1.5;
}
.amenities-label {
  font-weight: 700; color: var(--gold); display: block; margin-bottom: 0.2rem;
  font-size: 0.72rem; letter-spacing: 0.5px; text-transform: uppercase;
}
.project-rera {
  font-size: 0.7rem; color: var(--text-muted); margin-top: 0.6rem;
  padding: 0.3rem 0.6rem; background: rgba(0,0,0,0.04); border-radius: 2px; word-break: break-all;
}
.project-contact-btn {
  display: inline-block; margin-top: 0.8rem; background: var(--gold);
  color: var(--dark); font-size: 0.82rem; font-weight: 700;
  padding: 0.45rem 1rem; border-radius: var(--radius); text-decoration: none; transition: background 0.2s;
}
.project-contact-btn:hover { background: var(--gold-light); }

/* Society Toggle */
.society-toggle {
  display: inline-flex; align-items: center; gap: 0.35rem;
  margin-top: 0.75rem; margin-right: 0.5rem;
  background: transparent; color: var(--gold); font-size: 0.8rem; font-weight: 700;
  cursor: pointer; border: 1px solid rgba(201,168,76,0.45);
  padding: 0.38rem 0.85rem; border-radius: var(--radius);
  font-family: 'DM Sans', sans-serif; transition: background 0.2s, color 0.2s;
}
.society-toggle:hover { background: var(--gold); color: var(--dark); }
.society-description-box {
  display: none; margin-top: 0.75rem;
  background: rgba(201,168,76,0.06); border: 1px solid rgba(201,168,76,0.2);
  border-radius: var(--radius); padding: 0.9rem 1rem;
  font-size: 0.83rem; color: var(--text-muted); line-height: 1.7;
}
.society-description-box.open { display: block; }

/* Brochure Button */
.brochure-btn {
  display: inline-flex; align-items: center; gap: 0.35rem; margin-top: 0.75rem;
  background: var(--dark); color: var(--white); font-size: 0.8rem; font-weight: 700;
  padding: 0.4rem 0.9rem; border-radius: var(--radius); text-decoration: none;
  transition: background 0.2s; border: 1px solid rgba(255,255,255,0.1);
}
.brochure-btn:hover { background: var(--dark3); }
.project-actions { display: flex; flex-wrap: wrap; gap: 0.4rem; align-items: center; margin-top: 0.4rem; }

/* BROCHURES SECTION */
.brochures-section { background: var(--cream); }
.brochures-header { display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 2.5rem; }
.brochures-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem; }
.brochure-card {
  background: var(--white); border: 1px solid rgba(0,0,0,0.08);
  border-radius: var(--radius); padding: 2rem 1.8rem;
  display: flex; flex-direction: column; gap: 0.6rem;
  transition: box-shadow 0.25s, transform 0.25s;
}
.brochure-card:hover { box-shadow: 0 16px 40px rgba(0,0,0,0.1); transform: translateY(-4px); }
.brochure-card-icon { font-size: 2.2rem; margin-bottom: 0.4rem; }
.brochure-card h4 {
  font-family: 'Playfair Display', serif; font-size: 1.1rem; font-weight: 700; color: var(--dark);
}
.brochure-card p { font-size: 0.83rem; color: var(--text-muted); line-height: 1.5; flex: 1; }
.brochure-download-btn {
  display: inline-flex; align-items: center; gap: 0.4rem;
  background: var(--gold); color: var(--dark); font-size: 0.82rem; font-weight: 700;
  padding: 0.55rem 1.1rem; border-radius: var(--radius); text-decoration: none;
  transition: background 0.2s; align-self: flex-start; margin-top: 0.5rem;
}
.brochure-download-btn:hover { background: var(--gold-light); }

/* QUOTE FORM */
.quote-section { background: var(--dark); }
.quote-inner { display: grid; grid-template-columns: 1fr 1fr; gap: 5rem; align-items: start; }
.quote-info .section-title { color: var(--white); margin-bottom: 1.5rem; }
.quote-info p { color: rgba(255,255,255,0.55); line-height: 1.75; margin-bottom: 2rem; font-size: 0.95rem; }
.quote-badges { display: flex; flex-direction: column; gap: 1rem; }
.quote-badge {
  display: flex; align-items: center; gap: 1rem;
  background: rgba(201,168,76,0.08); border: 1px solid rgba(201,168,76,0.2);
  border-radius: var(--radius); padding: 1rem 1.2rem;
}
.badge-icon { font-size: 1.5rem; }
.badge-text { font-size: 0.88rem; color: rgba(255,255,255,0.7); }
.badge-text strong { color: var(--white); display: block; margin-bottom: 0.1rem; }
.form-card { background: var(--cream); border-radius: var(--radius); padding: 2.5rem; }
.form-card h3 {
  font-family: 'Playfair Display', serif; font-size: 1.5rem;
  font-weight: 700; margin-bottom: 2rem; color: var(--dark);
}
.form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
.form-group { margin-bottom: 1.2rem; }
.form-group label {
  display: block; font-size: 0.82rem; font-weight: 600; color: var(--text-muted);
  text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 0.4rem;
}
.form-group input,
.form-group select,
.form-group textarea {
  width: 100%; padding: 0.75rem 1rem; border: 1.5px solid rgba(0,0,0,0.12);
  border-radius: var(--radius); font-family: 'DM Sans', sans-serif;
  font-size: 0.92rem; background: var(--white); color: var(--text); transition: border-color 0.2s;
}
.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus { outline: none; border-color: var(--gold); }
.form-group textarea { resize: vertical; min-height: 100px; }
.btn-submit {
  width: 100%; padding: 1rem; background: var(--gold); color: var(--dark);
  border: none; border-radius: var(--radius); font-family: 'DM Sans', sans-serif;
  font-size: 1rem; font-weight: 700; cursor: pointer; letter-spacing: 0.3px; transition: background 0.2s;
}
.btn-submit:hover { background: var(--gold-light); }
.alert-success {
  background: rgba(39,174,96,0.12); border: 1px solid rgba(39,174,96,0.4);
  color: #1e8449; padding: 1rem 1.2rem; border-radius: var(--radius); margin-bottom: 1.5rem; font-weight: 500;
}
.alert-error {
  background: rgba(231,76,60,0.1); border: 1px solid rgba(231,76,60,0.4);
  color: #c0392b; padding: 1rem 1.2rem; border-radius: var(--radius); margin-bottom: 1.5rem; font-weight: 500;
}

/* FOOTER */
footer {
  background: var(--dark); border-top: 1px solid rgba(201,168,76,0.2);
  padding: 3rem 4rem; display: flex; justify-content: space-between;
  align-items: center; flex-wrap: wrap; gap: 1rem;
}
.footer-logo { font-family: 'Playfair Display', serif; font-size: 1.4rem; font-weight: 900; color: var(--white); }
.footer-logo span { color: var(--gold); }
footer p { color: rgba(255,255,255,0.4); font-size: 0.85rem; }
.footer-links { display: flex; gap: 2rem; list-style: none; }
.footer-links a { color: rgba(255,255,255,0.45); text-decoration: none; font-size: 0.85rem; transition: color 0.2s; }
.footer-links a:hover { color: var(--gold); }

@media (max-width: 900px) {
  nav { padding: 1rem 1.5rem; }
  .nav-links { display: none; }
  section { padding: 4rem 1.5rem; }
  .hero { padding: 0 1.5rem; }
  .hero-stats { display: none; }
  .services-grid, .projects-grid, .brochures-grid { grid-template-columns: 1fr; }
  .quote-inner { grid-template-columns: 1fr; gap: 2.5rem; }
  .form-row { grid-template-columns: 1fr; }
  footer { flex-direction: column; align-items: flex-start; padding: 2.5rem 1.5rem; }
  .footer-links { flex-wrap: wrap; gap: 1rem; }
}
/* Custom Category Cards (Current, Upcoming, Completed) */
.project-categories-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 2rem;
  margin-top: 2.5rem;
}

.developer-item {
  position: relative;
  overflow: hidden;
  border-radius: var(--radius);
  transition: transform 0.3s ease, box-shadow 0.3s ease;
  box-shadow: 0 4px 15px rgba(0,0,0,0.05);
}

.developer-item:hover {
  transform: translateY(-8px);
  box-shadow: 0 16px 32px rgba(0,0,0,0.15);
}

.developer-item img {
  width: 100%;
  height: 480px; 
  object-fit: cover;
  display: block;
}

.developer-item::after {
  content: "";
  position: absolute;
  inset: 0;
  background: linear-gradient(to top, rgba(0,0,0,0.85) 0%, rgba(0,0,0,0.1) 60%, transparent 100%);
  pointer-events: none;
}

.developer-content {
  position: absolute;
  bottom: 0;
  left: 0;
  width: 100%;
  padding: 2.5rem 1.5rem;
  z-index: 2;
  text-align: center;
}

.developer-content h3 {
  font-family: inherit;
  font-size: 1.6rem;
  font-weight: 500;
  margin: 0;
  color: var(--white);
  letter-spacing: 0.5px;
}

.developer-item > a {
  position: absolute;
  inset: 0;
  z-index: 3;
}

@media (max-width: 900px) {
  .project-categories-grid {
    grid-template-columns: 1fr;
  }
}
</style>
</head>
<body>

<!-- NAV -->
<nav>
  <a href="index.php" class="nav-logo">SDP BUILDCON LLP</a>
  <ul class="nav-links">
    <li><a href="#services">Services</a></li>
    <li><a href="#projects">Projects</a></li>
    <li><a href="https://web.whatsapp.com/">Contact with us</a></li>
    <li><a href="projects.php">Portfolio</a></li>
      <?php if (isAdmin()): ?>
        <li><a href="admin/index.php">Dashboard</a></li>
      <?php endif; ?>
  </ul>
</nav>

<!-- HERO -->
<section class="hero" id="home">
  <div class="hero-bg"></div>
  <div class="hero-pattern"></div>
  <div class="hero-content">
    <div class="hero-tag">⬥ Est. 1989 &nbsp;|&nbsp; Excellence in Construction</div>
    <h1>ELEVATE <em>WITH</em><br>EVERY FOUNDATION</h1>
    <p>From luxury residences to landmark commercial towers — SDP BUILDCON LLP delivers precision-engineered structures that stand the test of time.</p>
    <div class="hero-ctas">
      <a href="#contact" class="btn-primary">Get a Free Quote</a>
      <a href="#projects" class="btn-outline">View Our Work</a>
    </div>
  </div>
  <div class="hero-stats">
    <div class="stat"><span class="stat-num">30+</span><span class="stat-label">Big Projects Done</span></div>
    <div class="stat"><span class="stat-num">800+</span><span class="stat-label">Small Projects Done</span></div>
    <div class="stat"><span class="stat-num">37</span><span class="stat-label">Years Experience</span></div>
    <div class="stat"><span class="stat-num">100%</span><span class="stat-label">Client Satisfaction</span></div>
  </div>
</section>

<!-- SERVICES -->
<section class="services-section" id="services">
  <div class="services-header">
    <div>
      <div class="section-label">What We Do</div>
      <h2 class="section-title light">Our Core Services</h2>
    </div>
  </div>
  <div class="services-grid">
    <?php foreach ($services as $s): ?>
    <div class="service-card">
      <span class="service-icon"><?= $s['icon'] ?></span>
      <h3><?= htmlspecialchars($s['title']) ?></h3>
      <p><?= htmlspecialchars($s['description']) ?></p>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- PROJECTS -->



<section class="projects-section" id="projects">
  <div class="projects-header">
    <div>
      <div class="section-label">Our Work</div>
      <h2 class="section-title">Project Categories</h2>
    </div>
    <a href="projects.php" class="btn-primary" style="font-size:0.88rem;padding:0.7rem 1.5rem;">View All Projects →</a>
  </div>

  <div class="project-categories-grid">
    <!-- Current -->
    <div class="developer-item wow fadeInUp delay-0-2s">
      <a href="presentproject.php" aria-label="Upcoming Projects"></a>
      <img src="images/aramn.jpg" alt="Upcoming Projects">
      <div class="developer-content">
        <h3>Upcoming Projects</h3>
      </div>
    </div>
    
    <!-- Upcoming -->
    <div class="developer-item wow fadeInUp delay-0-4s">
      <a href="#" aria-label="Current Projects"></a>
      <img src="https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?w=600" alt="Current Projects">
      <div class="developer-content">
        <h3>Current Projects</h3>
      </div>
    </div>
    
    <!-- Completed -->
    <div class="developer-item wow fadeInUp delay-0-6s">
      <a href="completedproject.php" aria-label="Completed Projects"></a>
      <img src="https://images.unsplash.com/photo-1545324418-cc1a3fa10c00?w=600" alt="Completed Projects">
      <div class="developer-content">
        <h3>Completed Projects</h3>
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