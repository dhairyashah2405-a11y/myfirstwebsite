<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';
requireAdmin();
$pdo = getDB();

$msg = '';

// DELETE
if (isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM projects WHERE id=?")->execute([(int)$_GET['delete']]);
    $msg = 'Project deleted.';
}

// SAVE (add/edit)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $data = [
        sanitize($_POST['title']),
        sanitize($_POST['category']),
        sanitize($_POST['description']),
        sanitize($_POST['location']),
        $_POST['completion_date'],
        sanitize($_POST['image_url']),
        isset($_POST['featured']) ? 1 : 0,
    ];
    if ($id) {
        $pdo->prepare("UPDATE projects SET title=?,category=?,description=?,location=?,completion_date=?,image_url=?,featured=? WHERE id=?")
            ->execute([...$data, $id]);
        $msg = 'Project updated!';
    } else {
        $pdo->prepare("INSERT INTO projects (title,category,description,location,completion_date,image_url,featured) VALUES (?,?,?,?,?,?,?)")
            ->execute($data);
        $msg = 'Project added!';
    }
}

$editProject = null;
if (isset($_GET['edit'])) {
    $editProject = $pdo->prepare("SELECT * FROM projects WHERE id=?");
    $editProject->execute([(int)$_GET['edit']]);
    $editProject = $editProject->fetch();
}

