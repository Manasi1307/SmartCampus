<?php
include ("../dbConnect.php");

$facultyQuery = mysqli_query($conn, "SELECT facname,employee_id FROM teachers");

if (isset($_POST['submit'])) {

    // Fetch form data
    $category    = $_POST['category'];
    $subject     = $_POST['subject'];
    $description = $_POST['description'];


    /* -------------------------
       Faculty Logic
    --------------------------*/
    $faculty_name = NULL;

    if ($category === "Faculty" && !empty($_POST['faculty_name'])) {
        $faculty_name = $_POST['faculty_name'];
    }

    /* -------------------------
       Optional File Upload
    --------------------------*/
    $attachment = NULL;

    if (!empty($_FILES['attachment']['name'])) {

        $file_name = time() . "_" . $_FILES['attachment']['name'];
        $file_tmp  = $_FILES['attachment']['tmp_name'];
        $file_type = $_FILES['attachment']['type'];

        $allowed_types = ['image/jpeg', 'image/png', 'application/pdf'];

        if (in_array($file_type, $allowed_types)) {
            move_uploaded_file($file_tmp, "../uploads/" . $file_name);
            $attachment = $file_name;
        } else {
            echo "<script>alert('Only JPG, PNG, PDF files allowed');</script>";
            exit();
        }
    }

    /* -------------------------
       Insert Complaint
    --------------------------*/
    $sql = "INSERT INTO complaints 
            (category, faculty_name, sub, details, attachment)
            VALUES 
            ('$category', '$faculty_name', '$subject', '$description',  '$attachment')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>
                alert('Complaint submitted successfully');
                window.location='stud_complaint.php';
              </script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Raise Complaint</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body class="stud-com-body">
<?php include('studentSidebar.php');?>
<h2 class="stud-com-title">Raise a Complaint</h2>

<form class="stud-com-form" action="" method="POST" >

    <label class="stud-com-label">Category</label><br>
    <select class="stud-com-select" name="category" id="category" onchange="showFaculty()"  required>
        <option value="">Select</option>
        <option value="Infrastructure">Infrastructure</option>
        <option value="Faculty">Faculty</option>
        <option value="Hostel">Hostel</option>
        <option value="IT">IT</option>
    </select><br><br>
       <div class="stud-com-faculty-box" id="facultyBox">

    <label class="stud-com-label">Select Faculty</label>

    <select class="stud-com-select" name="faculty_name">
        <option value="">Select Faculty</option>

        <?php while ($f = mysqli_fetch_assoc($facultyQuery)) { ?>
            <option value="<?php echo $f['facname']; ?>">
                <?php echo $f['facname']; ?>
            </option>
        <?php } ?>

    </select>

</div>
    <label class="stud-com-label">Subject</label><br>
    <input class="stud-com-input" type="text" name="subject" required><br><br>

    <label class="stud-com-label">Description</label><br>
    <textarea class="stud-com-textarea" name="description" rows="5" required></textarea><br><br>

    <label class="stud-com-label">Upload Proof (Optional)</label><br>
    <input class="stud-com-file" type="file" name="attachment"><br><br>

    <button class="stud-com-btn" type="submit" name="submit">
        Submit Complaint
    </button>

</form>
<script>
function showFaculty() {
    var cat = document.getElementById("category").value;
    var facultyBox = document.getElementById("facultyBox");
    var facultyInput = facultyBox.querySelector("input");

    if (cat === "Faculty") {
        facultyBox.style.display = "block";
        facultyInput.required = true;
    } else {
        facultyBox.style.display = "none";
        facultyInput.required = false;
        facultyInput.value = "";
    }
}
</script>

</body>
</html>
