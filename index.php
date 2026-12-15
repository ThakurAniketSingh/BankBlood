<!DOCTYPE html>
<html lang="en">
<head>
  <title>BankBlood | Blood Donor Management System</title>
  <link rel="shortcut icon" type="image/jpg" href="favicon.png"/>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="BankBlood – Connecting blood donors with those in need">
  <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;500;600;700&family=Nunito:wght@300;400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
  <style>
    :root {
      --red:        #e02020;
      --red-bright: #ff3333;
      --red-glow:   rgba(220,30,30,0.18);
      --bg:         #080810;
      --surface:    #0f0f1c;
      --card:       #131320;
      --border:     rgba(200,25,25,0.28);
      --text:       #ede8e8;
      --muted:      #8888aa;
    }

    body {
      font-family: 'Nunito', sans-serif;
      background-color: var(--bg);
      color: var(--text);
    }

    /* ── HERO CAROUSEL ── */
    .carousel-item img {
      height: 520px;
      object-fit: cover;
      filter: brightness(0.35) saturate(0.7);
    }
    .carousel-overlay {
      position: absolute;
      inset: 0;
      background: linear-gradient(135deg, rgba(180,0,0,0.35) 0%, rgba(0,0,0,0.1) 100%);
    }
    .carousel-caption {
      bottom: 22%;
      left: 0; right: 0;
      text-align: left;
      padding: 0 8%;
      background: none;
    }
    .carousel-caption .hero-tag {
      display: inline-block;
      font-family: 'Rajdhani', sans-serif;
      font-size: 13px;
      font-weight: 700;
      letter-spacing: 3px;
      text-transform: uppercase;
      color: var(--red-bright);
      border: 1px solid var(--red-bright);
      padding: 4px 14px;
      border-radius: 2px;
      margin-bottom: 16px;
    }
    .carousel-caption h2 {
      font-family: 'Rajdhani', sans-serif;
      font-size: clamp(2rem, 5vw, 3.8rem);
      font-weight: 700;
      line-height: 1.1;
      color: #fff;
      text-shadow: 0 2px 20px rgba(0,0,0,0.8);
      margin-bottom: 16px;
    }
    .carousel-caption p {
      font-size: 1.1rem;
      color: rgba(255,255,255,0.75);
      margin-bottom: 28px;
    }
    .btn-hero {
      font-family: 'Rajdhani', sans-serif;
      font-weight: 700;
      letter-spacing: 2px;
      text-transform: uppercase;
      font-size: 14px;
      padding: 12px 32px;
      background: var(--red);
      color: #fff;
      border: none;
      border-radius: 3px;
      text-decoration: none;
      display: inline-block;
      transition: all 0.3s;
      box-shadow: 0 4px 20px rgba(200,20,20,0.4);
    }
    .btn-hero:hover {
      background: var(--red-bright);
      color: #fff;
      transform: translateY(-2px);
      box-shadow: 0 8px 30px rgba(220,30,30,0.55);
    }
    .carousel-indicators li {
      background-color: rgba(255,255,255,0.4);
      width: 30px; height: 3px; border-radius: 2px;
    }
    .carousel-indicators .active { background-color: var(--red-bright); }
    .carousel-control-prev-icon,
    .carousel-control-next-icon { filter: invert(0) !important; }

    /* ── SECTIONS ── */
    .section-tag {
      display: inline-block;
      font-family: 'Rajdhani', sans-serif;
      font-size: 12px;
      font-weight: 700;
      letter-spacing: 3px;
      text-transform: uppercase;
      color: var(--red-bright);
      margin-bottom: 10px;
    }
    .section-title {
      font-family: 'Rajdhani', sans-serif;
      font-size: clamp(1.6rem, 3vw, 2.4rem);
      font-weight: 700;
      color: var(--text);
      margin-bottom: 10px;
    }
    .section-line {
      width: 50px; height: 3px;
      background: linear-gradient(90deg, var(--red), transparent);
      margin: 0 auto 40px auto;
    }
    .section-line.left { margin: 0 0 30px 0; }

    /* ── INFO CARDS ── */
    .info-card {
      background: var(--card);
      border: 1px solid var(--border);
      border-top: 3px solid var(--red);
      border-radius: 8px;
      padding: 28px;
      height: 100%;
      transition: all 0.3s;
      position: relative;
      overflow: hidden;
    }
    .info-card::before {
      content: '';
      position: absolute;
      top: 0; left: 0; right: 0; bottom: 0;
      background: radial-gradient(circle at top right, rgba(200,20,20,0.06), transparent 60%);
      pointer-events: none;
    }
    .info-card:hover {
      transform: translateY(-4px);
      border-color: rgba(220,50,50,0.5);
      box-shadow: 0 12px 35px rgba(180,10,10,0.2);
    }
    .info-card .card-icon {
      width: 46px; height: 46px;
      background: rgba(200,20,20,0.15);
      border: 1px solid rgba(200,20,20,0.3);
      border-radius: 6px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 18px;
      color: var(--red-bright);
      margin-bottom: 18px;
    }
    .info-card h5 {
      font-family: 'Rajdhani', sans-serif;
      font-size: 17px;
      font-weight: 700;
      letter-spacing: 1px;
      color: var(--text);
      margin-bottom: 14px;
      text-transform: uppercase;
    }
    .info-card p, .info-card ul {
      color: var(--muted);
      font-size: 14px;
      line-height: 1.8;
    }
    .info-card ul { padding-left: 18px; }
    .info-card ul li { margin-bottom: 4px; }

    /* ── DONOR CARDS (NEW TWO-COLUMN LAYOUT) ── */
    .donor-card {
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: 8px;
      padding: 18px 20px;
      height: 100%;
      transition: all 0.3s;
      position: relative;
      display: flex;
      flex-wrap: wrap;
    }
    .donor-card::after {
      content: '';
      position: absolute;
      top: 0; left: 0;
      width: 4px; height: 100%;
      background: linear-gradient(180deg, var(--red), transparent);
      border-radius: 8px 0 0 8px;
    }
    .donor-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 10px 30px rgba(180,10,10,0.2);
      border-color: rgba(220,50,50,0.4);
    }
    .donor-info {
      flex: 1;
      min-width: 0;
    }
    .donor-info h3 {
      font-family: 'Rajdhani', sans-serif;
      font-size: 20px;
      font-weight: 700;
      color: var(--text);
      margin-bottom: 12px;
    }
    .donor-info p {
      color: var(--muted);
      font-size: 13.5px;
      line-height: 1.8;
      margin-bottom: 0;
    }
    .donor-icon {
      color: var(--red-bright);
      margin-right: 6px;
      font-size: 13px;
      width: 16px;
      text-align: center;
    }
    .blood-badge-right {
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      margin-left: 15px;
      padding-left: 10px;
      border-left: 1px dashed var(--border);
      min-width: 80px;
    }
    .blood-badge-right .badge-blood {
      background: rgba(200,20,20,0.2);
      border: 1px solid var(--red);
      color: var(--red-bright);
      font-family: 'Rajdhani', sans-serif;
      font-weight: 700;
      font-size: 20px;
      padding: 6px 12px;
      border-radius: 4px;
      letter-spacing: 1px;
      white-space: nowrap;
      box-shadow: 0 0 12px rgba(200,20,20,0.3);
    }

    /* ── BLOOD GROUPS ── */
    .blood-info-row {
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 10px;
      padding: 40px;
      margin-bottom: 30px;
    }
    .blood-info-row img {
      border-radius: 8px;
      border: 1px solid var(--border);
      filter: brightness(0.85) saturate(0.9);
    }
    .blood-info-row p { color: var(--muted); line-height: 1.9; }

    /* ── CTA STRIP ── */
    .cta-strip {
      background: linear-gradient(135deg, rgba(180,10,10,0.25) 0%, rgba(120,0,0,0.15) 100%);
      border: 1px solid rgba(200,20,20,0.35);
      border-radius: 10px;
      padding: 40px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 24px;
      flex-wrap: wrap;
    }
    .cta-strip h4 {
      font-family: 'Rajdhani', sans-serif;
      font-size: 22px;
      font-weight: 700;
      color: var(--text);
      margin-bottom: 6px;
    }
    .cta-strip p { color: var(--muted); margin: 0; font-size: 14px; }

    /* scrollbar */
    ::-webkit-scrollbar { width: 6px; }
    ::-webkit-scrollbar-track { background: var(--bg); }
    ::-webkit-scrollbar-thumb { background: rgba(200,20,20,0.4); border-radius: 3px; }
  </style>
