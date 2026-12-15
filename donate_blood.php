<!DOCTYPE html>
<html lang="en">
<head>
  <title>Become a Blood Donor | BankBlood</title>
  <link rel="shortcut icon" type="image/jpg" href="favicon.png"/>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;500;600;700&family=Nunito:wght@300;400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
  <style>
    :root {
      --red: #e02020; --red-bright: #ff3333; --red-glow: rgba(220,30,30,0.18);
      --bg: #080810; --surface: #0f0f1c; --card: #131320;
      --border: rgba(200,25,25,0.28); --text: #ede8e8; --muted: #8888aa;
    }
    body { font-family: 'Nunito', sans-serif; background: var(--bg); color: var(--text); }
    ::-webkit-scrollbar { width: 6px; } ::-webkit-scrollbar-track { background: var(--bg); }
    ::-webkit-scrollbar-thumb { background: rgba(200,20,20,0.4); border-radius: 3px; }

    .page-hero {
      background: linear-gradient(135deg, rgba(180,10,10,0.2) 0%, rgba(0,0,0,0) 100%),
                  linear-gradient(180deg, var(--surface) 0%, var(--bg) 100%);
      border-bottom: 1px solid var(--border);
      padding: 50px 0 40px;
      margin-bottom: 40px;
    }
    .section-tag {
      display: inline-block; font-family: 'Rajdhani', sans-serif; font-size: 12px;
      font-weight: 700; letter-spacing: 3px; text-transform: uppercase;
      color: var(--red-bright); margin-bottom: 8px;
    }
    .page-title {
      font-family: 'Rajdhani', sans-serif; font-size: clamp(1.8rem,4vw,2.8rem);
      font-weight: 700; color: var(--text); margin-bottom: 10px;
    }
    .page-lead { color: var(--muted); font-size: 1rem; }

    /* Form card */
    .form-card {
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: 10px;
      padding: 36px;
      margin-bottom: 24px;
    }
    .form-section-title {
      font-family: 'Rajdhani', sans-serif; font-size: 15px; font-weight: 700;
      letter-spacing: 2px; text-transform: uppercase; color: var(--red-bright);
      margin-bottom: 20px; padding-bottom: 10px;
      border-bottom: 1px solid rgba(200,20,20,0.2);
    }
    label { color: var(--muted); font-size: 13px; font-weight: 600; letter-spacing: 0.5px; margin-bottom: 6px; display: block; }
    .required-field::after { content: " *"; color: var(--red-bright); }

    .form-control {
      background: rgba(255,255,255,0.04);
      border: 1px solid rgba(255,255,255,0.1);
      color: var(--text);
      border-radius: 6px;
      padding: auto;
      font-family: 'Nunito', sans-serif;
      font-size: 14px;
      transition: all 0.25s;
    }
    .form-control:focus {
      background: rgba(255,255,255,0.06);
      border-color: var(--red);
      box-shadow: 0 0 0 3px rgba(200,20,20,0.15);
      color: var(--text);
      outline: none;
    }
    .form-control option { background: #1a1a2e; color: var(--text); }
    .form-control::placeholder { color: #4a4a6a; }

    .form-check-input { border: 1px solid rgba(200,20,20,0.5); }
    .form-check-label { color: var(--muted); font-size: 13px; }

    .btn-submit {
      font-family: 'Rajdhani', sans-serif; font-weight: 700; letter-spacing: 2px;
      text-transform: uppercase; font-size: 15px;
      padding: 13px 40px;
      background: var(--red);
      color: #fff; border: none; border-radius: 6px;
      transition: all 0.3s;
      box-shadow: 0 4px 20px rgba(200,20,20,0.35);
      cursor: pointer;
    }
    .btn-submit:hover {
      background: var(--red-bright);
      transform: translateY(-2px);
      box-shadow: 0 8px 30px rgba(220,30,30,0.5);
    }

    /* Sidebar cards */
    .side-card {
      background: var(--card);
      border: 1px solid var(--border);
      border-left: 3px solid var(--red);
      border-radius: 8px;
      padding: 24px;
      margin-bottom: 20px;
    }
    .side-card h5 {
      font-family: 'Rajdhani', sans-serif; font-size: 16px; font-weight: 700;
      letter-spacing: 1px; text-transform: uppercase; color: var(--text);
      margin-bottom: 16px;
    }
    .check-list { list-style: none; padding: 0; }
    .check-list li {
      color: var(--muted); font-size: 13px; padding: 7px 0;
      padding-left: 24px; position: relative;
      border-bottom: 1px solid rgba(255,255,255,0.04);
    }
    .check-list li::before {
      content: "\f00c"; font-family: "Font Awesome 5 Free"; font-weight: 900;
      color: var(--red-bright); position: absolute; left: 0; font-size: 11px;
      top: 9px;
    }

    /* Success alert */
    .alert-success-dark {
      background: rgba(20,120,40,0.15);
      border: 1px solid rgba(40,160,60,0.35);
      border-left: 4px solid #28a745;
      color: #74d08c;
      padding: 16px 20px;
      border-radius: 6px;
      font-family: 'Rajdhani', sans-serif;
      font-weight: 600;
      letter-spacing: 0.5px;
      margin-bottom: 24px;
    }
  </style>
</head>
<body>
  <?php
    $active = 'donate';
    include('head.php');
    if(isset($_POST["submit"])) {
      include 'conn.php';
      $name    = mysqli_real_escape_string($conn, $_POST['fullname']);
      $mobile  = mysqli_real_escape_string($conn, $_POST['mobileno']);
      $email   = mysqli_real_escape_string($conn, $_POST['emailid']);
      $age     = mysqli_real_escape_string($conn, $_POST['age']);
      $gender  = mysqli_real_escape_string($conn, $_POST['gender']);
      $blood   = mysqli_real_escape_string($conn, $_POST['blood']);
      $address = mysqli_real_escape_string($conn, $_POST['address']);
      $city    = mysqli_real_escape_string($conn, $_POST['city']);
      $sql = "INSERT INTO donor_details (donor_name, donor_number, donor_mail, donor_age, donor_gender, donor_blood, donor_address, donor_city) VALUES('$name', '$mobile', '$email', '$age', '$gender', '$blood', '$address', '$city')";
      $result = mysqli_query($conn, $sql) or die("query unsuccessful.");
      $success = true;
    }
  ?>

  <div class="page-hero">
    <div class="container">
      <div class="section-tag">&#9632; Join Our Community</div>
      <h1 class="page-title">Become a Blood Donor</h1>
      <p class="page-lead">Join our community of lifesavers. Your donation can save up to 3 lives.</p>
    </div>
  </div>

  <div class="container pb-5" style="min-height:70vh;">
    <?php if(isset($success) && $success): ?>
    <div class="alert-success-dark">
      <i class="fas fa-check-circle mr-2"></i> Thank you! Your data has been registered as a blood donor.
    </div>
    <?php endif; ?>

    <div class="row">
      <div class="col-lg-8">
        <div class="form-card">
          <form name="donor" action="" method="post">

            <div class="form-section-title"><i class="fas fa-user mr-2"></i>Personal Information</div>
            <div class="row">
              <div class="col-md-6 mb-4">
                <label class="required-field">Full Name</label>
                <input type="text" name="fullname" class="form-control" placeholder="Enter full name" required>
              </div>
              <div class="col-md-6 mb-4">
                <label class="required-field">Mobile Number</label>
                <input type="text" name="mobileno" class="form-control" placeholder="Enter mobile number" required>
              </div>
                <div class="col-md-6 mb-4">
                <label class="required-field">Email ID</label>
                <input type="email" name="emailid" class="form-control" placeholder="Enter email address" required>
              </div>
              <div class="col-md-6 mb-4">
                <label class="required-field">Age</label>
                <input type="text" name="age" class="form-control" placeholder="Enter your age" required>
              </div>
            </div>

            <div class="form-section-title mt-2"><i class="fas fa-tint mr-2"></i>Donation Details</div>
            <div class="row">
              <div class="col-md-6 mb-4">
                <label class="required-field">Gender</label>
                <select name="gender" class="form-control" required>
                  <option value="">Select Gender</option>
                  <option value="Male">Male</option>
                  <option value="Female">Female</option>
                  <option value="Other">Other</option>
                </select>
              </div>
              <div class="col-md-6 mb-4">
                <label class="required-field">Blood Group</label>
                <select name="blood" class="form-control" required>
                  <option value="" selected disabled>Select Blood Group</option>
                  <?php
                    include 'conn.php';
                    $sql = "select * from blood";
                    $result = mysqli_query($conn, $sql) or die("query unsuccessful.");
                    while($row = mysqli_fetch_assoc($result)) { ?>
                  <option value="<?php echo $row['blood_id'] ?>"><?php echo $row['blood_group'] ?></option>
                  <?php } ?>
                </select>
              </div>
            </div>

            <div class="form-section-title mt-2"><i class="fas fa-map-marker-alt mr-2"></i>Address Information</div>
            <div class="row">
              <div class="col-md-6 mb-4">
                <label class="required-field">City</label>
                <select name="city" class="form-control" required>
                  <option value="" selected disabled>Select City</option>
                  <?php
                    $city_sql = "SELECT * FROM city ORDER BY city_name";
                    $city_result = mysqli_query($conn, $city_sql);
                    while($city_row = mysqli_fetch_assoc($city_result)) {
                      echo "<option value='{$city_row['city_id']}'>{$city_row['city_name']}</option>";
                    }
                  ?>
                </select>
              </div>
              <div class="col-md-6 mb-4">
                <label class="required-field">Full Address</label>
                <textarea class="form-control" name="address" rows="3" placeholder="Enter your address" required></textarea>
              </div>
            </div>

            <div class="form-group form-check mb-4">
              <input type="checkbox" class="form-check-input" id="termsCheck" required>
              <label class="form-check-label" for="termsCheck">I agree to the terms and conditions of blood donation</label>
            </div>

            <div class="text-center">
              <button type="submit" name="submit" class="btn-submit">
                <i class="fas fa-hand-holding-heart mr-2"></i>Register as Donor
              </button>
            </div>
          </form>
        </div>
      </div>

      <div class="col-lg-4">
        <div class="side-card">
          <h5><i class="fas fa-heartbeat mr-2" style="color:var(--red-bright)"></i>Why Donate Blood?</h5>
          <ul class="check-list">
            <li>Save up to 3 lives with each donation</li>
            <li>Help patients in critical need</li>
            <li>Free health checkup with each donation</li>
            <li>Reduce risk of heart disease</li>
            <li>Burn calories (about 650 per donation)</li>
            <li>Get notified when your blood helps someone</li>
          </ul>
        </div>
        <div class="side-card">
          <h5><i class="fas fa-clipboard-check mr-2" style="color:var(--red-bright)"></i>Requirements</h5>
          <ul class="check-list">
            <li>Age 18–65 years</li>
            <li>Weight at least 50kg</li>
            <li>Good health at time of donation</li>
            <li>No tattoos/piercings in last 6 months</li>
            <li>No flu symptoms in last 2 weeks</li>
          </ul>
        </div>
      </div>
    </div>
  </div>

  <?php include('footer.php'); ?>
</body>
</html>
