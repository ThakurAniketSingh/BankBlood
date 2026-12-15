<?php
require_once 'auth.php';
include 'conn.php';

// Handle Mark as Read
if(isset($_GET['id']) && isset($_GET['action']) && $_GET['action']=='read'){
    $que_id = mysqli_real_escape_string($conn, $_GET['id']);
    $sql1 = "UPDATE contact_query SET query_status='1' WHERE query_id={$que_id}";
    $result_update = mysqli_query($conn, $sql1);
    if($result_update) $marked = true;
}

// Handle Delete
if(isset($_GET['id']) && isset($_GET['action']) && $_GET['action']=='delete'){
    $que_id = mysqli_real_escape_string($conn, $_GET['id']);
    // Check if record exists before deleting (optional but safe)
    $check_sql = "SELECT query_id FROM contact_query WHERE query_id={$que_id}";
    $check_res = mysqli_query($conn, $check_sql);
    if(mysqli_num_rows($check_res) > 0){
        $del_sql = "DELETE FROM contact_query WHERE query_id={$que_id}";
        $result_del = mysqli_query($conn, $del_sql);
        if($result_del){
            // Redirect to avoid re‑deletion on refresh, keep current page
            $page_param = isset($_GET['page']) ? "&page=".(int)$_GET['page'] : "";
            header("Location: query.php?deleted=1".$page_param);
            exit;
        } else {
            $delete_error = true;
        }
    } else {
        $delete_error = true;
    }
}
?>
<html>
<head>
  <title>User Queries | BankBlood Admin</title>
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

    .table-card{background:var(--card);border:1px solid var(--border);border-radius:10px;overflow:hidden;}
    .table-card table{width:100%;border-collapse:collapse;}
    .table-card thead tr{background:rgba(200,20,20,0.1);border-bottom:1px solid var(--border);}
    .table-card thead th{
      font-family:'Rajdhani',sans-serif;font-size:11px;font-weight:700;
      letter-spacing:2px;text-transform:uppercase;color:var(--muted);
      padding:14px 16px;text-align:left;
    }
    .table-card tbody tr{border-bottom:1px solid rgba(255,255,255,0.04);transition:background 0.15s;}
    .table-card tbody tr:last-child{border-bottom:none;}
    .table-card tbody tr:hover{background:rgba(255,255,255,0.03);}
    .table-card td{padding:13px 16px;font-size:13.5px;color:var(--muted);vertical-align:middle;}
    .td-name{color:var(--text);font-weight:600;}
    .td-sno{color:#555570;font-family:'Rajdhani',sans-serif;font-weight:600;font-size:13px;}

    .status-badge{
      font-family:'Rajdhani',sans-serif;font-size:11px;font-weight:700;
      letter-spacing:1px;text-transform:uppercase;padding:3px 10px;border-radius:4px;
    }
    .status-new{background:rgba(200,20,20,0.15);border:1px solid rgba(200,20,20,0.3);color:var(--red-bright);}
    .status-read{background:rgba(0,184,148,0.12);border:1px solid rgba(0,184,148,0.25);color:#00b894;}

    .btn-mark{
      font-family:'Rajdhani',sans-serif;font-weight:700;letter-spacing:1px;
      text-transform:uppercase;font-size:11px;padding:5px 12px;
      background:rgba(0,184,148,0.1);border:1px solid rgba(0,184,148,0.2);
      color:#00b894;border-radius:4px;cursor:pointer;transition:all 0.2s;
      display:inline-block;margin-right:6px;
    }
    .btn-mark:hover{background:#00b894;color:#fff;}

    .btn-delete{
      font-family:'Rajdhani',sans-serif;font-weight:700;letter-spacing:1px;
      text-transform:uppercase;font-size:11px;padding:5px 12px;
      background:rgba(200,20,20,0.1);border:1px solid rgba(200,20,20,0.2);
      color:#ff5c5c;border-radius:4px;cursor:pointer;transition:all 0.2s;
      display:inline-block;
    }
    .btn-delete:hover{background:#e02020;color:#fff;border-color:#e02020;}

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

    .alert-info-dark{
      background:rgba(0,184,148,0.1);border:1px solid rgba(0,184,148,0.25);
      border-left:4px solid #00b894;color:#74d0c0;
      padding:12px 18px;border-radius:6px;margin-bottom:20px;
      font-family:'Rajdhani',sans-serif;font-weight:600;font-size:14px;
    }
    .alert-danger-dark{
      background:rgba(200,20,20,0.1);border:1px solid rgba(200,20,20,0.25);
      border-left:4px solid #e02020;color:#ff8a8a;
      padding:12px 18px;border-radius:6px;margin-bottom:20px;
      font-family:'Rajdhani',sans-serif;font-weight:600;font-size:14px;
    }
    .empty-state{padding:60px;text-align:center;color:var(--muted);}
    .empty-state i{font-size:2.5rem;color:#22223a;margin-bottom:14px;display:block;}

    @media(max-width:768px){
      .content-area { padding: 20px 16px; }
      h1 { font-size: 20px; }
      .table-card td, .table-card th { padding: 10px 8px; font-size: 12px; }
      .btn-mark, .btn-delete { padding: 3px 8px; font-size: 10px; margin-right: 4px; }
    }
    @media(max-width:480px){
      .table-card td, .table-card th { padding: 8px 6px; font-size: 11px; }
      .btn-mark, .btn-delete { padding: 3px 6px; font-size: 9px; }
    }
  </style>
</head>
<body>
<?php include 'navbar.php'; ?>

<div id="main-content">
  <div class="content-area">
    <div class="breadcrumb-bar"><span>&#9632;</span> Admin &rsaquo; Queries</div>
    <h1>User Queries</h1>
    <hr class="divider">

    <?php if(isset($marked) && $marked): ?>
    <div class="alert-info-dark"><i class="fas fa-check-circle mr-2"></i>Query marked as read.</div>
    <?php endif; ?>

    <?php if(isset($_GET['deleted']) && $_GET['deleted']==1): ?>
    <div class="alert-info-dark"><i class="fas fa-trash-alt mr-2"></i>Query deleted successfully.</div>
    <?php endif; ?>

    <?php if(isset($delete_error) && $delete_error): ?>
    <div class="alert-danger-dark"><i class="fas fa-exclamation-triangle mr-2"></i>Could not delete query. It may not exist.</div>
    <?php endif; ?>

    <?php
      $limit=10;
      $page=isset($_GET['page'])?(int)$_GET['page']:1;
      $offset=($page-1)*$limit;
      $count=$offset+1;

      $count_sql="SELECT COUNT(*) as total FROM contact_query";
      $count_res=mysqli_query($conn,$count_sql);
      $count_row=mysqli_fetch_assoc($count_res);
      $total_records=$count_row['total'];
      $total_pages=ceil($total_records/$limit);

      $sql="SELECT * FROM contact_query ORDER BY query_date DESC LIMIT {$offset},{$limit}";
      $result=mysqli_query($conn,$sql);
    ?>

    <div class="table-card">
      <div class="table-responsive">
        <table>
          <thead>
            <tr>
              <th>#</th>
              <th>Name</th>
              <th>Phone</th>
              <th>Email</th>
              <th>Message</th>
              <th>Date</th>
              <th>Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php if(mysqli_num_rows($result)>0): ?>
            <?php while($row=mysqli_fetch_assoc($result)): ?>
            <tr>
              <td class="td-sno"><?php echo $count++; ?></td>
              <td class="td-name"><?php echo htmlspecialchars($row['query_name']); ?></td>
              <td><?php echo htmlspecialchars($row['query_number']); ?></td>
              <td><?php echo htmlspecialchars($row['query_mail']); ?></td>
              <td style="max-width:220px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?php echo htmlspecialchars($row['query_message']); ?></td>
              <td><?php echo htmlspecialchars($row['query_date']??'—'); ?></td>
              <td>
                <?php if($row['query_status']=='1'): ?>
                <span class="status-badge status-read">Read</span>
                <?php else: ?>
                <span class="status-badge status-new">New</span>
                <?php endif; ?>
              </td>
              <td>
                <?php if($row['query_status']!='1'): ?>
                <button class="btn-mark" onclick="confirmRead(<?php echo $row['query_id']; ?>, <?php echo $page; ?>)">
                  <i class="fas fa-check mr-1"></i>Mark Read
                </button>
                <?php endif; ?>
                <button class="btn-delete" onclick="confirmDelete(<?php echo $row['query_id']; ?>, <?php echo $page; ?>)">
                  <i class="fas fa-trash-alt mr-1"></i>Delete
                </button>
               </td>
            </tr>
            <?php endwhile; ?>
            <?php else: ?>
            <tr><td colspan="8"><div class="empty-state"><i class="fas fa-comments"></i>No queries found.</div></td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

      <?php if($total_pages>1): ?>
      <div class="pagination-wrap">
        <?php if($page>1): ?><a href="?page=<?php echo $page-1; ?>" class="page-btn">&laquo;</a>
        <?php else: ?><span class="page-btn disabled">&laquo;</span><?php endif; ?>
        <?php for($i=max(1,$page-4);$i<=min($total_pages,$page+5);$i++): ?>
        <a href="?page=<?php echo $i; ?>" class="page-btn <?php echo $i==$page?'active':''; ?>"><?php echo $i; ?></a>
        <?php endfor; ?>
        <?php if($page<$total_pages): ?><a href="?page=<?php echo $page+1; ?>" class="page-btn">&raquo;</a>
        <?php else: ?><span class="page-btn disabled">&raquo;</span><?php endif; ?>
      </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<script>
  function confirmRead(id, page){
    if(confirm("Mark this query as read?"))
      window.location.href = "query.php?id=" + id + "&action=read&page=" + page;
  }
  function confirmDelete(id, page){
    if(confirm("Are you sure you want to delete this query? This action cannot be undone."))
      window.location.href = "query.php?id=" + id + "&action=delete&page=" + page;
  }
</script>
</body>
</html>