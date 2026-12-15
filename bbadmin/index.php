<?php
require_once 'auth.php';
include 'conn.php';
?>
<html>
<head>
  <title>Dashboard | BankBlood Admin</title>
  <link rel="shortcut icon" type="image/jpg" href="favicon.png"/>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;600;700&family=Nunito:wght@300;400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <style>
    :root{--red:#e02020;--red-bright:#ff3333;--bg:#07070f;--surface:#0e0e1a;
      --card:#121220;--border:rgba(200,25,25,0.22);--text:#ede8e8;--muted:#8888aa;}
    *{box-sizing:border-box;margin:0;padding:0;}
    body{font-family:'Nunito',sans-serif;background:var(--bg);color:var(--text);}
    ::-webkit-scrollbar{width:5px;}::-webkit-scrollbar-track{background:var(--bg);}
    ::-webkit-scrollbar-thumb{background:rgba(200,20,20,0.35);border-radius:3px;}

    #main-content {
      padding-top: 65px;
      min-height: 100vh;
    }

    .content-area{padding:32px 28px;}
    .content-area h1{
      font-family:'Rajdhani',sans-serif;font-size:24px;font-weight:700;
      letter-spacing:2px;text-transform:uppercase;color:var(--text);
      margin-bottom:6px;
    }
    .breadcrumb-bar{
      font-family:'Rajdhani',sans-serif;font-size:12px;font-weight:600;
      letter-spacing:2px;text-transform:uppercase;color:var(--muted);margin-bottom:28px;
    }
    .breadcrumb-bar span{color:var(--red-bright);}
    hr.divider{border:none;border-top:1px solid var(--border);margin:0 0 28px 0;}

    .stat-card{
      background:var(--card);border:1px solid var(--border);
      border-radius:10px;padding:28px;
      transition:all 0.3s;position:relative;overflow:hidden;
      cursor:default;
    }
    .stat-card::before{
      content:'';position:absolute;top:0;left:0;right:0;height:3px;
    }
    .stat-card.red::before{background:linear-gradient(90deg,var(--red),var(--red-bright),transparent);}
    .stat-card.teal::before{background:linear-gradient(90deg,#00b894,#00cec9,transparent);}
    .stat-card:hover{transform:translateY(-4px);box-shadow:0 12px 36px rgba(0,0,0,0.4);}
    .stat-card .s-icon{
      position:absolute;top:20px;right:20px;
      width:44px;height:44px;border-radius:8px;
      display:flex;align-items:center;justify-content:center;
      font-size:18px;
    }
    .stat-card.red .s-icon{background:rgba(200,20,20,0.15);color:var(--red-bright);}
    .stat-card.teal .s-icon{background:rgba(0,184,148,0.15);color:#00b894;}
    .stat-card .s-label{
      font-family:'Rajdhani',sans-serif;font-size:11px;font-weight:700;
      letter-spacing:2.5px;text-transform:uppercase;color:var(--muted);margin-bottom:10px;
    }
    .stat-card .s-num{
      font-family:'Rajdhani',sans-serif;font-size:3rem;font-weight:700;
      line-height:1;color:var(--text);margin-bottom:18px;
    }
    .stat-card.red .s-num{color:var(--red-bright);}
    .stat-card.teal .s-num{color:#00b894;}
    .btn-view{
      font-family:'Rajdhani',sans-serif;font-weight:700;letter-spacing:1.5px;
      text-transform:uppercase;font-size:12px;padding:8px 18px;
      border:none;border-radius:5px;text-decoration:none;
      display:inline-flex;align-items:center;gap:6px;
      transition:all 0.2s;cursor:pointer;
    }
    .btn-view.red{background:rgba(200,20,20,0.15);color:var(--red-bright);border:1px solid rgba(200,20,20,0.3);}
    .btn-view.red:hover{background:var(--red);color:#fff;}
    .btn-view.teal{background:rgba(0,184,148,0.12);color:#00b894;border:1px solid rgba(0,184,148,0.25);}
    .btn-view.teal:hover{background:#00b894;color:#fff;}

    .info-panel{
      background:var(--card);border:1px solid var(--border);border-radius:10px;
      padding:28px;margin-top:28px;
    }
    .info-panel h5{
      font-family:'Rajdhani',sans-serif;font-size:14px;font-weight:700;
      letter-spacing:2px;text-transform:uppercase;color:var(--text);
      margin-bottom:18px;padding-bottom:12px;border-bottom:1px solid var(--border);
    }
    .quick-link{
      display:flex;align-items:center;gap:12px;padding:12px 0;
      border-bottom:1px solid rgba(255,255,255,0.04);text-decoration:none;
      transition:all 0.2s;
    }
    .quick-link:last-child{border-bottom:none;}
    .quick-link:hover{text-decoration:none;}
    .quick-link:hover .ql-text{color:#fff;}
    .quick-link .ql-icon{
      width:34px;height:34px;border-radius:6px;flex-shrink:0;
      display:flex;align-items:center;justify-content:center;font-size:13px;
      background:rgba(200,20,20,0.1);border:1px solid rgba(200,20,20,0.2);
      color:var(--red-bright);transition:all 0.2s;
    }
    .quick-link:hover .ql-icon{background:rgba(200,20,20,0.2);}
    .ql-text{
      font-family:'Rajdhani',sans-serif;font-size:13px;font-weight:700;
      letter-spacing:1px;text-transform:uppercase;color:var(--muted);
      transition:color 0.2s;
    }
    .ql-arrow{margin-left:auto;color:#44445a;font-size:11px;}
    .quick-link:hover .ql-arrow{color:var(--red-bright);}

    @media(max-width:768px){
      .content-area { padding: 20px 16px; }
      h1 { font-size: 20px; }
      .stat-card { padding: 20px; }
      .stat-card .s-num { font-size: 2.2rem; }
    }
    @media(max-width:480px){
      .stat-card .s-icon { width: 36px; height: 36px; font-size: 14px; top: 14px; right: 14px; }
    }
  </style>
</head>
<body>
<?php include 'navbar.php'; ?>

<div id="main-content">
  <div class="content-area">
    <div class="breadcrumb-bar"><span>&#9632;</span> Admin Panel</div>
    <h1>Dashboard</h1>
    <hr class="divider">

    <div class="row">
      <div class="col-md-6 mb-4">
        <div class="stat-card red">
          <div class="s-icon"><i class="fas fa-tint"></i></div>
          <div class="s-label">Total Donors</div>
          <?php
            $sql = "SELECT * FROM donor_details";
            $result = mysqli_query($conn,$sql) or die("query failed.");
            $row = mysqli_num_rows($result);
          ?>
          <div class="s-num"><?php echo $row; ?></div>
          <a class="btn-view red" href="donor_list.php">
            <i class="fas fa-arrow-right"></i> View All Donors
          </a>
        </div>
      </div>
      <div class="col-md-6 mb-4">
        <div class="stat-card teal">
          <div class="s-icon"><i class="fas fa-comments"></i></div>
          <div class="s-label">User Queries</div>
          <?php
            $sql1 = "SELECT * FROM contact_query";
            $result1 = mysqli_query($conn,$sql1) or die("query failed.");
            $row1 = mysqli_num_rows($result1);
          ?>
          <div class="s-num"><?php echo $row1; ?></div>
          <a class="btn-view teal" href="query.php">
            <i class="fas fa-arrow-right"></i> View Queries
          </a>
        </div>
      </div>
    </div>

    <div class="row">
      <div class="col-md-6">
        <div class="info-panel">
          <h5><i class="fas fa-bolt mr-2" style="color:var(--red-bright)"></i>Quick Actions</h5>
          <a href="donor_list.php" class="quick-link">
            <div class="ql-icon"><i class="fas fa-list-alt"></i></div>
            <div class="ql-text">Manage Donors</div>
            <i class="fas fa-chevron-right ql-arrow"></i>
          </a>
          <a href="query.php" class="quick-link">
            <div class="ql-icon"><i class="fas fa-comments"></i></div>
            <div class="ql-text">View Contact Queries</div>
            <i class="fas fa-chevron-right ql-arrow"></i>
          </a>
          <a href="update_contact.php" class="quick-link">
            <div class="ql-icon"><i class="fas fa-address-card"></i></div>
            <div class="ql-text">Update Contact Info</div>
            <i class="fas fa-chevron-right ql-arrow"></i>
          </a>
          <a href="change_password.php" class="quick-link">
            <div class="ql-icon"><i class="fas fa-lock"></i></div>
            <div class="ql-text">Change Password</div>
            <i class="fas fa-chevron-right ql-arrow"></i>
          </a>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>