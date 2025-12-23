<?php
include('../dbConnect.php');
// session_start();

// Redirect if student is not logged in
if (!isset($_SESSION['student_id'])) {
    header("Location: ../Admin/login.php");
    exit();
}

$student_name = "Guest"; // default fallback
$student_id = $_SESSION['student_id'];

$sql = "SELECT studname FROM students WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows > 0){
    $row = $result->fetch_assoc();
    $student_name = $row['studname'];
    $_SESSION['student_name'] = $student_name; // store in session for reuse
}
?>


<head>
<style>
/* ===== SIDEBAR ===== */
.sidebar-container {
    width: 245px;
    height: 100vh;
    background: #1C3557;
    color: white;
    padding-top: 40px;
    position: fixed;
    top: 0;
    left: 0;
    
}

.sidebar-title {
    text-align: center;
    margin-bottom: 35px;
    font-size: 22px;
    font-weight: 600;
    color:#ffffff;
}

.sidebar-menu {
    list-style: none;
   
}

.sidebar-menu li {
    margin: 18px 0;
}

.sidebar-link {
    display: flex;
    align-items: center;
    padding: 12px 10px;
    text-decoration: none;
    color: #ffffff;
    font-size: 16px;
    border-radius: 8px;
    transition: 0.3s;
}

.sidebar-link i {
    font-size: 22px;
    margin-right: 12px;
    color:#ffffff
}

.sidebar-link:hover {
    background: #1f2937;
    color: #fff;
    transform: scale(1.01);
}

.sidebar-link.active {
    background: #374151;
    color: white;
}

/* ===== MAIN CONTENT ===== */
.main-content {
    margin-left: 245px;   /* EXACT sidebar width */
    padding: 40px;
}

.profile{text-align:center;margin-bottom:40px}
    .profile img{width:90px;height:90px;border-radius:50%;border:3px solid #fff}
    .profile h3{margin:15px 0 0; color:#ffffff}
    .profile button{
  padding:8px 16px;
  border:none;
  margin-top:10px;
  border-radius:6px;
  background:#2c5364;
  color:#fff;
  cursor:pointer;
}
</style>
<link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
<link href='https://cdn.boxicons.com/3.0.6/fonts/basic/boxicons.min.css' rel='stylesheet'>
</head>
<body>
    

<div class="sidebar-container">
    <div class="profile">
      <img src="../Assets/DefaultProfile.jpg" alt="Student">
      <h3>
        <?php echo htmlspecialchars($_SESSION['student_name']); ?>
</h3>
      <button>Edit Profile</button>
    </div>

    <ul class="sidebar-menu">
        <li>
            <a class="sidebar-link sidebar-active" href="">
                <i class='bx bxs-dashboard'></i> Dashboard
            </a>
        </li>

        <li>
            <a class="sidebar-link" href="">
                <i class='bx bxs-bell'></i> Notices
            </a>
        </li>

        <li>
            <a class="sidebar-link" href="">
                <i class='bx  bx-education'></i>  Study Materials
            </a>
        </li>


        <li>
            <a class="sidebar-link" href="">
                <i class='bx bxs-calendar-event'></i> Events
            </a>
        </li>

         <li>
            <a class="sidebar-link" href="stud_complaint.php">
                <i class='bx  bx-envelope'></i>  Complaints
            </a>
        </li>

        <li>
            <a class="sidebar-link" href="stud_feed.php">
                <i class='bx  bx-message-reply'></i>  Feedback
            </a>
        </li>


        <li>
            <a class="sidebar-link" href="../Admin/logout.php" onclick="return confirm('Are you sure you want to logout?');">
                <i class='bx bxs-log-out-circle'></i> Logout
            </a>
        </li>
    </ul>
</div>

</body>