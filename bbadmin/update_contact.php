<?php
require_once 'auth.php';
include 'conn.php';

if(isset($_POST['update'])){
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $number  = mysqli_real_escape_string($conn, $_POST['contactno']);
    $email   = mysqli_real_escape_string($conn, $_POST['email']);
    $sql = "UPDATE contact_info SET contact_address='{$address}', contact_mail='{$email}', contact_phone='{$number}' WHERE contact_id='1'";
    mysqli_query($conn, $sql) or die("query unsuccessful.");
    $updated = true;
}

$fetch = mysqli_query($conn, "SELECT * FROM contact_info WHERE contact_id='1'");
$cinfo = mysqli_fetch_assoc($fetch);
?>
<html>
<head>
  <title>Update Contact Info | BankBlood Admin</title>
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
      padding:36px;max-width:600px;position:relative;overflow:hidden;
    }
    .form-card::before{
      content:'';position:absolute;top:0;left:0;right:0;height:3px;
      background:linear-gradient(90deg,var(--red),var(--red-bright),transparent);
    }

    .form-group{margin-bottom:22px;}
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
    .input-wrap-textarea i{
      position:absolute;left:14px;top:14px;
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
    textarea.form-control{padding:11px 14px 11px 40px;resize:vertical;min-height:90px;}

    .btn-save{
      font-family:'Rajdhani',sans-serif;font-weight:700;letter-spacing:2px;
      text-transform:uppercase;font-size:14px;padding:12px 32px;
      background:var(--red);color:#fff;border:none;border-radius:6px;
      transition:all 0.3s;box-shadow:0 4px 18px rgba(200,20,20,0.35);
      cursor:pointer;margin-top:8px;
    }
    .btn-save:hover{background:var(--red-bright);transform:translateY(-2px);}

    .alert-success-dark{
      background:rgba(20,120,40,0.15);border:1px solid rgba(40,160,60,0.35);
      border-left:4px solid #28a745;color:#74d08c;
      padding:12px 18px;border-radius:6px;
      font-family:'Rajdhani',sans-serif;font-weight:600;font-size:14px;
      margin-bottom:20px;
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
    <div class="breadcrumb-bar"><span>&#9632;</span> Admin &rsaquo; Contact Info</div>
    <h1>Update Contact Info</h1>
    <hr class="divider">

    <?php if(isset($updated)&&$updated): ?>
    <div class="alert-success-dark"><i class="fas fa-check-circle mr-2"></i>Contact details updated successfully.</div>
    <?php endif; ?>

    <div class="form-card">
      <form method="post" name="change_contact">
        <div class="form-group">
          <label>Address</label>
          <div class="input-wrap input-wrap-textarea">
            <i class="fas fa-map-marker-alt"></i>
            <textarea name="address" class="form-control" rows="3" placeholder="Enter address" required><?php echo htmlspecialchars($cinfo['contact_address']??''); ?></textarea>
          </div>
        </div>
        <div class="form-group">
          <label>Phone Number</label>
          <div class="input-wrap">
            <i class="fas fa-phone-alt"></i>
            <input type="text" name="contactno" class="form-control"
              value="<?php echo htmlspecialchars($cinfo['contact_phone']??''); ?>"
              placeholder="Enter phone number" required>
          </div>
        </div>
        <div class="form-group">
          <label>Email Address</label>
          <div class="input-wrap">
            <i class="fas fa-envelope"></i>
            <input type="email" name="email" class="form-control"
              value="<?php echo htmlspecialchars($cinfo['contact_mail']??''); ?>"
              placeholder="Enter email address" required>
          </div>
        </div>
        <button type="submit" name="update" class="btn-save">
          <i class="fas fa-save mr-2"></i>Save Changes
        </button>
      </form>
    </div>
  </div>
</div>
</body>
</html>