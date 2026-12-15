<!DOCTYPE html>
<html lang="en">
<head>
  <title>Contact Us | BankBlood</title>
  <link rel="shortcut icon" type="image/jpg" href="favicon.png"/>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;500;600;700&family=Nunito:wght@300;400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
  <style>
    :root{--red:#e02020;--red-bright:#ff3333;--bg:#080810;--surface:#0f0f1c;
      --card:#131320;--border:rgba(200,25,25,0.28);--text:#ede8e8;--muted:#8888aa;}
    body{font-family:'Nunito',sans-serif;background:var(--bg);color:var(--text);}
    ::-webkit-scrollbar{width:6px;}::-webkit-scrollbar-track{background:var(--bg);}
    ::-webkit-scrollbar-thumb{background:rgba(200,20,20,0.4);border-radius:3px;}

    .page-hero{
      background:linear-gradient(135deg,rgba(180,10,10,0.2) 0%,rgba(0,0,0,0) 100%),
                 linear-gradient(180deg,var(--surface) 0%,var(--bg) 100%);
      border-bottom:1px solid var(--border);padding:50px 0 40px;margin-bottom:50px;
    }
    .section-tag{display:inline-block;font-family:'Rajdhani',sans-serif;font-size:12px;
      font-weight:700;letter-spacing:3px;text-transform:uppercase;color:var(--red-bright);margin-bottom:8px;}
    .page-title{font-family:'Rajdhani',sans-serif;font-size:clamp(1.8rem,4vw,2.8rem);
      font-weight:700;color:var(--text);margin-bottom:10px;}

    .form-card{
      background:var(--card);border:1px solid var(--border);border-radius:10px;
      padding:36px;position:relative;overflow:hidden;
    }
    .form-card::before{
      content:'';position:absolute;top:0;left:0;right:0;height:3px;
      background:linear-gradient(90deg,var(--red),var(--red-bright),transparent);
    }
    .form-card h4{font-family:'Rajdhani',sans-serif;font-size:17px;font-weight:700;
      letter-spacing:1.5px;text-transform:uppercase;color:var(--text);
      margin-bottom:24px;padding-bottom:14px;border-bottom:1px solid rgba(200,20,20,0.2);}

    label{color:var(--muted);font-size:13px;font-weight:600;letter-spacing:0.5px;margin-bottom:6px;display:block;}
    .required-field::after{content:" *";color:var(--red-bright);}
    .form-control{
      background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.1);
      color:var(--text);border-radius:6px;padding:10px 14px;
      font-family:'Nunito',sans-serif;font-size:14px;transition:all 0.25s;
    }
    .form-control:focus{background:rgba(255,255,255,0.06);border-color:var(--red);
      box-shadow:0 0 0 3px rgba(200,20,20,0.15);color:var(--text);outline:none;}
    .form-control::placeholder{color:#4a4a6a;}

    .btn-submit{
      font-family:'Rajdhani',sans-serif;font-weight:700;letter-spacing:2px;
      text-transform:uppercase;font-size:15px;padding:13px 40px;
      background:var(--red);color:#fff;border:none;border-radius:6px;
      transition:all 0.3s;box-shadow:0 4px 20px rgba(200,20,20,0.35);cursor:pointer;
    }
    .btn-submit:hover{background:var(--red-bright);transform:translateY(-2px);}

    .info-card{
      background:var(--card);border:1px solid var(--border);border-left:3px solid var(--red);
      border-radius:8px;padding:28px;height:100%;
    }
    .info-card h4{font-family:'Rajdhani',sans-serif;font-size:16px;font-weight:700;
      letter-spacing:1.5px;text-transform:uppercase;color:var(--text);margin-bottom:20px;}
    .info-item{display:flex;align-items:flex-start;gap:14px;padding:12px 0;
      border-bottom:1px solid rgba(255,255,255,0.05);}
    .info-item:last-child{border-bottom:none;}
    .info-item .i-icon{
      width:38px;height:38px;flex-shrink:0;
      background:rgba(200,20,20,0.12);border:1px solid rgba(200,20,20,0.25);
      border-radius:6px;display:flex;align-items:center;justify-content:center;
      font-size:15px;color:var(--red-bright);margin-top:2px;
    }
    .info-item .i-content span{font-size:11px;font-weight:700;letter-spacing:1.5px;
      text-transform:uppercase;color:var(--muted);display:block;margin-bottom:3px;}
    .info-item .i-content p{color:var(--text);font-size:14px;margin:0;line-height:1.5;}

    .alert-success-dark{
      background:rgba(20,120,40,0.15);border:1px solid rgba(40,160,60,0.35);
      border-left:4px solid #28a745;color:#74d08c;
      padding:16px 20px;border-radius:6px;
      font-family:'Rajdhani',sans-serif;font-weight:600;letter-spacing:0.5px;margin-bottom:24px;
    }
  </style>
</head>
<body>
  <?php
    $active='contact'; include('head.php');
    if(isset($_POST['send'])){
      include 'conn.php';
      $name    = mysqli_real_escape_string($conn, $_POST['name']);
      $number  = mysqli_real_escape_string($conn, $_POST['number']);
      $email   = mysqli_real_escape_string($conn, $_POST['email']);
      $message = mysqli_real_escape_string($conn, $_POST['message']);
      $sql = "INSERT INTO contact_query (query_name, query_mail, query_number, query_message)
              VALUES('{$name}', '{$email}', '{$number}', '{$message}')";
      $result = mysqli_query($conn, $sql) or die("query unsuccessful.");
      $success = true;
    }
  ?>

  <div class="page-hero">
    <div class="container">
      <div class="section-tag">&#9632; Get In Touch</div>
      <h1 class="page-title">Contact Us</h1>
      <p style="color:var(--muted);">Have a question or need help? We're here for you.</p>
    </div>
  </div>

  <div class="container pb-5" style="min-height:70vh;">

    <?php if(isset($success) && $success): ?>
    <div class="alert-success-dark">
      <i class="fas fa-check-circle mr-2"></i> Thank you! Your query has been sent. We will contact you shortly.
    </div>
    <?php endif; ?>

    <div class="row">
      <div class="col-lg-7 mb-4">
        <div class="form-card">
          <h4><i class="fas fa-paper-plane mr-2" style="color:var(--red-bright)"></i>Send a Message</h4>
          <form method="post" name="contactform">
            <div class="row">
              <div class="col-md-6 mb-4">
                <label class="required-field">Full Name</label>
                <input type="text" name="name" class="form-control" placeholder="Enter your name" required>
              </div>
              <div class="col-md-6 mb-4">
                <label class="required-field">Phone Number</label>
                <input type="text" name="number" class="form-control" placeholder="Enter phone number" required>
              </div>
            </div>
            <div class="mb-4">
  <label class="required-field">Email Address</label>
  <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
</div>
            <div class="mb-4">
              <label class="required-field">Message</label>
              <textarea name="message" class="form-control" rows="5" placeholder="Write your message here..." required></textarea>
            </div>
            <button type="submit" name="send" class="btn-submit">
              <i class="fas fa-paper-plane mr-2"></i>Send Message
            </button>
          </form>
        </div>
      </div>

      <div class="col-lg-5 mb-4">
        <div class="info-card">
          <h4><i class="fas fa-map-marked-alt mr-2" style="color:var(--red-bright)"></i>Contact Information</h4>
          <?php
            include 'conn.php';
            $sql = "SELECT * FROM contact_info WHERE contact_id='1'";
            $result = mysqli_query($conn, $sql);
            if($row = mysqli_fetch_assoc($result)){
          ?>
          <div class="info-item">
            <div class="i-icon"><i class="fas fa-map-marker-alt"></i></div>
            <div class="i-content">
              <span>Address</span>
              <p><?php echo htmlspecialchars($row['contact_address']); ?></p>
            </div>
          </div>
          <div class="info-item">
            <div class="i-icon"><i class="fas fa-phone-alt"></i></div>
            <div class="i-content">
              <span>Phone</span>
              <p><?php echo htmlspecialchars($row['contact_phone']); ?></p>
            </div>
          </div>
          <div class="info-item">
            <div class="i-icon"><i class="fas fa-envelope"></i></div>
            <div class="i-content">
              <span>Email</span>
              <p><?php echo htmlspecialchars($row['contact_mail']); ?></p>
            </div>
          </div>
          <?php } ?>
          <div class="info-item">
            <div class="i-icon"><i class="fas fa-clock"></i></div>
            <div class="i-content">
              <span>Working Hours</span>
              <p>Monday – Saturday: 9:00 AM – 6:00 PM</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <?php include('footer.php'); ?>
</body>
</html>
