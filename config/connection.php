<?php

$host="localhost";
$user="root";
$password="";
$database="photographer_booking";



$conn = new mysqli($host,$user,$password,$database);

if($conn->connect_error)
{
	die("connection failed:" . $conn->connect_error);
}	
//echo "connected successfully";






?>