<?php include('header1.php');
require_once('../config/connection.php');

if(isset($_GET['id']) )
{
$id = htmlspecialchars($_GET['id']);

$stmt = $conn->prepare("SELECT * FROM categories WHERE categories_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$stmt->close();
}
?>
			<div class="main-content">
				<div class="main-content-inner">
					<div class="breadcrumbs ace-save-state" id="breadcrumbs">
						<ul class="breadcrumb">
							<li>
								<i class="ace-icon fa fa-home home-icon"></i>
								<a href="#">Home</a>
							</li>

							<li>
								<a href="categories.php">Categories</a>
							</li>
							<li class="active">Upadate Categories</li>
						</ul><!-- /.breadcrumb -->


					</div>

					<div class="page-content">
						
						</div><!-- /.ace-settings-container -->

						<div class="page-header">
							<h1>
								Upadate Categories
								
							</h1>
						</div><!-- /.page-header -->

						<div class="row">
							<div class="col-xs-12">
								<!-- PAGE CONTENT BEGINS -->
								<form class="form-horizontal" role="form" method="post">
								
								
									<div class="form-group">
										<label  class="col-sm-3 control-label no-padding-right" for="form-field-1"> categories_name </label><div class="col-sm-9">
											<input type="text" name="categories_name" value="<?php echo htmlspecialchars($row['categories_name']) ?>">
											</div>
									</div>

									
									
									<div class="form-group">
										<label  class="col-sm-3 control-label no-padding-right" for="form-field-1-1"> categories_description </label><div class="col-sm-9">
											<input type="text" name="categories_description" value="<?php echo htmlspecialchars($row['categories_description']) ?>"></div>
											
											&nbsp; &nbsp; &nbsp;
											&nbsp; &nbsp; &nbsp;
											&nbsp; &nbsp; &nbsp;
											&nbsp; &nbsp; &nbsp;
											

									<div>
										<div class="col-md-offset-3 col-md-9">
											<button class="btn btn-info" type="submit">
											<i class="ace-icon fa fa-check bigger-110"></i>
												Submit
											</button>

											&nbsp; &nbsp; &nbsp;
											&nbsp; &nbsp; &nbsp;
											&nbsp; &nbsp; &nbsp;
											&nbsp; &nbsp; &nbsp;
											<button class="btn" type="reset">
												<i class="ace-icon fa fa-undo bigger-110"></i>
												Reset
											</button>
										</div>
									</div>

									
									          			  <?php
if ($_SERVER["REQUEST_METHOD"] == "POST")
{
		if (isset($_POST["categories_name"]) && isset($_POST["categories_description"]) && isset($_GET['id']))
		{
			$categories_name=htmlspecialchars($_POST["categories_name"]);
			$categories_description=htmlspecialchars($_POST["categories_description"]);
			$id = htmlspecialchars($_GET['id']);
							
			if(($categories_name!='') && ($categories_description!=''))
			{				
				$stmt = $conn->prepare("UPDATE categories SET categories_name = ?, categories_description = ? WHERE categories_id = ?");
				$stmt->bind_param("ssi", $categories_name, $categories_description, $id);
		
				if($stmt->execute())
				{
					
					 echo "<meta http-equiv='refresh' content='3;url=categories.php'>";

				} else {
					echo "Error: " . $stmt->error;
				}
				$stmt->close();
			}
			else
			{
					echo "Value is null";
			}
		}
		else
		{
				echo "Value not set";
		}
}

?>