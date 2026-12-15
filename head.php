<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;500;600;700&family=Nunito:wght@300;400;600;700&display=swap" rel="stylesheet">
<style>
    :root {
        --red:        #e02020;
        --red-bright: #ff3333;
        --red-dim:    #8b1010;
        --red-glow:   rgba(220,30,30,0.18);
        --bg:         #080810;
        --surface:    #0f0f1c;
        --card:       #131320;
        --border:     rgba(200,25,25,0.28);
        --text:       #ede8e8;
        --muted:      #8888aa;
        --white:      #ffffff;
    }

    * { margin:0; padding:0; box-sizing:border-box; }

    body {
        font-family: 'Nunito', sans-serif;
        background-color: var(--bg);
        color: var(--text);
        padding-top: 70px;
    }

    /* ── HEADER ── */
    .header {
        position: fixed;
        top: 0; left: 0; width: 100%;
        height: 70px;
        background: rgba(8,8,16,0.96);
        backdrop-filter: blur(12px);
        border-bottom: 1px solid var(--border);
        display: flex;
        justify-content: space-between;
        align-items: center;
        z-index: 1000;
        box-shadow: 0 2px 30px rgba(0,0,0,0.6);
    }

    .header-logo {
        padding: 0 24px;
        font-family: 'Rajdhani', sans-serif;
        font-size: 22px;
        font-weight: 700;
        letter-spacing: 2px;
        color: var(--white);
        text-transform: uppercase;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .header-logo .drop {
        width: 28px; height: 28px;
        background: linear-gradient(135deg, var(--red), var(--red-bright));
        clip-path: polygon(50% 0%, 85% 35%, 100% 65%, 85% 90%, 50% 100%, 15% 90%, 0% 65%, 15% 35%);
        animation: pulse-drop 2.5s ease-in-out infinite;
    }
    @keyframes pulse-drop {
        0%,100% { transform: scale(1); box-shadow: 0 0 0 0 var(--red-glow); }
        50% { transform: scale(1.1); filter: brightness(1.3); }
    }
    .header-logo span { color: var(--red-bright); }

    .header-right { display: flex; align-items: center; }

    .header a {
        color: var(--muted);
        text-decoration: none;
        padding: 0 16px;
        height: 70px;
        display: flex;
        align-items: center;
        gap: 6px;
        font-family: 'Rajdhani', sans-serif;
        font-size: 14px;
        font-weight: 600;
        letter-spacing: 1.2px;
        text-transform: uppercase;
        position: relative;
        transition: color 0.25s;
    }
    .header a::after {
        content: '';
        position: absolute;
        bottom: 0; left: 50%;
        transform: translateX(-50%);
        width: 0; height: 2px;
        background: var(--red-bright);
        transition: width 0.3s ease;
    }
    .header a:hover { color: var(--white); }
    .header a:hover::after { width: 70%; }

    .header a.act {
        color: var(--white);
        background: rgba(220,30,30,0.12);
    }
    .header a.act::after { width: 70%; }

    /* Mobile */
    .menu-btn {
        display: none;
        background: none;
        border: 1.5px solid var(--border);
        color: var(--text);
        font-size: 20px;
        padding: 6px 12px;
        margin-right: 16px;
        border-radius: 6px;
        cursor: pointer;
        transition: all 0.2s;
    }
    .menu-btn:hover { border-color: var(--red); color: var(--red-bright); }

    .side-menu {
        height: 100vh; width: 0;
        position: fixed;
        z-index: 2000; top: 0; right: 0;
        background: var(--surface);
        border-left: 1px solid var(--border);
        overflow-x: hidden;
        transition: 0.4s cubic-bezier(.4,0,.2,1);
        padding-top: 70px;
        box-shadow: -10px 0 40px rgba(0,0,0,0.7);
    }
    .side-menu a {
        height: auto; padding: 16px 24px;
        display: block;
        border-bottom: 1px solid rgba(255,255,255,0.05);
        font-size: 15px; letter-spacing: 1.5px;
        color: var(--text);
    }
    .side-menu a::after { display: none; }
    .side-menu .close-btn {
        position: absolute; top: 12px; right: 20px;
        font-size: 28px; padding: 8px;
        border: none; color: var(--muted);
    }
    .side-menu a.act { background: rgba(220,30,30,0.15); color: var(--red-bright); }

    @media screen and (max-width: 1100px) {
        .header-right { display: none; }
        .menu-btn { display: block; }
    }
    @media screen and (min-width: 1101px) {
        .side-menu { display: none !important; }
    }
</style>
</head>
<body>
  <div class="header">
    <div class="header-logo">
      <div class="drop"></div>
      Bank<span>Blood</span>
    </div>
    <div class="header-right">
      <a href="index.php"            class="<?php echo ($active=='index')   ? 'act' : ''; ?>"><i class="fas fa-home"></i> Home</a>
      <a href="about_us.php"         class="<?php echo ($active=='about')   ? 'act' : ''; ?>"><i class="fas fa-info-circle"></i> About</a>
      <a href="why_donate_blood.php" class="<?php echo ($active=='why')     ? 'act' : ''; ?>"><i class="fas fa-question-circle"></i> Why Donate</a>
      <a href="donate_blood.php"     class="<?php echo ($active=='donate')  ? 'act' : ''; ?>"><i class="fas fa-hand-holding-heart"></i> Become Donor</a>
      <a href="need_blood.php"       class="<?php echo ($active=='need')    ? 'act' : ''; ?>"><i class="fas fa-tint"></i> Need Blood</a>
      <a href="contact_us.php"       class="<?php echo ($active=='contact') ? 'act' : ''; ?>"><i class="fas fa-envelope"></i> Contact</a>
    </div>
    <button class="menu-btn" onclick="toggleMenu()">&#9776;</button>
  </div>

  <div id="sideMenu" class="side-menu">
    <a href="javascript:void(0)" class="close-btn" onclick="toggleMenu()">&times;</a>
    <a href="index.php"            class="<?php echo ($active=='index')   ? 'act' : ''; ?>"><i class="fas fa-home"></i> &nbsp;Home</a>
    <a href="about_us.php"         class="<?php echo ($active=='about')   ? 'act' : ''; ?>"><i class="fas fa-info-circle"></i> &nbsp;About</a>
    <a href="why_donate_blood.php" class="<?php echo ($active=='why')     ? 'act' : ''; ?>"><i class="fas fa-question-circle"></i> &nbsp;Why Donate</a>
    <a href="donate_blood.php"     class="<?php echo ($active=='donate')  ? 'act' : ''; ?>"><i class="fas fa-hand-holding-heart"></i> &nbsp;Become Donor</a>
    <a href="need_blood.php"       class="<?php echo ($active=='need')    ? 'act' : ''; ?>"><i class="fas fa-tint"></i> &nbsp;Need Blood</a>
    <a href="contact_us.php"       class="<?php echo ($active=='contact') ? 'act' : ''; ?>"><i class="fas fa-envelope"></i> &nbsp;Contact</a>
  </div>

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css">
  <script>
    function toggleMenu() {
      var m = document.getElementById("sideMenu");
      m.style.width = (m.style.width === "270px") ? "0" : "270px";
    }
    document.addEventListener('click', function(e) {
      var m = document.getElementById("sideMenu");
      if (!e.target.closest('.menu-btn') && !e.target.closest('.side-menu') && m.style.width === "270px")
        m.style.width = "0";
    });
    document.querySelectorAll('.side-menu a').forEach(l => {
      if (!l.classList.contains('close-btn'))
        l.addEventListener('click', () => { document.getElementById("sideMenu").style.width = "0"; });
    });
  </script>
</body>
</html>
