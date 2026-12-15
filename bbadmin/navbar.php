<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$current_page = basename($_SERVER['PHP_SELF'], ".php");
?>
<!DOCTYPE html>
<html>
<head>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;600;700&family=Nunito:wght@400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css">
  <style>
    :root {
      --red: #e02020;
      --red-bright: #ff3333;
      --bg: #07070f;
      --surface: #0e0e1a;
      --border: rgba(200,25,25,0.22);
      --text: #ede8e8;
      --muted: #8888aa;
    }
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: 'Nunito', sans-serif; background: var(--bg); }

    .admin-navbar {
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      height: 65px;
      background: var(--surface);
      border-bottom: 1px solid var(--border);
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 28px;
      z-index: 1000;
      backdrop-filter: blur(8px);
    }

    .navbar-brand {
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .navbar-brand .drop {
      width: 28px;
      height: 28px;
      background: linear-gradient(135deg, var(--red), var(--red-bright));
      clip-path: polygon(50% 0%,85% 35%,100% 65%,85% 90%,50% 100%,15% 90%,0% 65%,15% 35%);
    }
    .navbar-brand .brand-text {
      font-family: 'Rajdhani', sans-serif;
      font-size: 18px;
      font-weight: 700;
      letter-spacing: 2px;
      color: #fff;
      text-transform: uppercase;
    }
    .navbar-brand .brand-text span { color: var(--red-bright); }
    .navbar-brand .brand-sub {
      font-size: 9px;
      letter-spacing: 2px;
      color: var(--muted);
      text-transform: uppercase;
      font-family: 'Rajdhani', sans-serif;
      font-weight: 600;
    }

    .navbar-menu {
      display: flex;
      align-items: center;
      gap: 6px;
      margin-left: 40px;
      flex: 1;
    }
    .nav-item {
      font-family: 'Rajdhani', sans-serif;
      font-size: 13px;
      font-weight: 600;
      letter-spacing: 1.5px;
      text-transform: uppercase;
      color: var(--muted);
      text-decoration: none;
      padding: 8px 14px;
      border-radius: 4px;
      transition: all 0.2s;
      display: flex;
      align-items: center;
      gap: 8px;
      white-space: nowrap;
    }
    .nav-item i { font-size: 14px; width: 18px; text-align: center; }
    .nav-item:hover { color: #fff; background: rgba(255,255,255,0.05); }
    .nav-item.active {
      color: #fff;
      background: rgba(200,20,20,0.15);
      border-bottom: 2px solid var(--red-bright);
    }

    .navbar-right {
      display: flex;
      align-items: center;
      gap: 20px;
    }
    .user-badge {
      font-family: 'Rajdhani', sans-serif;
      font-size: 13px;
      font-weight: 600;
      color: var(--muted);
      display: flex;
      align-items: center;
      gap: 6px;
    }
    .user-badge i { color: var(--red-bright); }
    .logout-btn {
      font-family: 'Rajdhani', sans-serif;
      font-size: 13px;
      font-weight: 700;
      letter-spacing: 1.5px;
      text-transform: uppercase;
      color: #8b4a4a;
      text-decoration: none;
      padding: 6px 14px;
      border: 1px solid rgba(200,25,25,0.3);
      border-radius: 4px;
      transition: all 0.2s;
    }
    .logout-btn:hover { color: #ff6666; border-color: var(--red); background: rgba(200,20,20,0.1); }

    .hamburger {
      display: none;
      flex-direction: column;
      justify-content: space-between;
      width: 26px;
      height: 20px;
      background: transparent;
      border: none;
      cursor: pointer;
      padding: 0;
      margin-left: 16px;
    }
    .hamburger span {
      width: 100%;
      height: 2px;
      background: var(--muted);
      border-radius: 2px;
      transition: all 0.3s;
    }
    .hamburger.active span:nth-child(1) { transform: translateY(9px) rotate(45deg); }
    .hamburger.active span:nth-child(2) { opacity: 0; }
    .hamburger.active span:nth-child(3) { transform: translateY(-9px) rotate(-45deg); }

    .mobile-menu {
      display: none;
      position: fixed;
      top: 65px;
      left: 0;
      right: 0;
      background: var(--surface);
      border-bottom: 1px solid var(--border);
      padding: 16px 20px;
      flex-direction: column;
      gap: 4px;
      z-index: 999;
      backdrop-filter: blur(8px);
    }
    .mobile-menu .nav-item { padding: 12px 16px; border-radius: 0; border-bottom: 1px solid var(--border); }
    .mobile-menu .nav-item:last-child { border-bottom: none; }

    @media (max-width: 900px) {
      .navbar-menu { display: none; }
      .hamburger { display: flex; }
      .mobile-menu.show { display: flex; }
    }
    @media (max-width: 600px) {
      .admin-navbar { padding: 0 16px; }
      .navbar-brand .brand-text { font-size: 16px; }
      .user-badge span { display: none; }
      .logout-btn span { display: none; }
      .logout-btn i { margin-right: 0; }
    }
  </style>
</head>
<body>
<nav class="admin-navbar">
  <div class="navbar-brand">
    <div class="drop"></div>
    <div>
      <div class="brand-text">Bank<span>Blood</span></div>
      <div class="brand-sub">Admin</div>
    </div>
  </div>

  <div class="navbar-menu">
    <a href="index.php" class="nav-item <?php echo ($current_page=='index')?'active':''; ?>">
      <i class="fas fa-tachometer-alt"></i> Dashboard
    </a>
    <a href="donor_list.php" class="nav-item <?php echo ($current_page=='donor_list')?'active':''; ?>">
      <i class="fas fa-list-alt"></i> Donor List
    </a>
    <a href="query.php" class="nav-item <?php echo ($current_page=='query')?'active':''; ?>">
      <i class="fas fa-comments"></i> Queries
    </a>
    <a href="update_contact.php" class="nav-item <?php echo ($current_page=='update_contact')?'active':''; ?>">
      <i class="fas fa-address-card"></i> Contact Info
    </a>
    <a href="change_password.php" class="nav-item <?php echo ($current_page=='change_password')?'active':''; ?>">
      <i class="fas fa-lock"></i> Change Password
    </a>
  </div>

  <div style="display: flex; align-items: center;">
    <div class="navbar-right">
      <?php if(isset($_SESSION['username'])): ?>
      <div class="user-badge">
        <i class="fas fa-user-shield"></i>
        <span><?php echo htmlspecialchars($_SESSION['username']); ?></span>
      </div>
      <?php endif; ?>
      <a href="logout.php" class="logout-btn">
        <i class="fas fa-sign-out-alt"></i><span> Logout</span>
      </a>
    </div>
    <button class="hamburger" id="hamburgerBtn">
      <span></span>
      <span></span>
      <span></span>
    </button>
  </div>
</nav>

<div class="mobile-menu" id="mobileMenu">
  <a href="index.php" class="nav-item <?php echo ($current_page=='index')?'active':''; ?>">
    <i class="fas fa-tachometer-alt"></i> Dashboard
  </a>
  <a href="donor_list.php" class="nav-item <?php echo ($current_page=='donor_list')?'active':''; ?>">
    <i class="fas fa-list-alt"></i> Donor List
  </a>
  <a href="query.php" class="nav-item <?php echo ($current_page=='query')?'active':''; ?>">
    <i class="fas fa-comments"></i> User Queries
  </a>
  <a href="update_contact.php" class="nav-item <?php echo ($current_page=='update_contact')?'active':''; ?>">
    <i class="fas fa-address-card"></i> Contact Info
  </a>
  <a href="change_password.php" class="nav-item <?php echo ($current_page=='change_password')?'active':''; ?>">
    <i class="fas fa-lock"></i> Change Password
  </a>
</div>

<script>
  (function() {
    const hamburger = document.getElementById('hamburgerBtn');
    const mobileMenu = document.getElementById('mobileMenu');
    if (hamburger && mobileMenu) {
      hamburger.addEventListener('click', function() {
        this.classList.toggle('active');
        mobileMenu.classList.toggle('show');
      });
    }
  })();
</script>
</body>
</html>