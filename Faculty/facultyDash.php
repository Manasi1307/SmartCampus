<!DOCTYPE html>
<html lang="en">
<head>
    
    <title>Teacher Dashboard</title>
    <link rel="stylesheet" href="../css/faculty.css">


</head>
<body>
  <?php include 'facSidebar.php' ?>

    <div class="main-content">

    <h1 class="dashboard-title">Teacher Dashboard</h1>

    <div class="dashboard-grid">

        <!-- Upcoming Classes -->
        <div class="dashboard-card">
            <h2>Upcoming Classes</h2>

            <div class="class-item">
                <div>
                    <strong>Mathematics</strong>
                    <p>Class 10-A</p>
                </div>
                <span class="time-badge">09:00 AM</span>
            </div>

            <div class="class-item">
                <div>
                    <strong>Physics</strong>
                    <p>Class 11-B</p>
                </div>
                <span class="time-badge">11:30 AM</span>
            </div>

            <div class="class-item">
                <div>
                    <strong>Chemistry</strong>
                    <p>Class 12-C</p>
                </div>
                <span class="time-badge">02:00 PM</span>
            </div>
        </div>

        <!-- Recent Notices -->
        <div class="dashboard-card">
            <h2>Recent Notices</h2>

            <div class="notice-item">
                <p><strong>Staff Meeting</strong></p>
                <span>Meeting at 3 PM in Conference Hall</span>
            </div>

            <div class="notice-item">
                <p><strong>Exam Schedule</strong></p>
                <span>Mid-term exams start next week</span>
            </div>

            <div class="notice-item">
                <p><strong>Holiday Notice</strong></p>
                <span>College will remain closed on Friday</span>
            </div>
        </div>

    </div>
</div>

    
</body>
</html>