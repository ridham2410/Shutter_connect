<?php
require_once('../config/connection.php');

if(isset($_GET['id']))
{
  $id = htmlspecialchars($_GET['id']);
  
  $stmt = mysqli_prepare($conn, "DELETE FROM booking WHERE booking_id = ?");
  mysqli_stmt_bind_param($stmt, "i", $id);
  $result = mysqli_stmt_execute($stmt);
  mysqli_stmt_close($stmt);
  
  if($result)
  {
		header("Location:booking.php?msg=success");
  
  }
  else
  {
		header("Location:booking.php?msg=failure");

  }
}
?>