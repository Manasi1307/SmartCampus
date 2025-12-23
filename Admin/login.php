<?php
include ('../dbConnect.php');
session_start();
if (isset($_POST['login'])) {

    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    /* ================= ADMIN ================= */
    $q = mysqli_query($conn, "SELECT * FROM admins WHERE email='$email' LIMIT 1");
    if (mysqli_num_rows($q) === 1) {
        $admin = mysqli_fetch_assoc($q);
        if ($admin['Password'] === $password) {
            $_SESSION['admin_id'] = $admin['Admin_id'];
            $_SESSION['popup'] = "logged in successfully!";
            header("Location: admin_dash.php");
            exit();
        }
    
    }

    /* ================= TEACHER ================= */
    $q = mysqli_query($conn, "SELECT * FROM teachers WHERE email='$email' LIMIT 1");
    if (mysqli_num_rows($q) === 1) {
        $teacher = mysqli_fetch_assoc($q);

        if (password_verify($password, $teacher['password'])) {
            $_SESSION['teacher_id'] = $teacher['id'];
            $_SESSION['teacher_name'] = $teacher['facname'];
            $_SESSION['popup'] = "logged in successfully!";
            header("Location: ../Faculty/facultyDash.php");
            exit();
        }
    }

    /* ================= STUDENT ================= */
    $q = mysqli_query($conn, "SELECT * FROM students WHERE email='$email' LIMIT 1");
    if (mysqli_num_rows($q) === 1) {
        $student = mysqli_fetch_assoc($q);

        if (password_verify($password, $student['password'])) {
            $_SESSION['student_id'] = $student['id'];
            $_SESSION['student_name'] = $student['studname'];
            $_SESSION['popup'] = "logged in successfully!";
            header("Location: ../Student/studentDash.php");
            exit();
        }
    }

    /* ================= INVALID ================= */
    echo "<script>
            alert('Invalid Email or Password');
            window.location='login.php';
          </script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartCampus Login</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body class="sc-login-body">
<div class="sc-login-wrapper">

    <div class="sc-login-container">
        <div class="sc-login-box">
            <h2>Welcome to <span>SmartCampus</span></h2>

            <form method="post" action="">

                <div class="sc-login-input-group">
                    <label>Email</label>
                    <input type="email" name="email" required>
                </div>

                <div class="sc-login-input-group">
                    <label>Password</label>
                    <input type="password" name="password" required>
                </div>

                <button name="login" class="sc-login-btn">Login</button>

            </form>

            
        </div>
    </div>

</div>
</body>
