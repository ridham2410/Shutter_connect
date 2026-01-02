<?php
require_once('../config/connection.php');

if(isset($_GET['id']))
{
  $id = htmlspecialchars($_GET['id']);
  $stmt = $conn->prepare("DELETE FROM feedback WHERE feedback_id = ?");
  $stmt->bind_param("i", $id);

  if($stmt->execute())
  {
		header("Location:feedback.php?msg=success");
  
  }
  else
  {
		header("Location:feedback.php?msg=failure");

  }
  $stmt->close();
}
?>