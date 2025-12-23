<?php
include('../dbConnect.php');
$id = $_GET['id'];

$data = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM teachers WHERE id=$id")
);

if (isset($_POST['update_Faculty'])) {
    $name  = $_POST['name'];
    $email = $_POST['email'];
    $dept = $_POST['department'];
    $desig = $_POST['designation'];
    $empid = $_POST['empid'];
    $sub = $_POST['sub'];
    $class = $_POST['class'];

    mysqli_query($conn,
        "UPDATE teachers SET 
         facname='$name', 
         email='$email', 
         department='$dept',
         designation='$desig',
         employee_id='$empid',
         sub='$sub',
        class_assigned='$class'
         WHERE id=$id");

    header("Location: teachers.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Faculty Member</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="admin-student-form-box">
    <h2>EditFaculty Members</h2>

    <form method="POST">
        <input type="text" name="name" value="<?= $data['facname'] ?>" required>
        <input type="email" name="email" value="<?= $data['email'] ?>" required>
        <input type="text" name="department" value="<?= $data['department'] ?>" required>
        <input type="text" name="designation" value="<?= $data['designation'] ?>" required>
         <input type="number" name="empid" value="<?= $data['employee_id'] ?>" required>
        <input type="text" name="sub" value="<?= $data['sub'] ?>" required>
           <input type="text" name="class" value="<?= $data['class_assigned'] ?>" required>

        <button type="submit" name="update_Faculty">Update</button>
    </form>
</div>

</body>
</html>
