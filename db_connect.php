<?php
// Check for an active session before starting a new one
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
$sname= "localhost";
$unmae= "root";
$password= "";

$db_name= "tms_db";

$conn = mysqli_connect($sname, $unmae, $password, $db_name);

if (!$conn) {
	echo "Connection failed!";
}
?>