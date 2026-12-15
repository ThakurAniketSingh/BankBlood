<?php
require_once 'auth.php';
include 'conn.php';
?>
<html>
<head>
  <title>Donor List | BankBlood Admin</title>
  <link rel="shortcut icon" type="image/jpg" href="favicon.png"/>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;600;700&family=Nunito:wght@300;400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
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

    .search-bar{
      background:var(--card);border:1px solid var(--border);border-radius:8px;
      padding:18px 22px;margin-bottom:24px;
      display:flex;align-items:center;gap:12px;flex-wrap:wrap;
    }
    .search-input{
      background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.09);
      color:var(--text);border-radius:6px;padding:9px 14px;
      font-family:'Nunito',sans-serif;font-size:13px;
      flex:1;min-width:200px;transition:all 0.25s;
    }
    .search-input:focus{border-color:var(--red);box-shadow:0 0 0 2px rgba(200,20,20,0.15);outline:none;}
    .search-input::placeholder{color:#3a3a5a;}
    .btn-action{
      font-family:'Rajdhani',sans-serif;font-weight:700;letter-spacing:1.5px;
      text-transform:uppercase;font-size:12px;padding:9px 18px;
      border:none;border-radius:5px;cursor:pointer;text-decoration:none;
      display:inline-flex;align-items:center;gap:6px;transition:all 0.2s;
    }
    .btn-action.primary{background:var(--red);color:#fff;box-shadow:0 3px 12px rgba(200,20,20,0.3);}
    .btn-action.primary:hover{background:var(--red-bright);}
    .btn-action.ghost{background:rgba(255,255,255,0.06);color:var(--muted);border:1px solid rgba(255,255,255,0.09);}
    .btn-action.ghost:hover{color:#fff;border-color:rgba(255,255,255,0.2);}

    .table-card{background:var(--card);border:1px solid var(--border);border-radius:10px;overflow:hidden;}
    .table-card table{width:100%;border-collapse:collapse;}
    .table-card thead tr{background:rgba(200,20,20,0.1);border-bottom:1px solid var(--border);}
    .table-card thead th{
      font-family:'Rajdhani',sans-serif;font-size:11px;font-weight:700;
      letter-spacing:2px;text-transform:uppercase;color:var(--muted);
      padding:14px 16px;text-align:left;white-space:nowrap;
    }
    .table-card tbody tr{border-bottom:1px solid rgba(255,255,255,0.04);transition:background 0.15s;}
    .table-card tbody tr:last-child{border-bottom:none;}
    .table-card tbody tr:hover{background:rgba(255,255,255,0.03);}
    .table-card td{padding:13px 16px;font-size:13.5px;color:var(--muted);vertical-align:middle;}
    .td-name{color:var(--text);font-weight:600;}
    .badge-blood{
      background:rgba(200,20,20,0.15);border:1px solid rgba(200,20,20,0.3);
      color:var(--red-bright);font-family:'Rajdhani',sans-serif;
      font-weight:700;font-size:12px;padding:2px 9px;border-radius:3px;
    }
    .td-sno{color:#555570;font-family:'Rajdhani',sans-serif;font-weight:600;font-size:13px;}
    .btn-delete{
      font-family:'Rajdhani',sans-serif;font-weight:700;letter-spacing:1px;
      text-transform:uppercase;font-size:11px;padding:5px 12px;
      background:rgba(200,20,20,0.1);border:1px solid rgba(200,20,20,0.25);
      color:var(--red-bright);border-radius:4px;text-decoration:none;
      transition:all 0.2s;cursor:pointer;
    }
    .btn-delete:hover{background:var(--red);color:#fff;border-color:var(--red);}

    .pagination-wrap{padding:16px 22px;border-top:1px solid var(--border);
      display:flex;align-items:center;justify-content:center;gap:6px;flex-wrap:wrap;}
    .page-btn{
      font-family:'Rajdhani',sans-serif;font-weight:700;letter-spacing:1px;
      font-size:13px;padding:6px 13px;
      background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.08);
      color:var(--muted);border-radius:4px;text-decoration:none;transition:all 0.2s;
    }
    .page-btn:hover{color:#fff;border-color:rgba(255,255,255,0.18);}
    .page-btn.active{background:var(--red);border-color:var(--red);color:#fff;}
    .page-btn.disabled{color:#33334a;pointer-events:none;}

    .empty-state{padding:60px;text-align:center;color:var(--muted);}
    .empty-state i{font-size:2.5rem;color:#22223a;margin-bottom:14px;display:block;}

    @media(max-width:768px){
      .content-area { padding: 20px 16px; }
      h1 { font-size: 20px; }
      .table-card td, .table-card th { padding: 10px 8px; font-size: 12px; }
      .search-bar { padding: 14px 16px; }
    }
    @media(max-width:480px){
      .table-card td, .table-card th { padding: 8px 6px; font-size: 11px; }
      .btn-delete { padding: 3px 8px; font-size: 10px; }
      .pagination-wrap .page-btn { padding: 4px 8px; font-size: 11px; }
    }
  </style>
</head>
<body>
<?php include 'navbar.php'; ?>

<div id="main-content">
  <div class="content-area">
    <div class="breadcrumb-bar"><span>&#9632;</span> Admin &rsaquo; Donors</div>
    <h1>Donor List</h1>
    <hr class="divider">

    <div class="search-bar">
      <form method="get" action="donor_list.php" style="display:flex;align-items:center;gap:10px;flex:1;flex-wrap:wrap;">
        <input type="text" name="search" class="search-input"
          placeholder="Search by name, mobile or email"
          value="<?php echo isset($_GET['search'])?htmlspecialchars($_GET['search']):''; ?>">
        <button type="submit" class="btn-action primary"><i class="fas fa-search"></i> Search</button>
        <?php if(isset($_GET['search'])&&!empty($_GET['search'])): ?>
        <a href="donor_list.php" class="btn-action ghost"><i class="fas fa-times"></i> Clear</a>
        <?php endif; ?>
      </form>
    </div>

    <?php
      $search = isset($_GET['search'])?trim($_GET['search']):'';
      $search_condition='';
      if(!empty($search)){
        $search=mysqli_real_escape_string($conn,$search);
        $search_condition=" AND (donor_details.donor_name LIKE '%$search%' OR donor_details.donor_mail LIKE '%$search%' OR donor_details.donor_number LIKE '%$search%')";
      }
      $limit=10;
      $page=isset($_GET['page'])?(int)$_GET['page']:1;
      $offset=($page-1)*$limit;
      $count=$offset+1;

      $sql="SELECT donor_details.*,blood.blood_group,city.city_name
            FROM donor_details
            JOIN blood ON donor_details.donor_blood=blood.blood_id
            LEFT JOIN city ON donor_details.donor_city=city.city_id
            WHERE 1=1 $search_condition LIMIT {$offset},{$limit}";
      $result=mysqli_query($conn,$sql);

      $total_sql="SELECT COUNT(*) as total FROM donor_details JOIN blood ON donor_details.donor_blood=blood.blood_id WHERE 1=1 $search_condition";
      $total_result=mysqli_query($conn,$total_sql);
      $total_row=mysqli_fetch_assoc($total_result);
      $total_records=$total_row['total'];
      $total_pages=ceil($total_records/$limit);
    ?>

    <div class="table-card">
      <div class="table-responsive">
        <table>
          <thead>
            <tr>
              <th>#</th>
              <th>Name</th>
              <th>Mobile</th>
              <th>Email</th>
              <th>Age</th>
              <th>Gender</th>
              <th>Blood</th>
              <th>City</th>
              <th>Address</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php if(mysqli_num_rows($result)>0): ?>
            <?php while($row=mysqli_fetch_assoc($result)): ?>
            <tr>
              <td class="td-sno"><?php echo $count++; ?></td>
              <td class="td-name"><?php echo htmlspecialchars($row['donor_name']); ?></td>
              <td><?php echo htmlspecialchars($row['donor_number']); ?></td>
              <td><?php echo htmlspecialchars($row['donor_mail']); ?></td>
              <td><?php echo htmlspecialchars($row['donor_age']); ?></td>
              <td><?php echo htmlspecialchars($row['donor_gender']); ?></td>
              <td><span class="badge-blood"><?php echo htmlspecialchars($row['blood_group']); ?></span></td>
              <td><?php echo htmlspecialchars($row['city_name']??'N/A'); ?></td>
              <td><?php echo htmlspecialchars($row['donor_address']); ?></td>
              <td>
                <a class="btn-delete" href="delete.php?id=<?php echo $row['donor_id']; ?>"
                   onclick="return confirm('Delete this donor?')">
                  <i class="fas fa-trash-alt mr-1"></i>Delete
                </a>
              </td>
            </tr>
            <?php endwhile; ?>
            <?php else: ?>
            <tr><td colspan="10">
              <div class="empty-state">
                <i class="fas fa-database"></i>
                No donors found<?php echo !empty($search)?' for "'.htmlspecialchars($search).'"':''; ?>.
              </div>
            </td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

      <?php if($total_pages>1): ?>
      <div class="pagination-wrap">
        <?php
          $qp=''; if(!empty($search)) $qp='search='.urlencode($search).'&';
        ?>
        <?php if($page>1): ?>
        <a href="?<?php echo $qp; ?>page=<?php echo $page-1; ?>" class="page-btn">&laquo;</a>
        <?php else: ?><span class="page-btn disabled">&laquo;</span><?php endif; ?>
        <?php for($i=max(1,$page-4);$i<=min($total_pages,$page+5);$i++): ?>
        <a href="?<?php echo $qp; ?>page=<?php echo $i; ?>" class="page-btn <?php echo $i==$page?'active':''; ?>"><?php echo $i; ?></a>
        <?php endfor; ?>
        <?php if($page<$total_pages): ?>
        <a href="?<?php echo $qp; ?>page=<?php echo $page+1; ?>" class="page-btn">&raquo;</a>
        <?php else: ?><span class="page-btn disabled">&raquo;</span><?php endif; ?>
      </div>
      <?php endif; ?>
    </div>
  </div>
</div>
</body>
</html>