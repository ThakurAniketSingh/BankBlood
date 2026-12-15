<!DOCTYPE html>
<html lang="en">
<head>
  <title>Need Blood | BankBlood</title>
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
    :root {
      --red:#e02020;--red-bright:#ff3333;--red-glow:rgba(220,30,30,0.18);
      --bg:#080810;--surface:#0f0f1c;--card:#131320;
      --border:rgba(200,25,25,0.28);--text:#ede8e8;--muted:#8888aa;
    }
    body{font-family:'Nunito',sans-serif;background:var(--bg);color:var(--text);}
    ::-webkit-scrollbar{width:6px;}::-webkit-scrollbar-track{background:var(--bg);}
    ::-webkit-scrollbar-thumb{background:rgba(200,20,20,0.4);border-radius:3px;}

    .page-hero{
      background:linear-gradient(135deg,rgba(180,10,10,0.2) 0%,rgba(0,0,0,0) 100%),
                 linear-gradient(180deg,var(--surface) 0%,var(--bg) 100%);
      border-bottom:1px solid var(--border);
      padding:50px 0 40px;margin-bottom:40px;
    }
    .section-tag{display:inline-block;font-family:'Rajdhani',sans-serif;font-size:12px;
      font-weight:700;letter-spacing:3px;text-transform:uppercase;color:var(--red-bright);margin-bottom:8px;}
    .page-title{font-family:'Rajdhani',sans-serif;font-size:clamp(1.8rem,4vw,2.8rem);
      font-weight:700;color:var(--text);margin-bottom:10px;}
    .page-lead{color:var(--muted);font-size:1rem;}

    /* Search form */
    .search-card{
      background:var(--card);border:1px solid var(--border);border-radius:10px;
      padding:32px;margin-bottom:40px;
      position:relative;overflow:hidden;
    }
    .search-card::before{
      content:'';position:absolute;top:0;left:0;right:0;height:3px;
      background:linear-gradient(90deg,var(--red),var(--red-bright),transparent);
    }
    .search-card h5{
      font-family:'Rajdhani',sans-serif;font-size:14px;font-weight:700;
      letter-spacing:2px;text-transform:uppercase;color:var(--red-bright);
      margin-bottom:20px;
    }
    label{color:var(--muted);font-size:13px;font-weight:600;letter-spacing:0.5px;margin-bottom:6px;display:block;}
    .form-control{
      background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.1);
      color:var(--text);border-radius:6px;padding:auto;
      font-family:'Nunito',sans-serif;font-size:14px;transition:all 0.25s;
    }
    .form-control:focus{background:rgba(255,255,255,0.06);border-color:var(--red);
      box-shadow:0 0 0 3px rgba(200,20,20,0.15);color:var(--text);outline:none;}
    .form-control option{background:#1a1a2e;color:var(--text);}
    .btn-search{
      font-family:'Rajdhani',sans-serif;font-weight:700;letter-spacing:2px;
      text-transform:uppercase;font-size:14px;padding:11px 28px;
      background:var(--red);color:#fff;border:none;border-radius:6px;
      transition:all 0.3s;box-shadow:0 4px 18px rgba(200,20,20,0.3);
      width:100%;cursor:pointer;
    }
    .btn-search:hover{background:var(--red-bright);transform:translateY(-2px);}

    /* Donor card - updated for two-column layout */
    .donor-card{
      background:var(--card);border:1px solid var(--border);
      border-radius:8px;padding:18px 20px;height:100%;
      transition:all 0.3s;position:relative;
      display:flex;flex-wrap:wrap;
    }
    .donor-card::after{
      content:'';position:absolute;top:0;left:0;width:4px;height:100%;
      background:linear-gradient(180deg,var(--red),transparent);
      border-radius:8px 0 0 8px;
    }
    .donor-card:hover{transform:translateY(-4px);
      box-shadow:0 10px 30px rgba(180,10,10,0.2);
      border-color:rgba(220,50,50,0.4);}
    .donor-info{
      flex:1;min-width:0;
    }
    .donor-info h3{
      font-family:'Rajdhani',sans-serif;font-size:20px;font-weight:700;
      color:var(--text);margin-bottom:12px;
    }
    .donor-info p{
      color:var(--muted);font-size:13.5px;line-height:1.8;margin-bottom:0;
    }
    .donor-icon{color:var(--red-bright);margin-right:6px;font-size:13px;width:16px;text-align:center;}
    .blood-badge-right{
      display:flex;flex-direction:column;justify-content:center;align-items:center;
      margin-left:15px;padding-left:10px;border-left:1px dashed var(--border);
      min-width:80px;
    }
    .blood-badge-right .badge-blood{
      background:rgba(200,20,20,0.2);border:1px solid var(--red);
      color:var(--red-bright);font-family:'Rajdhani',sans-serif;
      font-weight:700;font-size:20px;padding:6px 12px;
      border-radius:4px;letter-spacing:1px;white-space:nowrap;
      box-shadow:0 0 12px rgba(200,20,20,0.3);
    }

    /* Alert */
    .alert-no-results{
      background:rgba(200,20,20,0.08);border:1px solid rgba(200,20,20,0.25);
      border-left:4px solid var(--red);color:var(--muted);
      padding:24px;border-radius:6px;text-align:center;
    }
    .alert-no-results i{font-size:2rem;color:var(--red-bright);margin-bottom:10px;display:block;}

    /* Pagination */
    .pagination .page-link{
      background:var(--card);border:1px solid var(--border);
      color:var(--muted);font-family:'Rajdhani',sans-serif;
      font-weight:600;letter-spacing:1px;
      transition:all 0.2s;
    }
    .pagination .page-link:hover{background:rgba(200,20,20,0.15);color:var(--red-bright);border-color:var(--red);}
    .pagination .page-item.active .page-link{
      background:var(--red);border-color:var(--red);color:#fff;
      box-shadow:0 0 12px rgba(200,20,20,0.4);
    }
    .pagination .page-item.disabled .page-link{background:var(--surface);color:#44445a;}
  </style>
</head>
<body>
  <?php
    $active='need'; include('head.php');
    include 'conn.php';
    $results_per_page=12;
    $page=isset($_GET['page'])?(int)$_GET['page']:1;
    $start_from=($page-1)*$results_per_page;
    $selected_blood=isset($_GET['blood'])?mysqli_real_escape_string($conn,$_GET['blood']):'';
    $selected_city=isset($_GET['city'])?mysqli_real_escape_string($conn,$_GET['city']):'';
  ?>

  <div class="page-hero">
    <div class="container">
      <div class="section-tag">&#9632; Emergency Search</div>
      <h1 class="page-title">Find a Blood Donor</h1>
      <p class="page-lead">Search our donor database by blood group and city to find the right match.</p>
    </div>
  </div>

  <div class="container pb-5" style="min-height:70vh;">
    <div class="search-card">
      <h5><i class="fas fa-search mr-2"></i>Search Donors</h5>
      <form name="needblood" action="" method="get">
        <div class="row">
          <div class="col-md-5 mb-3">
            <label><span style="color:var(--red-bright)">*</span> Blood Group</label>
            <select name="blood" class="form-control" required>
              <option value="" selected disabled>Select Blood Group</option>
              <?php
                $sql="select * from blood"; $result=mysqli_query($conn,$sql);
                while($row=mysqli_fetch_assoc($result)){
                  $sel=($selected_blood==$row['blood_id'])?'selected':'';
                  echo "<option value='{$row['blood_id']}' $sel>{$row['blood_group']}</option>";
                }
              ?>
            </select>
          </div>
          <div class="col-md-5 mb-3">
            <label>City <span style="color:var(--muted);font-weight:400">(optional)</span></label>
            <select name="city" class="form-control">
              <option value="">All Cities</option>
              <?php
                $city_sql="SELECT * FROM city ORDER BY city_name"; $city_result=mysqli_query($conn,$city_sql);
                while($city_row=mysqli_fetch_assoc($city_result)){
                  $sel=($selected_city==$city_row['city_id'])?'selected':'';
                  echo "<option value='{$city_row['city_id']}' $sel>{$city_row['city_name']}</option>";
                }
              ?>
            </select>
          </div>
          <div class="col-md-2 mb-3 d-flex align-items-end">
            <button type="submit" name="search" class="btn-search">
              <i class="fas fa-search mr-1"></i> Search
            </button>
          </div>
        </div>
      </form>
    </div>

    <div class="row">
      <?php
      if(!empty($selected_blood)){
        $bg=$selected_blood;
        $where="donor_details.donor_blood=blood.blood_id AND donor_blood='$bg'";
        if(!empty($selected_city)) $where.=" AND donor_city='$selected_city'";

        $count_sql="SELECT COUNT(*) as total FROM donor_details JOIN blood WHERE $where";
        $count_result=mysqli_query($conn,$count_sql);
        $count_row=mysqli_fetch_assoc($count_result);
        $total_records=$count_row['total'];
        $total_pages=ceil($total_records/$results_per_page);

        $sql="SELECT donor_details.*,blood.blood_group,city.city_name
              FROM donor_details JOIN blood ON donor_details.donor_blood=blood.blood_id
              LEFT JOIN city ON donor_details.donor_city=city.city_id
              WHERE $where LIMIT $start_from,$results_per_page";
        $result=mysqli_query($conn,$sql);

        if(mysqli_num_rows($result)>0){
          while($row=mysqli_fetch_assoc($result)){ ?>
          <div class="col-lg-4 col-md-6 mb-4">
            <div class="donor-card">
              <!-- Left side: donor details -->
              <div class="donor-info">
                <h3><?php echo htmlspecialchars($row['donor_name']); ?></h3>
                <p>
                  <i class="fas fa-phone-alt donor-icon"></i><?php echo htmlspecialchars($row['donor_number']); ?><br>
                  <?php if(!empty($row['donor_mail'])): ?>
                  <i class="fas fa-envelope donor-icon"></i><?php echo htmlspecialchars($row['donor_mail']); ?><br>
                  <?php endif; ?>
                  <i class="fas fa-venus-mars donor-icon"></i><?php echo htmlspecialchars($row['donor_gender']); ?><br>
                  <i class="fas fa-birthday-cake donor-icon"></i>Age: <?php echo htmlspecialchars($row['donor_age']); ?><br>
                  <i class="fas fa-city donor-icon"></i><?php echo htmlspecialchars($row['city_name']??'N/A'); ?><br>
                  <i class="fas fa-map-marker-alt donor-icon"></i><?php echo htmlspecialchars($row['donor_address']); ?>
                </p>
              </div>
              <!-- Right side: blood group -->
              <div class="blood-badge-right">
                <span class="badge-blood"><?php echo htmlspecialchars($row['blood_group']); ?></span>
              </div>
            </div>
          </div>
          <?php }
        } else { ?>
          <div class="col-12">
            <div class="alert-no-results">
              <i class="fas fa-exclamation-circle"></i>
              No donors found for the selected criteria. Please try a different blood group or city.
            </div>
          </div>
        <?php }
      } ?>
    </div>

    <?php if(!empty($selected_blood)&&$total_records>$results_per_page): ?>
      <?php
        $query_params="blood=".urlencode($selected_blood);
        if(!empty($selected_city)) $query_params.="&city=".urlencode($selected_city);
        $max_visible=10;
        $start_page=max(1,$page-floor($max_visible/2));
        $end_page=min($total_pages,$start_page+$max_visible-1);
        if($end_page-$start_page+1<$max_visible) $start_page=max(1,$end_page-$max_visible+1);
      ?>
      <nav aria-label="Page navigation" class="mt-4">
        <ul class="pagination justify-content-center flex-wrap">
          <?php if($page>1): ?>
            <li class="page-item"><a class="page-link" href="?<?php echo $query_params; ?>&page=<?php echo $page-1; ?>">&laquo;</a></li>
          <?php else: ?><li class="page-item disabled"><span class="page-link">&laquo;</span></li><?php endif; ?>
          <?php for($i=$start_page;$i<=$end_page;$i++): ?>
            <li class="page-item <?php if($i==$page) echo 'active'; ?>">
              <a class="page-link" href="?<?php echo $query_params; ?>&page=<?php echo $i; ?>"><?php echo $i; ?></a>
            </li>
          <?php endfor; ?>
          <?php if($page<$total_pages): ?>
            <li class="page-item"><a class="page-link" href="?<?php echo $query_params; ?>&page=<?php echo $page+1; ?>">&raquo;</a></li>
          <?php else: ?><li class="page-item disabled"><span class="page-link">&raquo;</span></li><?php endif; ?>
        </ul>
      </nav>
    <?php endif; ?>
  </div>

  <?php include('footer.php'); ?>
</body>
</html>