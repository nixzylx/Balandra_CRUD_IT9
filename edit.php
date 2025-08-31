<?php
include 'database.php';

$id = $_GET['id'];
$event = $conn->query("SELECT * FROM events WHERE id=$id")->fetch_assoc();

if (isset($_POST['update'])) {
    $title = $_POST['title'];
    $desc = $_POST['description'];
    $date = $_POST['event_date'];

    $conn->query("UPDATE events SET title='$title', description='$desc', event_date='$date' WHERE id=$id");

    // Redirect with confirmation message
    header("Location: index.php?msg=Event+updated+successfully");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Event</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
  <h2>✏️ Edit Event</h2>
  <form method="POST">
    <input type="text" name="title" value="<?= $event['title'] ?>" required>
    <textarea name="description"><?= $event['description'] ?></textarea>
    <input type="date" name="event_date" value="<?= $event['event_date'] ?>" required>
    <button type="submit" name="update">Update</button>
    <a href="index.php" class="btn cancel">Cancel</a>
  </form>
</div>
</body>
</html>
