<!DOCTYPE html>
<html lang="en">
<head>
  <title>About Us | BankBlood</title>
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
    :root{--red:#e02020;--red-bright:#ff3333;--red-glow:rgba(220,30,30,0.18);
      --bg:#080810;--surface:#0f0f1c;--card:#131320;--border:rgba(200,25,25,0.28);
      --text:#ede8e8;--muted:#8888aa;}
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
    .section-line{width:50px;height:3px;background:linear-gradient(90deg,var(--red),transparent);margin:0 0 30px 0;}
    .section-line.center{margin:0 auto 30px auto;}

    .about-img{width:100%;border-radius:8px;border:1px solid var(--border);
      filter:brightness(0.75) saturate(0.8);}

    .content-card{
      background:var(--card);border:1px solid var(--border);border-radius:10px;
      padding:36px;margin-bottom:24px;position:relative;overflow:hidden;
    }
    .content-card::before{
      content:'';position:absolute;top:0;left:0;right:0;height:3px;
      background:linear-gradient(90deg,var(--red),var(--red-bright),transparent);
    }
    .content-card h3{font-family:'Rajdhani',sans-serif;font-size:20px;font-weight:700;
      letter-spacing:1px;text-transform:uppercase;color:var(--text);margin-bottom:16px;}
    .content-card p{color:var(--muted);line-height:1.9;font-size:15px;}

    .mission-vision-row{display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:40px;}
    @media(max-width:768px){.mission-vision-row{grid-template-columns:1fr;}}
    .mv-card{
      background:var(--card);border:1px solid var(--border);border-radius:10px;
      padding:32px;transition:all 0.3s;
    }
    .mv-card:hover{transform:translateY(-4px);box-shadow:0 12px 35px rgba(180,10,10,0.15);
      border-color:rgba(220,50,50,0.4);}
    .mv-card .mv-icon{
      width:52px;height:52px;background:rgba(200,20,20,0.15);
      border:1px solid rgba(200,20,20,0.3);border-radius:8px;
      display:flex;align-items:center;justify-content:center;
      font-size:22px;color:var(--red-bright);margin-bottom:20px;
    }
    .mv-card h4{font-family:'Rajdhani',sans-serif;font-size:18px;font-weight:700;
      letter-spacing:1px;text-transform:uppercase;color:var(--text);margin-bottom:14px;}
    .mv-card p{color:var(--muted);line-height:1.9;font-size:14px;}

    .feature-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:20px;margin-bottom:40px;}
    .feature-box{
      background:var(--card);border:1px solid var(--border);border-radius:8px;
      padding:28px 24px;text-align:center;transition:all 0.3s;
    }
    .feature-box:hover{transform:translateY(-4px);border-color:rgba(220,50,50,0.4);
      box-shadow:0 10px 28px rgba(180,10,10,0.18);}
    .feature-box .f-icon{font-size:28px;color:var(--red-bright);margin-bottom:14px;display:block;}
    .feature-box h5{font-family:'Rajdhani',sans-serif;font-size:15px;font-weight:700;
      letter-spacing:1px;text-transform:uppercase;color:var(--text);margin-bottom:8px;}
    .feature-box p{color:var(--muted);font-size:13px;line-height:1.7;margin:0;}

    .stats-bar{
      background:linear-gradient(135deg,rgba(180,10,10,0.2),rgba(120,0,0,0.1));
      border:1px solid rgba(200,20,20,0.3);border-radius:10px;
      padding:36px;display:flex;justify-content:space-around;flex-wrap:wrap;gap:20px;
      margin-bottom:40px;
    }
    .stat-item{text-align:center;}
    .stat-num{font-family:'Rajdhani',sans-serif;font-size:2.6rem;font-weight:700;
      color:var(--red-bright);line-height:1;}
    .stat-label{font-family:'Rajdhani',sans-serif;font-size:12px;font-weight:600;
      letter-spacing:2px;text-transform:uppercase;color:var(--muted);margin-top:6px;}
  </style>
