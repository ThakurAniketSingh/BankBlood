<?php
session_start();
include 'conn.php';

$timeout_message = '';
if (isset($_GET['timeout']) && $_GET['timeout'] == 1) {
    $timeout_message = '<div class="alert-error"><i class="fas fa-clock mr-2"></i>Your session expired. Please login again.</div>';
}

if (isset($_POST["login"])) {
    $username = mysqli_real_escape_string($conn, $_POST["username"]);
    $password = mysqli_real_escape_string($conn, $_POST["password"]);
    $sql = "SELECT * FROM admin_info WHERE admin_username='$username' AND admin_password='$password'";
    $result = mysqli_query($conn, $sql) or die("Query failed.");
    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $_SESSION['loggedin'] = true;
        $_SESSION['username'] = $username;
        $_SESSION['last_activity'] = time();
        header("Location: index.php");
        exit();
    } else {
        $error_message = '<div class="alert-error"><i class="fas fa-exclamation-circle mr-2"></i>Invalid username or password.</div>';
    }
}
?>
<html>
<head>
  <title>Admin Login | BankBlood</title>
  <link rel="shortcut icon" type="image/jpg" href="favicon.png"/>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;600;700&family=Nunito:wght@300;400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <style>

/* 通用响应式增强 */
@media(max-width:768px){
  .content-area { padding: 20px 16px !important; }
  h1 { font-size: 20px !important; }
  .breadcrumb-bar { font-size: 11px !important; margin-bottom: 16px !important; }
  .stat-card { padding: 20px !important; }
  .stat-card .s-num { font-size: 2.2rem !important; }
  .btn-view { padding: 6px 14px !important; font-size: 11px !important; }
  .form-card { padding: 24px 20px !important; }
  .table-card td, .table-card th { padding: 10px 12px !important; font-size: 12px !important; }
  .search-bar { padding: 14px 16px !important; }
  .search-input { min-width: 140px !important; }
}

