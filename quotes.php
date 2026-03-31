<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';
requireAdmin();
$pdo = getDB();

// Update status
if (isset($_GET['status']) && isset($_GET['id'])) {
    $allowed = ['new','reviewed','contacted','closed'];
    if (in_array($_GET['status'], $allowed)) {
        $pdo->prepare("UPDATE quote_requests SET status=? WHERE id=?")->execute([$_GET['status'], (int)$_GET['id']]);
    }
    header('Location: quotes.php');
    exit;
}

// Delete
if (isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM quote_requests WHERE id=?")->execute([(int)$_GET['delete']]);
    header('Location: quotes.php');
    exit;
}

$view = null;
if (isset($_GET['id'])) {
    $view = $pdo->prepare("SELECT * FROM quote_requests WHERE id=?");
    $view->execute([(int)$_GET['id']]);
    $view = $view->fetch();
    // Mark as reviewed automatically
    if ($view && $view['status'] === 'new') {
        $pdo->prepare("UPDATE quote_requests SET status='reviewed' WHERE id=?")->execute([$view['id']]);
        $view['status'] = 'reviewed';
    }
}

$quotes = $pdo->query("SELECT * FROM quote_requests ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Quote Requests — Admin</title>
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
.main{margin-left:var(--sidebar-w);flex:1;display:flex;flex-direction:column;}
.topbar{background:#fff;padding:1.2rem 2.5rem;border-bottom:1px solid rgba(0,0,0,0.08);display:flex;align-items:center;justify-content:space-between;}
.topbar h1{font-family:'Playfair Display',serif;font-size:1.5rem;font-weight:700;}
.content{padding:2rem 2.5rem;flex:1;display:grid;grid-template-columns:1fr 380px;gap:1.5rem;align-items:start;}
.panel{background:#fff;border-radius:var(--radius);border:1px solid rgba(0,0,0,0.07);overflow:hidden;}
.panel-header{padding:1.2rem 1.5rem;border-bottom:1px solid rgba(0,0,0,0.07);}
.panel-header h3{font-size:1rem;font-weight:700;}
table{width:100%;border-collapse:collapse;}
th{text-align:left;padding:0.8rem 1.2rem;font-size:0.75rem;font-weight:700;letter-spacing:0.5px;text-transform:uppercase;color:var(--text-muted);border-bottom:1px solid rgba(0,0,0,0.07);}
td{padding:0.8rem 1.2rem;font-size:0.87rem;border-bottom:1px solid rgba(0,0,0,0.05);vertical-align:middle;}
tr:last-child td{border-bottom:none;}
tr:hover td{background:rgba(245,240,232,0.5);}
.badge{display:inline-block;padding:0.25rem 0.7rem;border-radius:2rem;font-size:0.72rem;font-weight:700;text-transform:capitalize;}
.badge-new{background:rgba(52,152,219,0.12);color:#2980b9;}
.badge-reviewed{background:rgba(230,126,34,0.12);color:#e67e22;}
.badge-contacted{background:rgba(39,174,96,0.12);color:#27ae60;}
.badge-closed{background:rgba(0,0,0,0.07);color:#999;}
.action-link{color:var(--gold);font-size:0.82rem;text-decoration:none;font-weight:600;}
.action-link:hover{text-decoration:underline;}
.detail-panel{background:#fff;border-radius:var(--radius);border:1px solid rgba(0,0,0,0.07);padding:0;}
.detail-header{padding:1.5rem;border-bottom:1px solid rgba(0,0,0,0.07);}
.detail-header h3{font-family:'Playfair Display',serif;font-size:1.2rem;font-weight:700;margin-bottom:0.25rem;}
.detail-header small{color:var(--text-muted);font-size:0.8rem;}
.detail-body{padding:1.5rem;}
.detail-row{margin-bottom:1rem;}
.detail-row label{display:block;font-size:0.72rem;font-weight:700;letter-spacing:1px;text-transform:uppercase;color:var(--text-muted);margin-bottom:0.25rem;}
.detail-row p{font-size:0.9rem;color:var(--text);}
.detail-message{background:#F5F0E8;padding:1rem;border-radius:var(--radius);font-size:0.9rem;line-height:1.6;color:var(--text);}
.status-actions{display:flex;flex-wrap:wrap;gap:0.5rem;margin-top:1.5rem;padding-top:1.5rem;border-top:1px solid rgba(0,0,0,0.07);}
.btn{display:inline-flex;align-items:center;padding:0.45rem 1rem;border-radius:var(--radius);font-size:0.8rem;font-weight:600;text-decoration:none;border:none;cursor:pointer;font-family:'DM Sans',sans-serif;transition:all 0.2s;}
.btn-sm{padding:0.3rem 0.7rem;font-size:0.75rem;}
.btn-danger{background:rgba(231,76,60,0.1);color:#c0392b;}
.btn-danger:hover{background:rgba(231,76,60,0.2);}
.empty-state{text-align:center;padding:4rem 2rem;color:var(--text-muted);}
</style>
</head>
<body>
<aside class="sidebar">
  <div class="sidebar-logo">Build<span>Craft</span><small>Admin Panel</small></div>
  <nav class="sidebar-nav">
    <div class="nav-section-label">Overview</div>
    <a href="index.php">📊 Dashboard</a>
    <div class="nav-section-label">Manage</div>
    <a href="projects.php">🏗️ Projects</a>
    <a href="quotes.php" class="active">📋 Quote Requests</a>
    <a href="users.php">👤 Users</a>
    <div class="nav-section-label">Site</div>
    <a href="../index.php" target="_blank">🌐 View Website</a>
    <a href="../logout.php">🚪 Logout</a>
  </nav>
</aside>
<main class="main">
  <div class="topbar"><h1>Quote Requests</h1></div>
  <div class="content">
    <div class="panel">
      <div class="panel-header"><h3>All Requests (<?= count($quotes) ?>)</h3></div>
      <?php if (empty($quotes)): ?>
        <div class="empty-state"><p>No quote requests yet.</p></div>
      <?php else: ?>
      <table>
        <thead><tr><th>Name</th><th>Type</th><th>Budget</th><th>Date</th><th>Status</th><th></th></tr></thead>
        <tbody>
          <?php foreach ($quotes as $q): ?>
          <tr style="<?= $view && $view['id'] == $q['id'] ? 'background:rgba(201,168,76,0.08)' : '' ?>">
            <td>
              <strong><?= htmlspecialchars($q['name']) ?></strong><br>
              <small style="color:#999"><?= htmlspecialchars($q['email']) ?></small>
            </td>
            <td><?= htmlspecialchars($q['project_type'] ?: '—') ?></td>
            <td><?= htmlspecialchars($q['budget'] ?: '—') ?></td>
            <td><?= date('d M', strtotime($q['created_at'])) ?></td>
            <td><span class="badge badge-<?= $q['status'] ?>"><?= $q['status'] ?></span></td>
            <td>
              <a href="?id=<?= $q['id'] ?>" class="action-link">View</a>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      <?php endif; ?>
    </div>

    <?php if ($view): ?>
    <div class="detail-panel">
      <div class="detail-header">
        <h3><?= htmlspecialchars($view['name']) ?></h3>
        <small><?= htmlspecialchars($view['email']) ?> <?= $view['phone'] ? '· '.htmlspecialchars($view['phone']) : '' ?></small>
      </div>
      <div class="detail-body">
        <div class="detail-row">
          <label>Status</label>
          <span class="badge badge-<?= $view['status'] ?>"><?= $view['status'] ?></span>
        </div>
        <div class="detail-row">
          <label>Project Type</label>
          <p><?= htmlspecialchars($view['project_type'] ?: 'Not specified') ?></p>
        </div>
        <div class="detail-row">
          <label>Budget Range</label>
          <p><?= htmlspecialchars($view['budget'] ?: 'Not specified') ?></p>
        </div>
        <div class="detail-row">
          <label>Received</label>
          <p><?= date('d M Y, H:i', strtotime($view['created_at'])) ?></p>
        </div>
        <div class="detail-row">
          <label>Message</label>
          <div class="detail-message"><?= nl2br(htmlspecialchars($view['message'])) ?></div>
        </div>
        <div class="status-actions">
          <strong style="font-size:0.8rem;color:var(--text-muted);width:100%;margin-bottom:0.25rem;">Change Status:</strong>
          <?php foreach (['new','reviewed','contacted','closed'] as $s): ?>
            <a href="?id=<?= $view['id'] ?>&status=<?= $s ?>" class="btn" style="background:<?= $view['status']===$s?'var(--dark)':'rgba(0,0,0,0.07)' ?>;color:<?= $view['status']===$s?'#fff':'var(--text)' ?>"><?= ucfirst($s) ?></a>
          <?php endforeach; ?>
          <a href="?delete=<?= $view['id'] ?>" class="btn btn-danger" onclick="return confirm('Delete this request?')" style="margin-left:auto">🗑 Delete</a>
        </div>
      </div>
    </div>
    <?php else: ?>
    <div class="detail-panel" style="padding:3rem;text-align:center;color:var(--text-muted);">
      <p style="font-size:2rem;margin-bottom:0.75rem">📋</p>
      <p>Select a quote request to view details.</p>
    </div>
    <?php endif; ?>
  </div>
</main>
</body>
</html>
