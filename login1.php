<?php
include "db_connect.php";

if (isset($_POST['email']) && isset($_POST['password'])){
    function validate($data){
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }
    $email = validate($_POST['email']);
    $pass = validate($_POST['password']);

    if (empty($email)) {
        header("Location: index1.php?error=Email is required");
        exit();
    }else if(empty($pass)) {
        header("Location: index1.php?error=Password is required");
        exit();
    }else{

        $sql = "SELECT * FROM users WHERE email ='$email'";
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) === 1) {
        
            $row = mysqli_fetch_assoc($result);
            $hashedPasswordFromDB = $row['password'];
            if (password_verify($pass, $hashedPasswordFromDB)) {
            // Password is correct, set session variables and redirect
            $_SESSION['email'] = $row['email'];
            $_SESSION['name'] = $row['name'];
            $_SESSION['id'] = $row['id'];
            $_SESSION['user_name'] = $row['user_name'];

        header("Location: index.php");
        exit();
        }else{
        // Password is incorrect
         header("Location: index1.php?error=Incorrect Username or Password");
            exit();
        }

}else {
    // User not found
     header("Location: index1.php?error=User Not Found");
            exit();
}
    }
}


