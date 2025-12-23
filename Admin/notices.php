<?php
include("../dbconnect.php");

/* ADD NOTICE */
if (isset($_POST['add_notice'])) {
    $text = mysqli_real_escape_string($conn, $_POST['notice_text']);
    $date = $_POST['notice_date'];
      if (!empty($_POST['classes'])) {
        $classes = implode(",", $_POST['classes']); 
    } else {
        $classes = "";
    }
    $query = "INSERT INTO notices (notice_text, notice_date,class_name)
              VALUES ('$text', '$date','$classes')";
    mysqli_query($conn, $query);

}
//UPDATE Notice
$edit_notice = null;

if (isset($_POST['edit_notice'])) {
    $id = intval($_POST['notice_id']);
    $res = mysqli_query($conn, "SELECT * FROM notices  WHERE id=$id");
    $edit_notice = mysqli_fetch_assoc($res);
}
if (isset($_POST['save_update'])) {

    $id    = intval($_POST['notice_id']);
    $msg   = mysqli_real_escape_string($conn, $_POST['notice_text']);
    $date  = $_POST['notice_date'];



    $update = "UPDATE notices SET 
                notice_text='$msg',
                notice_date='$date'
               WHERE id=$id";

    if (mysqli_query($conn, $update)) {
        echo "<script>
                alert('Notice updated successfully');
                window.location='notices.php';
              </script>";
    } else {
        echo "<script>alert('Update failed');</script>";
    }
}
// DELETE NOTICE
if (isset($_POST['delete_notice'])) {
    $notice_id = intval($_POST['notice_id']);
    $delete_query = "DELETE FROM notices WHERE id = $notice_id";
    if (mysqli_query($conn, $delete_query)) {
        echo "<script>alert('Notice deleted successfully'); window.location='".$_SERVER['PHP_SELF']."';</script>";
    } else {
        echo "<script>alert('Error deleting event');</script>";
    }
}
/* FETCH NOTICES */
$result = mysqli_query($conn, "SELECT * FROM notices ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin | Notices</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<?php include 'adminSidebar.php'; ?>

<div class="admin-content">

    <div class="admin-notice-wrapper">

        <!-- POST NOTICE -->
        <div class="admin-notice-form-box">
            <h2>Post Notice</h2>

            <form method="POST">
                <textarea name="notice_text" required placeholder="Description here..."></textarea>
                <input type="date" name="notice_date" required>
         
    <label>Select Classes:</label>

    <div class="notice-class-options">
        <label><input type="checkbox" name="classes[]" value="All"> All</label>
        <label><input type="checkbox" name="classes[]" value="BCA"> BCA</label>
        <label><input type="checkbox" name="classes[]" value="MCA"> MCA</label>
        <label><input type="checkbox" name="classes[]" value="MBA"> MBA</label>
    </div>



                <button type="submit" name="add_notice">Post Notice</button>
            </form>
        </div>
   <?php if ($edit_notice) { ?>
<div class="notice-update-box">

    <h3>Edit Notice</h3>

    <form method="post">
        <input type="hidden" name="notice_id" value="<?= $edit_notice['id'] ?>">
        <textarea name="notice_text" placeholder="Notice Description" required><?= htmlspecialchars($edit_notice['notice_text']) ?></textarea>

        <input type="date" name="notice_date"
               value="<?= $edit_notice['notice_date'] ?>" required>
           <button type="submit" name="save_update">
            Save Changes
        </button>
    </form>

</div>
<?php } ?>
    <!-- NOTICE LIST -->
    <div class="admin-notice-list-box">
        <h3>Posted Notices</h3>
          <?php if (mysqli_num_rows($result) > 0) { ?>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <div class="admin-notice-card">
                <p><?= $row['notice_text'] ?></p>
                <span><?= date("d M Y", strtotime($row['notice_date'])) ?></span>
                <h6><?= $row['class_name'] ?></h6>
                        <div class="notice-card-buttons">
    <form method="post" style="display:inline;">
        <input type="hidden" name="notice_id" value="<?= $row['id'] ?>">
        <button type="submit" name="edit_notice" class="notice-btn update-btn">Update</button>
    </form>

    <form method="post" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this event?');">
        <input type="hidden" name="notice_id" value="<?= $row['id'] ?>">
        <button type="submit" name="delete_notice" class="notice-btn delete-btn">Delete</button>
    </form>
</div>
               
            </div>
        <?php } ?>
         <?php } else { ?>
        <p>No Notices posted yet</p>
    <?php } ?>
         </div>

</div>

</body>
</html>
