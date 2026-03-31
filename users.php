<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';
requireAdmin();
$pdo = getDB();

$msg = '';

// Delete user (can't delete self)
if (isset($_GET['delete']) && (int)$_GET['delete'] !== (int)$_SESSION['user_id']) {
    $pdo->prepare("DELETE FROM users WHERE id=?")->execute([(int)$_GET['delete']]);
    $msg = 'User deleted.';
}

// Add user
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = in_array($_POST['role'] ?? '', ['admin','user']) ? $_POST['role'] : 'user';

    if ($name && $email && strlen($password) >= 6) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        try {
            $pdo->prepare("INSERT INTO users (name,email,password,role) VALUES (?,?,?,?)")->execute([$name,$email,$hash,$role]);
            $msg = 'User added successfully.';
        } catch (Exception $e) {
            $msg = 'Error: Email already exists.';
        }
    } else {
        $msg = 'Please fill all fields. Password must be at least 6 characters.';
    }
}

$users = $pdo->query("SELECT * FROM users ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Users — Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
:root{--gold:#C9A84C;--dark:#0D0D0D;--sidebar-w:260px;--text:#1A1A1A;--text-muted:#6B6560;--radius:6px;}
*{margin:0;padding:0;box-sizing:border-box;}
body{font-family:'DM Sans',sans-serif;background:#F0EDE8;display:flex;min-height:100vh;}
.sidebar{width:var(--sidebar-w);background:var(--dark);min-height:100vh;position:fixed;left:0;top:0;bottom:0;display:flex;flex-direction:column;border-right:1px solid rgba(201,168,76,0.15);}
.sidebar-logo{padding:2rem 1.5rem 1.5rem;border-bottom:1px solid rgba(255,255,255,0.07);font-family:'Playfair Display',serif;font-size:1.4rem;font-weight:900;color:#fff;}
.sidebar-logo span{color:var(--gold);}
.sidebar-logo small{display:block;font-family:'DM Sans',sans-serif;font-size:0.7rem;color:rgba(255,255,255,0.35);font-weight:400;letter-spacing:1.5px;text-transform:uppercase;margin-top:0.2rem;}
.sidebar-nav{flex:1;padding:1.5rem 0;}
.nav-section-label{font-size:0.65rem;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:rgba(255,255,255,0.25);padding:0.5rem 1.5rem 0.75rem;margin-top:1rem;}
.sidebar-nav a{display:flex;align-items:center;gap:0.8rem;padding:0.75rem 1.5rem;color:rgba(255,255,255,0.6);text-decoration:none;font-size:0.9rem;font-weight:500;border-left:3px solid transparent;transition:all 0.2s;}
.sidebar-nav a:hover,.sidebar-nav a.active{color:#fff;background:rgba(255,255,255,0.05);border-left-color:var(--gold);}
.main{margin-left:var(--sidebar-w);flex:1;}
.topbar{background:#fff;padding:1.2rem 2.5rem;border-bottom:1px solid rgba(0,0,0,0.08);display:flex;align-items:center;}
.topbar h1{font-family:'Playfair Display',serif;font-size:1.5rem;font-weight:700;}
.content{padding:2rem 2.5rem;display:grid;grid-template-columns:1fr 340px;gap:1.5rem;align-items:start;}
.panel{background:#fff;border-radius:var(--radius);border:1px solid rgba(0,0,0,0.07);overflow:hidden;}
.panel-header{padding:1.2rem 1.5rem;border-bottom:1px solid rgba(0,0,0,0.07);}
.panel-header h3{font-size:1rem;font-weight:700;}
table{width:100%;border-collapse:collapse;}
th{text-align:left;padding:0.8rem 1.2rem;font-size:0.75rem;font-weight:700;letter-spacing:0.5px;text-transform:uppercase;color:var(--text-muted);border-bottom:1px solid rgba(0,0,0,0.07);}
td{padding:0.85rem 1.2rem;font-size:0.87rem;border-bottom:1px solid rgba(0,0,0,0.05);vertical-align:middle;}
tr:last-child td{border-bottom:none;}
.avatar{width:34px;height:34px;border-radius:50%;background:var(--gold);display:inline-flex;align-items:center;justify-content:center;font-weight:700;font-size:0.85rem;color:var(--dark);}
.badge-admin{background:rgba(201,168,76,0.15);color:#9a7a2e;padding:0.2rem 0.6rem;border-radius:2rem;font-size:0.72rem;font-weight:700;}
.badge-user{background:rgba(0,0,0,0.07);color:#666;padding:0.2rem 0.6rem;border-radius:2rem;font-size:0.72rem;font-weight:700;}
.btn{display:inline-flex;align-items:center;padding:0.35rem 0.8rem;border-radius:var(--radius);font-size:0.78rem;font-weight:600;text-decoration:none;border:none;cursor:pointer;font-family:'DM Sans',sans-serif;}
.btn-danger{background:rgba(231,76,60,0.1);color:#c0392b;}
.form-panel{background:#fff;border-radius:var(--radius);border:1px solid rgba(0,0,0,0.07);padding:1.5rem;}
.form-panel h3{font-family:'Playfair Display',serif;font-size:1.1rem;font-weight:700;margin-bottom:1.2rem;}
.form-group{margin-bottom:1rem;}
.form-group label{display:block;font-size:0.78rem;font-weight:600;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:0.35rem;}
.form-group input,.form-group select{width:100%;padding:0.65rem 0.9rem;border:1.5px solid rgba(0,0,0,0.12);border-radius:var(--radius);font-family:'DM Sans',sans-serif;font-size:0.88rem;}
.form-group input:focus,.form-group select:focus{outline:none;border-color:var(--gold);}
.btn-submit{width:100%;padding:0.75rem;background:var(--dark);color:#fff;border:none;border-radius:var(--radius);font-family:'DM Sans',sans-serif;font-size:0.9rem;font-weight:600;cursor:pointer;margin-top:0.5rem;}
.btn-submit:hover{background:#222;}
.alert{padding:0.7rem 1rem;border-radius:var(--radius);margin-bottom:1.2rem;font-size:0.88rem;}
.alert-ok{background:rgba(39,174,96,0.1);border:1px solid rgba(39,174,96,0.3);color:#1e8449;}
.alert-err{background:rgba(231,76,60,0.1);border:1px solid rgba(231,76,60,0.3);color:#c0392b;}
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
    <a href="quotes.php">📋 Quote Requests</a>
    <a href="users.php" class="active">👤 Users</a>
    <div class="nav-section-label">Site</div>
    <a href="../index.php" target="_blank">🌐 View Website</a>
    <a href="../logout.php">🚪 Logout</a>
  </nav>
</aside>
<main class="main">
  <div class="topbar"><h1>Users</h1></div>
  <div class="content">
    <div class="panel">
      <div class="panel-header"><h3>All Users (<?= count($users) ?>)</h3></div>
      <table>
        <thead><tr><th></th><th>Name</th><th>Email</th><th>Role</th><th>Joined</th><th></th></tr></thead>
        <tbody>
          <?php foreach ($users as $u): ?>
          <tr>
            <td><div class="avatar"><?= strtoupper(substr($u['name'],0,1)) ?></div></td>
            <td><strong><?= htmlspecialchars($u['name']) ?></strong></td>
            <td><?= htmlspecialchars($u['email']) ?></td>
            <td><span class="badge-<?= $u['role'] ?>"><?= ucfirst($u['role']) ?></span></td>
            <td><?= date('d M Y', strtotime($u['created_at'])) ?></td>
            <td>
              <?php if ($u['id'] != $_SESSION['user_id']): ?>
                <a href="?delete=<?= $u['id'] ?>" class="btn btn-danger" onclick="return confirm('Delete user?')">Delete</a>
              <?php else: ?>
                <span style="color:#ccc;font-size:0.78rem">You</span>
              <?php endif; ?>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <div class="form-panel">
      <?php if ($msg): ?>
        <div class="alert <?= str_contains($msg,'Error') ? 'alert-err' : 'alert-ok' ?>"><?= htmlspecialchars($msg) ?></div>
      <?php endif; ?>
      <h3>Add New User</h3>
      <form method="POST">
        <div class="form-group">
          <label>Full Name</label>
          <input type="text" name="name" required>
        </div>
        <div class="form-group">
          <label>Email</label>
          <input type="email" name="email" required>
        </div>
        <div class="form-group">
          <label>Password (min 6 chars)</label>
          <input type="password" name="password" required>
        </div>
        <div class="form-group">
          <label>Role</label>
          <select name="role">
            <option value="user">User</option>
            <option value="admin">Admin</option>
          </select>
        </div>
        <button type="submit" class="btn-submit">Create User</button>
      </form>
    </div>
  </div>
</main>
</body>
</html>
