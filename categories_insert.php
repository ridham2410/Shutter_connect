<?php

if($_SERVER["REQUEST_METHOD"]=="POST")
{ 
		if(isset($_POST['cname']) && isset($_POST['cdes']))
		{
			$cname = htmlspecialchars($_POST['cname']);
			$cdes = htmlspecialchars($_POST['cdes']);
			
			
			if($cname!=' ' && $cdes!=' ')
			{
				$stmt = $conn->prepare("INSERT INTO category(C_name,C_des) VALUES (?, ?)");
				$stmt->bind_param("ss", $cname, $cdes);
				
				if($stmt->execute())
				{
					echo "<meta http-equiv='refresh' content='0;url=category.php'>";
				} else {
					echo "Error: " . $stmt->error;
				}
				$stmt->close();
			}
		}
		else
		{
			echo "value not set";
		}
}


?>