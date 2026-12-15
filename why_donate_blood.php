<!DOCTYPE html>
<html lang="en">
<head>
  <title>Why Donate Blood | BankBlood</title>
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
    .section-line{width:50px;height:3px;background:linear-gradient(90deg,var(--red),transparent);}
    .section-line.center{margin:0 auto 30px auto;}
    .section-line.left{margin:0 0 30px 0;}

    .content-block{
      background:var(--card);border:1px solid var(--border);border-radius:10px;
      padding:36px;margin-bottom:28px;position:relative;overflow:hidden;
    }
    .content-block::before{
      content:'';position:absolute;top:0;left:0;right:0;height:3px;
      background:linear-gradient(90deg,var(--red),var(--red-bright),transparent);
    }
    .content-block h3{font-family:'Rajdhani',sans-serif;font-size:19px;font-weight:700;
      letter-spacing:1.5px;text-transform:uppercase;color:var(--text);margin-bottom:16px;
      display:flex;align-items:center;gap:10px;}
    .content-block h3 .block-icon{
      width:36px;height:36px;background:rgba(200,20,20,0.15);
      border:1px solid rgba(200,20,20,0.3);border-radius:6px;
      display:flex;align-items:center;justify-content:center;
      font-size:15px;color:var(--red-bright);flex-shrink:0;
    }
    .content-block p{color:var(--muted);line-height:1.9;font-size:14.5px;}

    .check-list{list-style:none;padding:0;margin:0;}
    .check-list li{
      color:var(--muted);font-size:14px;padding:9px 0;
      padding-left:28px;position:relative;
      border-bottom:1px solid rgba(255,255,255,0.04);
    }
    .check-list li:last-child{border-bottom:none;}
    .check-list li::before{
      content:"\f00c";font-family:"Font Awesome 5 Free";font-weight:900;
      color:var(--red-bright);position:absolute;left:0;font-size:12px;top:11px;
    }
    .check-list li strong{color:var(--text);}

    .benefit-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(230px,1fr));gap:20px;margin-bottom:40px;}
    .benefit-card{
      background:var(--card);border:1px solid var(--border);border-radius:8px;
      padding:26px;transition:all 0.3s;
    }
    .benefit-card:hover{transform:translateY(-4px);border-color:rgba(220,50,50,0.4);
      box-shadow:0 10px 28px rgba(180,10,10,0.18);}
    .benefit-card .b-num{
      font-family:'Rajdhani',sans-serif;font-size:2.4rem;font-weight:700;
      color:rgba(200,20,20,0.3);line-height:1;margin-bottom:10px;
    }
    .benefit-card h5{font-family:'Rajdhani',sans-serif;font-size:15px;font-weight:700;
      letter-spacing:1px;text-transform:uppercase;color:var(--text);margin-bottom:8px;}
    .benefit-card p{color:var(--muted);font-size:13px;line-height:1.7;margin:0;}

    .cta-strip{
      background:linear-gradient(135deg,rgba(180,10,10,0.25) 0%,rgba(120,0,0,0.15) 100%);
      border:1px solid rgba(200,20,20,0.35);border-radius:10px;
      padding:40px;text-align:center;
    }
    .cta-strip h3{font-family:'Rajdhani',sans-serif;font-size:26px;font-weight:700;
      color:var(--text);margin-bottom:12px;}
    .cta-strip p{color:var(--muted);margin-bottom:24px;}
    .btn-cta{
      font-family:'Rajdhani',sans-serif;font-weight:700;letter-spacing:2px;
      text-transform:uppercase;font-size:14px;padding:13px 36px;
      background:var(--red);color:#fff;border:none;border-radius:6px;
      text-decoration:none;display:inline-block;
      transition:all 0.3s;box-shadow:0 4px 20px rgba(200,20,20,0.4);
    }
    .btn-cta:hover{background:var(--red-bright);color:#fff;transform:translateY(-2px);
      box-shadow:0 8px 30px rgba(220,30,30,0.55);}
  </style>
