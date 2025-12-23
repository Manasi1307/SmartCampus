<?php
include('../dbConnect.php');
session_start();

if (isset($_SESSION['popup'])) {
    echo "<script>
            alert('" . $_SESSION['popup'] . "');
          </script>";
    unset($_SESSION['popup']);
}
// Fetch Teachers count
$teacherQuery = "SELECT COUNT(*) as total FROM teachers";
$teacherResult = $conn->query($teacherQuery);
$teacherCount = $teacherResult->fetch_assoc()['total'];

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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href= "../css/style.css">
</head>
<body>
    <?php include 'adminSidebar.php'; ?>
    <!-- Main Content -->
    <div class="admin-dash-main-content">
        <!-- Header -->
        <div class="admin-dash-header">
            <h1>Admin Dashboard</h1>
            <div class="admin-dash-profile"></div>
        </div>

        <!-- Stats Cards -->
        <div class="admin-dash-stats">
            <div class="admin-dash-card">
    <h3><a href="../Admin/teachers.php" target="_self">Teachers</a></h3>
    <p><?php echo $teacherCount; ?></p>
</div>
<div class="admin-dash-card">
    <h3><a href="../Admin/students.php" target="_self" >Students</a></h3>
    <p><?php echo $studentCount; ?></p>
</div>
<div class="admin-dash-card">
    <h3><a href="../Admin/notices.php">Notices</a></h3>
    <p><?php echo $noticeCount; ?></p>
</div>
<div class="admin-dash-card">
    <h3><a href="../Admin/events.php" target="_self">Events</a></h3>
    <p><?php echo $eventCount; ?></p>
</div>
</div>
<br>
<br>
<section class="admin-feedcom-complaints">
    <h2 class="admin-feedcom-section-title">Recent Complaints</h2>

    <div class="admin-feedcom-card-container">

        <?php
        $sql = "SELECT * FROM complaints ORDER BY date_submitted DESC LIMIT 5";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {

                // short message preview
                $preview = strlen($row['details']) > 60
                    ? substr($row['details'], 0, 60) . "..."
                    : $row['details'];
                ?>

                <a href="complaintDetails.php?id=<?= $row['complaint_id']; ?>" 
                   class="admin-feedcom-card">

                    <div class="admin-feedcom-card-header">
                        <h3 class="admin-feedcom-card-title">
                            <?= htmlspecialchars($row['category']); ?> Complaint
                        </h3>
                        <span class="admin-feedcom-card-date">
                            <?= date("d M Y", strtotime($row['date_submitted'])); ?>
                        </span>
                    </div>

                    <p class="admin-feedcom-card-subject">
                        Subject: <?= htmlspecialchars($row['sub']); ?>
                    </p>

                    <?php if ($row['category'] === 'Faculty') { ?>
                        <p class="admin-feedcom-card-faculty">
                            Faculty: <?= htmlspecialchars($row['faculty_name']); ?>
                        </p>
                    <?php } ?>

                    <p class="admin-feedcom-card-desc">
                        <?= htmlspecialchars($preview); ?>
                    </p>

                </a>

            <?php }
        } else {
            echo "<p>No complaints found</p>";
        }
        ?>

    </div>
</section>
<br>
<br>
<section class="admin-feedcom-feedback">
    <h2 class="admin-feedcom-section-title">Recent Feedback</h2>

    <div class="admin-feedcom-card-container">

        <?php
        $sql = "SELECT * FROM feedbacks ORDER BY date_submitted DESC LIMIT 5";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {

                $preview = strlen($row['feedback_text']) > 60
                    ? substr($row['feedback_text'], 0, 60) . "..."
                    : $row['feedback_text'];
                ?>

                <div class="admin-feedcom-card">

                    <div class="admin-feedcom-card-header">
                        <h3 class="admin-feedcom-card-title">Student Feedback</h3>
                        <span class="admin-feedcom-card-date">
                            <?= date("d M Y", strtotime($row['date_submitted'])); ?>
                        </span>
                    </div>

                    <p class="admin-feedcom-card-desc">
                        <?= htmlspecialchars($preview); ?>
                    </p>

                </div>

            <?php }
        } else {
            echo "<p>No feedback found</p>";
        }
        ?>

    </div>
</section>


      
</body>
</html>
