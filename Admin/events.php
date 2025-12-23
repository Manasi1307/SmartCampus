<?php
include('../dbConnect.php');

$event = [];
$success_msg = "";
$error_msg = "";

/* ================= ADD EVENT ================= */
if (isset($_POST['add_event'])) {

    $title       = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $event_date  = $_POST['event_date'];
    $event_time  = $_POST['event_time'];
    $venue       = mysqli_real_escape_string($conn, $_POST['venue']);

    $query = "INSERT INTO events (title, event_msg, event_date, event_time, venue)
              VALUES ('$title', '$description', '$event_date', '$event_time', '$venue')";

    if (mysqli_query($conn, $query)) {
        $success_msg = "Event posted successfully!";
    } else {
        $error_msg = "Failed to post event!";
    }
}
// DELETE EVENT
if (isset($_POST['delete_event'])) {
    $event_id = intval($_POST['event_id']);
    $delete_query = "DELETE FROM events WHERE id = $event_id";
    if (mysqli_query($conn, $delete_query)) {
        echo "<script>alert('Event deleted successfully'); window.location='".$_SERVER['PHP_SELF']."';</script>";
    } else {
        echo "<script>alert('Error deleting event');</script>";
    }
}
//UPDATE EVENT
$edit_event = null;

if (isset($_POST['edit_event'])) {
    $id = intval($_POST['event_id']);
    $res = mysqli_query($conn, "SELECT * FROM events WHERE id=$id");
    $edit_event = mysqli_fetch_assoc($res);
}
if (isset($_POST['save_update'])) {

    $id    = intval($_POST['event_id']);
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $msg   = mysqli_real_escape_string($conn, $_POST['event_msg']);
    $date  = $_POST['event_date'];
    $time  = $_POST['event_time'];
    $venue = mysqli_real_escape_string($conn, $_POST['venue']);

    $update = "UPDATE events SET
                title='$title',
                event_msg='$msg',
                event_date='$date',
                event_time='$time',
                venue='$venue'
               WHERE id=$id";

    if (mysqli_query($conn, $update)) {
        echo "<script>
                alert('Event updated successfully');
                window.location='events.php';
              </script>";
    } else {
        echo "<script>alert('Update failed');</script>";
    }
}

// Fetch all Events
 $all_events = mysqli_query($conn, "SELECT *FROM events ORDER BY event_date DESC");

?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin - Manage Events</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<?php include 'adminSidebar.php'; ?>




<div class="event-form">

    <h2>Manage Events</h2>

    <?php if ($success_msg) { ?>
        <div class="alert-success"><?= $success_msg ?></div>
    <?php } ?>

    <?php if ($error_msg) { ?>
        <div class="alert-error"><?= $error_msg ?></div>
    <?php } ?>

        <!-- Event Details -->
         <form method="POST">
        <input type="text" name="title" placeholder="Event Title"
               value="<?= $event['title'] ?? '' ?>" required>

        <textarea name="description" placeholder="Event Description" required><?= $event['description'] ?? '' ?></textarea>

        <input type="date" name="event_date"
               value="<?= $event['event_date'] ?? '' ?>" required>

        <input type="time" name="event_time"
               value="<?= $event['event_time'] ?? '' ?>" required>

        <input type="text" name="venue" placeholder="Event Venue"
               value="<?= $event['venue'] ?? '' ?>" required>

        <button type="submit" name="add_event">Post Event</button>
        
    </form>
</div>
<?php if ($edit_event) { ?>
<div class="event-update-box">

    <h3>Edit Event</h3>

    <form method="post">
        <input type="hidden" name="event_id" value="<?= $edit_event['id'] ?>">

        <input type="text" name="title"
               value="<?= htmlspecialchars($edit_event['title']) ?>"
               placeholder="Event Title" required>

        <textarea name="event_msg" placeholder="Event Description" required><?= htmlspecialchars($edit_event['event_msg']) ?></textarea>

        <input type="date" name="event_date"
               value="<?= $edit_event['event_date'] ?>" required>

        <input type="time" name="event_time"
               value="<?= $edit_event['event_time'] ?>" required>

        <input type="text" name="venue"
               value="<?= htmlspecialchars($edit_event['venue']) ?>"
               placeholder="Event Venue" required>

        <button type="submit" name="save_update">
            Save Changes
        </button>
    </form>

</div>
<?php } ?>

<div class="admin-event-list-box">
    <h3>Posted Events</h3>

    <?php if (mysqli_num_rows($all_events) > 0) { ?>
        <?php while ($row = mysqli_fetch_assoc($all_events)) { ?>
            <div class="admin-event-card">
               <h4><?=$row['title']?></h4>
                <p><?= $row['event_msg'] ?></p>
                <h5>Event Venue: <?= $row['venue'] ?></h5>
                <span><?= date("d M Y", strtotime($row['event_date'])) ?></span>
                <div class="event-card-buttons">
    <form method="post" style="display:inline;">
        <input type="hidden" name="event_id" value="<?= $row['id'] ?>">
        <button type="submit" name="edit_event" class="event-btn update-btn">Update</button>
    </form>

    <form method="post" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this event?');">
        <input type="hidden" name="event_id" value="<?= $row['id'] ?>">
        <button type="submit" name="delete_event" class="event-btn delete-btn">Delete</button>
    </form>
</div>

            </div>
        <?php } ?>
    <?php } else { ?>
        <p>No events posted yet</p>
    <?php } ?>
</div>


</body>
</html>
