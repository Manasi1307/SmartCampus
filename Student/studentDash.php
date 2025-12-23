<?php
include('../dbConnect.php');
session_start();
if (isset($_SESSION['popup'])) {
    echo "<script>
            alert('" . $_SESSION['popup'] . "');
          </script>";
    unset($_SESSION['popup']);
}
$noticeQuery = "SELECT COUNT(*) as total FROM notices";
$noticeResult = $conn->query($noticeQuery);
$noticeCount = $noticeResult->fetch_assoc()['total'];

// Fetch Students count
$studentQuery = "SELECT COUNT(*) as total FROM students";
$studentResult = $conn->query($studentQuery);
$studentCount = $studentResult->fetch_assoc()['total'];

// Fetch Notices count
$noticeQuery = "SELECT COUNT(*) as total FROM notices";
$noticeResult = $conn->query($noticeQuery);
$noticeCount = $noticeResult->fetch_assoc()['total'];

// Fetch Events count
$eventQuery = "SELECT COUNT(*) as total FROM events";
$eventResult = $conn->query($eventQuery);
$eventCount = $eventResult->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Dashboard</title>

   <link rel="stylesheet" href="../css/style.css">
   
</head>
<body>

<!-- ===== SIDEBAR (ALREADY EXISTS) ===== -->
<?php include "studentSidebar.php"; ?>

<!-- ===== DASHBOARD CONTENT ===== -->
<div class="studentdash-main">

    <h1 class="studentdash-title">Student Dashboard</h1>

    <div class="studentdash-grid">

        <!-- Notices -->
        <div class="studentdash-card">
            <h3>Notices</h3>
            <p class="studentdash-count">3</p>
        </div>

        <!-- Study Material -->
        <div class="studentdash-card">
            <h3>Study Material</h3>
            <p class="studentdash-count">10</p>
        </div>

        <!-- Events -->
        <div class="studentdash-card">
            <h3>Events</h3>
            <p class="studentdash-count">4</p>
            <button class="studentdash-btn">Register</button>
        </div>

        <!-- Quiz -->
        <div class="studentdash-card">
            <h3>Quiz</h3>
            <p class="studentdash-count">1</p>
            <button class="studentdash-btn">Attempt</button>
        </div>

    </div>
</div>

</body>
</html>