</head>
<body>
  <?php $active='why'; include('head.php'); ?>

  <div class="page-hero">
    <div class="container">
      <div class="section-tag">&#9632; Make a Difference</div>
      <h1 class="page-title">Why Should We Donate Blood?</h1>
      <p style="color:var(--muted);">Understand the impact of your donation and the lives you can save.</p>
    </div>
  </div>

  <div class="container pb-5" style="min-height:70vh;">

    <!-- Benefits Grid -->
    <div class="text-center mb-4">
      <div class="section-tag">&#9632; Your Impact</div>
      <h2 class="page-title">Benefits of Donating Blood</h2>
      <div class="section-line center"></div>
    </div>
    <div class="benefit-grid mb-5">
      <div class="benefit-card">
        <div class="b-num">01</div>
        <h5>Save Lives</h5>
        <p>A single donation can save up to 3 lives. Your blood helps patients undergoing surgery, cancer treatment, and trauma care.</p>
      </div>
      <div class="benefit-card">
        <div class="b-num">02</div>
        <h5>Free Health Checkup</h5>
        <p>Before every donation you receive a free mini health screening — blood pressure, pulse, temperature, and hemoglobin levels checked.</p>
      </div>
      <div class="benefit-card">
        <div class="b-num">03</div>
        <h5>Heart Health</h5>
        <p>Regular blood donation reduces iron overload and is associated with lower risk of heart attack and stroke in healthy donors.</p>
      </div>
      <div class="benefit-card">
        <div class="b-num">04</div>
        <h5>Burns Calories</h5>
        <p>Your body burns roughly 650 calories regenerating the blood you donate — a pleasant side effect of a life-saving act.</p>
      </div>
      <div class="benefit-card">
        <div class="b-num">05</div>
        <h5>Stimulates Blood Cell Production</h5>
        <p>After donation, your body works to replenish blood supply, stimulating the production of new blood cells and keeping your system healthy.</p>
      </div>
      <div class="benefit-card">
        <div class="b-num">06</div>
        <h5>Mental Wellbeing</h5>
        <p>The knowledge that you've saved a life creates a powerful sense of fulfilment and connects you to your community in a meaningful way.</p>
      </div>
    </div>

    <!-- Who needs blood -->
    <div class="row mb-4">
      <div class="col-lg-6 mb-4">
        <div class="content-block">
          <h3><span class="block-icon"><i class="fas fa-hospital"></i></span>Who Needs Blood?</h3>
          <ul class="check-list">
            <li><strong>Cancer patients</strong> — require platelets and red blood cells during chemotherapy</li>
            <li><strong>Trauma victims</strong> — accident victims can lose several litres of blood in minutes</li>
            <li><strong>Surgery patients</strong> — open-heart surgery can require up to 6 units of blood</li>
            <li><strong>Patients with blood disorders</strong> — sickle cell disease, thalassemia, haemophilia</li>
            <li><strong>Burn victims</strong> — need plasma to replace fluid lost through burns</li>
            <li><strong>Newborn babies</strong> — premature babies may need repeated small transfusions</li>
            <li><strong>Mothers during childbirth</strong> — complications can cause severe haemorrhage</li>
          </ul>
        </div>
      </div>
      <div class="col-lg-6 mb-4">
        <div class="content-block">
          <h3><span class="block-icon"><i class="fas fa-clipboard-list"></i></span>Eligibility Requirements</h3>
          <ul class="check-list">
            <li>Age between <strong>18 and 65 years</strong></li>
            <li>Weight at least <strong>50 kg</strong></li>
            <li>Hemoglobin level <strong>above 12.5 g/dL</strong></li>
            <li>No tattoos or piercings in the <strong>last 6 months</strong></li>
            <li>No flu, cold or fever in the <strong>last 2 weeks</strong></li>
            <li>No recent major surgery or illness</li>
            <li>Not pregnant or breastfeeding</li>
            <li>Minimum <strong>56 days gap</strong> between whole blood donations</li>
          </ul>
        </div>
      </div>
    </div>

    <!-- Donation process -->
    <div class="content-block mb-5">
      <h3><span class="block-icon"><i class="fas fa-heartbeat"></i></span>The Donation Process</h3>
      <div class="row">
        <div class="col-md-6"><p>
          The entire blood donation process takes about <strong style="color:var(--text)">45–60 minutes</strong>, though the actual blood collection takes only 8–10 minutes. Before donating, you will be asked to fill out a health history questionnaire and undergo a brief physical examination.
        </p></div>
        <div class="col-md-6"><p>
          After the donation, you will be given refreshments and asked to rest for 10–15 minutes. Your body replaces the <strong style="color:var(--text)">fluid within 24 hours</strong> and the red blood cells are restored within <strong style="color:var(--text)">4–6 weeks</strong>. You can donate whole blood every 56 days (8 weeks).
        </p></div>
      </div>
    </div>

    <!-- CTA -->
    <div class="cta-strip">
      <h3>Ready to Save a Life?</h3>
      <p>Registering takes just a few minutes. Your donation could mean everything to someone in need.</p>
      <a href="donate_blood.php" class="btn-cta">
        <i class="fas fa-hand-holding-heart mr-2"></i>Register as Donor
      </a>
    </div>

  </div>

  <?php include('footer.php'); ?>
</body>
</html>
