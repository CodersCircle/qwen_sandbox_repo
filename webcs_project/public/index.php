<?php
// Landing page - redirect to login (admin) or complaint registration
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>WebCS - Housing Complaint System</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5 text-center">
  <h1 class="mb-4">🏠 WebCS Portal</h1>
  <div class="row justify-content-center g-4">
    <div class="col-md-4">
      <div class="card shadow-sm h-100">
        <div class="card-body">
          <h5 class="card-title">📝 Register Complaint</h5>
          <p class="card-text">Residents can file a new maintenance complaint.</p>
          <a href="complaint.php" class="btn btn-primary">File Complaint</a>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card shadow-sm h-100">
        <div class="card-body">
          <h5 class="card-title">🔍 Track Status</h5>
          <p class="card-text">Check your complaint status with Docket ID.</p>
          <a href="docket_status.php" class="btn btn-success">Track Docket</a>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card shadow-sm h-100">
        <div class="card-body">
          <h5 class="card-title">🔐 Admin Panel</h5>
          <p class="card-text">Staff login to manage complaints & occupants.</p>
          <a href="login.php" class="btn btn-dark">Admin Login</a>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>
