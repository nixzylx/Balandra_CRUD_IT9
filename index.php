<?php include 'database.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Event Management System</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
  <h2>📅 Event Management System</h2>

  <!-- Show success messages -->
  <?php if (isset($_GET['msg'])): ?>
    <p class="alert"><?= htmlspecialchars($_GET['msg']); ?></p>
  <?php endif; ?>

  <!-- Add Event Form -->
  <form method="POST" action="">
    <input type="text" name="title" placeholder="Event Title" required>
    <textarea name="description" placeholder="Event Description"></textarea>
    <input type="date" name="event_date" required>
    <button type="submit" name="add">Add Event</button>
  </form>

  <?php
  // CREATE
  if (isset($_POST['add'])) {
      $title = $_POST['title'];
      $desc = $_POST['description'];
      $date = $_POST['event_date'];

      $sql = "INSERT INTO events (title, description, event_date) VALUES ('$title','$desc','$date')";
      $conn->query($sql);

      // Redirect with success message
      header("Location: index.php?msg=Event+added+successfully");
      exit;
  }

  // READ
  $result = $conn->query("SELECT * FROM events ORDER BY event_date ASC");
  ?>

  <!-- Event List -->
  <table>
    <tr>
      <th>Title</th>
      <th>Description</th>
      <th>Date</th>
      <th>Actions</th>
    </tr>
    <?php while ($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?= $row['title'] ?></td>
        <td><?= $row['description'] ?></td>
        <td><?= $row['event_date'] ?></td>
        <td>
          <a class="btn edit" href="edit.php?id=<?= $row['id'] ?>">Edit</a>
          <a class="btn delete" href="delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Delete this event?')">Delete</a>
        </td>
      </tr>
    <?php endwhile; ?>
  </table>
</div>
</body>
</html>
