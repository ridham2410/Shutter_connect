<?php
require_once('../config/connection.php');

if(isset($_GET['id']))
{
  $id = htmlspecialchars($_GET['id']);

  $stmt = $conn->prepare("DELETE FROM categories WHERE categories_id = ?");
  $stmt->bind_param("i", $id);

  if($stmt->execute())
  {
		header("Location:categories.php");
  
  }
  else
  {
		header("Location:categories.php?msg=failure");

  }
  $stmt->close();
}
?>