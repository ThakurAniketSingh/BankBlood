<?php
require_once 'auth.php';
include 'conn.php';

if(isset($_POST['chngpwd'])){
    $currpwd  = mysqli_real_escape_string($conn, $_POST['currpassword']);
    $newpwd   = mysqli_real_escape_string($conn, $_POST['newpassword']);
    $confpwd  = mysqli_real_escape_string($conn, $_POST['confirmpassword']);
    $uname    = $_SESSION['username'];

    $check_sql = "SELECT * FROM admin_info WHERE admin_username='$uname' AND admin_password='$currpwd'";
    $check_res = mysqli_query($conn, $check_sql);

    if(mysqli_num_rows($check_res) > 0){
        if($newpwd === $confpwd){
            $update_sql = "UPDATE admin_info SET admin_password='$newpwd' WHERE admin_username='$uname'";
            mysqli_query($conn, $update_sql) or die("Update failed.");
            $msg = ['type'=>'success','text'=>'Password changed successfully!'];
        } else {
            $msg = ['type'=>'error','text'=>'New password and confirm password do not match.'];
        }
    } else {
        $msg = ['type'=>'error','text'=>'Current password is incorrect.'];
    }
}
?>
<html>
<head>
  <title>Change Password | BankBlood Admin</title>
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
    hr.divider{border:none;border-top:1px solid var(--border);margin:0 0 24px 0;}

    .form-card{
      background:var(--card);border:1px solid var(--border);border-radius:10px;
      padding:36px;max-width:520px;position:relative;overflow:hidden;
    }
    .form-card::before{
      content:'';position:absolute;top:0;left:0;right:0;height:3px;
      background:linear-gradient(90deg,var(--red),var(--red-bright),transparent);
    }

    .form-group{margin-bottom:20px;}
    label{
      font-family:'Rajdhani',sans-serif;font-size:12px;font-weight:700;
      letter-spacing:2px;text-transform:uppercase;color:var(--muted);
      margin-bottom:8px;display:block;
    }
    .input-wrap{position:relative;}
    .input-wrap i{
      position:absolute;left:14px;top:50%;transform:translateY(-50%);
      color:rgba(200,20,20,0.4);font-size:13px;pointer-events:none;
    }
    .form-control{
      background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.09);
      color:var(--text);border-radius:6px;padding:11px 14px 11px 40px;
      font-family:'Nunito',sans-serif;font-size:14px;width:100%;
      transition:all 0.25s;
    }
    .form-control:focus{
      background:rgba(255,255,255,0.06);border-color:var(--red);
      box-shadow:0 0 0 3px rgba(200,20,20,0.15);color:var(--text);outline:none;
    }
    .form-control::placeholder{color:#3a3a5a;}

    .btn-save{
      font-family:'Rajdhani',sans-serif;font-weight:700;letter-spacing:2px;
      text-transform:uppercase;font-size:14px;padding:12px 32px;
      background:var(--red);color:#fff;border:none;border-radius:6px;
      transition:all 0.3s;box-shadow:0 4px 18px rgba(200,20,20,0.35);
      cursor:pointer;margin-top:8px;
    }
    .btn-save:hover{background:var(--red-bright);transform:translateY(-2px);}

    .alert-msg{
      padding:12px 18px;border-radius:6px;
      font-family:'Rajdhani',sans-serif;font-weight:600;font-size:14px;
      margin-bottom:20px;
    }
    .alert-success-dark{
      background:rgba(20,120,40,0.15);border:1px solid rgba(40,160,60,0.35);
      border-left:4px solid #28a745;color:#74d08c;
    }
    .alert-error-dark{
      background:rgba(200,20,20,0.1);border:1px solid rgba(200,20,20,0.3);
      border-left:4px solid var(--red);color:#ff8888;
    }

    @media(max-width:768px){
      .content-area { padding: 20px 16px; }
      h1 { font-size: 20px; }
      .form-card { padding: 24px 20px; }
    }
  </style>
</head>
<body>
<?php include 'navbar.php'; ?>

<div id="main-content">
  <div class="content-area">
    <div class="breadcrumb-bar"><span>&#9632;</span> Admin &rsaquo; Change Password</div>
    <h1>Change Password</h1>
    <hr class="divider">

    <?php if(isset($msg)): ?>
    <div class="alert-msg <?php echo $msg['type']==='success'?'alert-success-dark':'alert-error-dark'; ?>">
      <i class="fas fa-<?php echo $msg['type']==='success'?'check-circle':'exclamation-circle'; ?> mr-2"></i>
      <?php echo $msg['text']; ?>
    </div>
    <?php endif; ?>

    <div class="form-card">
      <form method="post" name="chngpwd">
        <div class="form-group">
          <label>Current Password</label>
          <div class="input-wrap">
            <i class="fas fa-lock"></i>
            <input type="password" name="currpassword" class="form-control" placeholder="Enter current password" required>
          </div>
        </div>
        <div class="form-group">
          <label>New Password</label>
          <div class="input-wrap">
            <i class="fas fa-key"></i>
            <input type="password" name="newpassword" id="newpassword" class="form-control" placeholder="Enter new password" required>
          </div>
        </div>
        <div class="form-group">
          <label>Confirm New Password</label>
          <div class="input-wrap">
            <i class="fas fa-check-circle"></i>
            <input type="password" name="confirmpassword" class="form-control" placeholder="Confirm new password" required>
          </div>
        </div>
        <button type="submit" name="chngpwd" class="btn-save">
          <i class="fas fa-save mr-2"></i>Update Password
        </button>
      </form>
    </div>
  </div>
</div>
</body>
</html>