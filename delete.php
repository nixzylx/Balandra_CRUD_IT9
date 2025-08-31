<?php
include 'database.php';

$id = $_GET['id'];
$conn->query("DELETE FROM events WHERE id=$id");

header("Location: index.php?msg=Event+deleted+successfully");
exit;
?>
