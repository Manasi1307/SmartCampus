<?php
include('../dbConnect.php');

if (isset($_POST['add_fac'])) {
    $name  = $_POST['name'];
    $email = $_POST['email'];
    $dept = $_POST['department'];
    $desig = $_POST['designation'];
    $empid = $_POST['empid'];
    $sub = $_POST['sub'];
    $class = $_POST['class'];


    $query = "INSERT INTO teachers
              (facname, email, department, designation, sub, class_assigned, employee_id) 
              VALUES ('$name', '$email', '$dept', '$desig','$sub','$class','$empid')";

    mysqli_query($conn, $query);
    header("Location: teachers.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Faculty Members</title>
    <link rel="stylesheet" href="../css/students.css">
</head>
<body>

<div class="admin-student-form-box">
    <h2>Add Faculty Members</h2>

    <form method="POST">
        <input type="text" name="name" placeholder="Faculty Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="text" name="department" placeholder="Deparment" required>
        <input type="text" name="designation" placeholder="Designation" required>
        <input type="number" name="empid" placeholder="Employeee id" required>
        <input type="text" name="sub" placeholder="Subjects" required>
        <input type="text" name="class" placeholder="Classes Assigned...." required>
       <button type="submit" name="add_fac">Save Faculty Member</button>
    </form>
</div>

</body>
</html>
