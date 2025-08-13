<?php
include "db_connect.php";
if (isset($_POST['email']) && isset($_POST['uname']) && isset($_POST['password']) && isset($_POST['name']) && isset($_POST['re_password'])){

	function validate($data){
		$data = trim($data);
		$data = stripslashes($data);
		$data = htmlspecialchars($data);
        return $data;
	}
	$uname = validate($_POST['uname']);
	$pass = validate($_POST['password']);
    $email = validate($_POST['email']);
	$re_pass = validate($_POST['re_password']);
	$name = validate($_POST['name']);


    $user_data = 'uname='. $uname. '&name='. $name;
    echo $user_data;


    if (empty($uname)) {
    	header("Location: signup1.php?error=User Name is required");
	    exit();
    }else if(empty($pass)){
        header("Location: signup1.php?error=Password is required");
	    exit();
    }else if(empty($re_pass)){
        header("Location: signup1.php?error=Re Password is required");
	    exit();
    }else if(empty($name)){
        header("Location: signup1.php?error=Name is required");
	    exit();
    }else if($pass !== $re_pass){
        header("Location: signup1.php?error=The confirmaton password does not match&$user_data");
	    exit();
    } else if(empty($email)){
        header("Location: signup1.php?error=Email is required");
        exit();
    }

    else{

    	$pass = $pass;

    	$sql = "SELECT * FROM users WHERE user_name='$uname' OR email='$email'";
        $result = mysqli_query($conn, $sql);

       if (mysqli_num_rows($result) > 0){
       	      header("Location: signup1.php?error=The username is taken try another&$user_data");
	    exit();
       }else{

        $p_hash = password_hash($pass, PASSWORD_BCRYPT);
        $sql2 = "INSERT INTO users(email, user_name, password, name) VALUES('$email','$uname', '$p_hash', '$name') ";
        $result2 = mysqli_query($conn, $sql2);
         if ($result2){
           	      header("Location: signup1.php?success=Your account has been created successfully");
	         exit();

         }else{
            
            header("Location: signup1.php?error=Unknown error occurred&$user_data");
	        exit();
         }
        }
    }

 }else{
	header("Location: signup1.php");
	exit();
 }