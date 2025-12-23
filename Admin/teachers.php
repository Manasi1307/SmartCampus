<?php
include('../dbConnect.php');


// Search
$search = $_GET['search'] ?? '';

$query = "SELECT * FROM teachers 
          WHERE facname LIKE '%$search%' 
          ORDER BY employee_id ";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin | Teachers</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<?php include 'adminSidebar.php'; ?>

<div class=" admin-content admin-teacher-container">

    <h2 class="admin-teacher-title">Faculty Members</h2>

    <div class="admin-teacher-top">
        <form method="GET">
            <input type="text" name="search" class="admin-teacher-search"
                   placeholder="Search Faculty Members..." value="<?= $search ?>">
        </form>

        <a href="add_fac.php" class="admin-teacher-add-btn">
            + Add Faculty Members
        </a>
    </div>

    <table class="admin-teacher-table">
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Department</th>
            <th>Designation</th>
            <th>Emp_id</th>
            <th>Subjets</th>
            <th>Class_assigned</th>
            <th>Actions</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?= $row['facname'] ?></td>
            <td><?= $row['email'] ?></td>
            <td><?= $row['department'] ?></td>
            <td><?= $row['designation'] ?></td>
            <td><?= $row['employee_id'] ?></td>
            <td><?= $row['sub'] ?></td>
            <td><?= $row['class_assigned'] ?></td>
            
            <td>
                <a href="edit_fac.php?id=<?= $row['id'] ?>" class="admin-teacher-edit">Edit</a>
                <a href="delete_fac.php?id=<?= $row['id'] ?>" 
                   class="admin-teacher-delete"
                   onclick="return confirm('Delete this Faculty Member?')">Delete</a>
            </td>
        </tr>
        <?php } ?>
    </table>

</div>

</body>
</html>
