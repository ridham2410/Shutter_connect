<?php
session_start();
require_once('../config/connection.php');

if(isset($_GET['id']))
{
		 $uid=htmlspecialchars($_GET['uid']);
		$id=htmlspecialchars($_GET["id"]);

				
			$stmt = mysqli_prepare($conn, "UPDATE booking SET booking_status = '2' WHERE booking_id = ?");
			mysqli_stmt_bind_param($stmt, "i", $id);
			$result = mysqli_stmt_execute($stmt);
			mysqli_stmt_close($stmt);
			
			
				if($result)
				{
					
					 echo "<meta http-equiv='refresh' content='3;url=homepage.php'>";

				}
			}
		
		else
		{
				echo "Value not set";
		}


?>

