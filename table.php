
<?php
session_start();
$_SESSION['students'] = [
    ['stdNo' => '20003', 'stdName' => 'Ahmed Ali', 'stdEmail' => 'ahmed@gmail.com', 'stdGAP' => 88.7],
    ['stdNo' => '30304', 'stdName' => 'Mona Khalid', 'stdEmail' => 'mona@gmail.com', 'stdGAP' => 78.5],
    ['stdNo' => '10002', 'stdName' => 'Bilal Hmaza', 'stdEmail' => 'bilal@gmail.com', 'stdGAP' => 98.7],
    ['stdNo' => '10005', 'stdName' => 'Said Ali', 'stdEmail' => 'said@gmail.com', 'stdGAP' => 98.7],
    ['stdNo' => '10007', 'stdName' => 'Mohammed Ahmed', 'stdEmail' => 'mohamed@gmail.com', 'stdGAP' => 98.7]
  ];
//
if (!isset($_SESSION['students'])) {
  $_SESSION['students'] = [
    ['stdNo' => '20003', 'stdName' => 'Ahmed Ali', 'stdEmail' => 'ahmed@gmail.com', 'stdGAP' => 88.7],
    ['stdNo' => '30304', 'stdName' => 'Mona Khalid', 'stdEmail' => 'mona@gmail.com', 'stdGAP' => 78.5],
    ['stdNo' => '10002', 'stdName' => 'Bilal Hmaza', 'stdEmail' => 'bilal@gmail.com', 'stdGAP' => 98.7],
    ['stdNo' => '10005', 'stdName' => 'Said Ali', 'stdEmail' => 'said@gmail.com', 'stdGAP' => 98.7],
    ['stdNo' => '10007', 'stdName' => 'Mohammed Ahmed', 'stdEmail' => 'mohamed@gmail.com', 'stdGAP' => 98.7]
  ];
}

if (isset($_GET['delete'])) {
  $deleteId = $_GET['delete'];
  $_SESSION['students'] = array_filter($_SESSION['students'], fn($s) => $s['stdNo']!== $deleteId);
  $_SESSION['students'] = array_values($_SESSION['students']);   
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $newStudent = [
    'stdNo' => $_POST['stdNo']?? '',
    'stdName' => $_POST['stdName']?? '',
    'stdEmail' => $_POST['stdEmail']?? '',
    'stdGAP' => floatval($_POST['stdGAP']?? 0)
  ];
  array_unshift($_SESSION['students'], $newStudent);
}

$students = $_SESSION['students'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Live Student Dashboard</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #e0f7fa, #fce4ec);
      font-family: 'Segoe UI', sans-serif;
      transition: background 0.5s ease;
}
.dark-mode {
      background: linear-gradient(135deg, #1e1e2f, #2c2c3c);
      color: #f1f1f1;
}
.student-card {
      backdrop-filter: blur(14px);
      background: rgba(255, 255, 255, 0.25);
      border-radius: 20px;
      box-shadow: 0 12px 32px rgba(0,0,0,0.1);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      padding: 1.5rem;
}
.student-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 16px 40px rgba(0,0,0,0.15);
}
.status-badge {
      font-size: 0.85rem;
      padding: 0.4em 0.6em;
      border-radius: 12px;
}
.toggle-btn {
      position: fixed;
      top: 20px;
      right: 20px;
      z-index: 999;
}
.form-section {
      backdrop-filter: blur(10px);
      background: rgba(255,255,255,0.3);
      border-radius: 16px;
      padding: 1.5rem;
      box-shadow: 0 8px 24px rgba(0,0,0,0.1);
      margin-bottom: 2rem;
}
  </style>
</head>
<body>

<button class="btn btn-dark toggle-btn" onclick="toggleMode()">🌓 Toggle Mode</button>

<div class="container py-5">
  <h1 class="text-center mb-4">Student List</h1>

  <!-- Add Student Form -->
  <div class="form-section">
    <h5 class="mb-3">➕ Add New Student</h5>
    <form method="POST">
      <div class="row g-3">
        <div class="col-md-3"><input type="text" name="stdName" class="form-control" placeholder="Student Name" required></div>
        <div class="col-md-2"><input type="text" name="stdNo" class="form-control" placeholder="ID" required></div>
        <div class="col-md-3"><input type="email" name="stdEmail" class="form-control" placeholder="Email" required></div>
        <div class="col-md-2"><input type="number" step="0.1" name="stdGAP" class="form-control" placeholder="GPA" required></div>
        <div class="col-md-2"><button type="submit" class="btn btn-primary w-100">Add</button></div>
      </div>
    </form>
    </div>

  <!-- Student Cards -->
  <div class="row g-4">
    <?php foreach ($students as $student):
      $gpa = $student['stdGAP'];
      if ($gpa>= 90) $status = 'excellent';
      elseif ($gpa>= 80) $status = 'verygood';
      elseif ($gpa>= 70) $status = 'good';
      else $status = 'fail';
?>
      <div class="col-md-6 col-lg-4">
        <div class="student-card">
          <h5 class="fw-bold"><?= htmlspecialchars($student['stdName'])?></h5>
          <p><i class="fas fa-id-card me-2 text-secondary"></i>ID: <?= htmlspecialchars($student['stdNo'])?></p>
          <p><i class="fas fa-envelope me-2 text-secondary"></i><?= htmlspecialchars($student['stdEmail'])?></p>
          <p><i class="fas fa-chart-line me-2 text-secondary"></i>GPA: <?= htmlspecialchars($student['stdGAP'])?></p>
          <div class="mb-3">
            <?php
              if ($status === 'excellent') echo '<span class="badge bg-success status-badge">Excellent</span>';
              elseif ($status === 'verygood') echo '<span class="badge bg-info text-dark status-badge">Very Good</span>';
              elseif ($status === 'good') echo '<span class="badge bg-warning text-dark status-badge">Good</span>';
              else echo '<span class="badge bg-danger status-badge">⚠Fail</span>';
?>
          </div>
          <div class="d-flex justify-content-end gap-2">
            <a href="?delete=<?= $student['stdNo']?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this student?')">
              <i class="fas fa-trash-alt"></i>
            </a>
          </div>
        </div>
      </div>
    <?php endforeach;?>
  </div>
</div>

<script>
  function toggleMode() {
    document.body.classList.toggle('dark-mode');
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
</body>
</html>