</head>
<body>
  <?php $active='about'; include('head.php'); ?>

  <div class="page-hero">
    <div class="container">
      <div class="section-tag">&#9632; Our Story</div>
      <h1 class="page-title">About BankBlood</h1>
      <p style="color:var(--muted);">Connecting donors with those in need — one drop at a time.</p>
    </div>
  </div>

  <div class="container pb-5" style="min-height:70vh;">

    <!-- Intro -->
    <div class="row align-items-center mb-5">
      <div class="col-lg-6 mb-4 mb-lg-0">
        <div class="section-tag">&#9632; Who We Are</div>
        <h2 class="page-title">Bridging the Gap Between<br>Donors &amp; Recipients</h2>
        <div class="section-line"></div>
        <p style="color:var(--muted);line-height:1.9;font-size:15px;">
          BankBlood is a Blood Donor Management System designed to connect willing blood donors with patients in critical need.
          We believe that every person should have access to safe blood when they need it most.
          Our platform makes it easy to register as a donor, search for donors by blood group and location,
          and help save lives in your community.
        </p>
        <p style="color:var(--muted);line-height:1.9;font-size:15px;margin-top:14px;">
          Blood cannot be manufactured — it can only come from generous human donors. We are here to
          make that connection faster, easier, and more reliable than ever before.
        </p>
      </div>
      <div class="col-lg-6">
        <img class="about-img" src="image/blood-banner.jpg" alt="About BankBlood">
      </div>
    </div>

    <!-- Stats -->
    <div class="stats-bar">
      <div class="stat-item">
        <div class="stat-num">8</div>
        <div class="stat-label">Blood Types Covered</div>
      </div>
      <div class="stat-item">
        <div class="stat-num">3</div>
        <div class="stat-label">Lives Per Donation</div>
      </div>
      <div class="stat-item">
        <div class="stat-num">2s</div>
        <div class="stat-label">Frequency of Need</div>
      </div>
      <div class="stat-item">
        <div class="stat-num">24/7</div>
        <div class="stat-label">Always Available</div>
      </div>
    </div>

    <!-- Mission & Vision -->
    <div class="text-center mb-4">
      <div class="section-tag">&#9632; Our Purpose</div>
      <h2 class="page-title">Mission &amp; Vision</h2>
      <div class="section-line center"></div>
    </div>
    <div class="mission-vision-row">
      <div class="mv-card">
        <div class="mv-icon"><i class="fas fa-bullseye"></i></div>
        <h4>Our Mission</h4>
        <p>To create a seamless bridge between blood donors and patients in need, ensuring that no life is lost due to unavailability of blood. We are committed to making blood donation accessible, organized, and efficient for everyone across India.</p>
      </div>
      <div class="mv-card">
        <div class="mv-icon"><i class="fas fa-eye"></i></div>
        <h4>Our Vision</h4>
        <p>A world where every patient receives the blood they need, exactly when they need it. We envision a society where blood donation is a widespread act of humanity, and our platform serves as the trusted infrastructure that makes it happen.</p>
      </div>
    </div>

    <!-- Features -->
    <div class="text-center mb-4">
      <div class="section-tag">&#9632; What We Offer</div>
      <h2 class="page-title">Platform Features</h2>
      <div class="section-line center"></div>
    </div>
    <div class="feature-grid">
      <div class="feature-box">
        <span class="f-icon"><i class="fas fa-user-plus"></i></span>
        <h5>Easy Registration</h5>
        <p>Register as a blood donor in minutes with our simple, guided form.</p>
      </div>
      <div class="feature-box">
        <span class="f-icon"><i class="fas fa-search-location"></i></span>
        <h5>Smart Search</h5>
        <p>Find donors by blood group and city to quickly locate the right match.</p>
      </div>
      <div class="feature-box">
        <span class="f-icon"><i class="fas fa-shield-alt"></i></span>
        <h5>Verified Data</h5>
        <p>Admin-managed donor database ensuring accuracy and reliability.</p>
      </div>
      <div class="feature-box">
        <span class="f-icon"><i class="fas fa-mobile-alt"></i></span>
        <h5>Mobile Friendly</h5>
        <p>Fully responsive design works seamlessly on all devices.</p>
      </div>
    </div>

    <!-- Blood info -->
    <div class="content-card">
      <div class="row align-items-center">
        <div class="col-lg-6 mb-4 mb-lg-0">
          <h3><i class="fas fa-tint mr-2" style="color:var(--red-bright)"></i>Blood Donation Facts</h3>
          <p>A single unit of donated blood can be separated into its various components — red cells, plasma, and platelets — potentially helping up to three different patients. One in every three people will need blood at some point in their lives, yet less than 3% of age-eligible donors donate blood each year.</p>
          <p style="margin-top:14px;">The need is constant. Blood and platelets cannot be stockpiled for long periods. That's why a steady supply of donors is critical to maintaining safe blood levels in hospitals and blood banks.</p>
        </div>
        <div class="col-lg-6">
          <img src="image/blood-uses.png" alt="Blood Uses" style="width:100%;border-radius:8px;border:1px solid var(--border);filter:brightness(0.8);">
        </div>
      </div>
    </div>

  </div>

  <?php include('footer.php'); ?>
</body>
</html>
