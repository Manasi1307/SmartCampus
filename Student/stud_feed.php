<?php
include ('../dbConnect.php'); 

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $feedback_type = $_POST['feedback_type'];
    $feedback_text = $_POST['feedback_text'];
    $recommend = $_POST['recommend'];
    $anonymous = isset($_POST['anonymous']) ? 1 : 0;

    $sql = "INSERT INTO feedbacks
            (feedback_type, feedback_text, recommend, is_anonymous)
            VALUES (?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssi", $feedback_type, $feedback_text, $recommend, $anonymous);

    if ($stmt->execute()) {
        echo "<script>alert('Feedback submitted successfully');</script>";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Student Feedback</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <style>
    * { box-sizing: border-box; font-family: "Segoe UI", Arial, sans-serif; }
    body { margin: 0; background: #f4f6f9; }

    .container { display: flex; min-height: 100vh; }

    /* Sidebar */
    .sidebar {
      width: 260px;
      background: linear-gradient(180deg, #0f2027, #203a43, #2c5364);
      color: #fff;
      padding: 25px 20px;
    }

    .profile { text-align: center; margin-bottom: 30px; }
    .profile img {
      width: 90px; height: 90px; border-radius: 50%; object-fit: cover;
    }
    .profile h3 { margin: 12px 0 0; font-weight: 500; }

    .menu-item {
      padding: 14px 16px;
      margin-bottom: 10px;
      border-radius: 10px;
      cursor: pointer;
      color: #dce7ee;
    }
    .menu-item.active, .menu-item:hover {
      background: rgba(255,255,255,0.15);
      color: #fff;
    }

    /* Main */
    .main {
      flex: 1;
      padding: 40px;
      background: #fff;
      margin-left:245px;
    }

    h1 { margin-top: 0; }
    p { color: #555; }

    .card {
      background: #fff;
      border-radius: 14px;
      padding: 25px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.06);
      margin-bottom: 30px;
    }

    .form-group { margin-bottom: 18px; }
    label { font-weight: 500; display: block; margin-bottom: 6px; }

    select, textarea {
      width: 100%;
      padding: 12px;
      border-radius: 8px;
      border: 1px solid #ccc;
    }

    textarea { min-height: 90px; resize: vertical; }

    /* Stars */
    .stars {
      display: flex;
      gap: 10px;
      font-size: 32px;
      cursor: pointer;
    }

    .star {
      color: #ccc;
      transition: color 0.2s;
    }

    .star.active {
      color: #f4c150;
    }

    .radio-group { display: flex; gap: 20px; }

    .btn {
      background: #2d6cdf;
      color: #fff;
      padding: 12px 28px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-size: 15px;
    }

    table { width: 100%; border-collapse: collapse; }
    th, td { padding: 12px; text-align: left; }
    th { background: #f1f3f6; }
    tr:not(:last-child) td { border-bottom: 1px solid #eee; }
  </style>
</head>
<body>
<?php include('studentSidebar.php'); ?>
<div class="container">
  <!-- Main -->
  <div class="main">
    <h1>Feedback</h1>
    <p>We value your opinion. Please share your experience with us.</p>

    <!-- Feedback Form -->
    <div class="card">
      <form method="POST" action="">

  <div class="form-group">
    <label>Feedback Type</label>
    <select name="feedback_type" required>
      <option>Teaching Quality</option>
      <option>Infrastructure</option>
      <option>Administration</option>
      <option>Overall Experience</option>
    </select>
  </div>

  <div class="form-group">
    <label>Write your feedback</label>
    <textarea name="feedback_text" placeholder="Write your feedback here..." required></textarea>
  </div>

  <div class="form-group">
    <label>Would you recommend our college?</label>
    <div class="radio-group">
      <label><input type="radio" name="recommend" value="Yes" checked> Yes</label>
      <label><input type="radio" name="recommend" value="No"> No</label>
    </div>
  </div>

  <div class="form-group">
    <label>
      <input type="checkbox" name="anonymous" value="1" checked>
      Submit feedback anonymously
    </label>
  </div>

  <button class="btn" type="submit">Submit Feedback</button>

</form>

 

  </div>
</div>

</body>
</html>