$showForm = isset($_GET['action']) && $_GET['action'] === 'add' || $editProject;
$projects = $pdo->query("SELECT * FROM projects ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Projects — Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
:root{--gold:#C9A84C;--gold-light:#E8C97A;--dark:#0D0D0D;--sidebar-w:260px;--text:#1A1A1A;--text-muted:#6B6560;--radius:6px;}
*{margin:0;padding:0;box-sizing:border-box;}
body{font-family:'DM Sans',sans-serif;background:#F0EDE8;display:flex;min-height:100vh;}
.sidebar{width:var(--sidebar-w);background:var(--dark);min-height:100vh;position:fixed;left:0;top:0;bottom:0;border-right:1px solid rgba(201,168,76,0.15);display:flex;flex-direction:column;}
.sidebar-logo{padding:2rem 1.5rem 1.5rem;border-bottom:1px solid rgba(255,255,255,0.07);font-family:'Playfair Display',serif;font-size:1.4rem;font-weight:900;color:#fff;}
.sidebar-logo span{color:var(--gold);}
.sidebar-logo small{display:block;font-family:'DM Sans',sans-serif;font-size:0.7rem;color:rgba(255,255,255,0.35);font-weight:400;letter-spacing:1.5px;text-transform:uppercase;margin-top:0.2rem;}
.sidebar-nav{flex:1;padding:1.5rem 0;}
.nav-section-label{font-size:0.65rem;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:rgba(255,255,255,0.25);padding:0.5rem 1.5rem 0.75rem;margin-top:1rem;}
.sidebar-nav a{display:flex;align-items:center;gap:0.8rem;padding:0.75rem 1.5rem;color:rgba(255,255,255,0.6);text-decoration:none;font-size:0.9rem;font-weight:500;border-left:3px solid transparent;transition:all 0.2s;}
.sidebar-nav a:hover,.sidebar-nav a.active{color:#fff;background:rgba(255,255,255,0.05);border-left-color:var(--gold);}
.main{margin-left:var(--sidebar-w);flex:1;}
.topbar{background:#fff;padding:1.2rem 2.5rem;border-bottom:1px solid rgba(0,0,0,0.08);display:flex;align-items:center;justify-content:space-between;}
.topbar h1{font-family:'Playfair Display',serif;font-size:1.5rem;font-weight:700;}
.btn{display:inline-flex;align-items:center;gap:0.4rem;padding:0.55rem 1.2rem;border-radius:var(--radius);font-size:0.85rem;font-weight:600;text-decoration:none;border:none;cursor:pointer;transition:all 0.2s;font-family:'DM Sans',sans-serif;}
.btn-gold{background:var(--gold);color:var(--dark);}
.btn-gold:hover{background:var(--gold-light);}
.btn-outline{background:transparent;color:var(--text);border:1.5px solid rgba(0,0,0,0.15);}
.btn-sm{padding:0.35rem 0.8rem;font-size:0.78rem;}
.btn-danger{background:rgba(231,76,60,0.1);color:#c0392b;border:1px solid rgba(231,76,60,0.2);}
.btn-danger:hover{background:rgba(231,76,60,0.2);}
.content{padding:2rem 2.5rem;}
.alert{padding:0.8rem 1.2rem;border-radius:var(--radius);margin-bottom:1.5rem;font-size:0.9rem;background:rgba(39,174,96,0.1);border:1px solid rgba(39,174,96,0.3);color:#1e8449;}
.panel{background:#fff;border-radius:var(--radius);border:1px solid rgba(0,0,0,0.07);overflow:hidden;margin-bottom:2rem;}
.panel-header{padding:1.2rem 1.5rem;border-bottom:1px solid rgba(0,0,0,0.07);display:flex;justify-content:space-between;align-items:center;}
.panel-header h3{font-size:1rem;font-weight:700;}
table{width:100%;border-collapse:collapse;}
th{text-align:left;padding:0.8rem 1.2rem;font-size:0.75rem;font-weight:700;letter-spacing:0.5px;text-transform:uppercase;color:var(--text-muted);border-bottom:1px solid rgba(0,0,0,0.07);}
td{padding:0.8rem 1.2rem;font-size:0.87rem;border-bottom:1px solid rgba(0,0,0,0.05);vertical-align:middle;}
tr:last-child td{border-bottom:none;}
tr:hover td{background:rgba(245,240,232,0.5);}
.project-thumb{width:60px;height:45px;object-fit:cover;border-radius:3px;}
.form-panel{background:#fff;border-radius:var(--radius);border:1px solid rgba(0,0,0,0.07);padding:2rem;margin-bottom:2rem;}
.form-panel h3{font-family:'Playfair Display',serif;font-size:1.3rem;font-weight:700;margin-bottom:1.5rem;}
.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:1rem;}
.form-group{margin-bottom:1rem;}
.form-group.full{grid-column:1/-1;}
.form-group label{display:block;font-size:0.8rem;font-weight:600;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:0.4rem;}
.form-group input,.form-group select,.form-group textarea{width:100%;padding:0.7rem 0.9rem;border:1.5px solid rgba(0,0,0,0.12);border-radius:var(--radius);font-family:'DM Sans',sans-serif;font-size:0.9rem;transition:border-color 0.2s;}
.form-group input:focus,.form-group select:focus,.form-group textarea:focus{outline:none;border-color:var(--gold);}
.form-group textarea{min-height:90px;resize:vertical;}
.checkbox-label{display:flex;align-items:center;gap:0.5rem;font-size:0.9rem;cursor:pointer;}
.form-actions{display:flex;gap:1rem;margin-top:1rem;}
.badge-feat{display:inline-block;padding:0.2rem 0.6rem;border-radius:2rem;font-size:0.7rem;font-weight:700;background:rgba(201,168,76,0.15);color:#9a7a2e;}
</style>
</head>
<body>
<aside class="sidebar">
  <div class="sidebar-logo">Build<span>Craft</span><small>Admin Panel</small></div>
  <nav class="sidebar-nav">
    <div class="nav-section-label">Overview</div>
    <a href="index.php">📊 Dashboard</a>
    <div class="nav-section-label">Manage</div>
    <a href="projects.php" class="active">🏗️ Projects</a>
    <a href="quotes.php">📋 Quote Requests</a>
    <a href="users.php">👤 Users</a>
    <div class="nav-section-label">Site</div>
    <a href="../index.php" target="_blank">🌐 View Website</a>
    <a href="../logout.php">🚪 Logout</a>
  </nav>
</aside>
<main class="main">
  <div class="topbar">
    <h1>Projects</h1>
    <a href="?action=add" class="btn btn-gold">+ Add Project</a>
  </div>
  <div class="content">
    <?php if ($msg): ?><div class="alert">✅ <?= htmlspecialchars($msg) ?></div><?php endif; ?>

    <?php if ($showForm): ?>
    <div class="form-panel">
      <h3><?= $editProject ? 'Edit Project' : 'Add New Project' ?></h3>
      <form method="POST">
        <?php if ($editProject): ?><input type="hidden" name="id" value="<?= $editProject['id'] ?>"><?php endif; ?>
        <div class="form-grid">
          <div class="form-group">
            <label>Project Title *</label>
            <input type="text" name="title" required value="<?= htmlspecialchars($editProject['title'] ?? '') ?>">
          </div>
          <div class="form-group">
            <label>Category</label>
            <select name="category">
              <?php foreach (['Residential','Commercial','Industrial','Renovation','Other'] as $c): ?>
                <option <?= ($editProject['category'] ?? '') === $c ? 'selected' : '' ?>><?= $c ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label>Location</label>
            <input type="text" name="location" value="<?= htmlspecialchars($editProject['location'] ?? '') ?>">
          </div>
          <div class="form-group">
            <label>Completion Date</label>
            <input type="date" name="completion_date" value="<?= $editProject['completion_date'] ?? '' ?>">
          </div>
          <div class="form-group full">
            <label>Image URL</label>
            <input type="url" name="image_url" value="<?= htmlspecialchars($editProject['image_url'] ?? '') ?>" placeholder="https://...">
          </div>
          <div class="form-group full">
            <label>Description</label>
            <textarea name="description"><?= htmlspecialchars($editProject['description'] ?? '') ?></textarea>
          </div>
          <div class="form-group">
            <label class="checkbox-label">
              <input type="checkbox" name="featured" <?= ($editProject['featured'] ?? 0) ? 'checked' : '' ?>>
              Show on homepage (featured)
            </label>
          </div>
        </div>
        <div class="form-actions">
          <button type="submit" class="btn btn-gold"><?= $editProject ? 'Update Project' : 'Add Project' ?></button>
          <a href="projects.php" class="btn btn-outline">Cancel</a>
        </div>
      </form>
    </div>
    <?php endif; ?>

    <div class="panel">
      <div class="panel-header"><h3>All Projects (<?= count($projects) ?>)</h3></div>
      <table>
        <thead>
          <tr><th>Image</th><th>Title</th><th>Category</th><th>Location</th><th>Date</th><th>Featured</th><th>Actions</th></tr>
        </thead>
        <tbody>
          <?php foreach ($projects as $p): ?>
          <tr>
            <td><img src="<?= htmlspecialchars($p['image_url']) ?>" class="project-thumb" alt=""></td>
            <td><strong><?= htmlspecialchars($p['title']) ?></strong></td>
            <td><?= htmlspecialchars($p['category']) ?></td>
            <td><?= htmlspecialchars($p['location']) ?></td>
            <td><?= date('d M Y', strtotime($p['completion_date'])) ?></td>
            <td><?= $p['featured'] ? '<span class="badge-feat">⭐ Featured</span>' : '—' ?></td>
            <td style="display:flex;gap:0.5rem;padding-top:1rem;">
              <a href="?edit=<?= $p['id'] ?>" class="btn btn-outline btn-sm">Edit</a>
              <a href="?delete=<?= $p['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this project?')">Delete</a>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</main>
</body>
</html>
