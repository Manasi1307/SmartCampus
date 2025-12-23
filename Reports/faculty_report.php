<?php
include('../dbConnect.php');
?>

<!DOCTYPE html>
<html>
<head>
    <title>Teacher Report by Department</title>
    <style>
        body {
            font-family: Arial;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #333;
            padding: 8px;
            text-align: center;
        }
        th {
            background-color: #f2f2f2;
        }
        h2 {
            text-align: center;
        }
        form {
            text-align: center;
            margin-top: 20px;
        }
        select, button {
            padding: 8px;
            margin: 5px;
        }
    </style>
</head>

<body>

<h2>Teacher Report (Department-wise)</h2>

<!-- Department Selection Form -->
<form method="POST">
    <select name="department" required>
        <option value="">Select Department</option>
        <option value="Computer">Computer</option>
        <option value="Mgmt">Management</option>
    </select>
    <button type="submit" name="generate">Generate Report</button>
</form>

<?php
if (isset($_POST['generate'])) {

    $department = $_POST['department'];

    $query = "SELECT * FROM teachers WHERE department = '$department'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        echo "<h3 align='center'>Department: $department</h3>";

        echo "<table>
                <tr>
                    <th>ID</th>
                    <th>Emp_id</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Designation</th>
                </tr>";

        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['employee_id']}</td>
                    <td>{$row['facname']}</td>
                    <td>{$row['email']}</td>
                    <td>{$row['designation']}</td>
                  </tr>";
        }

        echo "</table>";

    } else {
        echo "<p style='text-align:center; color:red;'>No teachers found in this department.</p>";
    }
}
?>

</body>
</html>