@media(max-width:480px){
  .stat-card .s-icon { width: 36px; height: 36px; font-size: 14px; top: 14px; right: 14px; }
  .table-card td, .table-card th { padding: 8px 6px !important; font-size: 11px !important; }
  .btn-delete, .btn-mark { padding: 3px 8px !important; font-size: 10px !important; }
  .pagination-wrap .page-btn { padding: 4px 8px; font-size: 11px; }
  .alert-msg, .alert-success-dark, .alert-info-dark { padding: 10px 14px; font-size: 12px; }
}

    :root{--red:#e02020;--red-bright:#ff3333;--bg:#07070f;--surface:#0e0e1a;
      --card:#121220;--border:rgba(200,25,25,0.28);--text:#ede8e8;--muted:#8888aa;}
    *{margin:0;padding:0;box-sizing:border-box;}
    body{
      font-family:'Nunito',sans-serif;background:var(--bg);color:var(--text);
      min-height:100vh;display:flex;align-items:center;justify-content:center;
      position:relative;overflow:hidden;
    }
    body::before{
      content:'';position:absolute;inset:0;
      background:radial-gradient(ellipse at 20% 50%, rgba(180,10,10,0.12) 0%, transparent 60%),
                 radial-gradient(ellipse at 80% 20%, rgba(100,0,0,0.08) 0%, transparent 50%);
      pointer-events:none;
    }
    .login-wrap{width:100%;max-width:460px;padding:20px;position:relative;z-index:1;}
    .login-logo{text-align:center;margin-bottom:36px;}
    .login-logo .drop{
      width:56px;height:56px;
      background:linear-gradient(135deg,var(--red),var(--red-bright));
      clip-path:polygon(50% 0%,85% 35%,100% 65%,85% 90%,50% 100%,15% 90%,0% 65%,15% 35%);
      margin:0 auto 14px;
      animation:pulse-drop 2.5s ease-in-out infinite;
    }
    @keyframes pulse-drop{0%,100%{transform:scale(1);}50%{transform:scale(1.08);filter:brightness(1.2);}}
    .login-logo h1{
      font-family:'Rajdhani',sans-serif;font-size:28px;font-weight:700;
      letter-spacing:3px;text-transform:uppercase;color:#fff;
    }
    .login-logo h1 span{color:var(--red-bright);}
    .login-logo p{color:var(--muted);font-size:13px;letter-spacing:2px;text-transform:uppercase;
      font-family:'Rajdhani',sans-serif;font-weight:600;margin-top:4px;}
    .login-card{
      background:var(--card);
      border:1px solid var(--border);
      border-radius:12px;padding:38px 36px;
      box-shadow:0 20px 60px rgba(0,0,0,0.6),0 0 0 1px rgba(200,20,20,0.05);
      position:relative;overflow:hidden;
    }
    .login-card::before{
      content:'';position:absolute;top:0;left:0;right:0;height:3px;
      background:linear-gradient(90deg,var(--red),var(--red-bright),transparent);
    }
    .form-group{margin-bottom:22px;}
    .form-group label{
      font-family:'Rajdhani',sans-serif;font-size:12px;font-weight:700;
      letter-spacing:2px;text-transform:uppercase;color:var(--muted);
      margin-bottom:8px;display:block;
    }
    .input-wrap{position:relative;}
    .input-wrap i{
      position:absolute;left:14px;top:50%;transform:translateY(-50%);
      color:rgba(200,20,20,0.5);font-size:14px;pointer-events:none;
    }
    .form-control{
      background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.09);
      color:var(--text);border-radius:7px;padding:12px 14px 12px 42px;
      font-family:'Nunito',sans-serif;font-size:14px;width:100%;
      transition:all 0.25s;
    }
    .form-control:focus{
      background:rgba(255,255,255,0.06);border-color:var(--red);
      box-shadow:0 0 0 3px rgba(200,20,20,0.15);color:var(--text);outline:none;
    }
    .form-control::placeholder{color:#3a3a5a;}
    .btn-login{
      font-family:'Rajdhani',sans-serif;font-weight:700;letter-spacing:2.5px;
      text-transform:uppercase;font-size:15px;padding:13px;width:100%;
      background:linear-gradient(135deg,var(--red),#b81010);
      color:#fff;border:none;border-radius:7px;
      transition:all 0.3s;
      box-shadow:0 6px 24px rgba(200,20,20,0.4);cursor:pointer;
      margin-top:8px;
    }
    .btn-login:hover{background:linear-gradient(135deg,var(--red-bright),var(--red));
      transform:translateY(-2px);box-shadow:0 10px 32px rgba(220,30,30,0.55);}
    .alert-error{
      background:rgba(200,20,20,0.1);border:1px solid rgba(200,20,20,0.3);
      border-left:4px solid var(--red);color:#ff8888;
      padding:12px 16px;border-radius:6px;
      font-family:'Rajdhani',sans-serif;font-size:14px;font-weight:600;
      margin-top:20px;
    }
  </style>
</head>
<body>
  <div class="login-wrap">
    <div class="login-logo">
      <div class="drop"></div>
      <h1>Bank<span>Blood</span></h1>
      <p>Admin Portal</p>
    </div>
    <div class="login-card">
      <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post">
        <div class="form-group">
          <label>Username</label>
          <div class="input-wrap">
            <i class="fas fa-user"></i>
            <input type="text" name="username" class="form-control" placeholder="Enter admin username" required>
          </div>
        </div>
        <div class="form-group">
          <label>Password</label>
          <div class="input-wrap">
            <i class="fas fa-lock"></i>
            <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
          </div>
        </div>
        <button type="submit" name="login" class="btn-login">
          <i class="fas fa-sign-in-alt mr-2"></i>Login to Dashboard
        </button>
      </form>

      <?php
      if (isset($error_message)) echo $error_message;
      if (!empty($timeout_message)) echo $timeout_message;
      ?>
    </div>
  </div>
</body>
</html>