</head>
<body>
  <?php $active="index"; include('head.php'); ?>

  <!-- Hero Carousel -->
  <div class="container-fluid px-0">
    <div id="demo" class="carousel slide" data-ride="carousel" data-interval="5000">
      <ul class="carousel-indicators">
        <li data-target="#demo" data-slide-to="0" class="active"></li>
        <li data-target="#demo" data-slide-to="1"></li>
      </ul>
      <div class="carousel-inner">
        <div class="carousel-item active">
          <img src="image/home-1.jpg" alt="Blood Donation" width="100%">
          <div class="carousel-overlay"></div>
          <div class="carousel-caption d-none d-md-block">
            <div class="hero-tag">&#9632; Life Saving Mission</div>
            <h2>Donate Blood,<br>Save Lives</h2>
            <p>Your single donation can save up to 3 lives</p>
            <a href="donate_blood.php" class="btn-hero"><i class="fas fa-hand-holding-heart mr-2"></i>Become a Donor</a>
          </div>
        </div>
        <div class="carousel-item">
          <img src="image/home-2.jpg" alt="Blood Facts" width="100%">
          <div class="carousel-overlay"></div>
          <div class="carousel-caption d-none d-md-block">
            <div class="hero-tag">&#9632; Critical Need</div>
            <h2>Every 2 Seconds,<br>Someone Needs Blood</h2>
            <p>Be the reason someone gets another chance at life</p>
            <a href="need_blood.php" class="btn-hero"><i class="fas fa-tint mr-2"></i>Find a Donor</a>
          </div>
        </div>
      </div>
      <a class="carousel-control-prev" href="#demo" data-slide="prev">
        <span class="carousel-control-prev-icon"></span>
      </a>
      <a class="carousel-control-next" href="#demo" data-slide="next">
        <span class="carousel-control-next-icon"></span>
      </a>
    </div>
  </div>

  <div class="container py-5">

    <!-- Info Cards -->
    <div class="text-center mb-5">
      <div class="section-tag">&#9632; Critical Information</div>
      <h2 class="section-title">Why Blood Donation Matters</h2>
      <div class="section-line"></div>
    </div>

    <div class="row mb-5">
      <div class="col-md-4 mb-4">
        <div class="info-card">
          <div class="card-icon"><i class="fas fa-tint"></i></div>
          <h5>The Need For Blood</h5>
          <p>Blood is needed for patients undergoing surgery, cancer treatment, trauma victims, and those with blood disorders. Every 2 seconds someone needs blood, but only about 3% of eligible people donate. Blood cannot be manufactured — it can only come from generous donors.</p>
        </div>
      </div>
      <div class="col-md-4 mb-4">
        <div class="info-card">
          <div class="card-icon"><i class="fas fa-lightbulb"></i></div>
          <h5>Blood Donation Tips</h5>
          <ul>
            <li>Eat iron-rich foods before donating</li>
            <li>Drink plenty of water before and after</li>
            <li>Avoid alcohol 24 hours before donating</li>
            <li>Get a good night's sleep beforehand</li>
            <li>Avoid heavy lifting after donating</li>
          </ul>
        </div>
      </div>
      <div class="col-md-4 mb-4">
        <div class="info-card">
          <div class="card-icon"><i class="fas fa-hands-helping"></i></div>
          <h5>Who You Could Help</h5>
          <ul>
            <li>Cancer patients</li>
            <li>Trauma victims</li>
            <li>Surgery patients</li>
            <li>Patients with blood disorders</li>
            <li>Burn victims</li>
            <li>Newborn babies and mothers</li>
          </ul>
        </div>
      </div>
    </div>

    <!-- Donor Profiles -->
    <div class="mb-4">
      <div class="section-tag">&#9632; Our Community</div>
      <h2 class="section-title" style="text-align:left;">Donor Profiles</h2>
      <div class="section-line left"></div>
    </div>

    <div class="row mb-5">
      <?php
        include 'conn.php';
        $sql = "select * from donor_details join blood where donor_details.donor_blood=blood.blood_id order by rand() limit 6";
        $result = mysqli_query($conn, $sql);
        if(mysqli_num_rows($result) > 0) {
          while($row = mysqli_fetch_assoc($result)) {
      ?>
      <div class="col-lg-4 col-md-6 mb-4">
        <div class="donor-card">
          <!-- Left side: donor details -->
          <div class="donor-info">
            <h3><?php echo htmlspecialchars($row['donor_name']); ?></h3>
            <p>
              <i class="fas fa-venus-mars donor-icon"></i><?php echo htmlspecialchars($row['donor_gender']); ?><br>
              <i class="fas fa-birthday-cake donor-icon"></i>Age: <?php echo htmlspecialchars($row['donor_age']); ?><br>
              <i class="fas fa-globe-asia donor-icon"></i>India
            </p>
          </div>
          <!-- Right side: blood group -->
          <div class="blood-badge-right">
            <span class="badge-blood"><?php echo htmlspecialchars($row['blood_group']); ?></span>
          </div>
        </div>
      </div>
      <?php }} ?>
    </div>

    <!-- Blood Groups Section -->
    <div class="blood-info-row">
      <div class="row align-items-center">
        <div class="col-lg-6 mb-4 mb-lg-0">
          <div class="section-tag">&#9632; Science</div>
          <h2 class="section-title" style="text-align:left;">Blood Groups</h2>
          <div class="section-line left"></div>
          <p>There are 8 main blood groups: A+, A-, B+, B-, O+, O-, AB+ and AB-. The blood group you belong to depends on the antigens and antibodies present in your blood. The most common blood group is O+ (38% of population) while the rarest is AB- (1% of population).</p>
        </div>
        <div class="col-lg-6">
          <img class="img-fluid" src="image/blood-donation.jpeg" alt="Blood Groups" style="width:100%">
        </div>
      </div>
    </div>

    <!-- CTA -->
    <div class="cta-strip mt-4">
      <div>
        <h4>Universal Donors &amp; Recipients</h4>
        <p>People with type O- blood are universal donors. AB+ are universal recipients. Always best to match exact blood type when possible.</p>
      </div>
      <a class="btn-hero" href="donate_blood.php" style="white-space:nowrap">
        <i class="fas fa-hand-holding-heart mr-2"></i> Become a Donor
      </a>
    </div>

  </div>

  <?php include('footer.php'); ?>
</body>
</html>