<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';
requireAdmin();

$pdo = getDB();

$stats = [
    'projects'  => $pdo->query("SELECT COUNT(*) FROM projects")->fetchColumn(),
    'quotes'    => $pdo->query("SELECT COUNT(*) FROM quote_requests")->fetchColumn(),
    'new_quotes'=> $pdo->query("SELECT COUNT(*) FROM quote_requests WHERE status='new'")->fetchColumn(),
    'users'     => $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn(),
];

$recent_quotes = $pdo->query("SELECT * FROM quote_requests ORDER BY created_at DESC LIMIT 8")->fetchAll();
$recent_projects = $pdo->query("SELECT * FROM projects ORDER BY created_at DESC LIMIT 5")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard — BuildCraft Pro</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
:root {
  --gold: #C9A84C;
  --gold-light: #E8C97A;
  --dark: #0D0D0D;
  --dark2: #141414;
  --dark3: #1E1E1E;
  --sidebar-w: 260px;
  --cream: #F5F0E8;
  --text: #1A1A1A;
  --text-muted: #6B6560;
  --white: #fff;
  --radius: 6px;
  --green: #27AE60;
  --orange: #E67E22;
  --red: #E74C3C;
}
* { margin: 0; padding: 0; box-sizing: border-box; }
body { font-family: 'DM Sans', sans-serif; background: #F0EDE8; display: flex; min-height: 100vh; }

/* SIDEBAR */
.sidebar {
  width: var(--sidebar-w);
  background: var(--dark);
  min-height: 100vh;
  display: flex;
  flex-direction: column;
  position: fixed; left: 0; top: 0; bottom: 0;
  border-right: 1px solid rgba(201,168,76,0.15);
}
.sidebar-logo {
  padding: 2rem 1.5rem 1.5rem;
  border-bottom: 1px solid rgba(255,255,255,0.07);
  font-family: 'Playfair Display', serif;
  font-size: 1.4rem;
  font-weight: 900;
  color: #fff;
}
.sidebar-logo span { color: var(--gold); }
.sidebar-logo small {
  display: block;
  font-family: 'DM Sans', sans-serif;
  font-size: 0.7rem;
  color: rgba(255,255,255,0.35);
  font-weight: 400;
  letter-spacing: 1.5px;
  text-transform: uppercase;
  margin-top: 0.2rem;
}

.sidebar-nav { flex: 1; padding: 1.5rem 0; }
.nav-section-label {
  font-size: 0.65rem;
  font-weight: 700;
  letter-spacing: 2px;
  text-transform: uppercase;
  color: rgba(255,255,255,0.25);
  padding: 0.5rem 1.5rem 0.75rem;
  margin-top: 1rem;
}
.sidebar-nav a {
  display: flex; align-items: center; gap: 0.8rem;
  padding: 0.75rem 1.5rem;
  color: rgba(255,255,255,0.6);
  text-decoration: none;
  font-size: 0.9rem;
  font-weight: 500;
  border-left: 3px solid transparent;
  transition: all 0.2s;
}
.sidebar-nav a:hover, .sidebar-nav a.active {
  color: #fff;
  background: rgba(255,255,255,0.05);
  border-left-color: var(--gold);
}
.sidebar-nav a .icon { width: 20px; text-align: center; font-size: 1rem; }

.sidebar-user {
  padding: 1.2rem 1.5rem;
  border-top: 1px solid rgba(255,255,255,0.07);
  display: flex; align-items: center; gap: 0.8rem;
}
.user-avatar {
  width: 36px; height: 36px;
  background: var(--gold);
  border-radius: 50%;
  display: flex; align-items: center; justify-content: center;
  font-weight: 700; font-size: 0.85rem; color: var(--dark);
}
.user-info small { display: block; font-size: 0.72rem; color: rgba(255,255,255,0.35); }
.user-info strong { font-size: 0.88rem; color: #fff; }
.sidebar-user a { color: rgba(255,255,255,0.4); font-size: 0.78rem; text-decoration: none; margin-left: auto; }
.sidebar-user a:hover { color: var(--gold); }

/* MAIN */
.main { margin-left: var(--sidebar-w); flex: 1; display: flex; flex-direction: column; }

.topbar {
  background: #fff;
  padding: 1.2rem 2.5rem;
  border-bottom: 1px solid rgba(0,0,0,0.08);
  display: flex; align-items: center; justify-content: space-between;
}
.topbar h1 {
  font-family: 'Playfair Display', serif;
  font-size: 1.5rem; font-weight: 700;
}
.topbar-actions { display: flex; gap: 1rem; }
.btn { display: inline-flex; align-items: center; gap: 0.4rem; padding: 0.55rem 1.2rem; border-radius: var(--radius); font-size: 0.85rem; font-weight: 600; text-decoration: none; border: none; cursor: pointer; transition: all 0.2s; font-family: 'DM Sans', sans-serif; }
.btn-gold { background: var(--gold); color: var(--dark); }
.btn-gold:hover { background: var(--gold-light); }
.btn-outline { background: transparent; color: var(--text); border: 1.5px solid rgba(0,0,0,0.15); }
.btn-outline:hover { border-color: var(--dark); }

.content { padding: 2rem 2.5rem; flex: 1; }

/* STATS */
.stats-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 1.2rem;
  margin-bottom: 2rem;
}
.stat-card {
  background: #fff;
  border-radius: var(--radius);
  padding: 1.5rem;
  border: 1px solid rgba(0,0,0,0.07);
  display: flex; align-items: center; gap: 1.2rem;
}
.stat-icon {
  width: 52px; height: 52px;
  border-radius: var(--radius);
  display: flex; align-items: center; justify-content: center;
  font-size: 1.4rem;
  flex-shrink: 0;
}
.stat-icon.gold { background: rgba(201,168,76,0.12); }
.stat-icon.green { background: rgba(39,174,96,0.12); }
.stat-icon.orange { background: rgba(230,126,34,0.12); }
.stat-icon.blue { background: rgba(52,152,219,0.12); }
.stat-num { font-family: 'Playfair Display', serif; font-size: 2rem; font-weight: 900; color: var(--dark); display: block; }
.stat-label { font-size: 0.8rem; color: var(--text-muted); }

/* PANELS */
.panels { display: grid; grid-template-columns: 1fr 340px; gap: 1.5rem; }
.panel { background: #fff; border-radius: var(--radius); border: 1px solid rgba(0,0,0,0.07); overflow: hidden; }
.panel-header {
  padding: 1.2rem 1.5rem;
  border-bottom: 1px solid rgba(0,0,0,0.07);
  display: flex; justify-content: space-between; align-items: center;
}
.panel-header h3 { font-size: 1rem; font-weight: 700; }

table { width: 100%; border-collapse: collapse; }
th { text-align: left; padding: 0.8rem 1.2rem; font-size: 0.75rem; font-weight: 700; letter-spacing: 0.5px; text-transform: uppercase; color: var(--text-muted); border-bottom: 1px solid rgba(0,0,0,0.07); }
td { padding: 0.9rem 1.2rem; font-size: 0.88rem; border-bottom: 1px solid rgba(0,0,0,0.05); vertical-align: middle; }
tr:last-child td { border-bottom: none; }
tr:hover td { background: rgba(245,240,232,0.6); }

.badge {
  display: inline-block;
  padding: 0.25rem 0.7rem;
  border-radius: 2rem;
  font-size: 0.72rem;
  font-weight: 700;
  text-transform: capitalize;
}
.badge-new { background: rgba(52,152,219,0.12); color: #2980b9; }
.badge-reviewed { background: rgba(230,126,34,0.12); color: #e67e22; }
.badge-contacted { background: rgba(39,174,96,0.12); color: #27ae60; }
.badge-closed { background: rgba(0,0,0,0.07); color: #999; }

.project-mini { display: flex; align-items: center; gap: 0.8rem; padding: 0.8rem 1.2rem; border-bottom: 1px solid rgba(0,0,0,0.05); }
.project-mini:last-child { border-bottom: none; }
.project-mini img { width: 50px; height: 40px; object-fit: cover; border-radius: 3px; flex-shrink: 0; }
.project-mini-info { flex: 1; }
.project-mini-info h4 { font-size: 0.88rem; font-weight: 600; color: var(--dark); }
.project-mini-info small { font-size: 0.75rem; color: var(--text-muted); }

.action-link { color: var(--gold); font-size: 0.82rem; text-decoration: none; font-weight: 600; }
.action-link:hover { text-decoration: underline; }
</style>
</head>
<body>

<aside class="sidebar">
  <div class="sidebar-logo">
    Build<span>Craft</span>
    <small>Admin Panel</small>
  </div>
  <nav class="sidebar-nav">
    <div class="nav-section-label">Overview</div>
    <a href="index.php" class="active"><span class="icon">📊</span> Dashboard</a>

    <div class="nav-section-label">Manage</div>
    <a href="projects.php"><span class="icon">🏗️</span> Projects</a>
    <a href="quotes.php"><span class="icon">📋</span> Quote Requests
      <?php if ($stats['new_quotes'] > 0): ?>
        <span style="margin-left:auto;background:var(--gold);color:var(--dark);font-size:0.7rem;font-weight:700;padding:0.15rem 0.5rem;border-radius:2rem"><?= $stats['new_quotes'] ?></span>
      <?php endif; ?>
    </a>
    <a href="users.php"><span class="icon">👤</span> Users</a>

    <div class="nav-section-label">Site</div>
    <a href="../index.php" target="_blank"><span class="icon">🌐</span> View Website</a>
    <a href="../logout.php"><span class="icon">🚪</span> Logout</a>
  </nav>
  <div class="sidebar-user">
    <div class="user-avatar"><?= strtoupper(substr($_SESSION['user_name'], 0, 1)) ?></div>
    <div class="user-info">
      <strong><?= htmlspecialchars($_SESSION['user_name']) ?></strong>
      <small>Administrator</small>
    </div>
  </div>
</aside>

<main class="main">
  <div class="topbar">
    <h1>Dashboard</h1>
    <div class="topbar-actions">
      <a href="projects.php?action=add" class="btn btn-gold">+ Add Project</a>
      <a href="quotes.php" class="btn btn-outline">View Quotes</a>
    </div>
  </div>

  <div class="content">
    <!-- STATS -->
    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-icon gold">🏗️</div>
        <div>
          <span class="stat-num"><?= $stats['projects'] ?></span>
          <span class="stat-label">Total Projects</span>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon green">📋</div>
        <div>
          <span class="stat-num"><?= $stats['quotes'] ?></span>
          <span class="stat-label">Quote Requests</span>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon orange">🔔</div>
        <div>
          <span class="stat-num"><?= $stats['new_quotes'] ?></span>
          <span class="stat-label">Unread Quotes</span>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon blue">👤</div>
        <div>
          <span class="stat-num"><?= $stats['users'] ?></span>
          <span class="stat-label">Users</span>
        </div>
      </div>
    </div>

    <!-- PANELS -->
    <div class="panels">
      <!-- Recent quotes -->
      <div class="panel">
        <div class="panel-header">
          <h3>Recent Quote Requests</h3>
          <a href="quotes.php" class="action-link">View All →</a>
        </div>
        <table>
          <thead>
            <tr>
              <th>Name</th>
              <th>Type</th>
              <th>Date</th>
              <th>Status</th>
              <th></th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($recent_quotes as $q): ?>
            <tr>
              <td>
                <strong><?= htmlspecialchars($q['name']) ?></strong><br>
                <small style="color:#999"><?= htmlspecialchars($q['email']) ?></small>
              </td>
              <td><?= htmlspecialchars($q['project_type'] ?: '—') ?></td>
              <td><?= date('d M Y', strtotime($q['created_at'])) ?></td>
              <td><span class="badge badge-<?= $q['status'] ?>"><?= $q['status'] ?></span></td>
              <td><a href="quotes.php?id=<?= $q['id'] ?>" class="action-link">View</a></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <!-- Recent projects -->
      <div class="panel">
        <div class="panel-header">
          <h3>Recent Projects</h3>
          <a href="projects.php" class="action-link">Manage →</a>
        </div>
        <?php foreach ($recent_projects as $p): ?>
          <div class="project-mini">
            <img src="<?= htmlspecialchars($p['image_url']) ?>" alt="">
            <div class="project-mini-info">
              <h4><?= htmlspecialchars($p['title']) ?></h4>
              <small><?= htmlspecialchars($p['category']) ?> · <?= htmlspecialchars($p['location']) ?></small>
            </div>
            <a href="projects.php?edit=<?= $p['id'] ?>" class="action-link">Edit</a>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</main>

</body>
</html>
